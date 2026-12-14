<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Requests\Members;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Supprimer un membre du domaine — `DELETE /v1/domains/{domain_id}/members/{member_id}`.
 *
 * Fichier généré par `composer generate` : toute modification manuelle sera écrasée.
 *
 * @internal
 */
final class RemoveMember extends Request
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
        private readonly string $memberId,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/v1/domains/'.rawurlencode($this->domainId).'/members/'.rawurlencode($this->memberId);
    }
}
