<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Tests\Testing;

use Noneo\Sdk\ForwardEmail\Authentication;
use Noneo\Sdk\ForwardEmail\Exception\AuthenticationMismatchException;
use Noneo\Sdk\ForwardEmail\Exception\NotFoundException;
use Noneo\Sdk\ForwardEmail\Exception\RateLimitException;
use Noneo\Sdk\ForwardEmail\Exception\ServerException;
use Noneo\Sdk\ForwardEmail\Testing\MockForwardEmail;
use Noneo\Sdk\ForwardEmail\Testing\UnexpectedRequestException;
use PHPUnit\Framework\AssertionFailedError;
use PHPUnit\Framework\TestCase;

final class MockForwardEmailTest extends TestCase
{
    public function testAResponseIsMatchedByMethodAndPath(): void
    {
        $mock = MockForwardEmail::create([
            'GET /v1/domains/example.com' => MockForwardEmail::json(['id' => 'd1', 'name' => 'example.com']),
        ]);

        $domain = $mock->forwardEmail()->domains()->getDomain('example.com');

        self::assertSame('example.com', $domain->name);
        $mock->assertSent('GET', '/v1/domains/example.com');
    }

    public function testAPathMayUseWildcards(): void
    {
        $mock = MockForwardEmail::create([
            'DELETE /v1/domains/*/aliases/*' => MockForwardEmail::json(['message' => 'ok']),
        ]);

        $mock->forwardEmail()->aliases()->deleteAlias('example.com', 'a1');

        $mock->assertSent('DELETE', '/v1/domains/example.com/aliases/a1');
        $mock->assertSent('DELETE', '/v1/domains/*/aliases/*');
    }

    public function testResponsesWithoutKeysAreServedInOrder(): void
    {
        $mock = MockForwardEmail::create([
            MockForwardEmail::json(['name' => 'Première']),
            MockForwardEmail::json(['name' => 'Seconde']),
        ]);
        $forwardEmail = $mock->forwardEmail();

        self::assertSame('Première', $forwardEmail->aliases()->getAlias('example.com', 'a1')->name);
        self::assertSame('Seconde', $forwardEmail->aliases()->getAlias('example.com', 'a1')->name);
    }

    public function testBothClientsShareTheSameDouble(): void
    {
        $mock = MockForwardEmail::create([
            'GET /v1/contacts' => MockForwardEmail::json([['id' => 'c1']]),
            'GET /v1/domains' => MockForwardEmail::json([['id' => 'd1']]),
        ]);

        self::assertSame(Authentication::Alias, $mock->forwardEmailAlias()->authentication());
        self::assertCount(1, $mock->forwardEmailAlias()->contacts()->listContacts());
        self::assertCount(1, $mock->forwardEmail()->domains()->listDomains());
        self::assertCount(2, $mock->requests());
    }

    public function testTheAuthenticationGuardAppliesAndNothingIsRecorded(): void
    {
        $mock = MockForwardEmail::create(['GET /v1/contacts' => MockForwardEmail::json([])]);

        try {
            $mock->forwardEmail()->contacts()->listContacts();
            self::fail('Une exception était attendue.');
        } catch (AuthenticationMismatchException) {
            $mock->assertNothingSent();
        }
    }

    public function testAnErrorResponseRaisesTheSdkException(): void
    {
        $mock = MockForwardEmail::create([
            'GET /v1/domains/*/aliases/*' => MockForwardEmail::error(404, ['statusCode' => 404, 'error' => 'Not Found', 'message' => 'Alias does not exist.']),
        ]);

        $this->expectException(NotFoundException::class);
        $this->expectExceptionMessage('Alias does not exist.');

        $mock->forwardEmail()->aliases()->getAlias('example.com', 'inconnu');
    }

    public function testAnErrorMayCarryAPlainTextBody(): void
    {
        $mock = MockForwardEmail::create(['GET /v1/domains' => MockForwardEmail::error(502, '<html>Bad gateway</html>')]);

        $this->expectException(ServerException::class);
        $this->expectExceptionMessage('Bad gateway');

        $mock->forwardEmail()->domains()->listDomains();
    }

    public function testAnErrorMayCarryHeaders(): void
    {
        $mock = MockForwardEmail::create(['GET /v1/domains' => MockForwardEmail::error(429, ['message' => 'Too Many Requests'], ['Retry-After' => '30'])]);

        try {
            $mock->forwardEmail()->domains()->listDomains();
            self::fail('Une exception était attendue.');
        } catch (RateLimitException $exception) {
            self::assertSame(30, $exception->retryAfter());
        }
    }

    public function testARequestWithoutAMatchingResponseIsRefused(): void
    {
        $mock = MockForwardEmail::create(['GET /v1/domains' => MockForwardEmail::json([])]);

        $this->expectException(UnexpectedRequestException::class);
        $this->expectExceptionMessage('GET /v1/emails/limit');

        $mock->forwardEmail()->emails()->getEmailLimit();
    }

    public function testAnExhaustedQueueRefusesTheNextRequest(): void
    {
        $mock = MockForwardEmail::create([MockForwardEmail::json([])]);
        $forwardEmail = $mock->forwardEmail();
        $forwardEmail->domains()->listDomains();

        $this->expectException(UnexpectedRequestException::class);

        $forwardEmail->domains()->listDomains();
    }

    public function testSequentialAndKeyedResponsesCannotBeMixed(): void
    {
        $this->expectException(\LogicException::class);

        MockForwardEmail::create([MockForwardEmail::json([]), 'GET /v1/domains' => MockForwardEmail::json([])]);
    }

    public function testAKeyMustNameAMethodAndAPath(): void
    {
        $this->expectException(\LogicException::class);

        MockForwardEmail::create(['/v1/domains' => MockForwardEmail::json([])]);
    }

    public function testAssertSentFailsWhenNothingMatches(): void
    {
        $mock = MockForwardEmail::create(['GET /v1/domains' => MockForwardEmail::json([])]);
        $mock->forwardEmail()->domains()->listDomains();

        $this->expectException(AssertionFailedError::class);

        $mock->assertSent('DELETE', '/v1/domains');
    }

    public function testAssertNotSentAndAssertNothingSent(): void
    {
        $mock = MockForwardEmail::create(['GET /v1/domains' => MockForwardEmail::json([])]);

        $mock->assertNothingSent();
        $mock->assertNotSent('GET', '/v1/domains');

        $mock->forwardEmail()->domains()->listDomains();

        $this->expectException(AssertionFailedError::class);

        $mock->assertNotSent('GET', '/v1/domains');
    }

    public function testAssertNothingElseSentRevealsUndescribedCalls(): void
    {
        $mock = MockForwardEmail::create([
            'GET /v1/domains' => MockForwardEmail::json([]),
            'GET /v1/emails/limit' => MockForwardEmail::json(['count' => 1, 'limit' => 300]),
        ]);
        $forwardEmail = $mock->forwardEmail();
        $forwardEmail->domains()->listDomains();
        $forwardEmail->emails()->getEmailLimit();

        $mock->assertSent('GET', '/v1/domains');

        $this->expectException(AssertionFailedError::class);
        $this->expectExceptionMessage('GET /v1/emails/limit');

        $mock->assertNothingElseSent();
    }

    public function testRecordedRequestsExposeQueryAndBody(): void
    {
        $mock = MockForwardEmail::create([
            'PUT /v1/domains/example.com/aliases/a1' => MockForwardEmail::json(['id' => 'a1']),
        ]);

        $mock->forwardEmail()->aliases()->updateAlias(
            domainId: 'example.com',
            aliasId: 'a1',
            recipients: ['nouveau@example.org'],
            isEnabled: true,
        );

        $requests = $mock->requests();
        self::assertCount(1, $requests);
        self::assertSame('PUT', $requests[0]->method);
        self::assertSame('/v1/domains/example.com/aliases/a1', $requests[0]->path);
        self::assertSame([], $requests[0]->query);
        self::assertSame(['recipients' => ['nouveau@example.org'], 'is_enabled' => true], $requests[0]->body);
    }

    public function testTheMockNeverRetries(): void
    {
        $mock = MockForwardEmail::create(['GET /v1/domains' => MockForwardEmail::error(429, ['message' => 'Too Many Requests'])]);
        $forwardEmail = $mock->forwardEmail();
        $start = microtime(true);

        for ($i = 0; $i < 30; ++$i) {
            try {
                $forwardEmail->domains()->listDomains();
            } catch (\Throwable) {
            }
        }

        self::assertCount(30, $mock->requests());
        self::assertLessThan(1.0, microtime(true) - $start);
    }
}
