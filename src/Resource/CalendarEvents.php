<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Resource;

use Noneo\Sdk\ForwardEmail\ForwardEmailAlias;
use Noneo\Sdk\ForwardEmail\Requests\CalendarEvents\CreateCalendarEvent;
use Noneo\Sdk\ForwardEmail\Requests\CalendarEvents\DeleteCalendarEvent;
use Noneo\Sdk\ForwardEmail\Requests\CalendarEvents\GetCalendarEvent;
use Noneo\Sdk\ForwardEmail\Requests\CalendarEvents\ListCalendarEvents;
use Noneo\Sdk\ForwardEmail\Requests\CalendarEvents\UpdateCalendarEvent;
use Saloon\Http\BaseResource;
use Saloon\Http\Response;

class CalendarEvents extends BaseResource
{
    public function __construct(ForwardEmailAlias $connector)
    {
        parent::__construct($connector);
    }

    public function listCalendarEvents(
        ?string $calendar_id = null,
        ?string $start_date = null,
        ?string $end_date = null,
        ?bool $include_deleted = null,
        ?int $page = null,
        ?int $limit = null,
    ): Response {
        return $this->connector->send(new ListCalendarEvents($calendar_id, $start_date, $end_date, $include_deleted, $page, $limit));
    }

    public function createCalendarEvent(
        string $calendar_id,
        string $ical,
        ?string $event_id = null,
    ): Response {
        return $this->connector->send(new CreateCalendarEvent($calendar_id, $ical, $event_id));
    }

    public function getCalendarEvent(string $id): Response
    {
        return $this->connector->send(new GetCalendarEvent($id));
    }

    public function updateCalendarEvent(
        string $id,
        ?string $calendar_id = null,
        ?string $ical = null,
    ): Response {
        return $this->connector->send(new UpdateCalendarEvent($id, $calendar_id, $ical));
    }

    public function deleteCalendarEvent(string $id): Response
    {
        return $this->connector->send(new DeleteCalendarEvent($id));
    }
}
