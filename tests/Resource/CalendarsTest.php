<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Tests\Resource;

use Noneo\Sdk\ForwardEmail\Dto\Calendar\CalendarDto;
use Noneo\Sdk\ForwardEmail\ForwardEmailAlias;
use Noneo\Sdk\ForwardEmail\Requests\Calendars\CreateCalendar;
use Noneo\Sdk\ForwardEmail\Requests\Calendars\DeleteCalendar;
use Noneo\Sdk\ForwardEmail\Requests\Calendars\GetCalendar;
use Noneo\Sdk\ForwardEmail\Requests\Calendars\ListCalendars;
use Noneo\Sdk\ForwardEmail\Requests\Calendars\UpdateCalendar;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Saloon\Http\Faking\MockClient;
use Saloon\Http\Faking\MockResponse;

class CalendarsTest extends TestCase
{
    private function calendarFixture(): array
    {
        return [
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
    }

    #[Test]
    public function testListCalendars(): void
    {
        $mockClient = new MockClient([
            MockResponse::make([$this->calendarFixture()], 200),
        ]);

        $connector = new ForwardEmailAlias('user@example.com', 'password123');
        $connector->withMockClient($mockClient);

        $response = $connector->calendars()->listCalendars();

        $mockClient->assertSent(ListCalendars::class);

        $data = $response->json();
        $this->assertIsArray($data);
        $this->assertCount(1, $data);

        $dto = CalendarDto::fromArray($data[0]);
        $this->assertInstanceOf(CalendarDto::class, $dto);
        $this->assertSame('calendar_60d5f484f1a2c8b1', $dto->id);
        $this->assertSame('Personal Calendar', $dto->name);
    }

    #[Test]
    public function testCreateCalendar(): void
    {
        $mockClient = new MockClient([
            MockResponse::make($this->calendarFixture(), 200),
        ]);

        $connector = new ForwardEmailAlias('user@example.com', 'password123');
        $connector->withMockClient($mockClient);

        $response = $connector->calendars()->createCalendar('Personal Calendar');

        $mockClient->assertSent(CreateCalendar::class);

        $dto = CalendarDto::fromArray($response->json());
        $this->assertSame('Personal Calendar', $dto->name);
    }

    #[Test]
    public function testGetCalendar(): void
    {
        $mockClient = new MockClient([
            MockResponse::make($this->calendarFixture(), 200),
        ]);

        $connector = new ForwardEmailAlias('user@example.com', 'password123');
        $connector->withMockClient($mockClient);

        $response = $connector->calendars()->getCalendar('calendar_60d5f484f1a2c8b1');

        $mockClient->assertSent(GetCalendar::class);

        $dto = CalendarDto::fromArray($response->json());
        $this->assertSame('calendar_60d5f484f1a2c8b1', $dto->id);
    }

    #[Test]
    public function testUpdateCalendar(): void
    {
        $mockClient = new MockClient([
            MockResponse::make($this->calendarFixture(), 200),
        ]);

        $connector = new ForwardEmailAlias('user@example.com', 'password123');
        $connector->withMockClient($mockClient);

        $response = $connector->calendars()->updateCalendar(
            'calendar_60d5f484f1a2c8b1',
            name: 'Personal Calendar',
        );

        $mockClient->assertSent(UpdateCalendar::class);

        $dto = CalendarDto::fromArray($response->json());
        $this->assertSame('Personal Calendar', $dto->name);
    }

    #[Test]
    public function testDeleteCalendar(): void
    {
        $mockClient = new MockClient([
            MockResponse::make(['message' => 'Calendar deleted'], 200),
        ]);

        $connector = new ForwardEmailAlias('user@example.com', 'password123');
        $connector->withMockClient($mockClient);

        $response = $connector->calendars()->deleteCalendar('calendar_60d5f484f1a2c8b1');

        $mockClient->assertSent(DeleteCalendar::class);

        $this->assertSame('Calendar deleted', $response->json('message'));
    }
}
