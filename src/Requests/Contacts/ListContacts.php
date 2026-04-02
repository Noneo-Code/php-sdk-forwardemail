<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Requests\Contacts;

use Noneo\Sdk\ForwardEmail\Dto\Contact\ContactDto;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response;
use Saloon\PaginationPlugin\Contracts\Paginatable;

class ListContacts extends Request implements Paginatable
{
    protected Method $method = Method::GET;

    public function __construct(
        private readonly ?int $page = null,
        private readonly ?int $limit = null,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/v1/contacts';
    }

    protected function defaultQuery(): array
    {
        $query = [];

        if ($this->page !== null) {
            $query['page'] = $this->page;
        }

        if ($this->limit !== null) {
            $query['limit'] = $this->limit;
        }

        return $query;
    }

    /**
     * @return ContactDto[]
     */
    public function createDtoFromResponse(Response $response): array
    {
        return array_map(
            fn (array $data) => ContactDto::fromArray($data),
            $response->json(),
        );
    }
}
