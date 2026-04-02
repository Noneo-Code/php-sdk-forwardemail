<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Tests\Resource;

use Noneo\Sdk\ForwardEmail\ForwardEmail;
use Noneo\Sdk\ForwardEmail\Requests\Encrypt\EncryptRecord;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Saloon\Http\Faking\MockClient;
use Saloon\Http\Faking\MockResponse;

class EncryptTest extends TestCase
{
    #[Test]
    public function testEncrypt(): void
    {
        $mockClient = new MockClient([
            MockResponse::make(['encrypted' => 'encrypted_value_here'], 200),
        ]);

        $connector = new ForwardEmail('test-api-key');
        $connector->withMockClient($mockClient);

        $response = $connector->encrypt('sensitive-data');

        $mockClient->assertSent(EncryptRecord::class);

        $this->assertSame('encrypted_value_here', $response->json('encrypted'));
    }
}
