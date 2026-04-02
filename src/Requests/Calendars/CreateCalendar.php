<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Requests\Calendars;

use Noneo\Sdk\ForwardEmail\Dto\Calendar\CalendarDto;
use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response;
use Saloon\Traits\Body\HasJsonBody;

class CreateCalendar extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

    public function __construct(
        private readonly string $name,
        private readonly ?string $calendar_id = null,
        private readonly ?string $description = null,
        private readonly ?string $color = null,
        private readonly ?string $timezone = null,
        private readonly ?int $order = null,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/v1/calendars';
    }

    protected function defaultBody(): array
    {
        $body = [
            'name' => $this->name,
        ];

        if ($this->calendar_id !== null) {
            $body['calendar_id'] = $this->calendar_id;
        }

        if ($this->description !== null) {
            $body['description'] = $this->description;
        }

        if ($this->color !== null) {
            $body['color'] = $this->color;
        }

        if ($this->timezone !== null) {
            $body['timezone'] = $this->timezone;
        }

        if ($this->order !== null) {
            $body['order'] = $this->order;
        }

        return $body;
    }

    public function createDtoFromResponse(Response $response): CalendarDto
    {
        return CalendarDto::fromArray($response->json());
    }
}
