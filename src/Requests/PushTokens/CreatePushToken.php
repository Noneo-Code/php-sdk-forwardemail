<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Requests\PushTokens;

use Noneo\Sdk\ForwardEmail\Support\Payload;
use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

/**
 * Enregistrer un token push — `POST /v1/push-tokens`.
 *
 * Fichier généré par `composer generate` : toute modification manuelle sera écrasée.
 *
 * @internal
 */
final class CreatePushToken extends Request implements HasBody
{
    use HasJsonBody;

    /**
     * Authentifications acceptées, d'après la spec : `AliasAuth` ou `ApiKeyAuth`.
     * Une liste vide : aucune n'est exigée.
     *
     * @var list<string>
     */
    public const array SECURITY = ['AliasAuth', 'ApiKeyAuth'];

    protected Method $method = Method::POST;

    public function __construct(
        private readonly string $platform,
        #[\SensitiveParameter] private readonly string $token,
        private readonly ?string $deviceName = null,
        private readonly ?string $aliasId = null,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/v1/push-tokens';
    }

    /**
     * @return array<string, mixed>
     */
    protected function defaultBody(): array
    {
        return Payload::body([
            'platform' => $this->platform,
            'token' => $this->token,
            'device_name' => $this->deviceName,
            'alias_id' => $this->aliasId,
        ]);
    }
}
