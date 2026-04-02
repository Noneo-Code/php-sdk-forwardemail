<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Requests\CalendarEvents;

use Noneo\Sdk\ForwardEmail\Dto\Calendar\CalendarEventDto;
use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response;
use Saloon\Traits\Body\HasJsonBody;

class CreateCalendarEvent extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

    public function __construct(
        private readonly string $calendar_id,
        private readonly string $ical,
        private readonly ?string $event_id = null,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/v1/calendar-events';
    }

    protected function defaultBody(): array
    {
        $body = [
            'calendar_id' => $this->calendar_id,
            'ical' => $this->ical,
        ];

        if ($this->event_id !== null) {
            $body['event_id'] = $this->event_id;
        }

        return $body;
    }

    public function createDtoFromResponse(Response $response): CalendarEventDto
    {
        return CalendarEventDto::fromArray($response->json());
    }
}
