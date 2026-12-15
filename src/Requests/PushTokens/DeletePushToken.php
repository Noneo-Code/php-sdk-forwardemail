<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Requests\PushTokens;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Supprimer un token push — `DELETE /v1/push-tokens/{id}`.
 *
 * Fichier généré par `composer generate` : toute modification manuelle sera écrasée.
 *
 * @internal
 */
final class DeletePushToken extends Request
{
    /**
     * Authentifications acceptées, d'après la spec : `AliasAuth` ou `ApiKeyAuth`.
     * Une liste vide : aucune n'est exigée.
     *
     * @var list<string>
     */
    public const array SECURITY = ['AliasAuth', 'ApiKeyAuth'];

    protected Method $method = Method::DELETE;

    public function __construct(private readonly string $id)
    {
    }

    public function resolveEndpoint(): string
    {
        return '/v1/push-tokens/'.rawurlencode($this->id);
    }
}
