<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Resource;

use Noneo\Sdk\ForwardEmail\Dto\PushTokenDeletionDto;
use Noneo\Sdk\ForwardEmail\Dto\PushTokenDto;
use Noneo\Sdk\ForwardEmail\Http\Connector\ForwardEmailConnector;
use Noneo\Sdk\ForwardEmail\Http\Connector\ResponseDecoder;
use Noneo\Sdk\ForwardEmail\Requests\PushTokens\CreatePushToken;
use Noneo\Sdk\ForwardEmail\Requests\PushTokens\DeleteAllPushTokens;
use Noneo\Sdk\ForwardEmail\Requests\PushTokens\DeletePushToken;
use Noneo\Sdk\ForwardEmail\Requests\PushTokens\ListPushTokens;

/**
 * Section « PushTokens » de l'API Forward Email.
 *
 * Fichier généré par `composer generate` : toute modification manuelle sera écrasée.
 */
final class PushTokens
{
    /**
     * @internal
     */
    public function __construct(private readonly ForwardEmailConnector $connector)
    {
    }

    /**
     * Lister les tokens push.
     *
     * `GET /v1/push-tokens`
     *
     * Authentification : identifiants d'alias ou clé d'API.
     *
     * @param string|null $platform Filtrer les tokens par platform (valeurs : apns, fcm, unified-push, web-push)
     * @param string|null $aliasId  Requis lors de l'utilisation de l'authentification par API token
     *
     * @return list<PushTokenDto>
     */
    public function listPushTokens(?string $platform = null, ?string $aliasId = null): array
    {
        $response = $this->connector->send(new ListPushTokens(platform: $platform, aliasId: $aliasId));

        return array_map(PushTokenDto::fromArray(...), ResponseDecoder::items($response));
    }

    /**
     * Enregistrer un token push.
     *
     * `POST /v1/push-tokens`
     *
     * Authentification : identifiants d'alias ou clé d'API.
     *
     * @param string      $platform   Plateforme de notification push (valeurs : apns, fcm, unified-push, web-push)
     * @param string      $token      Jeton d’appareil (APNs en hexadécimal), jeton d’enregistrement (FCM) ou abonnement push JSON avec `endpoint` et `keys` (UnifiedPush et Web Push)
     * @param string|null $deviceName Nom de l'appareil lisible par l'humain pour la gestion (optionnel)
     * @param string|null $aliasId    Requis lors de l'utilisation de l'authentification par API token
     */
    public function createPushToken(
        string $platform,
        #[\SensitiveParameter] string $token,
        ?string $deviceName = null,
        ?string $aliasId = null,
    ): PushTokenDto {
        $response = $this->connector->send(new CreatePushToken(
            platform: $platform,
            token: $token,
            deviceName: $deviceName,
            aliasId: $aliasId,
        ));

        return PushTokenDto::fromArray(ResponseDecoder::object($response));
    }

    /**
     * Supprimer tous les tokens push.
     *
     * `DELETE /v1/push-tokens`
     *
     * Authentification : identifiants d'alias ou clé d'API.
     *
     * @param string|null $aliasId Requis lors de l'utilisation de l'authentification par API token
     */
    public function deleteAllPushTokens(?string $aliasId = null): PushTokenDeletionDto
    {
        $response = $this->connector->send(new DeleteAllPushTokens(aliasId: $aliasId));

        return PushTokenDeletionDto::fromArray(ResponseDecoder::object($response));
    }

    /**
     * Supprimer un token push.
     *
     * `DELETE /v1/push-tokens/{id}`
     *
     * Authentification : identifiants d'alias ou clé d'API.
     *
     * @param string $id ID du document du token push
     */
    public function deletePushToken(string $id): void
    {
        $this->connector->send(new DeletePushToken(id: $id));
    }
}
