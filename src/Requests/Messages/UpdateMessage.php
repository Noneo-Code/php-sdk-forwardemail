<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Requests\Messages;

use Noneo\Sdk\ForwardEmail\Dto\Message\MessageDto;
use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response;
use Saloon\Traits\Body\HasJsonBody;

class UpdateMessage extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::PUT;

    public function __construct(
        private readonly string $id,
        private readonly ?array $flags = null,
        private readonly ?array $labels = null,
        private readonly ?string $folder = null,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return sprintf('/v1/messages/%s', $this->id);
    }

    protected function defaultBody(): array
    {
        $body = [
            'flags' => $this->flags,
            'labels' => $this->labels,
            'folder' => $this->folder,
        ];

        return array_filter($body, static fn ($value) => $value !== null);
    }

    public function createDtoFromResponse(Response $response): MessageDto
    {
        return MessageDto::fromArray($response->json());
    }
}
