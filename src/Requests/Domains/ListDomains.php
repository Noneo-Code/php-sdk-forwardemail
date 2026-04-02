<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Requests\Domains;

use Noneo\Sdk\ForwardEmail\Dto\Domain\DomainDto;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response;
use Saloon\PaginationPlugin\Contracts\Paginatable;

class ListDomains extends Request implements Paginatable
{
    protected Method $method = Method::GET;

    public function __construct(
        private readonly ?string $q = null,
        private readonly ?string $domain = null,
        private readonly ?string $sort = null,
        private readonly ?int $page = null,
        private readonly ?int $limit = null,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/v1/domains';
    }

    public function defaultQuery(): array
    {
        $query = [
            'q' => $this->q,
            'domain' => $this->domain,
            'sort' => $this->sort,
            'page' => $this->page,
            'limit' => $this->limit,
        ];

        return array_filter($query, static fn ($value) => $value !== null);
    }

    /**
     * @return DomainDto[]
     */
    public function createDtoFromResponse(Response $response): array
    {
        return array_map(fn (array $data) => DomainDto::fromArray($data), $response->json());
    }
}
