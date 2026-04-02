<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Tests\Resource;

use Noneo\Sdk\ForwardEmail\Dto\SieveScript\SieveScriptDto;
use Noneo\Sdk\ForwardEmail\ForwardEmailAlias;
use Noneo\Sdk\ForwardEmail\Requests\AliasSieveScripts\ActivateAliasSieveScript;
use Noneo\Sdk\ForwardEmail\Requests\AliasSieveScripts\CreateAliasSieveScript;
use Noneo\Sdk\ForwardEmail\Requests\AliasSieveScripts\DeleteAliasSieveScript;
use Noneo\Sdk\ForwardEmail\Requests\AliasSieveScripts\GetAliasSieveScript;
use Noneo\Sdk\ForwardEmail\Requests\AliasSieveScripts\ListAliasSieveScripts;
use Noneo\Sdk\ForwardEmail\Requests\AliasSieveScripts\UpdateAliasSieveScript;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Saloon\Http\Faking\MockClient;
use Saloon\Http\Faking\MockResponse;

class AliasSieveScriptsTest extends TestCase
{
    private function scriptFixture(): array
    {
        return [
            'id' => '66a1b2c3d4e5f60017abcdef',
            'name' => 'Redirect billing emails',
            'content' => 'require ["fileinto"];',
            'alias' => '66a1b2c3d4e5f60017abc001',
            'is_active' => true,
            'priority' => 0,
            'created_at' => '2024-01-15T10:30:00.000Z',
            'updated_at' => '2024-01-20T14:22:00.000Z',
            'object' => 'sieve_script',
        ];
    }

    #[Test]
    public function testListSieveScripts(): void
    {
        $mockClient = new MockClient([
            MockResponse::make([$this->scriptFixture()], 200),
        ]);

        $connector = new ForwardEmailAlias('user@example.com', 'password123');
        $connector->withMockClient($mockClient);

        $response = $connector->sieveScripts()->listSieveScripts();

        $mockClient->assertSent(ListAliasSieveScripts::class);

        $data = $response->json();
        $this->assertIsArray($data);
        $this->assertCount(1, $data);

        $dto = SieveScriptDto::fromArray($data[0]);
        $this->assertInstanceOf(SieveScriptDto::class, $dto);
        $this->assertSame('66a1b2c3d4e5f60017abcdef', $dto->id);
        $this->assertSame('Redirect billing emails', $dto->name);
    }

    #[Test]
    public function testCreateSieveScript(): void
    {
        $mockClient = new MockClient([
            MockResponse::make($this->scriptFixture(), 200),
        ]);

        $connector = new ForwardEmailAlias('user@example.com', 'password123');
        $connector->withMockClient($mockClient);

        $response = $connector->sieveScripts()->createSieveScript(
            'Redirect billing emails',
            'require ["fileinto"];',
        );

        $mockClient->assertSent(CreateAliasSieveScript::class);

        $dto = SieveScriptDto::fromArray($response->json());
        $this->assertSame('Redirect billing emails', $dto->name);
        $this->assertSame('require ["fileinto"];', $dto->content);
    }

    #[Test]
    public function testGetSieveScript(): void
    {
        $mockClient = new MockClient([
            MockResponse::make($this->scriptFixture(), 200),
        ]);

        $connector = new ForwardEmailAlias('user@example.com', 'password123');
        $connector->withMockClient($mockClient);

        $response = $connector->sieveScripts()->getSieveScript('66a1b2c3d4e5f60017abcdef');

        $mockClient->assertSent(GetAliasSieveScript::class);

        $dto = SieveScriptDto::fromArray($response->json());
        $this->assertSame('66a1b2c3d4e5f60017abcdef', $dto->id);
    }

    #[Test]
    public function testUpdateSieveScript(): void
    {
        $mockClient = new MockClient([
            MockResponse::make($this->scriptFixture(), 200),
        ]);

        $connector = new ForwardEmailAlias('user@example.com', 'password123');
        $connector->withMockClient($mockClient);

        $response = $connector->sieveScripts()->updateSieveScript(
            '66a1b2c3d4e5f60017abcdef',
            content: 'require ["fileinto"];',
        );

        $mockClient->assertSent(UpdateAliasSieveScript::class);

        $dto = SieveScriptDto::fromArray($response->json());
        $this->assertSame('66a1b2c3d4e5f60017abcdef', $dto->id);
    }

    #[Test]
    public function testDeleteSieveScript(): void
    {
        $mockClient = new MockClient([
            MockResponse::make(['message' => 'Sieve script deleted'], 200),
        ]);

        $connector = new ForwardEmailAlias('user@example.com', 'password123');
        $connector->withMockClient($mockClient);

        $response = $connector->sieveScripts()->deleteSieveScript('66a1b2c3d4e5f60017abcdef');

        $mockClient->assertSent(DeleteAliasSieveScript::class);

        $this->assertSame('Sieve script deleted', $response->json('message'));
    }

    #[Test]
    public function testActivateSieveScript(): void
    {
        $mockClient = new MockClient([
            MockResponse::make($this->scriptFixture(), 200),
        ]);

        $connector = new ForwardEmailAlias('user@example.com', 'password123');
        $connector->withMockClient($mockClient);

        $response = $connector->sieveScripts()->activateSieveScript('66a1b2c3d4e5f60017abcdef');

        $mockClient->assertSent(ActivateAliasSieveScript::class);

        $dto = SieveScriptDto::fromArray($response->json());
        $this->assertTrue($dto->is_active);
    }
}
