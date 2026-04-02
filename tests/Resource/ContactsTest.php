<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Tests\Resource;

use Noneo\Sdk\ForwardEmail\Dto\Contact\ContactDto;
use Noneo\Sdk\ForwardEmail\ForwardEmailAlias;
use Noneo\Sdk\ForwardEmail\Requests\Contacts\CreateContact;
use Noneo\Sdk\ForwardEmail\Requests\Contacts\DeleteContact;
use Noneo\Sdk\ForwardEmail\Requests\Contacts\GetContact;
use Noneo\Sdk\ForwardEmail\Requests\Contacts\ListContacts;
use Noneo\Sdk\ForwardEmail\Requests\Contacts\UpdateContact;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Saloon\Http\Faking\MockClient;
use Saloon\Http\Faking\MockResponse;

class ContactsTest extends TestCase
{
    private function contactFixture(): array
    {
        return [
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
    }

    #[Test]
    public function testListContacts(): void
    {
        $mockClient = new MockClient([
            MockResponse::make([$this->contactFixture()], 200),
        ]);

        $connector = new ForwardEmailAlias('user@example.com', 'password123');
        $connector->withMockClient($mockClient);

        $response = $connector->contacts()->listContacts();

        $mockClient->assertSent(ListContacts::class);

        $data = $response->json();
        $this->assertIsArray($data);
        $this->assertCount(1, $data);

        $dto = ContactDto::fromArray($data[0]);
        $this->assertInstanceOf(ContactDto::class, $dto);
        $this->assertSame('contact_60d5f484f1a2c8b1', $dto->id);
        $this->assertSame('John Doe', $dto->full_name);
    }

    #[Test]
    public function testCreateContact(): void
    {
        $mockClient = new MockClient([
            MockResponse::make($this->contactFixture(), 200),
        ]);

        $connector = new ForwardEmailAlias('user@example.com', 'password123');
        $connector->withMockClient($mockClient);

        $response = $connector->contacts()->createContact(
            full_name: 'John Doe',
            content: "BEGIN:VCARD\nVERSION:3.0\nFN:John Doe\nEND:VCARD",
        );

        $mockClient->assertSent(CreateContact::class);

        $dto = ContactDto::fromArray($response->json());
        $this->assertSame('John Doe', $dto->full_name);
        $this->assertSame("BEGIN:VCARD\nVERSION:3.0\nFN:John Doe\nEND:VCARD", $dto->content);
    }

    #[Test]
    public function testGetContact(): void
    {
        $mockClient = new MockClient([
            MockResponse::make($this->contactFixture(), 200),
        ]);

        $connector = new ForwardEmailAlias('user@example.com', 'password123');
        $connector->withMockClient($mockClient);

        $response = $connector->contacts()->getContact('contact_60d5f484f1a2c8b1');

        $mockClient->assertSent(GetContact::class);

        $dto = ContactDto::fromArray($response->json());
        $this->assertSame('contact_60d5f484f1a2c8b1', $dto->id);
    }

    #[Test]
    public function testUpdateContact(): void
    {
        $mockClient = new MockClient([
            MockResponse::make($this->contactFixture(), 200),
        ]);

        $connector = new ForwardEmailAlias('user@example.com', 'password123');
        $connector->withMockClient($mockClient);

        $response = $connector->contacts()->updateContact(
            'contact_60d5f484f1a2c8b1',
            full_name: 'John Doe',
        );

        $mockClient->assertSent(UpdateContact::class);

        $dto = ContactDto::fromArray($response->json());
        $this->assertSame('John Doe', $dto->full_name);
    }

    #[Test]
    public function testDeleteContact(): void
    {
        $mockClient = new MockClient([
            MockResponse::make(['message' => 'Contact deleted'], 200),
        ]);

        $connector = new ForwardEmailAlias('user@example.com', 'password123');
        $connector->withMockClient($mockClient);

        $response = $connector->contacts()->deleteContact('contact_60d5f484f1a2c8b1');

        $mockClient->assertSent(DeleteContact::class);

        $this->assertSame('Contact deleted', $response->json('message'));
    }
}
