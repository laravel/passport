<?php

namespace Laravel\Passport\Bridge;

use Illuminate\Contracts\Hashing\Hasher;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Str;
use Laravel\Passport\Client as ClientModel;
use Laravel\Passport\ClientRepository as ClientModelRepository;
use Laravel\Passport\Passport;
use League\OAuth2\Server\Entities\ClientEntityInterface;
use League\OAuth2\Server\Exception\OAuthServerException;
use League\OAuth2\Server\Repositories\ClientRepositoryInterface;

class ClientRepository implements ClientRepositoryInterface
{
    /**
     * Create a new repository instance.
     */
    public function __construct(
        protected ClientModelRepository $clients,
        protected Hasher $hasher,
    ) {
    }

    /**
     * {@inheritdoc}
     */
    public function getClientEntity(string $clientIdentifier): ?ClientEntityInterface
    {
        if (Passport::$clientResolver && Str::isUuid($clientIdentifier, 5)) {
            return null;
        }

        $record = $this->clients->findActive($clientIdentifier);

        return match (true) {
            is_null($record) => null,
            $record->exists => $this->fromClientModel($record),
            default => new Client(
                $clientIdentifier,
                $record->name,
                $record->redirect_uris,
                false,
                $record->provider,
                array_values(array_intersect($record->grant_types, ['authorization_code']))
            ),
        };
    }

    /**
     * Store the given client if it has not been stored yet.
     *
     * @throws \League\OAuth2\Server\Exception\OAuthServerException
     */
    public function persistClientEntity(ClientEntityInterface $client): ClientEntityInterface
    {
        if (! $this->clients->isStatelessIdentifier($client->getIdentifier()) &&
            ! $this->clients->isResolvableIdentifier($client->getIdentifier())) {
            return $client;
        }

        $record = $this->clients->findActive($client->getIdentifier())
            ?? throw OAuthServerException::accessDenied('The client could not be resolved.');

        if (! $record->exists) {
            try {
                $record->newQuery()->withSavepointIfNeeded(fn () => $record->save());
            } catch (UniqueConstraintViolationException) {
                $stored = Passport::client()->newQuery()->useWritePdo()->where('revoked', false)->find($record->getKey())
                    ?? throw OAuthServerException::accessDenied('The client could not be resolved.');

                $record->setRawAttributes($stored->getAttributes(), true);
                $record->exists = true;
            }
        }

        return $this->fromClientModel($record);
    }

    /**
     * {@inheritdoc}
     */
    public function validateClient(string $clientIdentifier, ?string $clientSecret, ?string $grantType): bool
    {
        $record = $this->clients->findActive($clientIdentifier);

        return $record && ! empty($clientSecret) && $this->hasher->check($clientSecret, $record->secret);
    }

    /**
     * Get the personal access client for the given provider.
     */
    public function getPersonalAccessClientEntity(string $provider): ?ClientEntityInterface
    {
        return $this->fromClientModel(
            $this->clients->personalAccessClient($provider)
        );
    }

    /**
     * Create a new client entity from the given client model instance.
     */
    protected function fromClientModel(ClientModel $model): ClientEntityInterface
    {
        return new Client(
            $model->getKey(),
            $model->name,
            $model->redirect_uris,
            $model->confidential(),
            $model->provider,
            $model->grant_types
        );
    }
}
