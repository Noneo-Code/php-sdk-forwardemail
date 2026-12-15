<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Tests\Support;

use Noneo\Sdk\ForwardEmail\Support\RetryAfter;
use PHPUnit\Framework\TestCase;

final class RetryAfterTest extends TestCase
{
    public function testSecondsAreReadAsIs(): void
    {
        self::assertSame(30, RetryAfter::parse('30'));
        self::assertSame(30, RetryAfter::parse(' 30 '));
    }

    public function testAnHttpDateBecomesADelay(): void
    {
        $delay = RetryAfter::parse(gmdate('D, d M Y H:i:s', time() + 120).' GMT');

        self::assertNotNull($delay);
        self::assertGreaterThanOrEqual(118, $delay);
        self::assertLessThanOrEqual(120, $delay);
    }

    public function testAPastDateMeansNoWait(): void
    {
        self::assertSame(0, RetryAfter::parse('Wed, 21 Oct 2015 07:28:00 GMT'));
    }

    public function testGarbageIsIgnored(): void
    {
        self::assertNull(RetryAfter::parse(null));
        self::assertNull(RetryAfter::parse('bientôt'));
        self::assertNull(RetryAfter::parse('-5'));
    }

    public function testARateLimitResetTimestampBecomesADelay(): void
    {
        $delay = RetryAfter::untilReset((string) (time() + 42));

        self::assertNotNull($delay);
        self::assertGreaterThanOrEqual(40, $delay);
        self::assertLessThanOrEqual(42, $delay);
    }

    public function testASmallRateLimitResetIsReadAsSeconds(): void
    {
        self::assertSame(42, RetryAfter::untilReset('42'));
    }

    public function testAClosedRateLimitWindowMeansNoWait(): void
    {
        self::assertSame(0, RetryAfter::untilReset((string) (time() - 10)));
        self::assertNull(RetryAfter::untilReset('demain'));
        self::assertNull(RetryAfter::untilReset(null));
    }

    public function testRetryAfterWinsOverTheRateLimitReset(): void
    {
        self::assertSame(5, RetryAfter::fromHeaders('5', (string) (time() + 50)));
        self::assertSame(7, RetryAfter::fromHeaders(null, '7'));
        self::assertSame(7, RetryAfter::fromHeaders('illisible', '7'));
        self::assertNull(RetryAfter::fromHeaders(null, null));
    }
}
