<?php

namespace Laravel\Passport;

use Illuminate\Container\Container;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Contracts\Encryption\StringEncrypter;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Str;
use LogicException;
use Ramsey\Uuid\Uuid;
use RuntimeException;

class ClientRepository
{
    /**
     * The prefix of stateless client identifiers.
     */
    public const STATELESS_PREFIX = 'passport_sc_';

    /**
     * The UUID namespace used to derive the keys of stateless clients.
     */
    protected const STATELESS_NAMESPACE = 'e62ba4a3-dafc-4450-8638-0e73b8a9aed1';

    /**
     * The UUID namespace used to derive the keys of unsaved resolved clients.
     */
    protected const RESOLVED_NAMESPACE = '7f3c1b0e-5a2d-4c8e-9b61-2d4f8a6e0c13';

    /**
     * Get a client by the given ID.
     */
    public function find(string|int $id): ?Client
    {
        if ($this->isStatelessIdentifier($id)) {
            return once(fn () => $this->findStateless($id));
        }

        if ($this->isResolvableIdentifier($id)) {
            return $this->findResolved((string) $id);
        }

        $client = Passport::client();

        if (in_array($client->getKeyName(), $client->uniqueIds()) &&
            ! (fn () => $this->isValidUniqueId($id))->call($client)) {
            return null;
        }

        return once(fn () => Passport::client()->newQuery()->find($id));
    }

    /**
     * Determine if the given identifier should be passed to the client resolver.
     */
    public function isResolvableIdentifier(string|int $id): bool
    {
        if (! Passport::$clientResolver || ! Passport::$clientUuids || $this->isStatelessIdentifier($id)) {
            return false;
        }

        return ! (fn () => $this->isValidUniqueId($id))->call(Passport::client());
    }

    /**
     * Get the client for the given identifier using the client resolver.
     */
    protected function findResolved(string $id): ?Client
    {
        $key = Uuid::uuid5(static::RESOLVED_NAMESPACE, $id)->toString();
        $resolver = Passport::$clientResolver;

        $stored = once(fn () => Passport::client()->newQuery()->find($key));
        $client = once(fn () => $resolver($id, $stored));

        if ($client?->exists) {
            return $client;
        }

        if ($stored || is_null($client)) {
            return $stored;
        }

        return once(fn () => $this->prepareResolved($client, $id, $key));
    }

    /**
     * Restrict the given unsaved resolved client to the authorization code grant.
     *
     * @throws \LogicException
     */
    protected function prepareResolved(Client $client, string $id, string $key): ?Client
    {
        $columns = $client->getConnection()->getSchemaBuilder()->getColumnListing($client->getTable());

        if (! in_array('grant_types', $columns)) {
            throw new LogicException('Unsaved resolved clients require the "grant_types" column.');
        }

        if (Passport::authCode()->newQuery()->where('client_id', $key)->exists() ||
            Passport::token()->newQuery()->where('client_id', $key)->exists()) {
            return null;
        }

        $attributes = [
            'name' => $client->name ?? $id,
            'secret' => null,
            'provider' => null,
            'revoked' => (bool) $client->revoked,
            ...$this->redirectAndGrantAttributes($columns, ['authorization_code', 'refresh_token'], $client->redirect_uris),
            $client->getKeyName() => $key,
        ];

        return $client->setRawAttributes(Arr::only($client->getAttributes(), $columns))->forceFill($attributes);
    }

    /**
     * Get an active client by the given ID.
     */
    public function findActive(string|int $id): ?Client
    {
        $client = $this->find($id);

        return $client && ! $client->revoked ? $client : null;
    }

    /**
     * Get a client instance for the given ID and user ID.
     *
     * @deprecated Use $user->oauthApps()->find()
     *
     * @param  \Laravel\Passport\Contracts\OAuthenticatable  $user
     */
    public function findForUser(string|int $clientId, Authenticatable $user): ?Client
    {
        return $this->clientsFor($user)->where('revoked', false)->find($clientId);
    }

    /**
     * Get the client instances for the given user ID.
     *
     * @deprecated Use $user->oauthApps()
     *
     * @param  \Laravel\Passport\Contracts\OAuthenticatable  $user
     * @return \Illuminate\Database\Eloquent\Collection<int, \Laravel\Passport\Client>
     */
    public function forUser(Authenticatable $user): Collection
    {
        return $this->clientsFor($user)->where('revoked', false)->orderBy('name')->get();
    }

    /**
     * Get the client relationship for the given user, supporting the legacy "user_id" column.
     *
     * @param  \Laravel\Passport\Contracts\OAuthenticatable  $user
     */
    protected function clientsFor(Authenticatable $user): HasMany|MorphMany
    {
        $client = Passport::client();
        $columns = $client->getConnection()->getSchemaBuilder()->getColumnListing($client->getTable());

        return in_array('user_id', $columns) ? $user->clients() : $user->oauthApps();
    }

    /*
     * Get the latest active personal access client for the given user provider.
     *
     * @throws \RuntimeException
     */
    public function personalAccessClient(string $provider): Client
    {
        return Passport::client()
            ->newQuery()
            ->where('revoked', false)
            ->where(function (Builder $query) use ($provider): void {
                $query->when($provider === config('auth.guards.api.provider'), function (Builder $query): void {
                    $query->orWhereNull('provider');
                })->orWhere('provider', $provider);
            })
            ->latest()
            ->get()
            ->first(fn (Client $client): bool => $client->hasGrantType('personal_access'))
            ?? throw new RuntimeException(
                "Personal access client not found for '$provider' user provider. Please create one."
            );
    }

    /**
     * Store a new client.
     *
     * @param  string[]  $grantTypes
     * @param  string[]  $redirectUris
     * @param  \Laravel\Passport\Contracts\OAuthenticatable|null  $user
     */
    protected function create(
        string $name,
        array $grantTypes,
        array $redirectUris = [],
        ?string $provider = null,
        bool $confidential = true,
        ?Authenticatable $user = null
    ): Client {
        $client = Passport::client();
        $columns = $client->getConnection()->getSchemaBuilder()->getColumnListing($client->getTable());

        $attributes = [
            'name' => $name,
            'secret' => $confidential ? Str::random(40) : null,
            'provider' => $provider,
            'revoked' => false,
            ...$this->redirectAndGrantAttributes($columns, $grantTypes, $redirectUris),
        ];

        return match (true) {
            ! is_null($user) && in_array('user_id', $columns) => $user->clients()->forceCreate($attributes),
            ! is_null($user) => $user->oauthApps()->forceCreate($attributes),
            default => $client->newQuery()->forceCreate($attributes),
        };
    }

    /**
     * Get the redirect URI and grant type attributes for the given columns.
     *
     * @param  string[]  $columns
     * @param  string[]  $grantTypes
     * @param  string[]  $redirectUris
     * @return array<string, mixed>
     */
    protected function redirectAndGrantAttributes(array $columns, array $grantTypes, array $redirectUris): array
    {
        return [
            ...(in_array('redirect_uris', $columns) ? [
                'redirect_uris' => $redirectUris,
            ] : [
                'redirect' => implode(',', $redirectUris),
            ]),
            ...(in_array('grant_types', $columns) ? [
                'grant_types' => $grantTypes,
            ] : [
                'personal_access_client' => in_array('personal_access', $grantTypes),
                'password_client' => in_array('password', $grantTypes),
            ]),
        ];
    }

    /**
     * Store a new personal access token client.
     */
    public function createPersonalAccessGrantClient(string $name, ?string $provider = null): Client
    {
        return $this->create($name, ['personal_access'], [], $provider);
    }

    /**
     * Store a new password grant client.
     */
    public function createPasswordGrantClient(string $name, ?string $provider = null, bool $confidential = false): Client
    {
        return $this->create($name, ['password', 'refresh_token'], [], $provider, $confidential);
    }

    /**
     * Store a new client credentials grant client.
     */
    public function createClientCredentialsGrantClient(string $name): Client
    {
        return $this->create($name, ['client_credentials']);
    }

    /**
     * Store a new implicit grant client.
     *
     * @param  string[]  $redirectUris
     */
    public function createImplicitGrantClient(string $name, array $redirectUris): Client
    {
        return $this->create($name, ['implicit'], $redirectUris, null, false);
    }

    /**
     * Store a new device authorization grant client.
     *
     * @param  \Laravel\Passport\Contracts\OAuthenticatable|null  $user
     */
    public function createDeviceAuthorizationGrantClient(
        string $name,
        bool $confidential = true,
        ?Authenticatable $user = null
    ): Client {
        return $this->create(
            $name, ['urn:ietf:params:oauth:grant-type:device_code', 'refresh_token'], [], null, $confidential, $user
        );
    }

    /**
     * Store a new authorization code grant client.
     *
     * @param  string[]  $redirectUris
     * @param  \Laravel\Passport\Contracts\OAuthenticatable|null  $user
     */
    public function createAuthorizationCodeGrantClient(
        string $name,
        array $redirectUris,
        bool $confidential = true,
        ?Authenticatable $user = null,
        bool $enableDeviceFlow = false
    ): Client {
        $grantTypes = ['authorization_code', 'refresh_token'];

        if ($enableDeviceFlow) {
            $grantTypes[] = 'urn:ietf:params:oauth:grant-type:device_code';
        }

        return $this->create($name, $grantTypes, $redirectUris, null, $confidential, $user);
    }

    /**
     * Create a stateless authorization code grant client and get its identifier.
     *
     * @param  string[]  $redirectUris
     * @param  array<string, mixed>  $attributes
     *
     * @throws \LogicException
     */
    public function createStatelessAuthorizationCodeGrantClient(
        string $name,
        array $redirectUris,
        array $attributes = []
    ): string {
        if (! Passport::$clientUuids) {
            throw new LogicException('Stateless clients require client UUIDs.');
        }

        $client = Passport::client();

        if (! in_array('grant_types', $client->getConnection()->getSchemaBuilder()->getColumnListing($client->getTable()))) {
            throw new LogicException('Stateless clients require the "grant_types" column.');
        }

        $payload = $this->encrypter()->encryptString(json_encode([
            'typ' => 'passport_client',
            'jti' => Str::random(40),
            'name' => $name,
            'redirect_uris' => array_values($redirectUris),
            'attributes' => $attributes,
            'iat' => Date::now()->getTimestamp(),
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR));

        return static::STATELESS_PREFIX.rtrim(strtr($payload, '+/', '-_'), '=');
    }

    /**
     * Determine if the given identifier belongs to a stateless client.
     */
    public function isStatelessIdentifier(string|int $id): bool
    {
        return Passport::$clientUuids && is_string($id) && str_starts_with($id, static::STATELESS_PREFIX);
    }

    /**
     * Get the stored or unsaved client for the given stateless identifier.
     */
    protected function findStateless(string $id): ?Client
    {
        $payload = $this->decodeStatelessIdentifier($id);

        if (is_null($payload)) {
            return null;
        }

        $client = Passport::client();
        $key = Uuid::uuid5(static::STATELESS_NAMESPACE, $payload['jti'])->toString();

        if ($stored = $client->newQuery()->find($key)) {
            return $stored;
        }

        if (Date::createFromTimestamp($payload['iat'])->add(Passport::statelessClientsExpireIn())->isPast()) {
            return null;
        }

        if (Passport::authCode()->newQuery()->where('client_id', $key)->exists() ||
            Passport::token()->newQuery()->where('client_id', $key)->exists()) {
            return null;
        }

        $columns = $client->getConnection()->getSchemaBuilder()->getColumnListing($client->getTable());

        return $client->forceFill([
            ...Arr::only($payload['attributes'], array_diff($columns, [$client->getKeyName()])),
            'name' => $payload['name'],
            'secret' => null,
            'provider' => null,
            'revoked' => false,
            ...$this->redirectAndGrantAttributes($columns, ['authorization_code', 'refresh_token'], $payload['redirect_uris']),
            $client->getKeyName() => $key,
        ]);
    }

    /**
     * Decode the payload of the given stateless identifier.
     *
     * @return array{jti: string, name: string, redirect_uris: string[], attributes: array<string, mixed>, iat: int}|null
     */
    protected function decodeStatelessIdentifier(string $id): ?array
    {
        try {
            $payload = json_decode($this->encrypter()->decryptString(
                strtr(substr($id, strlen(static::STATELESS_PREFIX)), '-_', '+/')
            ), true);
        } catch (DecryptException) {
            return null;
        }

        if (! is_array($payload) ||
            ($payload['typ'] ?? null) !== 'passport_client' ||
            ! is_string($payload['jti'] ?? null) ||
            $payload['jti'] === '' ||
            ! is_string($payload['name'] ?? null) ||
            ! is_array($payload['redirect_uris'] ?? null) ||
            ! is_array($payload['attributes'] ?? null) ||
            ! is_int($payload['iat'] ?? null)) {
            return null;
        }

        return $payload;
    }

    /**
     * Get the encrypter used for stateless client identifiers.
     */
    protected function encrypter(): StringEncrypter
    {
        return Container::getInstance()->make('encrypter');
    }

    /**
     * Update the given client.
     *
     * @deprecated Will be removed in a future Laravel version.
     *
     * @param  string[]  $redirectUris
     */
    public function update(Client $client, string $name, array $redirectUris): bool
    {
        $columns = $client->getConnection()->getSchemaBuilder()->getColumnListing($client->getTable());

        return $client->forceFill([
            'name' => $name,
            ...(in_array('redirect_uris', $columns) ? [
                'redirect_uris' => $redirectUris,
            ] : [
                'redirect' => implode(',', $redirectUris),
            ]),
        ])->save();
    }

    /**
     * Regenerate the client secret.
     */
    public function regenerateSecret(Client $client): bool
    {
        return $client->forceFill([
            'secret' => Str::random(40),
        ])->save();
    }

    /**
     * Revoke the given client and its tokens.
     *
     * @deprecated Will be removed in a future Laravel version.
     */
    public function delete(Client $client): void
    {
        $client->tokens()->with('refreshToken')->each(function (Token $token): void {
            $token->refreshToken?->revoke();
            $token->revoke();
        });

        $client->forceFill(['revoked' => true])->save();
    }
}
