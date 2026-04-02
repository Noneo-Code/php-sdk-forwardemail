<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Tests\Dto;

use Noneo\Sdk\ForwardEmail\Dto\Calendar\CalendarDto;
use Noneo\Sdk\ForwardEmail\Dto\Calendar\CalendarEventDto;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

class CalendarDtoTest extends TestCase
{
    #[Test]
    public function calendar_dto_from_array_maps_all_properties(): void
    {
        $data = [
            'id' => 'calendar_60d5f484f1a2c8b1',
            'name' => 'Personal Calendar',
            'description' => 'My personal calendar',
            'color' => '#3b82f6',
            'timezone' => 'America/New_York',
            'order' => 0,
            'created_at' => '2024-01-15T10:30:00.000Z',
            'updated_at' => '2024-02-20T08:15:00.000Z',
            'object' => 'calendar',
        ];

        $dto = CalendarDto::fromArray($data);

        $this->assertInstanceOf(CalendarDto::class, $dto);
        $this->assertSame('calendar_60d5f484f1a2c8b1', $dto->id);
        $this->assertSame('Personal Calendar', $dto->name);
        $this->assertSame('My personal calendar', $dto->description);
        $this->assertSame('#3b82f6', $dto->color);
        $this->assertSame('America/New_York', $dto->timezone);
        $this->assertSame(0, $dto->order);
        $this->assertSame('2024-01-15T10:30:00.000Z', $dto->created_at);
        $this->assertSame('2024-02-20T08:15:00.000Z', $dto->updated_at);
        $this->assertSame('calendar', $dto->object);
    }

    #[Test]
    public function calendar_dto_from_array_handles_missing_optional_fields(): void
    {
        $data = [
            'id' => 'calendar_60d5f484f1a2c8b1',
        ];

        $dto = CalendarDto::fromArray($data);

        $this->assertSame('calendar_60d5f484f1a2c8b1', $dto->id);
        $this->assertNull($dto->name);
        $this->assertNull($dto->description);
        $this->assertNull($dto->color);
        $this->assertNull($dto->timezone);
        $this->assertNull($dto->order);
        $this->assertNull($dto->created_at);
        $this->assertNull($dto->updated_at);
        $this->assertNull($dto->object);
    }

    #[Test]
    public function calendar_event_dto_from_array_maps_all_properties(): void
    {
        $data = [
            'id' => 'event_60d5f484f1a2c8b1',
            'calendar_id' => 'calendar_60d5f484f1a2c8b1',
            'ical' => "BEGIN:VCALENDAR\nVERSION:2.0\nEND:VCALENDAR",
            'summary' => 'Team Standup',
            'description' => 'Daily team standup meeting',
            'location' => 'Conference Room A',
            'start_date' => '2024-01-15T12:00:00.000Z',
            'end_date' => '2024-01-15T13:00:00.000Z',
            'uid' => 'event123@example.com',
            'status' => 'CONFIRMED',
            'organizer' => 'organizer@example.com',
            'deleted_at' => null,
            'created_at' => '2024-01-10T08:00:00.000Z',
            'updated_at' => '2024-01-12T09:30:00.000Z',
            'object' => 'calendar_event',
        ];

        $dto = CalendarEventDto::fromArray($data);

        $this->assertInstanceOf(CalendarEventDto::class, $dto);
        $this->assertSame('event_60d5f484f1a2c8b1', $dto->id);
        $this->assertSame('calendar_60d5f484f1a2c8b1', $dto->calendar_id);
        $this->assertSame("BEGIN:VCALENDAR\nVERSION:2.0\nEND:VCALENDAR", $dto->ical);
        $this->assertSame('Team Standup', $dto->summary);
        $this->assertSame('Daily team standup meeting', $dto->description);
        $this->assertSame('Conference Room A', $dto->location);
        $this->assertSame('2024-01-15T12:00:00.000Z', $dto->start_date);
        $this->assertSame('2024-01-15T13:00:00.000Z', $dto->end_date);
        $this->assertSame('event123@example.com', $dto->uid);
        $this->assertSame('CONFIRMED', $dto->status);
        $this->assertSame('organizer@example.com', $dto->organizer);
        $this->assertNull($dto->deleted_at);
        $this->assertSame('2024-01-10T08:00:00.000Z', $dto->created_at);
        $this->assertSame('2024-01-12T09:30:00.000Z', $dto->updated_at);
        $this->assertSame('calendar_event', $dto->object);
    }

    #[Test]
    public function calendar_event_dto_from_array_handles_missing_optional_fields(): void
    {
        $data = [
            'id' => 'event_60d5f484f1a2c8b1',
        ];

        $dto = CalendarEventDto::fromArray($data);

        $this->assertSame('event_60d5f484f1a2c8b1', $dto->id);
        $this->assertNull($dto->calendar_id);
        $this->assertNull($dto->ical);
        $this->assertNull($dto->summary);
        $this->assertNull($dto->description);
        $this->assertNull($dto->location);
        $this->assertNull($dto->start_date);
        $this->assertNull($dto->end_date);
        $this->assertNull($dto->uid);
        $this->assertNull($dto->status);
        $this->assertNull($dto->organizer);
        $this->assertNull($dto->deleted_at);
        $this->assertNull($dto->created_at);
        $this->assertNull($dto->updated_at);
        $this->assertNull($dto->object);
    }
}
