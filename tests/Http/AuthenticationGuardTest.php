<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Tests\Http;

use Noneo\Sdk\ForwardEmail\Authentication;
use Noneo\Sdk\ForwardEmail\Exception\AuthenticationMismatchException;
use Noneo\Sdk\ForwardEmail\Exception\ForwardEmailException;
use Noneo\Sdk\ForwardEmail\ForwardEmail;
use Noneo\Sdk\ForwardEmail\Requests\Accounts\GetAccount;
use Noneo\Sdk\ForwardEmail\Requests\Aliases\GenerateAliasPassword;
use Noneo\Sdk\ForwardEmail\Requests\Contacts\ListContacts;
use Noneo\Sdk\ForwardEmail\Requests\Domains\ListDomains;
use Noneo\Sdk\ForwardEmail\Requests\Invites\AcceptInvite;
use Noneo\Sdk\ForwardEmail\Tests\Support\AliasOnlyPing;
use Noneo\Sdk\ForwardEmail\Tests\Support\CombinedPing;
use Noneo\Sdk\ForwardEmail\Tests\Support\GetPing;
use PHPUnit\Framework\TestCase;
use Saloon\Http\Faking\MockClient;
use Saloon\Http\Faking\MockResponse;
use Saloon\Http\PendingRequest;
use Saloon\Http\Request;

/**
 * Le connecteur lit la constante `SECURITY` de chaque requête générée et
 * refuse, avant tout envoi, une opération qui n'accepte pas l'authentification
 * du client.
 */
final class AuthenticationGuardTest extends TestCase
{
    public function testAnAliasOnlyOperationIsRefusedToAnApiKeyClientBeforeAnythingIsSent(): void
    {
        $mockClient = new MockClient([MockResponse::make([])]);

        try {
            $this->send(new ForwardEmail('cle-api'), new ListContacts(), $mockClient);
            self::fail('Une exception était attendue.');
        } catch (AuthenticationMismatchException $exception) {
            $mockClient->assertNothingSent();
            self::assertSame(0, $exception->status());
            self::assertSame('contacts()->listContacts()', $exception->operation());
            self::assertSame(Authentication::ApiKey, $exception->authentication());
            self::assertSame([Authentication::Alias], $exception->acceptedAuthentications());
            self::assertSame(
                'contacts()->listContacts() exige des identifiants d\'alias, or ce client est authentifié par clé d\'API : créez-le avec ForwardEmail::alias($username, $password). Rien n\'a été envoyé.',
                $exception->getMessage(),
            );
        }
    }

    public function testAnApiKeyOnlyOperationIsRefusedToAnAliasClient(): void
    {
        $mockClient = new MockClient([MockResponse::make([])]);

        try {
            $this->send(ForwardEmail::alias('contact@example.com', 'mot-de-passe'), new ListDomains(), $mockClient);
            self::fail('Une exception était attendue.');
        } catch (AuthenticationMismatchException $exception) {
            $mockClient->assertNothingSent();
            self::assertSame([Authentication::ApiKey], $exception->acceptedAuthentications());
            self::assertStringContainsString('domains()->listDomains() exige une clé d\'API', $exception->getMessage());
            self::assertStringContainsString('new ForwardEmail($apiKey)', $exception->getMessage());
        }
    }

    public function testTheRefusalIsAForwardEmailException(): void
    {
        $this->expectException(ForwardEmailException::class);

        $this->send(new ForwardEmail('cle-api'), new AliasOnlyPing(), new MockClient([MockResponse::make([])]));
    }

    public function testAnOperationAcceptingBothAuthenticationsPassesForBothClients(): void
    {
        foreach ([new ForwardEmail('cle-api'), ForwardEmail::alias('contact@example.com', 'mot-de-passe')] as $forwardEmail) {
            $mockClient = new MockClient([MockResponse::make(['id' => 'x'])]);

            $this->send($forwardEmail, new GetAccount(), $mockClient);

            $mockClient->assertSentCount(1);
        }
    }

    public function testAnOperationWithoutDeclaredSecurityIsSentWithTheClientCredentials(): void
    {
        self::assertSame([], GenerateAliasPassword::SECURITY);
        $mockClient = new MockClient([MockResponse::make(['username' => 'a', 'password' => 'b'])]);

        $this->send(new ForwardEmail('cle-api'), new GenerateAliasPassword('example.com', 'alias_1'), $mockClient);

        $pending = $mockClient->getLastPendingRequest();
        self::assertInstanceOf(PendingRequest::class, $pending);
        self::assertSame('Basic '.base64_encode('cle-api:'), $pending->headers()->get('Authorization'));
    }

    public function testARequestWithoutSecurityConstantIsNotGuarded(): void
    {
        $mockClient = new MockClient([MockResponse::make([])]);

        $this->send(ForwardEmail::alias('contact@example.com', 'mot-de-passe'), new GetPing(), $mockClient);

        $mockClient->assertSentCount(1);
    }

    public function testACombinedAlternativeIsNeverSatisfiedByASingleScheme(): void
    {
        try {
            $this->send(new ForwardEmail('cle-api'), new CombinedPing(), new MockClient([MockResponse::make([])]));
            self::fail('Une exception était attendue.');
        } catch (AuthenticationMismatchException $exception) {
            self::assertSame('CombinedPing', $exception->operation());
            self::assertSame([Authentication::ApiKey, Authentication::Alias], $exception->acceptedAuthentications());
        }
    }

    public function testTheRefusalNeverQuotesTheResolvedPath(): void
    {
        try {
            $this->send(ForwardEmail::alias('contact@example.com', 'mot-de-passe'), new AcceptInvite('example.com', 'jeton-invitation-secret'), new MockClient([MockResponse::make('')]));
            self::fail('Une exception était attendue.');
        } catch (AuthenticationMismatchException $exception) {
            self::assertSame('invites()->acceptInvite()', $exception->operation());
            self::assertStringNotContainsString('jeton-invitation-secret', $exception->getMessage().print_r($exception->details(), true));
        }
    }

    private function send(ForwardEmail $forwardEmail, Request $request, MockClient $mockClient): void
    {
        $connector = $forwardEmail->connector();
        $connector->withMockClient($mockClient);
        $connector->send($request);
    }
}
