<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Requests\Accounts;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Récupérer le compte — `GET /v1/account`.
 *
 * Fichier généré par `composer generate` : toute modification manuelle sera écrasée.
 *
 * @internal
 */
final class GetAccount extends Request
{
    /**
     * Authentifications acceptées, d'après la spec : `ApiKeyAuth` ou `AliasAuth`.
     * Une liste vide : aucune n'est exigée.
     *
     * @var list<string>
     */
    public const array SECURITY = ['ApiKeyAuth', 'AliasAuth'];

    protected Method $method = Method::GET;

    public function resolveEndpoint(): string
    {
        return '/v1/account';
    }
}
