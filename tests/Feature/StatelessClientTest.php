<?php

namespace Laravel\Passport\Tests\Feature;

use DateInterval;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Once;
use Illuminate\Support\Str;
use Laravel\Passport\Client;
use Laravel\Passport\ClientRepository;
use Laravel\Passport\Passport;
use LogicException;
use Orchestra\Testbench\Concerns\WithLaravelMigrations;
use Workbench\Database\Factories\UserFactory;

class StatelessClientTest extends PassportTestCase
{
    use WithLaravelMigrations;

    const REDIRECT = 'https://client.example.com/callback';

    protected function setUp(): void
    {
        parent::setUp();

        Passport::tokensCan(['read' => 'Read']);
        Passport::authorizationView(fn ($params) => $params);
    }

    protected function tearDown(): void
    {
        Passport::$clientUuids = true;
        Passport::$implicitGrantEnabled = false;
        Passport::$statelessClientsExpireIn = null;

        Client::flushEventListeners();

        parent::tearDown();
    }

    public function testStatelessClientCompletesTheAuthorizationCodeFlow()
    {
        $clientId = $this->clients()->createStatelessAuthorizationCodeGrantClient('Example', [self::REDIRECT]);

        $this->assertStringStartsWith(ClientRepository::STATELESS_PREFIX, $clientId);
        $this->assertSame(0, Passport::client()->newQuery()->count());

        $user = UserFactory::new()->create();
        [$code, $verifier] = $this->authorize($clientId, $user);

        $client = Passport::client()->newQuery()->sole();
        $this->assertSame('Example', $client->name);
        $this->assertSame([self::REDIRECT], $client->redirect_uris);
        $this->assertSame(['authorization_code', 'refresh_token'], $client->grant_types);
        $this->assertNull($client->secret);
        $this->assertSame($client->getKey(), Passport::authCode()->newQuery()->sole()->client_id);

        Once::flush();
        $tokens = $this->post('/oauth/token', [
            'grant_type' => 'authorization_code',
            'client_id' => $clientId,
            'redirect_uri' => self::REDIRECT,
            'code' => $code,
            'code_verifier' => $verifier,
        ])->assertOk()->json();

        Route::get('/foo', fn (Request $request) => $request->user()->currentAccessToken()->toArray())->middleware('auth:api');

        Once::flush();
        $this->withToken($tokens['access_token'])->getJson('/foo')
            ->assertOk()
            ->assertJsonPath('oauth_client_id', $client->getKey())
            ->assertJsonPath('oauth_user_id', (string) $user->getKey());

        Once::flush();
        $this->post('/oauth/token', [
            'grant_type' => 'refresh_token',
            'client_id' => $clientId,
            'refresh_token' => $tokens['refresh_token'],
        ])->assertOk()->assertJsonStructure(['access_token', 'refresh_token']);
    }

    public function testNothingIsStoredUntilTheUserApproves()
    {
        $clientId = $this->clients()->createStatelessAuthorizationCodeGrantClient('Example', [self::REDIRECT]);

        Route::get('/login', fn () => 'login')->name('login');

        $this->get('/oauth/authorize?'.$this->authorizeQuery($clientId))->assertRedirect('/login');
        $this->assertSame(0, Passport::client()->newQuery()->count());

        $this->actingAs(UserFactory::new()->create(), 'web');

        Once::flush();
        $authToken = $this->get('/oauth/authorize?'.$this->authorizeQuery($clientId))
            ->assertOk()
            ->assertJsonPath('client.name', 'Example')
            ->json('authToken');
        $this->assertSame(0, Passport::client()->newQuery()->count());

        $this->delete('/oauth/authorize', ['auth_token' => $authToken])->assertRedirect();
        $this->assertSame(0, Passport::client()->newQuery()->count());
        $this->assertSame(0, Passport::authCode()->newQuery()->count());
    }

    public function testTheSameIdentifierReusesTheStoredClient()
    {
        $clientId = $this->clients()->createStatelessAuthorizationCodeGrantClient('Example', [self::REDIRECT]);

        $this->authorize($clientId, UserFactory::new()->create());
        Once::flush();
        $this->authorize($clientId, UserFactory::new()->create());

        $this->assertSame(1, Passport::client()->newQuery()->count());
        $this->assertSame(1, Passport::authCode()->newQuery()->distinct()->count('client_id'));
    }

    public function testEquivalentEncodingsOfAnIdentifierUseTheSameClient()
    {
        $clientId = $this->clients()->createStatelessAuthorizationCodeGrantClient('Example', [self::REDIRECT]);

        $this->authorize($clientId, UserFactory::new()->create());

        Passport::client()->newQuery()->sole()->forceFill(['revoked' => true])->save();

        $outer = json_decode(base64_decode(strtr(substr($clientId, strlen(ClientRepository::STATELESS_PREFIX)), '-_', '+/')), true);

        $variants = [
            $clientId.'==',
            substr($clientId, 0, 10).'.'.substr($clientId, 10),
            ClientRepository::STATELESS_PREFIX.rtrim(strtr(base64_encode(json_encode($outer, JSON_PRETTY_PRINT)), '+/', '-_'), '='),
        ];

        foreach ($variants as $variant) {
            Once::flush();

            $this->assertNull($this->clients()->findActive($variant));
        }

        $this->assertSame(1, Passport::client()->newQuery()->count());
    }

    public function testEachRegistrationGetsItsOwnClient()
    {
        $first = $this->clients()->createStatelessAuthorizationCodeGrantClient('Example', [self::REDIRECT]);
        $second = $this->clients()->createStatelessAuthorizationCodeGrantClient('Example', [self::REDIRECT]);

        $this->assertNotSame($first, $second);

        $this->authorize($first, UserFactory::new()->create());
        Once::flush();
        $this->authorize($second, UserFactory::new()->create());

        $this->assertSame(2, Passport::client()->newQuery()->count());
    }

    public function testRevokedClientCannotBeUsed()
    {
        $clientId = $this->clients()->createStatelessAuthorizationCodeGrantClient('Example', [self::REDIRECT]);

        [$code, $verifier] = $this->authorize($clientId, UserFactory::new()->create());

        Passport::client()->newQuery()->sole()->forceFill(['revoked' => true])->save();

        Once::flush();
        $this->post('/oauth/token', [
            'grant_type' => 'authorization_code',
            'client_id' => $clientId,
            'redirect_uri' => self::REDIRECT,
            'code' => $code,
            'code_verifier' => $verifier,
        ])->assertStatus(401)->assertJsonPath('error', 'invalid_client');

        Once::flush();
        $this->get('/oauth/authorize?'.$this->authorizeQuery($clientId))
            ->assertStatus(401)
            ->assertJsonPath('error', 'invalid_client');

        $this->assertSame(1, Passport::client()->newQuery()->count());
    }

    public function testDeletedClientCannotBeUsed()
    {
        $clientId = $this->clients()->createStatelessAuthorizationCodeGrantClient('Example', [self::REDIRECT]);
        $user = UserFactory::new()->create();

        $this->authorize($clientId, $user);

        Passport::client()->newQuery()->delete();

        Once::flush();
        $this->get('/oauth/authorize?'.$this->authorizeQuery($clientId))
            ->assertStatus(401)
            ->assertJsonPath('error', 'invalid_client');

        $this->assertSame(0, Passport::client()->newQuery()->count());
    }

    public function testDeletedClientWithActiveTokensIsNotRestored()
    {
        $clientId = $this->clients()->createStatelessAuthorizationCodeGrantClient('Example', [self::REDIRECT]);
        $user = UserFactory::new()->create();

        [$code, $verifier] = $this->authorize($clientId, $user);

        Once::flush();
        $this->post('/oauth/token', [
            'grant_type' => 'authorization_code',
            'client_id' => $clientId,
            'redirect_uri' => self::REDIRECT,
            'code' => $code,
            'code_verifier' => $verifier,
        ])->assertOk();

        Passport::client()->newQuery()->delete();
        Passport::authCode()->newQuery()->delete();

        Once::flush();
        $this->actingAs($user, 'web');
        $this->get('/oauth/authorize?'.$this->authorizeQuery($clientId))
            ->assertStatus(401)
            ->assertJsonPath('error', 'invalid_client');

        $this->assertSame(0, Passport::client()->newQuery()->count());
    }

    public function testRefreshTokensOfADeletedClientAreNotAcceptedWhenTheClientIsRestored()
    {
        $clientId = $this->clients()->createStatelessAuthorizationCodeGrantClient('Example', [self::REDIRECT]);

        [$code, $verifier] = $this->authorize($clientId, UserFactory::new()->create());

        Once::flush();
        $refreshToken = $this->post('/oauth/token', [
            'grant_type' => 'authorization_code',
            'client_id' => $clientId,
            'redirect_uri' => self::REDIRECT,
            'code' => $code,
            'code_verifier' => $verifier,
        ])->assertOk()->json('refresh_token');

        $client = Passport::client()->newQuery()->sole();
        $client->tokens()->delete();
        $client->authCodes()->delete();
        $client->delete();

        Once::flush();
        $this->authorize($clientId, UserFactory::new()->create());

        Once::flush();
        $this->post('/oauth/token', [
            'grant_type' => 'refresh_token',
            'client_id' => $clientId,
            'refresh_token' => $refreshToken,
        ])->assertStatus(400)->assertJsonPath('error', 'invalid_grant');
    }

    public function testInvalidIdentifiersAreRejected()
    {
        $clientId = $this->clients()->createStatelessAuthorizationCodeGrantClient('Example', [self::REDIRECT]);
        $encoded = fn (array $payload) => ClientRepository::STATELESS_PREFIX.rtrim(strtr(Crypt::encryptString(json_encode($payload)), '+/', '-_'), '=');

        $identifiers = [
            ClientRepository::STATELESS_PREFIX,
            ClientRepository::STATELESS_PREFIX.'foo',
            substr($clientId, 0, -4).'AAAA',
            $encoded(['typ' => 'other', 'name' => 'Example', 'redirect_uris' => [self::REDIRECT], 'attributes' => [], 'iat' => time()]),
            $encoded(['typ' => 'passport_client', 'name' => 'Example', 'redirect_uris' => self::REDIRECT, 'attributes' => [], 'iat' => time()]),
            ClientRepository::STATELESS_PREFIX.rtrim(strtr(Crypt::encryptString('not json'), '+/', '-_'), '='),
        ];

        $this->actingAs(UserFactory::new()->create(), 'web');

        foreach ($identifiers as $identifier) {
            $this->assertNull($this->clients()->find($identifier));

            $this->get('/oauth/authorize?'.$this->authorizeQuery($identifier))
                ->assertStatus(401)
                ->assertJsonPath('error', 'invalid_client');
        }

        $this->assertSame(0, Passport::client()->newQuery()->count());
    }

    public function testUnapprovedIdentifiersExpire()
    {
        Passport::statelessClientsExpireIn(new DateInterval('P1D'));

        $unapproved = $this->clients()->createStatelessAuthorizationCodeGrantClient('Example', [self::REDIRECT]);
        $approved = $this->clients()->createStatelessAuthorizationCodeGrantClient('Example', [self::REDIRECT]);

        $this->authorize($approved, UserFactory::new()->create());

        $this->travel(2)->days();
        Once::flush();

        $this->assertNull($this->clients()->find($unapproved));
        $this->assertNotNull($this->clients()->find($approved));

        $this->authorize($approved, UserFactory::new()->create());
        $this->assertSame(1, Passport::client()->newQuery()->count());
    }

    public function testUnsavedClientCannotUseOtherGrants()
    {
        Passport::enableImplicitGrant();

        $clientId = $this->clients()->createStatelessAuthorizationCodeGrantClient('Example', [self::REDIRECT]);

        $this->post('/oauth/device/code', ['client_id' => $clientId])
            ->assertStatus(400)
            ->assertJsonPath('error', 'unauthorized_client');

        $this->actingAs(UserFactory::new()->create(), 'web');

        Once::flush();
        $this->get('/oauth/authorize?'.http_build_query([
            'client_id' => $clientId,
            'redirect_uri' => self::REDIRECT,
            'response_type' => 'token',
            'scope' => 'read',
        ]))->assertStatus(400)->assertJsonPath('error', 'unauthorized_client');

        $this->assertSame(0, Passport::client()->newQuery()->count());
    }

    public function testConcurrentFirstApprovalsUseOneClient()
    {
        $clientId = $this->clients()->createStatelessAuthorizationCodeGrantClient('Example', [self::REDIRECT]);

        $this->actingAs(UserFactory::new()->create(), 'web');

        $authToken = $this->get('/oauth/authorize?'.$this->authorizeQuery($clientId))->assertOk()->json('authToken');

        // Another approval stores the client after this request has resolved it as unsaved...
        $unsaved = $this->clients()->find($clientId);
        $this->assertFalse($unsaved->exists);

        DB::table($unsaved->getTable())->insert([
            'id' => $unsaved->getKey(),
            'name' => 'Example',
            'secret' => null,
            'provider' => null,
            'redirect_uris' => json_encode([self::REDIRECT]),
            'grant_types' => json_encode(['authorization_code', 'refresh_token']),
            'revoked' => false,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->post('/oauth/authorize', ['auth_token' => $authToken])->assertRedirect();

        $this->assertTrue($unsaved->exists);
        $this->assertSame(1, Passport::client()->newQuery()->count());
        $this->assertSame($unsaved->getKey(), Passport::authCode()->newQuery()->sole()->client_id);
    }

    public function testAttributesAreOnlyStoredForExistingColumns()
    {
        Schema::table('oauth_clients', function (Blueprint $table) {
            $table->string('logo_uri')->nullable();
        });

        $clientId = $this->clients()->createStatelessAuthorizationCodeGrantClient('Example', [self::REDIRECT], [
            'id' => 'not-the-key',
            'logo_uri' => 'https://client.example.com/logo.png',
            'unknown' => 'value',
            'secret' => 'secret',
            'revoked' => true,
            'grant_types' => ['client_credentials'],
        ]);

        $this->authorize($clientId, UserFactory::new()->create());

        $client = Passport::client()->newQuery()->sole();
        $this->assertTrue(Str::isUuid($client->getKey()));
        $this->assertSame('https://client.example.com/logo.png', $client->logo_uri);
        $this->assertNull($client->secret);
        $this->assertFalse($client->revoked);
        $this->assertSame(['authorization_code', 'refresh_token'], $client->grant_types);
    }

    public function testStatelessClientsRequireUuids()
    {
        Passport::$clientUuids = false;

        $this->assertFalse($this->clients()->isStatelessIdentifier(ClientRepository::STATELESS_PREFIX.'foo'));

        $this->expectException(LogicException::class);

        $this->clients()->createStatelessAuthorizationCodeGrantClient('Example', [self::REDIRECT]);
    }

    public function testStatelessClientsRequireTheGrantTypesColumn()
    {
        Schema::table('oauth_clients', function (Blueprint $table) {
            $table->dropColumn('grant_types');
        });

        $this->expectException(LogicException::class);

        $this->clients()->createStatelessAuthorizationCodeGrantClient('Example', [self::REDIRECT]);
    }

    public function testStatelessClientsAreNeverFirstParty()
    {
        $clientId = $this->clients()->createStatelessAuthorizationCodeGrantClient('Example', [self::REDIRECT]);

        $unsaved = $this->clients()->find($clientId);
        $this->assertTrue($unsaved->stateless());
        $this->assertFalse($unsaved->firstParty());

        $this->authorize($clientId, UserFactory::new()->create());
        Once::flush();

        $stored = Passport::client()->newQuery()->sole();
        $this->assertTrue($stored->stateless());
        $this->assertFalse($stored->firstParty());

        $regular = $this->clients()->createAuthorizationCodeGrantClient('Regular', [self::REDIRECT]);
        $this->assertFalse($regular->stateless());
        $this->assertTrue($regular->firstParty());
    }

    public function testFirstPartySkipsAuthorizationStillPromptsStatelessClients()
    {
        Passport::useClientModel(StatelessClientTestFirstPartyClient::class);
        $this->beforeApplicationDestroyed(fn () => Passport::useClientModel(Client::class));

        $clientId = $this->clients()->createStatelessAuthorizationCodeGrantClient('Example', [self::REDIRECT]);

        $this->actingAs(UserFactory::new()->create(), 'web');

        $this->get('/oauth/authorize?'.$this->authorizeQuery($clientId))
            ->assertOk()
            ->assertJsonPath('client.name', 'Example');

        $this->assertSame(0, Passport::authCode()->newQuery()->count());
    }

    protected function clients(): ClientRepository
    {
        return $this->app->make(ClientRepository::class);
    }

    protected function authorizeQuery(string $clientId, string $challenge = ''): string
    {
        return http_build_query([
            'client_id' => $clientId,
            'redirect_uri' => self::REDIRECT,
            'response_type' => 'code',
            'scope' => 'read',
            'state' => Str::random(40),
            'code_challenge' => $challenge ?: Str::random(43),
            'code_challenge_method' => 'S256',
        ]);
    }

    /**
     * Authorize the given client identifier and return the code and code verifier.
     *
     * @return array{string, string}
     */
    protected function authorize(string $clientId, $user): array
    {
        $verifier = Str::random(128);
        $challenge = strtr(rtrim(base64_encode(hash('sha256', $verifier, true)), '='), '+/', '-_');

        $this->actingAs($user, 'web');

        $authToken = $this->get('/oauth/authorize?'.$this->authorizeQuery($clientId, $challenge))->assertOk()->json('authToken');

        $location = $this->post('/oauth/authorize', ['auth_token' => $authToken])
            ->assertRedirect()
            ->headers->get('Location');

        parse_str(parse_url($location, PHP_URL_QUERY), $params);

        return [$params['code'], $verifier];
    }
}

class StatelessClientTestFirstPartyClient extends Client
{
    protected $table = 'oauth_clients';

    public function skipsAuthorization(Authenticatable $user, array $scopes): bool
    {
        return $this->firstParty();
    }
}
