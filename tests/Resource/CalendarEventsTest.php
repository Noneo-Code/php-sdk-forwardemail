<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Tests\Resource;

use Noneo\Sdk\ForwardEmail\Dto\Calendar\CalendarEventDto;
use Noneo\Sdk\ForwardEmail\ForwardEmailAlias;
use Noneo\Sdk\ForwardEmail\Requests\CalendarEvents\CreateCalendarEvent;
use Noneo\Sdk\ForwardEmail\Requests\CalendarEvents\DeleteCalendarEvent;
use Noneo\Sdk\ForwardEmail\Requests\CalendarEvents\GetCalendarEvent;
use Noneo\Sdk\ForwardEmail\Requests\CalendarEvents\ListCalendarEvents;
use Noneo\Sdk\ForwardEmail\Requests\CalendarEvents\UpdateCalendarEvent;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Saloon\Http\Faking\MockClient;
use Saloon\Http\Faking\MockResponse;

class CalendarEventsTest extends TestCase
{
    private function eventFixture(): array
    {
        return [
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
    }

    #[Test]
    public function testListCalendarEvents(): void
    {
        $mockClient = new MockClient([
            MockResponse::make([$this->eventFixture()], 200),
        ]);

        $connector = new ForwardEmailAlias('user@example.com', 'password123');
        $connector->withMockClient($mockClient);

        $response = $connector->calendarEvents()->listCalendarEvents();

        $mockClient->assertSent(ListCalendarEvents::class);

        $data = $response->json();
        $this->assertIsArray($data);
        $this->assertCount(1, $data);

        $dto = CalendarEventDto::fromArray($data[0]);
        $this->assertInstanceOf(CalendarEventDto::class, $dto);
        $this->assertSame('event_60d5f484f1a2c8b1', $dto->id);
        $this->assertSame('Team Standup', $dto->summary);
    }

    #[Test]
    public function testCreateCalendarEvent(): void
    {
        $mockClient = new MockClient([
            MockResponse::make($this->eventFixture(), 200),
        ]);

        $connector = new ForwardEmailAlias('user@example.com', 'password123');
        $connector->withMockClient($mockClient);

        $response = $connector->calendarEvents()->createCalendarEvent(
            'calendar_60d5f484f1a2c8b1',
            "BEGIN:VCALENDAR\nVERSION:2.0\nEND:VCALENDAR",
        );

        $mockClient->assertSent(CreateCalendarEvent::class);

        $dto = CalendarEventDto::fromArray($response->json());
        $this->assertSame('Team Standup', $dto->summary);
        $this->assertSame('calendar_60d5f484f1a2c8b1', $dto->calendar_id);
    }

    #[Test]
    public function testGetCalendarEvent(): void
    {
        $mockClient = new MockClient([
            MockResponse::make($this->eventFixture(), 200),
        ]);

        $connector = new ForwardEmailAlias('user@example.com', 'password123');
        $connector->withMockClient($mockClient);

        $response = $connector->calendarEvents()->getCalendarEvent('event_60d5f484f1a2c8b1');

        $mockClient->assertSent(GetCalendarEvent::class);

        $dto = CalendarEventDto::fromArray($response->json());
        $this->assertSame('event_60d5f484f1a2c8b1', $dto->id);
    }

    #[Test]
    public function testUpdateCalendarEvent(): void
    {
        $mockClient = new MockClient([
            MockResponse::make($this->eventFixture(), 200),
        ]);

        $connector = new ForwardEmailAlias('user@example.com', 'password123');
        $connector->withMockClient($mockClient);

        $response = $connector->calendarEvents()->updateCalendarEvent(
            'event_60d5f484f1a2c8b1',
            ical: "BEGIN:VCALENDAR\nVERSION:2.0\nEND:VCALENDAR",
        );

        $mockClient->assertSent(UpdateCalendarEvent::class);

        $dto = CalendarEventDto::fromArray($response->json());
        $this->assertSame('event_60d5f484f1a2c8b1', $dto->id);
    }

    #[Test]
    public function testDeleteCalendarEvent(): void
    {
        $mockClient = new MockClient([
            MockResponse::make(['message' => 'Calendar event deleted'], 200),
        ]);

        $connector = new ForwardEmailAlias('user@example.com', 'password123');
        $connector->withMockClient($mockClient);

        $response = $connector->calendarEvents()->deleteCalendarEvent('event_60d5f484f1a2c8b1');

        $mockClient->assertSent(DeleteCalendarEvent::class);

        $this->assertSame('Calendar event deleted', $response->json('message'));
    }
}
