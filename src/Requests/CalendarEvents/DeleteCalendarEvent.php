<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Requests\CalendarEvents;

use Noneo\Sdk\ForwardEmail\Dto\Calendar\CalendarEventDto;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response;

class DeleteCalendarEvent extends Request
{
    protected Method $method = Method::DELETE;

    public function __construct(
        private readonly string $id,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/v1/calendar-events/' . $this->id;
    }

    public function createDtoFromResponse(Response $response): CalendarEventDto
    {
        return CalendarEventDto::fromArray($response->json());
    }
}
