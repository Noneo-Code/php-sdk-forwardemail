<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Requests\Accounts;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Désactiver le jeton API — `DELETE /v1/account/api-token`.
 *
 * Fichier généré par `composer generate` : toute modification manuelle sera écrasée.
 *
 * @internal
 */
final class DisableApiToken extends Request
{
    /**
     * Authentifications acceptées, d'après la spec : `ApiKeyAuth`.
     * Une liste vide : aucune n'est exigée.
     *
     * @var list<string>
     */
    public const array SECURITY = ['ApiKeyAuth'];

    protected Method $method = Method::DELETE;

    public function resolveEndpoint(): string
    {
        return '/v1/account/api-token';
    }
}
