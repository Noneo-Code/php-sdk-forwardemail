<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Requests\Calendars;

use Noneo\Sdk\ForwardEmail\Dto\Calendar\CalendarDto;
use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response;
use Saloon\Traits\Body\HasJsonBody;

class UpdateCalendar extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::PUT;

    public function __construct(
        private readonly string $id,
        private readonly ?string $name = null,
        private readonly ?string $description = null,
        private readonly ?string $color = null,
        private readonly ?string $timezone = null,
        private readonly ?int $order = null,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/v1/calendars/' . $this->id;
    }

    protected function defaultBody(): array
    {
        $body = [];

        if ($this->name !== null) {
            $body['name'] = $this->name;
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
