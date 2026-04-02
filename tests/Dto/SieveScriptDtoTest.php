<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Tests\Dto;

use Noneo\Sdk\ForwardEmail\Dto\SieveScript\SieveScriptDto;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

class SieveScriptDtoTest extends TestCase
{
    #[Test]
    public function sieve_script_dto_from_array_maps_all_properties(): void
    {
        $data = [
            'id' => '66a1b2c3d4e5f60017abcdef',
            'name' => 'Redirect billing emails',
            'content' => 'require ["fileinto"];\nif header :contains "From" "billing" {\n  fileinto "Invoices";\n}',
            'alias' => '66a1b2c3d4e5f60017abc001',
            'is_active' => true,
            'priority' => 0,
            'created_at' => '2024-01-15T10:30:00.000Z',
            'updated_at' => '2024-01-20T14:22:00.000Z',
            'object' => 'sieve_script',
        ];

        $dto = SieveScriptDto::fromArray($data);

        $this->assertInstanceOf(SieveScriptDto::class, $dto);
        $this->assertSame('66a1b2c3d4e5f60017abcdef', $dto->id);
        $this->assertSame('Redirect billing emails', $dto->name);
        $this->assertSame('require ["fileinto"];\nif header :contains "From" "billing" {\n  fileinto "Invoices";\n}', $dto->content);
        $this->assertSame('66a1b2c3d4e5f60017abc001', $dto->alias);
        $this->assertTrue($dto->is_active);
        $this->assertSame(0, $dto->priority);
        $this->assertSame('2024-01-15T10:30:00.000Z', $dto->created_at);
        $this->assertSame('2024-01-20T14:22:00.000Z', $dto->updated_at);
        $this->assertSame('sieve_script', $dto->object);
    }

    #[Test]
    public function sieve_script_dto_from_array_handles_missing_optional_fields(): void
    {
        $data = [
            'id' => '66a1b2c3d4e5f60017abcdef',
        ];

        $dto = SieveScriptDto::fromArray($data);

        $this->assertSame('66a1b2c3d4e5f60017abcdef', $dto->id);
        $this->assertNull($dto->name);
        $this->assertNull($dto->content);
        $this->assertNull($dto->alias);
        $this->assertNull($dto->is_active);
        $this->assertNull($dto->priority);
        $this->assertNull($dto->created_at);
        $this->assertNull($dto->updated_at);
        $this->assertNull($dto->object);
    }
}
