<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Requests\SieveScripts;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Liste des scripts de tamisage — `GET /v1/domains/{domain_id}/aliases/{alias_id}/sieve`.
 *
 * Fichier généré par `composer generate` : toute modification manuelle sera écrasée.
 *
 * @internal
 */
final class ListSieveScripts extends Request
{
    /**
     * Authentifications acceptées, d'après la spec : `ApiKeyAuth`.
     * Une liste vide : aucune n'est exigée.
     *
     * @var list<string>
     */
    public const array SECURITY = ['ApiKeyAuth'];

    protected Method $method = Method::GET;

    public function __construct(
        private readonly string $domainId,
        private readonly string $aliasId,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/v1/domains/'.rawurlencode($this->domainId).'/aliases/'.rawurlencode($this->aliasId).'/sieve';
    }
}
