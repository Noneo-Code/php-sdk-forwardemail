<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Tests\Http;

use Noneo\Sdk\ForwardEmail\Authentication;
use Noneo\Sdk\ForwardEmail\Exception\RateLimitException;
use Noneo\Sdk\ForwardEmail\Exception\ServerException;
use Noneo\Sdk\ForwardEmail\Http\Connector\ForwardEmailConnector;
use Noneo\Sdk\ForwardEmail\Tests\Support\GetPing;
use Noneo\Sdk\ForwardEmail\Tests\Support\PostPing;
use PHPUnit\Framework\TestCase;
use Saloon\Http\Faking\MockClient;
use Saloon\Http\Faking\MockResponse;
use Saloon\Http\Request;

final class RetryTest extends TestCase
{
    /**
     * @var list<float>
     */
    private array $waits = [];

    public function testARateLimitedRequestIsReplayedAfterTheServerDelay(): void
    {
        $mockClient = new MockClient([
            MockResponse::make(['message' => 'Too Many Requests'], 429, ['Retry-After' => '2']),
            MockResponse::make(['ok' => true]),
        ]);

        $response = $this->connector($mockClient)->send(new GetPing());

        self::assertSame(200, $response->status());
        self::assertSame([2.0], $this->waits);
        $mockClient->assertSentCount(2);
    }

    public function testWithoutRetryAfterTheEndOfTheRateLimitWindowIsAwaited(): void
    {
        $mockClient = new MockClient([
            MockResponse::make(['message' => 'Too Many Requests'], 429, ['X-RateLimit-Remaining' => '0', 'X-RateLimit-Reset' => (string) (time() + 20)]),
            MockResponse::make(['ok' => true]),
        ]);

        $this->connector($mockClient)->send(new GetPing());

        self::assertCount(1, $this->waits);
        self::assertGreaterThanOrEqual(18.0, $this->waits[0]);
        self::assertLessThanOrEqual(20.0, $this->waits[0]);
    }

    public function testARateLimitedWriteIsReplayedToo(): void
    {
        $mockClient = new MockClient([
            MockResponse::make(['message' => 'Too Many Requests'], 429, ['Retry-After' => '1']),
            MockResponse::make(['ok' => true]),
        ]);

        $this->connector($mockClient)->send(new PostPing());

        $mockClient->assertSentCount(2);
    }

    /**
     * Le plafond journalier des journaux, par exemple : attendre des heures
     * figerait le process.
     */
    public function testADelayLongerThanAMinuteIsLeftToTheCaller(): void
    {
        $mockClient = new MockClient([
            MockResponse::make(['message' => 'Too Many Requests'], 429, ['Retry-After' => '3600']),
            MockResponse::make(['ok' => true]),
        ]);

        try {
            $this->connector($mockClient)->send(new GetPing());
            self::fail('Une exception était attendue.');
        } catch (RateLimitException $exception) {
            $mockClient->assertSentCount(1);
            self::assertSame([], $this->waits);
            self::assertSame(3600, $exception->retryAfter());
        }
    }

    public function testAServerErrorOnAReadIsReplayedWithABackoff(): void
    {
        $mockClient = new MockClient([
            MockResponse::make('Bad gateway', 502),
            MockResponse::make('Bad gateway', 502),
            MockResponse::make(['ok' => true]),
        ]);

        $this->connector($mockClient)->send(new GetPing());

        $mockClient->assertSentCount(3);
        self::assertCount(2, $this->waits);
        self::assertGreaterThan(0.0, $this->waits[0]);
        self::assertLessThanOrEqual(0.5, $this->waits[0]);
        self::assertLessThanOrEqual(1.0, $this->waits[1]);
    }

    public function testAServerErrorOnAWriteIsNeverReplayed(): void
    {
        $mockClient = new MockClient([
            MockResponse::make('Bad gateway', 502),
            MockResponse::make(['ok' => true]),
        ]);

        try {
            $this->connector($mockClient)->send(new PostPing());
            self::fail('Une exception était attendue.');
        } catch (ServerException) {
            $mockClient->assertSentCount(1);
            self::assertSame([], $this->waits);
        }
    }

    public function testItGivesUpAfterTheConfiguredNumberOfRetries(): void
    {
        $mockClient = new MockClient([
            MockResponse::make(['message' => 'Too Many Requests'], 429, ['Retry-After' => '1']),
            MockResponse::make(['message' => 'Too Many Requests'], 429, ['Retry-After' => '1']),
            MockResponse::make(['message' => 'Too Many Requests'], 429, ['Retry-After' => '1']),
        ]);

        try {
            $this->connector($mockClient, maxRetries: 2)->send(new GetPing());
            self::fail('Une exception était attendue.');
        } catch (RateLimitException $exception) {
            $mockClient->assertSentCount(3);
            self::assertSame([1.0, 1.0], $this->waits);
            self::assertSame([], array_filter(
                $exception->getTrace(),
                static fn (array $frame): bool => str_starts_with($frame['class'] ?? '', 'Saloon\\') || str_contains($frame['file'] ?? '', '/saloonphp/'),
            ), 'La trace d\'un rejeu abandonné traverse Saloon.');
        }
    }

    public function testRetriesCanBeDisabled(): void
    {
        $mockClient = new MockClient([MockResponse::make(['message' => 'Too Many Requests'], 429)]);

        try {
            $this->connector($mockClient, maxRetries: 0)->send(new GetPing());
            self::fail('Une exception était attendue.');
        } catch (RateLimitException) {
            $mockClient->assertSentCount(1);
        }
    }

    public function testTheRetryBudgetIsPerRequest(): void
    {
        $mockClient = new MockClient([
            MockResponse::make(['message' => 'Too Many Requests'], 429, ['Retry-After' => '1']),
            MockResponse::make(['ok' => true]),
            MockResponse::make(['message' => 'Too Many Requests'], 429, ['Retry-After' => '1']),
            MockResponse::make(['ok' => true]),
        ]);
        $connector = $this->connector($mockClient, maxRetries: 1);

        $this->assertSucceeds($connector, new GetPing());
        $this->assertSucceeds($connector, new GetPing());
    }

    public function testTheReplayedResponseProvidesThePaginationHeaders(): void
    {
        $mockClient = new MockClient([
            MockResponse::make(['message' => 'Too Many Requests'], 429, ['Retry-After' => '1']),
            MockResponse::make([], 200, ['X-Page-Count' => '4']),
        ]);
        $connector = $this->connector($mockClient);

        $connector->send(new GetPing());

        self::assertSame(['X-Page-Count' => '4'], $connector->pagination());
    }

    private function assertSucceeds(ForwardEmailConnector $connector, Request $request): void
    {
        self::assertSame(200, $connector->send($request)->status());
    }

    private function connector(MockClient $mockClient, int $maxRetries = 3): ForwardEmailConnector
    {
        $connector = new ForwardEmailConnector(Authentication::ApiKey, 'cle-api', maxRetries: $maxRetries);
        $connector->withMockClient($mockClient);
        $connector->useSleeper(function (float $seconds): void {
            $this->waits[] = $seconds;
        });

        return $connector;
    }
}
