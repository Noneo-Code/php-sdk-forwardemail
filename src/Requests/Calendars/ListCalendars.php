<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Requests\Calendars;

use Noneo\Sdk\ForwardEmail\Dto\Calendar\CalendarDto;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response;
use Saloon\PaginationPlugin\Contracts\Paginatable;

class ListCalendars extends Request implements Paginatable
{
    protected Method $method = Method::GET;

    public function __construct(
        private readonly ?int $page = null,
        private readonly ?int $limit = null,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/v1/calendars';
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
     * @return CalendarDto[]
     */
    public function createDtoFromResponse(Response $response): array
    {
        return array_map(
            fn (array $data) => CalendarDto::fromArray($data),
            $response->json(),
        );
    }
}
