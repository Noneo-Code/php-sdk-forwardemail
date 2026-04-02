<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Tests\Dto;

use Noneo\Sdk\ForwardEmail\Dto\Contact\ContactDto;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

class ContactDtoTest extends TestCase
{
    #[Test]
    public function contact_dto_from_array_maps_all_properties(): void
    {
        $data = [
            'id' => 'contact_60d5f484f1a2c8b1',
            'uid' => '550e8400-e29b-41d4-a716-446655440000',
            'full_name' => 'John Doe',
            'content' => "BEGIN:VCARD\nVERSION:3.0\nFN:John Doe\nEND:VCARD",
            'etag' => '"a3f2b7c1d4e5"',
            'is_group' => false,
            'emails' => [['value' => 'john@example.com', 'type' => 'INTERNET']],
            'phone_numbers' => [['value' => '+1234567890', 'type' => 'CELL']],
            'created_at' => '2024-01-15T10:30:00.000Z',
            'updated_at' => '2024-02-20T08:15:00.000Z',
            'object' => 'contact',
        ];

        $dto = ContactDto::fromArray($data);

        $this->assertInstanceOf(ContactDto::class, $dto);
        $this->assertSame('contact_60d5f484f1a2c8b1', $dto->id);
        $this->assertSame('550e8400-e29b-41d4-a716-446655440000', $dto->uid);
        $this->assertSame('John Doe', $dto->full_name);
        $this->assertSame("BEGIN:VCARD\nVERSION:3.0\nFN:John Doe\nEND:VCARD", $dto->content);
        $this->assertSame('"a3f2b7c1d4e5"', $dto->etag);
        $this->assertFalse($dto->is_group);
        $this->assertSame([['value' => 'john@example.com', 'type' => 'INTERNET']], $dto->emails);
        $this->assertSame([['value' => '+1234567890', 'type' => 'CELL']], $dto->phone_numbers);
        $this->assertSame('2024-01-15T10:30:00.000Z', $dto->created_at);
        $this->assertSame('2024-02-20T08:15:00.000Z', $dto->updated_at);
        $this->assertSame('contact', $dto->object);
    }

    #[Test]
    public function contact_dto_from_array_handles_missing_optional_fields(): void
    {
        $data = [
            'id' => 'contact_60d5f484f1a2c8b1',
        ];

        $dto = ContactDto::fromArray($data);

        $this->assertSame('contact_60d5f484f1a2c8b1', $dto->id);
        $this->assertNull($dto->uid);
        $this->assertNull($dto->full_name);
        $this->assertNull($dto->content);
        $this->assertNull($dto->etag);
        $this->assertNull($dto->is_group);
        $this->assertNull($dto->emails);
        $this->assertNull($dto->phone_numbers);
        $this->assertNull($dto->created_at);
        $this->assertNull($dto->updated_at);
        $this->assertNull($dto->object);
    }
}
