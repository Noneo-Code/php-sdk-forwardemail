<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Tests\Resource;

use Noneo\Sdk\ForwardEmail\Dto\AliasDto;
use Noneo\Sdk\ForwardEmail\Dto\MessageDto;
use Noneo\Sdk\ForwardEmail\Exception\AuthenticationMismatchException;
use Noneo\Sdk\ForwardEmail\Exception\NotFoundException;
use Noneo\Sdk\ForwardEmail\Testing\MockForwardEmail;
use PHPUnit\Framework\TestCase;

/**
 * Comportements de bout en bout du code généré, sur quelques endpoints
 * représentatifs ; la couverture exhaustive est dans `SpecConformityTest`.
 */
final class ResourcesTest extends TestCase
{
    public function testCreatingAnAliasSendsSnakeCaseFieldsAndReturnsItsDto(): void
    {
        $mock = MockForwardEmail::create([
            'POST /v1/domains/example.com/aliases' => MockForwardEmail::json(['id' => 'a1', 'name' => 'dupont', 'recipients' => ['dupont@example.org']]),
        ]);

        $alias = $mock->forwardEmail()->aliases()->createAlias(
            domainId: 'example.com',
            name: 'dupont',
            recipients: ['dupont@example.org'],
            hasRecipientVerification: false,
            description: null,
        );

        self::assertSame('a1', $alias->id);
        self::assertSame(
            ['name' => 'dupont', 'recipients' => ['dupont@example.org'], 'has_recipient_verification' => false],
            $mock->requests()[0]->body,
        );
    }

    public function testAListBecomesAListOfDtos(): void
    {
        $mock = MockForwardEmail::create([
            'GET /v1/domains/example.com/aliases' => MockForwardEmail::json([['id' => 'a1', 'name' => 'dupont'], ['id' => 'a2', 'name' => 'dupont2']]),
        ]);

        $aliases = $mock->forwardEmail()->aliases()->listAliases(domainId: 'example.com', name: 'dupont');

        self::assertCount(2, $aliases);
        self::assertInstanceOf(AliasDto::class, $aliases[1]);
        self::assertSame('dupont2', $aliases[1]->name);
        self::assertSame(['name' => 'dupont'], $mock->requests()[0]->query);
    }

    public function testADeletionReturnsTheDecodedConfirmation(): void
    {
        $mock = MockForwardEmail::create([
            'DELETE /v1/domains/example.com/aliases/a1' => MockForwardEmail::json(['message' => 'Alias supprimé.']),
        ]);

        self::assertSame(['message' => 'Alias supprimé.'], $mock->forwardEmail()->aliases()->deleteAlias('example.com', 'a1'));
    }

    public function testAMissingAliasRaisesNotFound(): void
    {
        $mock = MockForwardEmail::create([
            'DELETE /v1/domains/example.com/aliases/*' => MockForwardEmail::error(404, ['statusCode' => 404, 'error' => 'Not Found', 'message' => 'Alias does not exist.']),
        ]);

        $this->expectException(NotFoundException::class);
        $this->expectExceptionMessage('Alias does not exist.');

        $mock->forwardEmail()->aliases()->deleteAlias('example.com', 'inconnu');
    }

    public function testATextResponseIsReturnedAsIs(): void
    {
        $mock = MockForwardEmail::create([
            'GET /v1/domains/example.com/verify-records' => MockForwardEmail::text('Domain records verified successfully.'),
        ]);

        self::assertSame('Domain records verified successfully.', $mock->forwardEmail()->domains()->verifyRecords('example.com'));
    }

    public function testAMessageIsDecodedAsJsonOrReturnedAsRawEml(): void
    {
        $eml = "From: a@example.com\r\nSubject: Bonjour\r\n\r\nCorps";
        $mock = MockForwardEmail::create([
            MockForwardEmail::json(['id' => 'm1', 'subject' => 'Bonjour']),
            MockForwardEmail::text($eml),
        ]);
        $mailbox = $mock->forwardEmailAlias();

        self::assertSame(['id' => 'm1', 'subject' => 'Bonjour'], $mailbox->messages()->getMessage('m1'));
        self::assertSame($eml, $mailbox->messages()->getMessage('m1', eml: true));
        self::assertSame(['eml' => 'true'], $mock->requests()[1]->query);
    }

    public function testBooleanAndDateFiltersAreSpelledOut(): void
    {
        $mock = MockForwardEmail::create(['GET /v1/messages' => MockForwardEmail::json([['id' => 'm1']])]);

        $messages = $mock->forwardEmailAlias()->messages()->listMessages(
            folder: 'INBOX',
            isUnread: true,
            hasAttachments: false,
            since: new \DateTimeImmutable('2026-10-01T00:00:00+02:00'),
            lightweight: true,
        );

        self::assertInstanceOf(MessageDto::class, $messages[0]);
        self::assertSame(
            ['folder' => 'INBOX', 'is_unread' => 'true', 'has_attachments' => 'false', 'since' => '2026-09-30T22:00:00Z', 'lightweight' => 'true'],
            $mock->requests()[0]->query,
        );
    }

    public function testANoContentResponseReturnsNothing(): void
    {
        $mock = MockForwardEmail::create(['DELETE /v1/push-tokens/t1' => MockForwardEmail::json([], 204)]);

        $mock->forwardEmail()->pushTokens()->deletePushToken('t1');

        $mock->assertSent('DELETE', '/v1/push-tokens/t1');
    }

    public function testPathParametersAreUrlEncoded(): void
    {
        $mock = MockForwardEmail::create(['GET /v1/folders/*' => MockForwardEmail::json(['id' => 'f1'])]);

        $mock->forwardEmailAlias()->folders()->getFolder('INBOX/Factures');

        self::assertSame('/v1/folders/INBOX%2FFactures', $mock->requests()[0]->path);
    }

    public function testTheSameClientServesEveryOperationItsAuthenticationAllows(): void
    {
        $mock = MockForwardEmail::create([
            'GET /v1/account' => MockForwardEmail::json(['object' => 'alias', 'storage_used' => 512]),
            'POST /v1/emails' => MockForwardEmail::json(['message' => 'Queued']),
        ]);
        $mailbox = $mock->forwardEmailAlias('contact@example.com');

        self::assertSame(512, $mailbox->accounts()->getAccount()['storage_used'] ?? null);
        self::assertSame(['message' => 'Queued'], $mailbox->emails()->createEmail(from: 'contact@example.com', to: 'a@example.org', subject: 'Bonjour', text: 'Corps'));

        $this->expectException(AuthenticationMismatchException::class);

        $mailbox->emails()->listEmails();
    }
}
