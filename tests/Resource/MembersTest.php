<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Tests\Resource;

use Noneo\Sdk\ForwardEmail\ForwardEmail;
use Noneo\Sdk\ForwardEmail\Requests\Members\RemoveMember;
use Noneo\Sdk\ForwardEmail\Requests\Members\UpdateMember;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Saloon\Http\Faking\MockClient;
use Saloon\Http\Faking\MockResponse;

class MembersTest extends TestCase
{
    private function memberFixture(): array
    {
        return [
            'id' => 'member_001',
            'email' => 'teammember@example.com',
            'role' => 'admin',
        ];
    }

    #[Test]
    public function testUpdateMember(): void
    {
        $mockClient = new MockClient([
            MockResponse::make($this->memberFixture(), 200),
        ]);

        $connector = new ForwardEmail('test-api-key');
        $connector->withMockClient($mockClient);

        $response = $connector->members()->updateMember('683f1172c4bad2524410b857', 'member_001', 'admin');

        $mockClient->assertSent(UpdateMember::class);

        $data = $response->json();
        $this->assertSame('member_001', $data['id']);
        $this->assertSame('teammember@example.com', $data['email']);
        $this->assertSame('admin', $data['role']);
    }

    #[Test]
    public function testRemoveMember(): void
    {
        $mockClient = new MockClient([
            MockResponse::make(['message' => 'Member removed'], 200),
        ]);

        $connector = new ForwardEmail('test-api-key');
        $connector->withMockClient($mockClient);

        $response = $connector->members()->removeMember('683f1172c4bad2524410b857', 'member_001');

        $mockClient->assertSent(RemoveMember::class);

        $this->assertSame('Member removed', $response->json('message'));
    }
}
