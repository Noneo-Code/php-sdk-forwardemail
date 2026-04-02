<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Tests\Dto;

use Noneo\Sdk\ForwardEmail\Dto\Folder\FolderDto;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

class FolderDtoTest extends TestCase
{
    #[Test]
    public function folder_dto_from_array_maps_all_properties(): void
    {
        $data = [
            'id' => 'folder_60d5f484f1a2c8b1',
            'path' => 'INBOX/Projects',
            'name' => 'Projects',
            'parent' => 'INBOX',
            'uid_validity' => 1704067200,
            'uid_next' => 42,
            'modify_index' => 15,
            'subscribed' => true,
            'flags' => [],
            'retention' => null,
            'special_use' => null,
            'created_at' => '2024-01-15T10:30:00.000Z',
            'updated_at' => '2024-02-20T08:15:00.000Z',
            'object' => 'folder',
        ];

        $dto = FolderDto::fromArray($data);

        $this->assertInstanceOf(FolderDto::class, $dto);
        $this->assertSame('folder_60d5f484f1a2c8b1', $dto->id);
        $this->assertSame('INBOX/Projects', $dto->path);
        $this->assertSame('Projects', $dto->name);
        $this->assertSame('INBOX', $dto->parent);
        $this->assertSame(1704067200, $dto->uid_validity);
        $this->assertSame(42, $dto->uid_next);
        $this->assertSame(15, $dto->modify_index);
        $this->assertTrue($dto->subscribed);
        $this->assertSame([], $dto->flags);
        $this->assertNull($dto->retention);
        $this->assertNull($dto->special_use);
        $this->assertSame('2024-01-15T10:30:00.000Z', $dto->created_at);
        $this->assertSame('2024-02-20T08:15:00.000Z', $dto->updated_at);
        $this->assertSame('folder', $dto->object);
    }

    #[Test]
    public function folder_dto_from_array_handles_missing_optional_fields(): void
    {
        $data = [
            'id' => 'folder_60d5f484f1a2c8b1',
        ];

        $dto = FolderDto::fromArray($data);

        $this->assertSame('folder_60d5f484f1a2c8b1', $dto->id);
        $this->assertNull($dto->path);
        $this->assertNull($dto->name);
        $this->assertNull($dto->parent);
        $this->assertNull($dto->uid_validity);
        $this->assertNull($dto->uid_next);
        $this->assertNull($dto->modify_index);
        $this->assertNull($dto->subscribed);
        $this->assertNull($dto->flags);
        $this->assertNull($dto->retention);
        $this->assertNull($dto->special_use);
        $this->assertNull($dto->created_at);
        $this->assertNull($dto->updated_at);
        $this->assertNull($dto->object);
    }
}
