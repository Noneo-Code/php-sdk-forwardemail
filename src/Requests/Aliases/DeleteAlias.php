<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Requests\Aliases;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Supprimer l'alias de domaine — `DELETE /v1/domains/{domain_id}/aliases/{alias_id}`.
 *
 * Fichier généré par `composer generate` : toute modification manuelle sera écrasée.
 *
 * @internal
 */
final class DeleteAlias extends Request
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
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/v1/domains/'.rawurlencode($this->domainId).'/aliases/'.rawurlencode($this->aliasId);
    }
}
