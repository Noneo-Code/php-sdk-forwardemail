<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Requests\CalendarEvents;

use Noneo\Sdk\ForwardEmail\Dto\Calendar\CalendarEventDto;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response;
use Saloon\PaginationPlugin\Contracts\Paginatable;

class ListCalendarEvents extends Request implements Paginatable
{
    protected Method $method = Method::GET;

    public function __construct(
        private readonly ?string $calendar_id = null,
        private readonly ?string $start_date = null,
        private readonly ?string $end_date = null,
        private readonly ?bool $include_deleted = null,
        private readonly ?int $page = null,
        private readonly ?int $limit = null,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/v1/calendar-events';
    }

    protected function defaultQuery(): array
    {
        $query = [];

        if ($this->calendar_id !== null) {
            $query['calendar_id'] = $this->calendar_id;
        }

        if ($this->start_date !== null) {
            $query['start_date'] = $this->start_date;
        }

        if ($this->end_date !== null) {
            $query['end_date'] = $this->end_date;
        }

        if ($this->include_deleted !== null) {
            $query['include_deleted'] = $this->include_deleted;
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
     * @return CalendarEventDto[]
     */
    public function createDtoFromResponse(Response $response): array
    {
        return array_map(
            fn (array $data) => CalendarEventDto::fromArray($data),
            $response->json(),
        );
    }
}
