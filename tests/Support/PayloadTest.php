<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Tests\Support;

use Noneo\Sdk\ForwardEmail\Support\Payload;
use PHPUnit\Framework\TestCase;

final class PayloadTest extends TestCase
{
    public function testQueryDropsNullsAndSpellsBooleansOut(): void
    {
        self::assertSame(
            ['folder' => 'INBOX', 'is_unread' => 'true', 'is_flagged' => 'false', 'limit' => 10],
            Payload::query(['folder' => 'INBOX', 'subject' => null, 'is_unread' => true, 'is_flagged' => false, 'limit' => 10]),
        );
    }

    public function testQueryFormatsDatesInUtcToTheSecond(): void
    {
        $date = new \DateTimeImmutable('2026-10-02T09:30:00.123+02:00');

        self::assertSame(['since' => '2026-10-02T07:30:00Z'], Payload::query(['since' => $date]));
    }

    public function testQuerySpellsTheItemsOfAList(): void
    {
        self::assertSame(['flags' => ['true', 'x']], Payload::query(['flags' => [true, 'x']]));
    }

    public function testBodyDropsNullsButKeepsFalseAndEmptyValues(): void
    {
        self::assertSame(
            ['name' => 'dupont', 'is_enabled' => false, 'labels' => [], 'retention' => 0],
            Payload::body(['name' => 'dupont', 'description' => null, 'is_enabled' => false, 'labels' => [], 'retention' => 0]),
        );
    }

    public function testBodyFormatsDatesInUtcToTheSecond(): void
    {
        self::assertSame(
            ['send_at' => '2026-10-02T07:30:00Z'],
            Payload::body(['send_at' => new \DateTimeImmutable('2026-10-02T09:30:00+02:00')]),
        );
    }

    public function testANestedObjectKeepsItsNullsAndHasItsDatesFormatted(): void
    {
        self::assertSame(
            ['settings' => ['mail' => ['archive_folder' => null, 'since' => '2026-10-01T00:00:00Z']]],
            Payload::body([
                'settings' => ['mail' => ['archive_folder' => null, 'since' => new \DateTimeImmutable('2026-10-01T00:00:00Z')]],
            ]),
        );
    }

    public function testNamedFieldsWinOverAdditionalOnes(): void
    {
        self::assertSame(
            ['custom' => 'x', 'name' => 'nommé'],
            Payload::body(['name' => 'nommé'], ['custom' => 'x', 'name' => 'additionnel']),
        );
    }
}
