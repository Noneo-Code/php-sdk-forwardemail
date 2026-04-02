<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Requests\Calendars;

use Noneo\Sdk\ForwardEmail\Dto\Calendar\CalendarDto;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response;

class DeleteCalendar extends Request
{
    protected Method $method = Method::DELETE;

    public function __construct(
        private readonly string $id,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/v1/calendars/' . $this->id;
    }

    public function createDtoFromResponse(Response $response): CalendarDto
    {
        return CalendarDto::fromArray($response->json());
    }
}
