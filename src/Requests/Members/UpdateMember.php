<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Requests\Members;

use Noneo\Sdk\ForwardEmail\Support\Payload;
use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

/**
 * Mettre à jour le membre du domaine — `PUT /v1/domains/{domain_id}/members/{member_id}`.
 *
 * Fichier généré par `composer generate` : toute modification manuelle sera écrasée.
 *
 * @internal
 */
final class UpdateMember extends Request implements HasBody
{
    use HasJsonBody;

    /**
     * Authentifications acceptées, d'après la spec : `ApiKeyAuth`.
     * Une liste vide : aucune n'est exigée.
     *
     * @var list<string>
     */
    public const array SECURITY = ['ApiKeyAuth'];

    protected Method $method = Method::PUT;

    public function __construct(
        private readonly string $domainId,
        private readonly string $memberId,
        private readonly ?string $group = null,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/v1/domains/'.rawurlencode($this->domainId).'/members/'.rawurlencode($this->memberId);
    }

    /**
     * @return array<string, mixed>
     */
    protected function defaultBody(): array
    {
        return Payload::body([
            'group' => $this->group,
        ]);
    }
}
