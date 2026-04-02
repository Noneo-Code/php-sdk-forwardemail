<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Tests\Resource;

use Noneo\Sdk\ForwardEmail\Dto\Email\EmailDto;
use Noneo\Sdk\ForwardEmail\Dto\Email\EmailLimitDto;
use Noneo\Sdk\ForwardEmail\ForwardEmail;
use Noneo\Sdk\ForwardEmail\Requests\Emails\CreateEmail;
use Noneo\Sdk\ForwardEmail\Requests\Emails\DeleteEmail;
use Noneo\Sdk\ForwardEmail\Requests\Emails\GetEmail;
use Noneo\Sdk\ForwardEmail\Requests\Emails\GetEmailLimit;
use Noneo\Sdk\ForwardEmail\Requests\Emails\ListEmails;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Saloon\Http\Faking\MockClient;
use Saloon\Http\Faking\MockResponse;

class EmailsTest extends TestCase
{
    private function emailFixture(): array
    {
        return [
            'id' => '683fbe4d5baef1b583a11e54',
            'object' => 'email',
            'status' => 'sent',
            'domain' => '5efae85d1a2b3c4d5e6f7a8b',
            'subject' => 'Invoice #12345',
            'messageId' => 'a1b2c3d4@forwardemail.net',
            'date' => '2024-01-15T15:30:00.000Z',
            'accepted' => ['recipient@example.com'],
            'hard_bounces' => [],
            'soft_bounces' => [],
            'is_bounce' => false,
            'is_redacted' => true,
            'created_at' => '2024-01-15T15:30:29.138Z',
            'updated_at' => '2024-01-15T15:30:33.847Z',
            'link' => 'https://forwardemail.net/my-account/emails/683fbe4d5baef1b583a11e54',
        ];
    }

    #[Test]
    public function testListEmails(): void
    {
        $mockClient = new MockClient([
            MockResponse::make([$this->emailFixture()], 200),
        ]);

        $connector = new ForwardEmail('test-api-key');
        $connector->withMockClient($mockClient);

        $response = $connector->emails()->listEmails();

        $mockClient->assertSent(ListEmails::class);

        $data = $response->json();
        $this->assertIsArray($data);
        $this->assertCount(1, $data);

        $dto = EmailDto::fromArray($data[0]);
        $this->assertInstanceOf(EmailDto::class, $dto);
        $this->assertSame('683fbe4d5baef1b583a11e54', $dto->id);
        $this->assertSame('sent', $dto->status);
    }

    #[Test]
    public function testCreateEmail(): void
    {
        $mockClient = new MockClient([
            MockResponse::make($this->emailFixture(), 200),
        ]);

        $connector = new ForwardEmail('test-api-key');
        $connector->withMockClient($mockClient);

        $response = $connector->emails()->createEmail(
            from: 'sender@example.com',
            to: 'recipient@example.com',
            subject: 'Invoice #12345',
            text: 'Please find your invoice attached.',
        );

        $mockClient->assertSent(CreateEmail::class);

        $dto = EmailDto::fromArray($response->json());
        $this->assertSame('Invoice #12345', $dto->subject);
    }

    #[Test]
    public function testGetEmail(): void
    {
        $mockClient = new MockClient([
            MockResponse::make($this->emailFixture(), 200),
        ]);

        $connector = new ForwardEmail('test-api-key');
        $connector->withMockClient($mockClient);

        $response = $connector->emails()->getEmail('683fbe4d5baef1b583a11e54');

        $mockClient->assertSent(GetEmail::class);

        $dto = EmailDto::fromArray($response->json());
        $this->assertSame('683fbe4d5baef1b583a11e54', $dto->id);
    }

    #[Test]
    public function testDeleteEmail(): void
    {
        $mockClient = new MockClient([
            MockResponse::make(['message' => 'Email deleted'], 200),
        ]);

        $connector = new ForwardEmail('test-api-key');
        $connector->withMockClient($mockClient);

        $response = $connector->emails()->deleteEmail('683fbe4d5baef1b583a11e54');

        $mockClient->assertSent(DeleteEmail::class);

        $this->assertSame('Email deleted', $response->json('message'));
    }

    #[Test]
    public function testGetEmailLimit(): void
    {
        $mockClient = new MockClient([
            MockResponse::make(['count' => 42, 'limit' => 300], 200),
        ]);

        $connector = new ForwardEmail('test-api-key');
        $connector->withMockClient($mockClient);

        $response = $connector->emails()->getEmailLimit();

        $mockClient->assertSent(GetEmailLimit::class);

        $dto = EmailLimitDto::fromArray($response->json());
        $this->assertInstanceOf(EmailLimitDto::class, $dto);
        $this->assertSame(42, $dto->count);
        $this->assertSame(300, $dto->limit);
    }
}
