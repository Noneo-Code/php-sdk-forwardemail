<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Tests\Resource;

use Noneo\Sdk\ForwardEmail\ForwardEmail;
use Noneo\Sdk\ForwardEmail\Requests\Invites\AcceptInvite;
use Noneo\Sdk\ForwardEmail\Requests\Invites\CreateInvite;
use Noneo\Sdk\ForwardEmail\Requests\Invites\RemoveInvite;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Saloon\Http\Faking\MockClient;
use Saloon\Http\Faking\MockResponse;

class InvitesTest extends TestCase
{
    #[Test]
    public function testAcceptInvite(): void
    {
        $mockClient = new MockClient([
            MockResponse::make(['message' => 'Invite accepted'], 200),
        ]);

        $connector = new ForwardEmail('test-api-key');
        $connector->withMockClient($mockClient);

        $response = $connector->invites()->acceptInvite('683f1172c4bad2524410b857');

        $mockClient->assertSent(AcceptInvite::class);

        $this->assertSame('Invite accepted', $response->json('message'));
    }

    #[Test]
    public function testCreateInvite(): void
    {
        $mockClient = new MockClient([
            MockResponse::make(['message' => 'Invite created'], 200),
        ]);

        $connector = new ForwardEmail('test-api-key');
        $connector->withMockClient($mockClient);

        $response = $connector->invites()->createInvite('683f1172c4bad2524410b857', 'newuser@example.com', 'admin');

        $mockClient->assertSent(CreateInvite::class);

        $this->assertSame('Invite created', $response->json('message'));
    }

    #[Test]
    public function testRemoveInvite(): void
    {
        $mockClient = new MockClient([
            MockResponse::make(['message' => 'Invite removed'], 200),
        ]);

        $connector = new ForwardEmail('test-api-key');
        $connector->withMockClient($mockClient);

        $response = $connector->invites()->removeInvite('683f1172c4bad2524410b857', 'newuser@example.com');

        $mockClient->assertSent(RemoveInvite::class);

        $this->assertSame('Invite removed', $response->json('message'));
    }
}
