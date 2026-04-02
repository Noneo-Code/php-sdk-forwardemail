<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Tests\Resource;

use Noneo\Sdk\ForwardEmail\Dto\Domain\DomainDto;
use Noneo\Sdk\ForwardEmail\ForwardEmail;
use Noneo\Sdk\ForwardEmail\Requests\Domains\CreateCatchAllPassword;
use Noneo\Sdk\ForwardEmail\Requests\Domains\CreateDomain;
use Noneo\Sdk\ForwardEmail\Requests\Domains\DeleteCatchAllPassword;
use Noneo\Sdk\ForwardEmail\Requests\Domains\DeleteDomain;
use Noneo\Sdk\ForwardEmail\Requests\Domains\GetDomain;
use Noneo\Sdk\ForwardEmail\Requests\Domains\ListCatchAllPasswords;
use Noneo\Sdk\ForwardEmail\Requests\Domains\ListDomains;
use Noneo\Sdk\ForwardEmail\Requests\Domains\TestS3Connection;
use Noneo\Sdk\ForwardEmail\Requests\Domains\UpdateAllowlist;
use Noneo\Sdk\ForwardEmail\Requests\Domains\UpdateDenylist;
use Noneo\Sdk\ForwardEmail\Requests\Domains\UpdateDomain;
use Noneo\Sdk\ForwardEmail\Requests\Domains\VerifyRecords;
use Noneo\Sdk\ForwardEmail\Requests\Domains\VerifySmtp;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Saloon\Http\Faking\MockClient;
use Saloon\Http\Faking\MockResponse;

class DomainsTest extends TestCase
{
    private function domainFixture(): array
    {
        return [
            'name' => 'example.com',
            'id' => '683f1172c4bad2524410b857',
            'plan' => 'team',
            'has_smtp' => true,
            'has_mx_record' => true,
            'has_txt_record' => true,
            'has_dkim_record' => true,
            'has_return_path_record' => true,
            'has_dmarc_record' => true,
            'has_catchall' => true,
            'has_recipient_verification' => false,
            'has_delivery_logs' => false,
            'retention_days' => 0,
            'smtp_port' => '25',
            'max_recipients_per_alias' => 10,
            'allowlist' => [],
            'denylist' => [],
            'verification_record' => 'kcjg6vrO8Q',
            'storage_used' => 0,
            'storage_quota' => 10737418240,
            'created_at' => '2024-01-15T10:30:00.000Z',
            'updated_at' => '2024-01-15T10:30:00.254Z',
            'link' => 'https://forwardemail.net/my-account/domains/example.com',
        ];
    }

    #[Test]
    public function testListDomains(): void
    {
        $mockClient = new MockClient([
            MockResponse::make([$this->domainFixture()], 200),
        ]);

        $connector = new ForwardEmail('test-api-key');
        $connector->withMockClient($mockClient);

        $response = $connector->domains()->listDomains();

        $mockClient->assertSent(ListDomains::class);

        $data = $response->json();
        $this->assertIsArray($data);
        $this->assertCount(1, $data);

        $dto = DomainDto::fromArray($data[0]);
        $this->assertInstanceOf(DomainDto::class, $dto);
        $this->assertSame('example.com', $dto->name);
        $this->assertSame('683f1172c4bad2524410b857', $dto->id);
    }

    #[Test]
    public function testCreateDomain(): void
    {
        $mockClient = new MockClient([
            MockResponse::make($this->domainFixture(), 200),
        ]);

        $connector = new ForwardEmail('test-api-key');
        $connector->withMockClient($mockClient);

        $response = $connector->domains()->createDomain('example.com');

        $mockClient->assertSent(CreateDomain::class);

        $dto = DomainDto::fromArray($response->json());
        $this->assertSame('example.com', $dto->name);
    }

    #[Test]
    public function testGetDomain(): void
    {
        $mockClient = new MockClient([
            MockResponse::make($this->domainFixture(), 200),
        ]);

        $connector = new ForwardEmail('test-api-key');
        $connector->withMockClient($mockClient);

        $response = $connector->domains()->getDomain('683f1172c4bad2524410b857');

        $mockClient->assertSent(GetDomain::class);

        $dto = DomainDto::fromArray($response->json());
        $this->assertSame('683f1172c4bad2524410b857', $dto->id);
    }

    #[Test]
    public function testUpdateDomain(): void
    {
        $mockClient = new MockClient([
            MockResponse::make($this->domainFixture(), 200),
        ]);

        $connector = new ForwardEmail('test-api-key');
        $connector->withMockClient($mockClient);

        $response = $connector->domains()->updateDomain('683f1172c4bad2524410b857', smtpPort: '587');

        $mockClient->assertSent(UpdateDomain::class);

        $dto = DomainDto::fromArray($response->json());
        $this->assertSame('example.com', $dto->name);
    }

    #[Test]
    public function testDeleteDomain(): void
    {
        $mockClient = new MockClient([
            MockResponse::make(['message' => 'Domain deleted'], 200),
        ]);

        $connector = new ForwardEmail('test-api-key');
        $connector->withMockClient($mockClient);

        $response = $connector->domains()->deleteDomain('683f1172c4bad2524410b857');

        $mockClient->assertSent(DeleteDomain::class);

        $this->assertSame('Domain deleted', $response->json('message'));
    }

    #[Test]
    public function testVerifyRecords(): void
    {
        $mockClient = new MockClient([
            MockResponse::make('Records verified', 200),
        ]);

        $connector = new ForwardEmail('test-api-key');
        $connector->withMockClient($mockClient);

        $response = $connector->domains()->verifyRecords('683f1172c4bad2524410b857');

        $mockClient->assertSent(VerifyRecords::class);

        $this->assertSame(200, $response->status());
    }

    #[Test]
    public function testVerifySmtp(): void
    {
        $mockClient = new MockClient([
            MockResponse::make('SMTP verified', 200),
        ]);

        $connector = new ForwardEmail('test-api-key');
        $connector->withMockClient($mockClient);

        $response = $connector->domains()->verifySmtp('683f1172c4bad2524410b857');

        $mockClient->assertSent(VerifySmtp::class);

        $this->assertSame(200, $response->status());
    }

    #[Test]
    public function testTestS3Connection(): void
    {
        $mockClient = new MockClient([
            MockResponse::make(['message' => 'OK'], 200),
        ]);

        $connector = new ForwardEmail('test-api-key');
        $connector->withMockClient($mockClient);

        $response = $connector->domains()->testS3Connection('683f1172c4bad2524410b857');

        $mockClient->assertSent(TestS3Connection::class);

        $this->assertSame('OK', $response->json('message'));
    }

    #[Test]
    public function testListCatchAllPasswords(): void
    {
        $mockClient = new MockClient([
            MockResponse::make([['id' => 'tok1', 'description' => 'main']], 200),
        ]);

        $connector = new ForwardEmail('test-api-key');
        $connector->withMockClient($mockClient);

        $response = $connector->domains()->listCatchAllPasswords('683f1172c4bad2524410b857');

        $mockClient->assertSent(ListCatchAllPasswords::class);

        $data = $response->json();
        $this->assertCount(1, $data);
        $this->assertSame('tok1', $data[0]['id']);
        $this->assertSame('main', $data[0]['description']);
    }

    #[Test]
    public function testCreateCatchAllPassword(): void
    {
        $mockClient = new MockClient([
            MockResponse::make(['id' => 'tok1', 'description' => 'new'], 200),
        ]);

        $connector = new ForwardEmail('test-api-key');
        $connector->withMockClient($mockClient);

        $response = $connector->domains()->createCatchAllPassword('683f1172c4bad2524410b857', description: 'new');

        $mockClient->assertSent(CreateCatchAllPassword::class);

        $this->assertSame('tok1', $response->json('id'));
        $this->assertSame('new', $response->json('description'));
    }

    #[Test]
    public function testDeleteCatchAllPassword(): void
    {
        $mockClient = new MockClient([
            MockResponse::make(['success' => true, 'message' => 'Deleted'], 200),
        ]);

        $connector = new ForwardEmail('test-api-key');
        $connector->withMockClient($mockClient);

        $response = $connector->domains()->deleteCatchAllPassword('683f1172c4bad2524410b857', 'tok1');

        $mockClient->assertSent(DeleteCatchAllPassword::class);

        $this->assertTrue($response->json('success'));
        $this->assertSame('Deleted', $response->json('message'));
    }

    #[Test]
    public function testUpdateAllowlist(): void
    {
        $mockClient = new MockClient([
            MockResponse::make($this->domainFixture(), 200),
        ]);

        $connector = new ForwardEmail('test-api-key');
        $connector->withMockClient($mockClient);

        $response = $connector->domains()->updateAllowlist('683f1172c4bad2524410b857', ['trusted@example.com']);

        $mockClient->assertSent(UpdateAllowlist::class);

        $dto = DomainDto::fromArray($response->json());
        $this->assertSame('example.com', $dto->name);
    }

    #[Test]
    public function testUpdateDenylist(): void
    {
        $mockClient = new MockClient([
            MockResponse::make($this->domainFixture(), 200),
        ]);

        $connector = new ForwardEmail('test-api-key');
        $connector->withMockClient($mockClient);

        $response = $connector->domains()->updateDenylist('683f1172c4bad2524410b857', ['spam@example.com']);

        $mockClient->assertSent(UpdateDenylist::class);

        $dto = DomainDto::fromArray($response->json());
        $this->assertSame('example.com', $dto->name);
    }
}
