<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Resource;

use Noneo\Sdk\ForwardEmail\Http\Connector\ForwardEmailConnector;
use Noneo\Sdk\ForwardEmail\Http\Connector\ResponseDecoder;
use Noneo\Sdk\ForwardEmail\Requests\Accounts\DisableApiToken;
use Noneo\Sdk\ForwardEmail\Requests\Accounts\GetAccount;
use Noneo\Sdk\ForwardEmail\Requests\Accounts\UpdateAccount;

/**
 * Section « Accounts » de l'API Forward Email.
 *
 * Fichier généré par `composer generate` : toute modification manuelle sera écrasée.
 */
final class Accounts
{
    /**
     * @internal
     */
    public function __construct(private readonly ForwardEmailConnector $connector)
    {
    }

    /**
     * Récupérer le compte.
     *
     * `GET /v1/account`
     *
     * Authentification : clé d'API ou identifiants d'alias.
     *
     * @return array<array-key, mixed>
     */
    public function getAccount(): array
    {
        $response = $this->connector->send(new GetAccount());

        return ResponseDecoder::object($response);
    }

    /**
     * Mettre à jour le compte.
     *
     * `PUT /v1/account`
     *
     * Authentification : clé d'API ou identifiants d'alias.
     *
     * @param array<string, mixed>|null $settings    Paramètres d'alias (authentification par alias uniquement)
     * @param string|null               $displayName Nom d'affichage
     * @param string|null               $locale      Préférence locale
     * @param string|null               $email       Adresse e-mail actuelle (authentification utilisateur uniquement)
     * @param string|null               $avatarUrl   URL de l'avatar (authentification utilisateur uniquement)
     *
     * @return array<array-key, mixed>
     */
    public function updateAccount(
        ?array $settings = null,
        ?string $displayName = null,
        ?string $locale = null,
        ?string $email = null,
        ?string $avatarUrl = null,
    ): array {
        $response = $this->connector->send(new UpdateAccount(
            settings: $settings,
            displayName: $displayName,
            locale: $locale,
            email: $email,
            avatarUrl: $avatarUrl,
        ));

        return ResponseDecoder::object($response);
    }

    /**
     * Désactiver le jeton API.
     *
     * `DELETE /v1/account/api-token`
     *
     * Authentification : clé d'API.
     *
     * @return array<array-key, mixed>
     */
    public function disableApiToken(): array
    {
        $response = $this->connector->send(new DisableApiToken());

        return ResponseDecoder::object($response);
    }
}
