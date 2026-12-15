<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Tests\Http;

use GuzzleHttp\RequestOptions;
use Noneo\Sdk\ForwardEmail\Authentication;
use Noneo\Sdk\ForwardEmail\ForwardEmail;
use Noneo\Sdk\ForwardEmail\Http\Connector\ForwardEmailConnector;
use Noneo\Sdk\ForwardEmail\Tests\Support\GetPing;
use PHPUnit\Framework\TestCase;
use Saloon\Http\Faking\MockClient;
use Saloon\Http\Faking\MockResponse;
use Saloon\Http\PendingRequest;

final class ForwardEmailConnectorTest extends TestCase
{
    public function testAnApiKeyIsSentAsTheBasicUsernameWithAnEmptyPassword(): void
    {
        $pending = $this->sendPing(new ForwardEmail('cle-api'));

        self::assertSame('Basic '.base64_encode('cle-api:'), $pending->headers()->get('Authorization'));
    }

    public function testAliasCredentialsAreSentAsBasicAuth(): void
    {
        $pending = $this->sendPing(ForwardEmail::alias('contact@example.com', 'mot-de-passe'));

        self::assertSame('Basic '.base64_encode('contact@example.com:mot-de-passe'), $pending->headers()->get('Authorization'));
    }

    public function testTheClientKnowsItsAuthentication(): void
    {
        self::assertSame(Authentication::ApiKey, (new ForwardEmail('cle-api'))->authentication());
        self::assertSame(Authentication::Alias, ForwardEmail::alias('contact@example.com', 'mot-de-passe')->authentication());
    }

    public function testItTargetsTheForwardEmailApi(): void
    {
        $pending = $this->sendPing(new ForwardEmail('cle-api'));

        self::assertSame('https://api.forwardemail.net/ping', $pending->getUrl());
    }

    public function testAnEmptyApiKeyIsRefused(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('Clé d\'API');

        new ForwardEmail(' ');
    }

    public function testAnEmptyAliasUsernameIsRefused(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('Adresse d\'alias');

        ForwardEmail::alias('', 'mot-de-passe');
    }

    public function testAnEmptyAliasPasswordIsRefused(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('Mot de passe d\'alias');

        ForwardEmail::alias('contact@example.com', '');
    }

    public function testItAlwaysAsksForJson(): void
    {
        $pending = $this->sendPing(new ForwardEmail('cle-api'));

        self::assertSame('application/json', $pending->headers()->get('Accept'));
    }

    public function testItIdentifiesItself(): void
    {
        $pending = $this->sendPing(new ForwardEmail('cle-api'));

        self::assertSame('noneo-sdk-forwardemail/'.ForwardEmail::VERSION, $pending->headers()->get('User-Agent'));
    }

    public function testItNeverFollowsRedirects(): void
    {
        $pending = $this->sendPing(new ForwardEmail('cle-api'));

        self::assertFalse($pending->config()->get(RequestOptions::ALLOW_REDIRECTS));
    }

    public function testItAppliesDefaultTimeouts(): void
    {
        $pending = $this->sendPing(new ForwardEmail('cle-api'));

        self::assertSame(60.0, $pending->config()->get(RequestOptions::TIMEOUT));
        self::assertSame(10.0, $pending->config()->get(RequestOptions::CONNECT_TIMEOUT));
    }

    public function testTimeoutsCanBeOverriddenInBothModes(): void
    {
        foreach ([new ForwardEmail('cle-api', requestTimeout: 5.0, connectTimeout: 2.0), ForwardEmail::alias('a@example.com', 'x', requestTimeout: 5.0, connectTimeout: 2.0)] as $forwardEmail) {
            $pending = $this->sendPing($forwardEmail);

            self::assertSame(5.0, $pending->config()->get(RequestOptions::TIMEOUT));
            self::assertSame(2.0, $pending->config()->get(RequestOptions::CONNECT_TIMEOUT));
        }
    }

    public function testThePaginationHeadersOfTheLastResponseAreKept(): void
    {
        $connector = new ForwardEmailConnector(Authentication::ApiKey, 'cle-api');
        $connector->withMockClient(new MockClient([
            MockResponse::make([], 200, ['X-Page-Count' => '3', 'X-Item-Count' => '25', 'Set-Cookie' => 'secret']),
            MockResponse::make([]),
        ]));

        $connector->send(new GetPing());
        self::assertSame(['X-Page-Count' => '3', 'X-Item-Count' => '25'], $connector->pagination());

        $connector->send(new GetPing());
        self::assertSame([], $connector->pagination());
    }

    private function sendPing(ForwardEmail $forwardEmail): PendingRequest
    {
        $mockClient = new MockClient([MockResponse::make(['ok' => true])]);
        $connector = $forwardEmail->connector();
        $connector->withMockClient($mockClient);
        $connector->send(new GetPing());

        $pending = $mockClient->getLastPendingRequest();
        self::assertInstanceOf(PendingRequest::class, $pending);

        return $pending;
    }
}
