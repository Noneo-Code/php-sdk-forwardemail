<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Tests\Http;

use Noneo\Sdk\ForwardEmail\Authentication;
use Noneo\Sdk\ForwardEmail\Exception\BadRequestException;
use Noneo\Sdk\ForwardEmail\Exception\ClientException;
use Noneo\Sdk\ForwardEmail\Exception\ConflictException;
use Noneo\Sdk\ForwardEmail\Exception\ConnectionException;
use Noneo\Sdk\ForwardEmail\Exception\ForbiddenException;
use Noneo\Sdk\ForwardEmail\Exception\ForwardEmailException;
use Noneo\Sdk\ForwardEmail\Exception\NotFoundException;
use Noneo\Sdk\ForwardEmail\Exception\RateLimitException;
use Noneo\Sdk\ForwardEmail\Exception\RedirectException;
use Noneo\Sdk\ForwardEmail\Exception\ServerException;
use Noneo\Sdk\ForwardEmail\Exception\UnauthorizedException;
use Noneo\Sdk\ForwardEmail\Http\Connector\ForwardEmailConnector;
use Noneo\Sdk\ForwardEmail\Tests\Support\GetPing;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Saloon\Exceptions\Request\FatalRequestException;
use Saloon\Http\Faking\MockClient;
use Saloon\Http\Faking\MockResponse;
use Saloon\Http\PendingRequest;

final class ErrorHandlingTest extends TestCase
{
    /**
     * @param class-string<ForwardEmailException> $expected
     */
    #[DataProvider('statuses')]
    public function testEachFailureStatusHasItsException(int $status, string $expected): void
    {
        try {
            $this->send(MockResponse::make(['message' => 'boom'], $status));
            self::fail('Une exception était attendue.');
        } catch (ForwardEmailException $exception) {
            self::assertInstanceOf($expected, $exception);
            self::assertSame($status, $exception->status());
            self::assertSame('boom', $exception->getMessage());
        }
    }

    /**
     * @return iterable<string, array{int, class-string<ForwardEmailException>}>
     */
    public static function statuses(): iterable
    {
        yield '302' => [302, RedirectException::class];
        yield '400' => [400, BadRequestException::class];
        yield '401' => [401, UnauthorizedException::class];
        yield '403' => [403, ForbiddenException::class];
        yield '404' => [404, NotFoundException::class];
        yield '409' => [409, ConflictException::class];
        yield '410' => [410, ClientException::class];
        yield '412' => [412, ClientException::class];
        yield '413' => [413, ClientException::class];
        yield '429' => [429, RateLimitException::class];
        yield '503' => [503, ServerException::class];
    }

    /**
     * La forme relevée sur l'API : `curl https://api.forwardemail.net/v1/domains`
     * sans identifiants.
     */
    public function testTheForwardEmailErrorBodyFeedsMessageAndDetails(): void
    {
        try {
            $this->send(MockResponse::make(
                ['statusCode' => 401, 'error' => 'Unauthorized', 'message' => 'Invalid API credentials.'],
                401,
                ['X-Request-Id' => '1363067e', 'X-RateLimit-Remaining' => '999'],
            ));
            self::fail('Une exception était attendue.');
        } catch (UnauthorizedException $exception) {
            self::assertSame('Invalid API credentials.', $exception->getMessage());
            self::assertSame(['statusCode' => 401, 'error' => 'Unauthorized'], $exception->details());
            self::assertSame(['X-Request-Id' => '1363067e', 'X-RateLimit-Remaining' => '999'], $exception->responseHeaders());
        }
    }

    public function testANonJsonErrorBodyBecomesTheMessage(): void
    {
        try {
            $this->send(MockResponse::make('<html>Bad gateway</html>', 502));
            self::fail('Une exception était attendue.');
        } catch (ServerException $exception) {
            self::assertSame('<html>Bad gateway</html>', $exception->getMessage());
            self::assertSame('<html>Bad gateway</html>', $exception->responseBody());
            self::assertSame([], $exception->details());
        }
    }

    public function testALongBodyIsTruncated(): void
    {
        try {
            $this->send(MockResponse::make(str_repeat('é', 3_000), 502));
            self::fail('Une exception était attendue.');
        } catch (ServerException $exception) {
            self::assertLessThanOrEqual(2_000, strlen($exception->responseBody()));
            self::assertLessThanOrEqual(500, strlen($exception->getMessage()));
            self::assertTrue(mb_check_encoding($exception->responseBody(), 'UTF-8'));
        }
    }

    public function testARateLimitExceptionExposesRetryAfterAndRateLimitHeaders(): void
    {
        try {
            $this->send(MockResponse::make(['message' => 'Too Many Requests'], 429, [
                'Retry-After' => '2',
                'X-RateLimit-Remaining' => '0',
                'Set-Cookie' => 'session=secret',
            ]));
            self::fail('Une exception était attendue.');
        } catch (RateLimitException $exception) {
            self::assertSame(2, $exception->retryAfter());
            self::assertSame(['Retry-After' => '2', 'X-RateLimit-Remaining' => '0'], $exception->responseHeaders());
        }
    }

    public function testWithoutRetryAfterTheDelayComesFromTheRateLimitWindow(): void
    {
        try {
            $this->send(MockResponse::make(['message' => 'Too Many Requests'], 429, [
                'X-RateLimit-Reset' => (string) (time() + 30),
            ]));
            self::fail('Une exception était attendue.');
        } catch (RateLimitException $exception) {
            self::assertGreaterThanOrEqual(28, $exception->retryAfter());
            self::assertLessThanOrEqual(30, $exception->retryAfter());
        }
    }

    public function testARedirectExposesItsTarget(): void
    {
        try {
            $this->send(MockResponse::make('', 301, ['Location' => 'https://ailleurs.example.com/']));
            self::fail('Une exception était attendue.');
        } catch (RedirectException $exception) {
            self::assertSame('https://ailleurs.example.com/', $exception->location());
        }
    }

    public function testAnExceptionNeverCarriesTheCredentials(): void
    {
        foreach ([[Authentication::ApiKey, 'cle-api-secrete', ''], [Authentication::Alias, 'contact@example.com', 'mot-de-passe-secret']] as [$mode, $username, $password]) {
            try {
                $this->send(MockResponse::make(['message' => 'Invalid API credentials.'], 401), new ForwardEmailConnector($mode, $username, $password, maxRetries: 0));
                self::fail('Une exception était attendue.');
            } catch (ForwardEmailException $exception) {
                $state = self::ownState($exception);
                self::assertStringNotContainsString('cle-api-secrete', $state);
                self::assertStringNotContainsString('mot-de-passe-secret', $state);
                self::assertStringNotContainsString(base64_encode($username.':'.$password), $state);
            }
        }
    }

    public function testANetworkFailureBecomesAConnectionExceptionWithoutLeakingTheRequest(): void
    {
        $failure = MockResponse::make()->throw(
            static fn (PendingRequest $pendingRequest): FatalRequestException => new FatalRequestException(
                new \RuntimeException('cURL error 6: Could not resolve host'),
                $pendingRequest,
            ),
        );

        try {
            $this->send($failure);
            self::fail('Une exception était attendue.');
        } catch (ConnectionException $exception) {
            self::assertSame('cURL error 6: Could not resolve host', $exception->getMessage());
            self::assertSame(0, $exception->status());
            self::assertNull($exception->getPrevious());
            self::assertStringNotContainsString('cle-api-secrete', self::ownState($exception));
        }
    }

    public function testTheTraceOfAnHttpErrorStartsAtTheConnector(): void
    {
        try {
            $this->send(MockResponse::make(['message' => 'Not Found'], 404));
            self::fail('Une exception était attendue.');
        } catch (NotFoundException $exception) {
            $frames = array_map(
                static fn (array $frame): string => ($frame['class'] ?? '').'::'.$frame['function'],
                array_slice($exception->getTrace(), 0, 2),
            );

            self::assertSame([ForwardEmailException::class.'::detached', ForwardEmailConnector::class.'::send'], $frames);
            self::assertSame([], array_filter(
                $exception->getTrace(),
                static fn (array $frame): bool => str_starts_with($frame['class'] ?? '', 'Saloon\\') || str_contains($frame['file'] ?? '', '/saloonphp/'),
            ), 'La trace traverse Saloon.');
        }
    }

    public function testASuccessfulResponseDoesNotThrow(): void
    {
        $this->send(MockResponse::make(['ok' => true], 201));

        $this->expectNotToPerformAssertions();
    }

    /**
     * Ce que l'exception retient par elle-même, hors trace d'appel : les
     * arguments d'une trace dépendent de `zend.exception_ignore_args`, pas du
     * SDK. Toute propriété objet y apparaîtrait avec son contenu.
     */
    private static function ownState(ForwardEmailException $exception): string
    {
        $state = [];

        for ($class = new \ReflectionClass($exception); false !== $class && \Exception::class !== $class->getName(); $class = $class->getParentClass()) {
            foreach ($class->getProperties() as $property) {
                $state[$class->getName().'::'.$property->getName()] = $property->getValue($exception);
            }
        }

        return print_r($state, true).$exception->getMessage();
    }

    private function send(MockResponse $response, ?ForwardEmailConnector $connector = null): void
    {
        $connector ??= new ForwardEmailConnector(Authentication::ApiKey, 'cle-api-secrete', maxRetries: 0);
        $connector->withMockClient(new MockClient([$response]));
        $connector->send(new GetPing());
    }
}
