<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Requests\PushTokens;

use Noneo\Sdk\ForwardEmail\Support\Payload;
use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Lister les tokens push — `GET /v1/push-tokens`.
 *
 * Fichier généré par `composer generate` : toute modification manuelle sera écrasée.
 *
 * @internal
 */
final class ListPushTokens extends Request
{
    /**
     * Authentifications acceptées, d'après la spec : `AliasAuth` ou `ApiKeyAuth`.
     * Une liste vide : aucune n'est exigée.
     *
     * @var list<string>
     */
    public const array SECURITY = ['AliasAuth', 'ApiKeyAuth'];

    protected Method $method = Method::GET;

    public function __construct(
        private readonly ?string $platform = null,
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
    protected function defaultQuery(): array
    {
        return Payload::query([
            'platform' => $this->platform,
            'alias_id' => $this->aliasId,
        ]);
    }
}
