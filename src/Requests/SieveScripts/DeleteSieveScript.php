<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Requests\SieveScripts;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Supprimer le script de tamisage — `DELETE /v1/domains/{domain_id}/aliases/{alias_id}/sieve/{script_id}`.
 *
 * Fichier généré par `composer generate` : toute modification manuelle sera écrasée.
 *
 * @internal
 */
final class DeleteSieveScript extends Request
{
    /**
     * Authentifications acceptées, d'après la spec : `ApiKeyAuth`.
     * Une liste vide : aucune n'est exigée.
     *
     * @var list<string>
     */
    public const array SECURITY = ['ApiKeyAuth'];

    protected Method $method = Method::DELETE;

    public function __construct(
        private readonly string $domainId,
        private readonly string $aliasId,
        private readonly string $scriptId,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/v1/domains/'.rawurlencode($this->domainId).'/aliases/'.rawurlencode($this->aliasId).'/sieve/'.rawurlencode($this->scriptId);
    }
}
