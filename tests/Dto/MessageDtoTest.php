<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Tests\Dto;

use Noneo\Sdk\ForwardEmail\Dto\Message\MessageDto;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

class MessageDtoTest extends TestCase
{
    #[Test]
    public function message_dto_from_array_maps_all_properties(): void
    {
        $data = [
            'id' => 'msg_60d5f484f1a2c8b1',
            'root_id' => 'root_60d5f484f1a2c8b1',
            'folder_id' => 'folder_60d5f484f1a2c8b1',
            'folder_path' => 'INBOX',
            'thread_id' => 'thread_60d5f484f1a2c8b1',
            'header_message_id' => '<a1b2c3d4@example.com>',
            'is_unread' => true,
            'is_flagged' => false,
            'is_deleted' => false,
            'is_draft' => false,
            'is_junk' => false,
            'is_copied' => false,
            'is_encrypted' => false,
            'is_searchable' => true,
            'is_expired' => false,
            'has_attachment' => true,
            'retention_date' => null,
            'internal_date' => '2024-01-15T10:30:00.000Z',
            'header_date' => '2024-01-15T10:28:00.000Z',
            'subject' => 'Q1 Budget Proposal',
            'flags' => ['\\Recent'],
            'labels' => ['work', 'important'],
            'size' => 45320,
            'uid' => 42,
            'modseq' => 15,
            'created_at' => '2024-01-15T10:30:00.000Z',
            'updated_at' => '2024-01-15T10:30:00.000Z',
            'object' => 'message',
        ];

        $dto = MessageDto::fromArray($data);

        $this->assertInstanceOf(MessageDto::class, $dto);
        $this->assertSame('msg_60d5f484f1a2c8b1', $dto->id);
        $this->assertSame('root_60d5f484f1a2c8b1', $dto->root_id);
        $this->assertSame('folder_60d5f484f1a2c8b1', $dto->folder_id);
        $this->assertSame('INBOX', $dto->folder_path);
        $this->assertSame('thread_60d5f484f1a2c8b1', $dto->thread_id);
        $this->assertSame('<a1b2c3d4@example.com>', $dto->header_message_id);
        $this->assertTrue($dto->is_unread);
        $this->assertFalse($dto->is_flagged);
        $this->assertFalse($dto->is_deleted);
        $this->assertFalse($dto->is_draft);
        $this->assertFalse($dto->is_junk);
        $this->assertFalse($dto->is_copied);
        $this->assertFalse($dto->is_encrypted);
        $this->assertTrue($dto->is_searchable);
        $this->assertFalse($dto->is_expired);
        $this->assertTrue($dto->has_attachment);
        $this->assertNull($dto->retention_date);
        $this->assertSame('2024-01-15T10:30:00.000Z', $dto->internal_date);
        $this->assertSame('2024-01-15T10:28:00.000Z', $dto->header_date);
        $this->assertSame('Q1 Budget Proposal', $dto->subject);
        $this->assertSame(['\\Recent'], $dto->flags);
        $this->assertSame(['work', 'important'], $dto->labels);
        $this->assertSame(45320, $dto->size);
        $this->assertSame(42, $dto->uid);
        $this->assertSame(15, $dto->modseq);
        $this->assertSame('2024-01-15T10:30:00.000Z', $dto->created_at);
        $this->assertSame('2024-01-15T10:30:00.000Z', $dto->updated_at);
        $this->assertSame('message', $dto->object);
    }

    #[Test]
    public function message_dto_from_array_handles_missing_optional_fields(): void
    {
        $data = [
            'id' => 'msg_60d5f484f1a2c8b1',
        ];

        $dto = MessageDto::fromArray($data);

        $this->assertSame('msg_60d5f484f1a2c8b1', $dto->id);
        $this->assertNull($dto->root_id);
        $this->assertNull($dto->folder_id);
        $this->assertNull($dto->folder_path);
        $this->assertNull($dto->thread_id);
        $this->assertNull($dto->header_message_id);
        $this->assertNull($dto->is_unread);
        $this->assertNull($dto->is_flagged);
        $this->assertNull($dto->is_deleted);
        $this->assertNull($dto->is_draft);
        $this->assertNull($dto->is_junk);
        $this->assertNull($dto->is_copied);
        $this->assertNull($dto->is_encrypted);
        $this->assertNull($dto->is_searchable);
        $this->assertNull($dto->is_expired);
        $this->assertNull($dto->has_attachment);
        $this->assertNull($dto->retention_date);
        $this->assertNull($dto->internal_date);
        $this->assertNull($dto->header_date);
        $this->assertNull($dto->subject);
        $this->assertNull($dto->flags);
        $this->assertNull($dto->labels);
        $this->assertNull($dto->size);
        $this->assertNull($dto->uid);
        $this->assertNull($dto->modseq);
        $this->assertNull($dto->created_at);
        $this->assertNull($dto->updated_at);
        $this->assertNull($dto->object);
    }
}
