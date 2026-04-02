<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Requests\Aliases;

use Noneo\Sdk\ForwardEmail\Dto\Alias\AliasDto;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response;
use Saloon\PaginationPlugin\Contracts\Paginatable;

class ListAliases extends Request implements Paginatable
{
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
        return '/v1/domains/' . $this->domainId . '/aliases';
    }

    protected function defaultQuery(): array
    {
        $query = [];

        if ($this->q !== null) {
            $query['q'] = $this->q;
        }

        if ($this->name !== null) {
            $query['name'] = $this->name;
        }

        if ($this->recipient !== null) {
            $query['recipient'] = $this->recipient;
        }

        if ($this->sort !== null) {
            $query['sort'] = $this->sort;
        }

        if ($this->page !== null) {
            $query['page'] = $this->page;
        }

        if ($this->limit !== null) {
            $query['limit'] = $this->limit;
        }

        return $query;
    }

    /**
     * @return AliasDto[]
     */
    public function createDtoFromResponse(Response $response): array
    {
        return array_map(
            fn (array $data) => AliasDto::fromArray($data),
            $response->json(),
        );
    }
}
