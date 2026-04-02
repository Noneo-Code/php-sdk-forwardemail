<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Resource;

use Noneo\Sdk\ForwardEmail\ForwardEmailAlias;
use Noneo\Sdk\ForwardEmail\Requests\Calendars\CreateCalendar;
use Noneo\Sdk\ForwardEmail\Requests\Calendars\DeleteCalendar;
use Noneo\Sdk\ForwardEmail\Requests\Calendars\GetCalendar;
use Noneo\Sdk\ForwardEmail\Requests\Calendars\ListCalendars;
use Noneo\Sdk\ForwardEmail\Requests\Calendars\UpdateCalendar;
use Saloon\Http\BaseResource;
use Saloon\Http\Response;

class Calendars extends BaseResource
{
    public function __construct(ForwardEmailAlias $connector)
    {
        parent::__construct($connector);
    }

    public function listCalendars(
        ?int $page = null,
        ?int $limit = null,
    ): Response {
        return $this->connector->send(new ListCalendars($page, $limit));
    }

    public function createCalendar(
        string $name,
        ?string $calendar_id = null,
        ?string $description = null,
        ?string $color = null,
        ?string $timezone = null,
        ?int $order = null,
    ): Response {
        return $this->connector->send(new CreateCalendar($name, $calendar_id, $description, $color, $timezone, $order));
    }

    public function getCalendar(string $id): Response
    {
        return $this->connector->send(new GetCalendar($id));
    }

    public function updateCalendar(
        string $id,
        ?string $name = null,
        ?string $description = null,
        ?string $color = null,
        ?string $timezone = null,
        ?int $order = null,
    ): Response {
        return $this->connector->send(new UpdateCalendar($id, $name, $description, $color, $timezone, $order));
    }

    public function deleteCalendar(string $id): Response
    {
        return $this->connector->send(new DeleteCalendar($id));
    }
}
