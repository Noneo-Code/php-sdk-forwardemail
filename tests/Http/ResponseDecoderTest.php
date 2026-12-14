<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Tests\Http;

use Noneo\Sdk\ForwardEmail\Authentication;
use Noneo\Sdk\ForwardEmail\Exception\UnexpectedResponseException;
use Noneo\Sdk\ForwardEmail\Http\Connector\ForwardEmailConnector;
use Noneo\Sdk\ForwardEmail\Http\Connector\ResponseDecoder;
use Noneo\Sdk\ForwardEmail\Tests\Support\GetPing;
use PHPUnit\Framework\TestCase;
use Saloon\Http\Faking\MockClient;
use Saloon\Http\Faking\MockResponse;
use Saloon\Http\Response;

final class ResponseDecoderTest extends TestCase
{
    public function testObjectReturnsTheDecodedBody(): void
    {
        self::assertSame(['encrypted' => 'abc'], ResponseDecoder::object($this->response(['encrypted' => 'abc'])));
    }

    public function testObjectTreatsAnEmptyBodyAsAnEmptyObject(): void
    {
        self::assertSame([], ResponseDecoder::object($this->response('')));
    }

    public function testObjectRejectsABodyThatIsNotJson(): void
    {
        $this->expectException(UnexpectedResponseException::class);

        ResponseDecoder::object($this->response('<html>oops</html>'));
    }

    public function testObjectRejectsAJsonScalar(): void
    {
        $this->expectException(UnexpectedResponseException::class);

        ResponseDecoder::object($this->response('"ok"'));
    }

    public function testItemsKeepsOnlyTheObjectsOfAList(): void
    {
        self::assertSame(
            [['id' => 'a'], ['id' => 'b']],
            ResponseDecoder::items($this->response([['id' => 'a'], 'intrus', ['id' => 'b']])),
        );
    }

    public function testItemsRefusesAnObject(): void
    {
        $this->expectException(UnexpectedResponseException::class);

        ResponseDecoder::items($this->response(['id' => 'a']));
    }

    public function testValueReturnsWhateverJsonWasSent(): void
    {
        self::assertTrue(ResponseDecoder::value($this->response('true')));
        self::assertSame(['a' => 1], ResponseDecoder::value($this->response(['a' => 1])));
        self::assertNull(ResponseDecoder::value($this->response('')));
    }

    public function testValueFallsBackToTheRawTextWhenTheBodyIsNotJson(): void
    {
        $eml = "From: a@example.com\r\nSubject: Bonjour\r\n\r\nCorps";

        self::assertSame($eml, ResponseDecoder::value($this->response($eml)));
    }

    public function testTextReturnsTheBodyAsIs(): void
    {
        self::assertSame('Domain records verified', ResponseDecoder::text($this->response('Domain records verified')));
    }

    /**
     * @param array<array-key, mixed>|string $body
     */
    private function response(array|string $body): Response
    {
        $connector = new ForwardEmailConnector(Authentication::ApiKey, 'cle-api');
        $connector->withMockClient(new MockClient([MockResponse::make($body)]));

        return $connector->send(new GetPing());
    }
}
