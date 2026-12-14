<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Requests\Aliases;

use Noneo\Sdk\ForwardEmail\Support\Payload;
use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Liste des alias de domaine — `GET /v1/domains/{domain_id}/aliases`.
 *
 * Fichier généré par `composer generate` : toute modification manuelle sera écrasée.
 *
 * @internal
 */
final class ListAliases extends Request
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
        private readonly ?string $q = null,
        private readonly ?string $name = null,
        private readonly ?string $recipient = null,
        private readonly ?string $sort = null,
        private readonly ?int $page = null,
        private readonly ?int $limit = null,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/v1/domains/'.rawurlencode($this->domainId).'/aliases';
    }

    /**
     * @return array<string, mixed>
     */
    protected function defaultQuery(): array
    {
        return Payload::query([
            'q' => $this->q,
            'name' => $this->name,
            'recipient' => $this->recipient,
            'sort' => $this->sort,
            'page' => $this->page,
            'limit' => $this->limit,
        ]);
    }
}
