<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Tests\Resource;

use Noneo\Sdk\ForwardEmail\ForwardEmail;
use Noneo\Sdk\ForwardEmail\Requests\Logs\DownloadLogs;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Saloon\Http\Faking\MockClient;
use Saloon\Http\Faking\MockResponse;

class LogsTest extends TestCase
{
    #[Test]
    public function testDownloadLogs(): void
    {
        $mockClient = new MockClient([
            MockResponse::make('log line 1\nlog line 2\nlog line 3', 200),
        ]);

        $connector = new ForwardEmail('test-api-key');
        $connector->withMockClient($mockClient);

        $response = $connector->logs()->downloadLogs(domain: 'example.com');

        $mockClient->assertSent(DownloadLogs::class);

        $this->assertSame(200, $response->status());
    }
}
