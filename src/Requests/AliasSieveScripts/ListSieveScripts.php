<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Requests\AliasSieveScripts;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Liste des scripts Sieve (authentification par alias) — `GET /v1/sieve-scripts`.
 *
 * Fichier généré par `composer generate` : toute modification manuelle sera écrasée.
 *
 * @internal
 */
final class ListSieveScripts extends Request
{
    /**
     * Authentifications acceptées, d'après la spec : `AliasAuth`.
     * Une liste vide : aucune n'est exigée.
     *
     * @var list<string>
     */
    public const array SECURITY = ['AliasAuth'];

    protected Method $method = Method::GET;

    public function resolveEndpoint(): string
    {
        return '/v1/sieve-scripts';
    }
}
