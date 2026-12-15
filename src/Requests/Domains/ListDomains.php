<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Requests\Domains;

use Noneo\Sdk\ForwardEmail\Support\Payload;
use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Liste des domaines — `GET /v1/domains`.
 *
 * Fichier généré par `composer generate` : toute modification manuelle sera écrasée.
 *
 * @internal
 */
final class ListDomains extends Request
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
        private readonly ?string $q = null,
        private readonly ?string $domain = null,
        private readonly ?string $sort = null,
        private readonly ?string $page = null,
        private readonly ?string $limit = null,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/v1/domains';
    }

    /**
     * @return array<string, mixed>
     */
    protected function defaultQuery(): array
    {
        return Payload::query([
            'q' => $this->q,
            'domain' => $this->domain,
            'sort' => $this->sort,
            'page' => $this->page,
            'limit' => $this->limit,
        ]);
    }
}
