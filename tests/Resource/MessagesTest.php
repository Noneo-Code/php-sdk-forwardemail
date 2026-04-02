<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Tests\Resource;

use Noneo\Sdk\ForwardEmail\Dto\Message\MessageDto;
use Noneo\Sdk\ForwardEmail\ForwardEmailAlias;
use Noneo\Sdk\ForwardEmail\Requests\Messages\CreateMessage;
use Noneo\Sdk\ForwardEmail\Requests\Messages\DeleteMessage;
use Noneo\Sdk\ForwardEmail\Requests\Messages\GetMessage;
use Noneo\Sdk\ForwardEmail\Requests\Messages\ListMessages;
use Noneo\Sdk\ForwardEmail\Requests\Messages\UpdateMessage;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Saloon\Http\Faking\MockClient;
use Saloon\Http\Faking\MockResponse;

class MessagesTest extends TestCase
{
    private function messageFixture(): array
    {
        return [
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
    }

    #[Test]
    public function testListMessages(): void
    {
        $mockClient = new MockClient([
            MockResponse::make([$this->messageFixture()], 200),
        ]);

        $connector = new ForwardEmailAlias('user@example.com', 'password123');
        $connector->withMockClient($mockClient);

        $response = $connector->messages()->listMessages();

        $mockClient->assertSent(ListMessages::class);

        $data = $response->json();
        $this->assertIsArray($data);
        $this->assertCount(1, $data);

        $dto = MessageDto::fromArray($data[0]);
        $this->assertInstanceOf(MessageDto::class, $dto);
        $this->assertSame('msg_60d5f484f1a2c8b1', $dto->id);
        $this->assertSame('Q1 Budget Proposal', $dto->subject);
    }

    #[Test]
    public function testCreateMessage(): void
    {
        $mockClient = new MockClient([
            MockResponse::make($this->messageFixture(), 200),
        ]);

        $connector = new ForwardEmailAlias('user@example.com', 'password123');
        $connector->withMockClient($mockClient);

        $response = $connector->messages()->createMessage(
            subject: 'Q1 Budget Proposal',
            text: 'Please review the attached budget proposal.',
        );

        $mockClient->assertSent(CreateMessage::class);

        $dto = MessageDto::fromArray($response->json());
        $this->assertSame('Q1 Budget Proposal', $dto->subject);
    }

    #[Test]
    public function testGetMessage(): void
    {
        $mockClient = new MockClient([
            MockResponse::make($this->messageFixture(), 200),
        ]);

        $connector = new ForwardEmailAlias('user@example.com', 'password123');
        $connector->withMockClient($mockClient);

        $response = $connector->messages()->getMessage('msg_60d5f484f1a2c8b1');

        $mockClient->assertSent(GetMessage::class);

        $dto = MessageDto::fromArray($response->json());
        $this->assertSame('msg_60d5f484f1a2c8b1', $dto->id);
    }

    #[Test]
    public function testUpdateMessage(): void
    {
        $mockClient = new MockClient([
            MockResponse::make($this->messageFixture(), 200),
        ]);

        $connector = new ForwardEmailAlias('user@example.com', 'password123');
        $connector->withMockClient($mockClient);

        $response = $connector->messages()->updateMessage(
            'msg_60d5f484f1a2c8b1',
            flags: ['\\Recent'],
            labels: ['work', 'important'],
        );

        $mockClient->assertSent(UpdateMessage::class);

        $dto = MessageDto::fromArray($response->json());
        $this->assertSame('msg_60d5f484f1a2c8b1', $dto->id);
    }

    #[Test]
    public function testDeleteMessage(): void
    {
        $mockClient = new MockClient([
            MockResponse::make(['message' => 'Message deleted'], 200),
        ]);

        $connector = new ForwardEmailAlias('user@example.com', 'password123');
        $connector->withMockClient($mockClient);

        $response = $connector->messages()->deleteMessage('msg_60d5f484f1a2c8b1');

        $mockClient->assertSent(DeleteMessage::class);

        $this->assertSame('Message deleted', $response->json('message'));
    }
}
