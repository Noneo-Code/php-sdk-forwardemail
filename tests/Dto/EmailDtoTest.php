<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Tests\Dto;

use Noneo\Sdk\ForwardEmail\Dto\Email\EmailDto;
use Noneo\Sdk\ForwardEmail\Dto\Email\EmailLimitDto;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

class EmailDtoTest extends TestCase
{
    #[Test]
    public function email_dto_from_array_maps_all_properties(): void
    {
        $data = [
            'id' => '683fbe4d5baef1b583a11e54',
            'object' => 'email',
            'status' => 'sent',
            'domain' => '5efae85d1a2b3c4d5e6f7a8b',
            'subject' => 'Invoice #12345',
            'messageId' => 'a1b2c3d4-e5f6-7890-abcd-ef1234567890@forwardemail.net',
            'date' => '2024-01-15T15:30:00.000Z',
            'accepted' => ['recipient@example.com'],
            'hard_bounces' => [],
            'soft_bounces' => [],
            'is_bounce' => false,
            'is_redacted' => true,
            'created_at' => '2024-01-15T15:30:29.138Z',
            'updated_at' => '2024-01-15T15:30:33.847Z',
            'link' => 'https://forwardemail.net/my-account/emails/683fbe4d5baef1b583a11e54',
        ];

        $dto = EmailDto::fromArray($data);

        $this->assertInstanceOf(EmailDto::class, $dto);
        $this->assertSame('683fbe4d5baef1b583a11e54', $dto->id);
        $this->assertSame('email', $dto->object);
        $this->assertSame('sent', $dto->status);
        $this->assertSame('5efae85d1a2b3c4d5e6f7a8b', $dto->domain);
        $this->assertSame('Invoice #12345', $dto->subject);
        $this->assertSame('a1b2c3d4-e5f6-7890-abcd-ef1234567890@forwardemail.net', $dto->messageId);
        $this->assertSame('2024-01-15T15:30:00.000Z', $dto->date);
        $this->assertSame(['recipient@example.com'], $dto->accepted);
        $this->assertSame([], $dto->hard_bounces);
        $this->assertSame([], $dto->soft_bounces);
        $this->assertFalse($dto->is_bounce);
        $this->assertTrue($dto->is_redacted);
        $this->assertSame('2024-01-15T15:30:29.138Z', $dto->created_at);
        $this->assertSame('2024-01-15T15:30:33.847Z', $dto->updated_at);
        $this->assertSame('https://forwardemail.net/my-account/emails/683fbe4d5baef1b583a11e54', $dto->link);
    }

    #[Test]
    public function email_dto_from_array_handles_missing_optional_fields(): void
    {
        $data = [
            'id' => '683fbe4d5baef1b583a11e54',
        ];

        $dto = EmailDto::fromArray($data);

        $this->assertSame('683fbe4d5baef1b583a11e54', $dto->id);
        $this->assertNull($dto->object);
        $this->assertNull($dto->status);
        $this->assertNull($dto->domain);
        $this->assertNull($dto->subject);
        $this->assertNull($dto->messageId);
        $this->assertNull($dto->date);
        $this->assertNull($dto->accepted);
        $this->assertNull($dto->hard_bounces);
        $this->assertNull($dto->soft_bounces);
        $this->assertNull($dto->is_bounce);
        $this->assertNull($dto->is_redacted);
        $this->assertNull($dto->created_at);
        $this->assertNull($dto->updated_at);
        $this->assertNull($dto->link);
    }

    #[Test]
    public function email_limit_dto_from_array_maps_all_properties(): void
    {
        $data = [
            'count' => 47,
            'limit' => 300,
        ];

        $dto = EmailLimitDto::fromArray($data);

        $this->assertInstanceOf(EmailLimitDto::class, $dto);
        $this->assertSame(47, $dto->count);
        $this->assertSame(300, $dto->limit);
    }
}
