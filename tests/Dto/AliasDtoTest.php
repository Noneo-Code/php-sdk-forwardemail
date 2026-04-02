<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Tests\Dto;

use Noneo\Sdk\ForwardEmail\Dto\Alias\AliasDto;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

class AliasDtoTest extends TestCase
{
    #[Test]
    public function alias_dto_from_array_maps_all_properties(): void
    {
        $data = [
            'user' => ['email' => 'admin@example.com', 'display_name' => 'Admin User', 'id' => '5efabd39a1b2c3d4e5f6a7b8'],
            'domain' => ['name' => 'example.com', 'id' => '5e3c0550a1b2c3d4e5f6a7b8'],
            'name' => 'info',
            'labels' => ['business'],
            'is_enabled' => true,
            'has_recipient_verification' => false,
            'verified_recipients' => ['forward@personal.com'],
            'pending_recipients' => [],
            'recipients' => ['forward@personal.com'],
            'id' => '62fa3dc1a2b3c4d5e6f7a8b9',
            'object' => 'alias',
            'created_at' => '2024-01-15T10:30:00.000Z',
            'updated_at' => '2024-02-20T08:15:00.000Z',
            'storage_location' => 'us-east-1',
            'has_imap' => true,
        ];

        $dto = AliasDto::fromArray($data);

        $this->assertInstanceOf(AliasDto::class, $dto);
        $this->assertSame('62fa3dc1a2b3c4d5e6f7a8b9', $dto->id);
        $this->assertSame('info', $dto->name);
        $this->assertSame(['name' => 'example.com', 'id' => '5e3c0550a1b2c3d4e5f6a7b8'], $dto->domain);
        $this->assertSame(['email' => 'admin@example.com', 'display_name' => 'Admin User', 'id' => '5efabd39a1b2c3d4e5f6a7b8'], $dto->user);
        $this->assertSame(['business'], $dto->labels);
        $this->assertTrue($dto->is_enabled);
        $this->assertFalse($dto->has_recipient_verification);
        $this->assertSame(['forward@personal.com'], $dto->verified_recipients);
        $this->assertSame([], $dto->pending_recipients);
        $this->assertSame(['forward@personal.com'], $dto->recipients);
        $this->assertSame('alias', $dto->object);
        $this->assertSame('2024-01-15T10:30:00.000Z', $dto->created_at);
        $this->assertSame('2024-02-20T08:15:00.000Z', $dto->updated_at);
        $this->assertSame('us-east-1', $dto->storage_location);
        $this->assertTrue($dto->has_imap);
    }

    #[Test]
    public function alias_dto_from_array_handles_missing_optional_fields(): void
    {
        $data = [
            'id' => '62fa3dc1a2b3c4d5e6f7a8b9',
        ];

        $dto = AliasDto::fromArray($data);

        $this->assertSame('62fa3dc1a2b3c4d5e6f7a8b9', $dto->id);
        $this->assertNull($dto->name);
        $this->assertNull($dto->domain);
        $this->assertNull($dto->user);
        $this->assertNull($dto->labels);
        $this->assertNull($dto->is_enabled);
        $this->assertNull($dto->has_recipient_verification);
        $this->assertNull($dto->verified_recipients);
        $this->assertNull($dto->pending_recipients);
        $this->assertNull($dto->recipients);
        $this->assertNull($dto->object);
        $this->assertNull($dto->storage_location);
        $this->assertNull($dto->has_imap);
        $this->assertNull($dto->created_at);
        $this->assertNull($dto->updated_at);
    }
}
