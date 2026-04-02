<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Tests\Resource;

use Noneo\Sdk\ForwardEmail\Dto\Alias\AliasDto;
use Noneo\Sdk\ForwardEmail\ForwardEmail;
use Noneo\Sdk\ForwardEmail\Requests\Aliases\CreateAlias;
use Noneo\Sdk\ForwardEmail\Requests\Aliases\DeleteAlias;
use Noneo\Sdk\ForwardEmail\Requests\Aliases\GenerateAliasPassword;
use Noneo\Sdk\ForwardEmail\Requests\Aliases\GetAlias;
use Noneo\Sdk\ForwardEmail\Requests\Aliases\ListAliases;
use Noneo\Sdk\ForwardEmail\Requests\Aliases\UpdateAlias;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Saloon\Http\Faking\MockClient;
use Saloon\Http\Faking\MockResponse;

class AliasesTest extends TestCase
{
    private function aliasFixture(): array
    {
        return [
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
    }

    #[Test]
    public function testListAliases(): void
    {
        $mockClient = new MockClient([
            MockResponse::make([$this->aliasFixture()], 200),
        ]);

        $connector = new ForwardEmail('test-api-key');
        $connector->withMockClient($mockClient);

        $response = $connector->aliases()->listAliases('5e3c0550a1b2c3d4e5f6a7b8');

        $mockClient->assertSent(ListAliases::class);

        $data = $response->json();
        $this->assertIsArray($data);
        $this->assertCount(1, $data);

        $dto = AliasDto::fromArray($data[0]);
        $this->assertInstanceOf(AliasDto::class, $dto);
        $this->assertSame('info', $dto->name);
        $this->assertSame('62fa3dc1a2b3c4d5e6f7a8b9', $dto->id);
    }

    #[Test]
    public function testCreateAlias(): void
    {
        $mockClient = new MockClient([
            MockResponse::make($this->aliasFixture(), 200),
        ]);

        $connector = new ForwardEmail('test-api-key');
        $connector->withMockClient($mockClient);

        $response = $connector->aliases()->createAlias('5e3c0550a1b2c3d4e5f6a7b8', name: 'info', recipients: ['forward@personal.com']);

        $mockClient->assertSent(CreateAlias::class);

        $dto = AliasDto::fromArray($response->json());
        $this->assertSame('info', $dto->name);
    }

    #[Test]
    public function testGetAlias(): void
    {
        $mockClient = new MockClient([
            MockResponse::make($this->aliasFixture(), 200),
        ]);

        $connector = new ForwardEmail('test-api-key');
        $connector->withMockClient($mockClient);

        $response = $connector->aliases()->getAlias('5e3c0550a1b2c3d4e5f6a7b8', '62fa3dc1a2b3c4d5e6f7a8b9');

        $mockClient->assertSent(GetAlias::class);

        $dto = AliasDto::fromArray($response->json());
        $this->assertSame('62fa3dc1a2b3c4d5e6f7a8b9', $dto->id);
    }

    #[Test]
    public function testUpdateAlias(): void
    {
        $mockClient = new MockClient([
            MockResponse::make($this->aliasFixture(), 200),
        ]);

        $connector = new ForwardEmail('test-api-key');
        $connector->withMockClient($mockClient);

        $response = $connector->aliases()->updateAlias(
            '5e3c0550a1b2c3d4e5f6a7b8',
            '62fa3dc1a2b3c4d5e6f7a8b9',
            name: 'info',
            labels: ['business'],
        );

        $mockClient->assertSent(UpdateAlias::class);

        $dto = AliasDto::fromArray($response->json());
        $this->assertSame('info', $dto->name);
    }

    #[Test]
    public function testDeleteAlias(): void
    {
        $mockClient = new MockClient([
            MockResponse::make(['message' => 'Alias deleted'], 200),
        ]);

        $connector = new ForwardEmail('test-api-key');
        $connector->withMockClient($mockClient);

        $response = $connector->aliases()->deleteAlias('5e3c0550a1b2c3d4e5f6a7b8', '62fa3dc1a2b3c4d5e6f7a8b9');

        $mockClient->assertSent(DeleteAlias::class);

        $this->assertSame('Alias deleted', $response->json('message'));
    }

    #[Test]
    public function testGenerateAliasPassword(): void
    {
        $mockClient = new MockClient([
            MockResponse::make(['password' => 'generated-password'], 200),
        ]);

        $connector = new ForwardEmail('test-api-key');
        $connector->withMockClient($mockClient);

        $response = $connector->aliases()->generateAliasPassword(
            '5e3c0550a1b2c3d4e5f6a7b8',
            '62fa3dc1a2b3c4d5e6f7a8b9',
        );

        $mockClient->assertSent(GenerateAliasPassword::class);

        $this->assertSame('generated-password', $response->json('password'));
    }
}
