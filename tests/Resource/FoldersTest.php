<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Tests\Resource;

use Noneo\Sdk\ForwardEmail\Dto\Folder\FolderDto;
use Noneo\Sdk\ForwardEmail\ForwardEmailAlias;
use Noneo\Sdk\ForwardEmail\Requests\Folders\CreateFolder;
use Noneo\Sdk\ForwardEmail\Requests\Folders\DeleteFolder;
use Noneo\Sdk\ForwardEmail\Requests\Folders\GetFolder;
use Noneo\Sdk\ForwardEmail\Requests\Folders\ListFolders;
use Noneo\Sdk\ForwardEmail\Requests\Folders\UpdateFolder;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Saloon\Http\Faking\MockClient;
use Saloon\Http\Faking\MockResponse;

class FoldersTest extends TestCase
{
    private function folderFixture(): array
    {
        return [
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
    }

    #[Test]
    public function testListFolders(): void
    {
        $mockClient = new MockClient([
            MockResponse::make([$this->folderFixture()], 200),
        ]);

        $connector = new ForwardEmailAlias('user@example.com', 'password123');
        $connector->withMockClient($mockClient);

        $response = $connector->folders()->listFolders();

        $mockClient->assertSent(ListFolders::class);

        $data = $response->json();
        $this->assertIsArray($data);
        $this->assertCount(1, $data);

        $dto = FolderDto::fromArray($data[0]);
        $this->assertInstanceOf(FolderDto::class, $dto);
        $this->assertSame('folder_60d5f484f1a2c8b1', $dto->id);
        $this->assertSame('Projects', $dto->name);
    }

    #[Test]
    public function testCreateFolder(): void
    {
        $mockClient = new MockClient([
            MockResponse::make($this->folderFixture(), 200),
        ]);

        $connector = new ForwardEmailAlias('user@example.com', 'password123');
        $connector->withMockClient($mockClient);

        $response = $connector->folders()->createFolder('INBOX/Projects');

        $mockClient->assertSent(CreateFolder::class);

        $dto = FolderDto::fromArray($response->json());
        $this->assertSame('INBOX/Projects', $dto->path);
        $this->assertSame('Projects', $dto->name);
    }

    #[Test]
    public function testGetFolder(): void
    {
        $mockClient = new MockClient([
            MockResponse::make($this->folderFixture(), 200),
        ]);

        $connector = new ForwardEmailAlias('user@example.com', 'password123');
        $connector->withMockClient($mockClient);

        $response = $connector->folders()->getFolder('folder_60d5f484f1a2c8b1');

        $mockClient->assertSent(GetFolder::class);

        $dto = FolderDto::fromArray($response->json());
        $this->assertSame('folder_60d5f484f1a2c8b1', $dto->id);
    }

    #[Test]
    public function testUpdateFolder(): void
    {
        $mockClient = new MockClient([
            MockResponse::make($this->folderFixture(), 200),
        ]);

        $connector = new ForwardEmailAlias('user@example.com', 'password123');
        $connector->withMockClient($mockClient);

        $response = $connector->folders()->updateFolder('folder_60d5f484f1a2c8b1', 'INBOX/Projects');

        $mockClient->assertSent(UpdateFolder::class);

        $dto = FolderDto::fromArray($response->json());
        $this->assertSame('INBOX/Projects', $dto->path);
    }

    #[Test]
    public function testDeleteFolder(): void
    {
        $mockClient = new MockClient([
            MockResponse::make(['message' => 'Folder deleted'], 200),
        ]);

        $connector = new ForwardEmailAlias('user@example.com', 'password123');
        $connector->withMockClient($mockClient);

        $response = $connector->folders()->deleteFolder('folder_60d5f484f1a2c8b1');

        $mockClient->assertSent(DeleteFolder::class);

        $this->assertSame('Folder deleted', $response->json('message'));
    }
}
