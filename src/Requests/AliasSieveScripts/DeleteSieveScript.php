<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Requests\AliasSieveScripts;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Supprimer le script Sieve (authentification par alias) — `DELETE /v1/sieve-scripts/{script_id}`.
 *
 * Fichier généré par `composer generate` : toute modification manuelle sera écrasée.
 *
 * @internal
 */
final class DeleteSieveScript extends Request
{
    /**
     * Authentifications acceptées, d'après la spec : `AliasAuth`.
     * Une liste vide : aucune n'est exigée.
     *
     * @var list<string>
     */
    public const array SECURITY = ['AliasAuth'];

    protected Method $method = Method::DELETE;

    public function __construct(private readonly string $scriptId)
    {
    }

    public function resolveEndpoint(): string
    {
        return '/v1/sieve-scripts/'.rawurlencode($this->scriptId);
    }
}
