<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Requests\Domains;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Supprimer le mot de passe générique à l'échelle du domaine — `DELETE /v1/domains/{domain_id}/catch-all-passwords/{token_id}`.
 *
 * Fichier généré par `composer generate` : toute modification manuelle sera écrasée.
 *
 * @internal
 */
final class DeleteCatchAllPassword extends Request
{
    /**
     * Authentifications acceptées, d'après la spec : aucune.
     * Une liste vide : aucune n'est exigée.
     *
     * @var list<string>
     */
    public const array SECURITY = [];

    protected Method $method = Method::DELETE;

    public function __construct(
        private readonly string $domainId,
        #[\SensitiveParameter] private readonly string $tokenId,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/v1/domains/'.rawurlencode($this->domainId).'/catch-all-passwords/'.rawurlencode($this->tokenId);
    }
}
