<?php

namespace Laravel\Passport\Bridge;

use Illuminate\Container\Container;
use Illuminate\Support\Arr;
use Laravel\Passport\ClientRepository as ClientModelRepository;
use Laravel\Passport\Passport;
use League\OAuth2\Server\Entities\AuthCodeEntityInterface;
use League\OAuth2\Server\Exception\OAuthServerException;
use League\OAuth2\Server\RedirectUriValidators\RedirectUriValidator;
use League\OAuth2\Server\Repositories\AuthCodeRepositoryInterface;

class AuthCodeRepository implements AuthCodeRepositoryInterface
{
    /**
     * {@inheritdoc}
     */
    public function getNewAuthCode(): AuthCodeEntityInterface
    {
        return new AuthCode;
    }

    /**
     * {@inheritdoc}
     *
     * @throws \League\OAuth2\Server\Exception\OAuthServerException
     */
    public function persistNewAuthCode(AuthCodeEntityInterface $authCodeEntity): void
    {
        $clients = Container::getInstance()->make(ClientModelRepository::class);
        $identifier = $authCodeEntity->getClient()->getIdentifier();

        if ($clients->isStatelessIdentifier($identifier) || $clients->isResolvableIdentifier($identifier)) {
            $redirectUri = $authCodeEntity->getRedirectUri()
                ?? Arr::first(Arr::wrap($authCodeEntity->getClient()->getRedirectUri()));

            $record = $clients->findActive($identifier)
                ?? throw OAuthServerException::accessDenied('The client could not be resolved.');

            $this->ensureRedirectUriIsRegistered($record->redirect_uris, $redirectUri);

            $client = Container::getInstance()->make(ClientRepository::class)->persistClientEntity($authCodeEntity->getClient());

            $this->ensureRedirectUriIsRegistered($client->getRedirectUri(), $redirectUri);

            $authCodeEntity->setClient($client);
        }

        Passport::authCode()->forceFill([
            'id' => $authCodeEntity->getIdentifier(),
            'user_id' => $authCodeEntity->getUserIdentifier(),
            'client_id' => $authCodeEntity->getClient()->getIdentifier(),
            'scopes' => json_encode($authCodeEntity->getScopes()),
            'revoked' => false,
            'expires_at' => $authCodeEntity->getExpiryDateTime(),
        ])->save();
    }

    /**
     * Ensure the given redirect URI is registered for the client.
     *
     * @param  string[]|string  $redirectUris
     *
     * @throws \League\OAuth2\Server\Exception\OAuthServerException
     */
    protected function ensureRedirectUriIsRegistered(array|string $redirectUris, ?string $redirectUri): void
    {
        if (is_null($redirectUri) || ! (new RedirectUriValidator($redirectUris))->validateRedirectUri($redirectUri)) {
            throw OAuthServerException::accessDenied('The redirect URI is no longer registered for the client.');
        }
    }

    /**
     * {@inheritdoc}
     */
    public function revokeAuthCode(string $codeId): void
    {
        Passport::authCode()->newQuery()->whereKey($codeId)->update(['revoked' => true]);
    }

    /**
     * {@inheritdoc}
     */
    public function isAuthCodeRevoked(string $codeId): bool
    {
        return Passport::authCode()->newQuery()->whereKey($codeId)->where('revoked', false)->doesntExist();
    }
}
