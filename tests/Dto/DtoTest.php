<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Tests\Dto;

use Noneo\Sdk\ForwardEmail\Dto\AliasDomainDto;
use Noneo\Sdk\ForwardEmail\Dto\AliasDto;
use Noneo\Sdk\ForwardEmail\Dto\DomainDto;
use PHPUnit\Framework\TestCase;

final class DtoTest extends TestCase
{
    public function testADocumentedPayloadIsMappedToCamelCaseTypedProperties(): void
    {
        $alias = AliasDto::fromArray([
            'id' => '683fbe4d5baef1b583a11e54',
            'name' => 'dupont',
            'is_enabled' => true,
            'has_recipient_verification' => false,
            'recipients' => ['dupont@example.org'],
            'labels' => ['podologue'],
            'retention' => 30,
            'created_at' => '2026-02-26T17:17:17.000Z',
            'updated_at' => null,
        ]);

        self::assertSame('683fbe4d5baef1b583a11e54', $alias->id);
        self::assertSame('dupont', $alias->name);
        self::assertTrue($alias->isEnabled);
        self::assertFalse($alias->hasRecipientVerification);
        self::assertSame(['dupont@example.org'], $alias->recipients);
        self::assertSame(['podologue'], $alias->labels);
        self::assertSame(30, $alias->retention);
        self::assertSame('2026-02-26T17:17:17+00:00', $alias->createdAt?->format(\DATE_ATOM));
        self::assertNull($alias->updatedAt);
    }

    public function testAnAbsentFieldIsNull(): void
    {
        $alias = AliasDto::fromArray([]);

        self::assertNull($alias->id);
        self::assertNull($alias->recipients);
        self::assertNull($alias->createdAt);
        self::assertSame([], $alias->raw);
    }

    public function testAnUnexpectedTypeBecomesNullWithoutThrowing(): void
    {
        $payload = ['name' => ['pas', 'une', 'chaîne'], 'is_enabled' => 'oui', 'created_at' => 'jamais', 'retention' => 1.5];

        $alias = AliasDto::fromArray($payload);

        self::assertNull($alias->name);
        self::assertNull($alias->isEnabled);
        self::assertNull($alias->createdAt);
        self::assertNull($alias->retention);
        self::assertSame($payload, $alias->raw);
    }

    public function testUndocumentedFieldsStayReachableThroughRaw(): void
    {
        $alias = AliasDto::fromArray(['id' => 'a1', 'champ_inconnu' => 42]);

        self::assertSame(42, $alias->raw['champ_inconnu']);
    }

    public function testNestedObjectsBecomeDtos(): void
    {
        $alias = AliasDto::fromArray([
            'id' => 'a1',
            'domain' => ['id' => 'd1', 'name' => 'example.com'],
        ]);

        self::assertInstanceOf(AliasDomainDto::class, $alias->domain);
        self::assertSame('example.com', $alias->domain->name);
    }

    public function testADtoCanBeBuiltByNameForFixtures(): void
    {
        $alias = new AliasDto(name: 'Fixture', recipients: ['a@example.org']);

        self::assertSame('Fixture', $alias->name);
        self::assertSame(['a@example.org'], $alias->recipients);
        self::assertNull($alias->id);
        self::assertSame([], $alias->raw);
    }

    public function testAnObjectIdOrADomainNameIsAString(): void
    {
        $domain = DomainDto::fromArray(['id' => 12345, 'name' => 'example.com', 'has_mx_record' => true]);

        self::assertSame('12345', $domain->id);
        self::assertTrue($domain->hasMxRecord);
    }
}
