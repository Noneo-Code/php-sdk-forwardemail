<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Tests\Resource;

use Noneo\Sdk\ForwardEmail\Dto\SieveScript\SieveScriptDto;
use Noneo\Sdk\ForwardEmail\ForwardEmail;
use Noneo\Sdk\ForwardEmail\Requests\SieveScripts\ActivateSieveScript;
use Noneo\Sdk\ForwardEmail\Requests\SieveScripts\CreateSieveScript;
use Noneo\Sdk\ForwardEmail\Requests\SieveScripts\DeleteSieveScript;
use Noneo\Sdk\ForwardEmail\Requests\SieveScripts\GetSieveScript;
use Noneo\Sdk\ForwardEmail\Requests\SieveScripts\ListSieveScripts;
use Noneo\Sdk\ForwardEmail\Requests\SieveScripts\UpdateSieveScript;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Saloon\Http\Faking\MockClient;
use Saloon\Http\Faking\MockResponse;

class SieveScriptsTest extends TestCase
{
    private function sieveScriptFixture(): array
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

    private string $domainId = '683f1172c4bad2524410b857';

    private string $aliasId = '62fa3dc1a2b3c4d5e6f7a8b9';

    private string $scriptId = '66a1b2c3d4e5f60017abcdef';

    #[Test]
    public function testListSieveScripts(): void
    {
        $mockClient = new MockClient([
            MockResponse::make([$this->sieveScriptFixture()], 200),
        ]);

        $connector = new ForwardEmail('test-api-key');
        $connector->withMockClient($mockClient);

        $response = $connector->sieveScripts()->listSieveScripts($this->domainId, $this->aliasId);

        $mockClient->assertSent(ListSieveScripts::class);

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
            MockResponse::make($this->sieveScriptFixture(), 200),
        ]);

        $connector = new ForwardEmail('test-api-key');
        $connector->withMockClient($mockClient);

        $response = $connector->sieveScripts()->createSieveScript(
            $this->domainId,
            $this->aliasId,
            'Redirect billing emails',
            'require ["fileinto"];',
        );

        $mockClient->assertSent(CreateSieveScript::class);

        $dto = SieveScriptDto::fromArray($response->json());
        $this->assertSame('Redirect billing emails', $dto->name);
        $this->assertSame('require ["fileinto"];', $dto->content);
    }

    #[Test]
    public function testGetSieveScript(): void
    {
        $mockClient = new MockClient([
            MockResponse::make($this->sieveScriptFixture(), 200),
        ]);

        $connector = new ForwardEmail('test-api-key');
        $connector->withMockClient($mockClient);

        $response = $connector->sieveScripts()->getSieveScript($this->domainId, $this->aliasId, $this->scriptId);

        $mockClient->assertSent(GetSieveScript::class);

        $dto = SieveScriptDto::fromArray($response->json());
        $this->assertSame('66a1b2c3d4e5f60017abcdef', $dto->id);
    }

    #[Test]
    public function testUpdateSieveScript(): void
    {
        $mockClient = new MockClient([
            MockResponse::make($this->sieveScriptFixture(), 200),
        ]);

        $connector = new ForwardEmail('test-api-key');
        $connector->withMockClient($mockClient);

        $response = $connector->sieveScripts()->updateSieveScript(
            $this->domainId,
            $this->aliasId,
            $this->scriptId,
            content: 'require ["fileinto"];',
        );

        $mockClient->assertSent(UpdateSieveScript::class);

        $dto = SieveScriptDto::fromArray($response->json());
        $this->assertSame('66a1b2c3d4e5f60017abcdef', $dto->id);
    }

    #[Test]
    public function testDeleteSieveScript(): void
    {
        $mockClient = new MockClient([
            MockResponse::make(['message' => 'Sieve script deleted'], 200),
        ]);

        $connector = new ForwardEmail('test-api-key');
        $connector->withMockClient($mockClient);

        $response = $connector->sieveScripts()->deleteSieveScript($this->domainId, $this->aliasId, $this->scriptId);

        $mockClient->assertSent(DeleteSieveScript::class);

        $this->assertSame('Sieve script deleted', $response->json('message'));
    }

    #[Test]
    public function testActivateSieveScript(): void
    {
        $mockClient = new MockClient([
            MockResponse::make($this->sieveScriptFixture(), 200),
        ]);

        $connector = new ForwardEmail('test-api-key');
        $connector->withMockClient($mockClient);

        $response = $connector->sieveScripts()->activateSieveScript($this->domainId, $this->aliasId, $this->scriptId);

        $mockClient->assertSent(ActivateSieveScript::class);

        $dto = SieveScriptDto::fromArray($response->json());
        $this->assertTrue($dto->is_active);
    }
}
