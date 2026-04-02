<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Requests\CalendarEvents;

use Noneo\Sdk\ForwardEmail\Dto\Calendar\CalendarEventDto;
use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response;
use Saloon\Traits\Body\HasJsonBody;

class UpdateCalendarEvent extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::PUT;

    public function __construct(
        private readonly string $id,
        private readonly ?string $calendar_id = null,
        private readonly ?string $ical = null,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/v1/calendar-events/' . $this->id;
    }

    protected function defaultBody(): array
    {
        $body = [];

        if ($this->calendar_id !== null) {
            $body['calendar_id'] = $this->calendar_id;
        }

        if ($this->ical !== null) {
            $body['ical'] = $this->ical;
        }

        return $body;
    }

    public function createDtoFromResponse(Response $response): CalendarEventDto
    {
        return CalendarEventDto::fromArray($response->json());
    }
}
