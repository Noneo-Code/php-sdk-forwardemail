<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Requests\AliasSieveScripts;

use Noneo\Sdk\ForwardEmail\Dto\SieveScript\SieveScriptDto;
use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response;
use Saloon\Traits\Body\HasJsonBody;

class CreateAliasSieveScript extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

    public function __construct(
        private readonly string $name,
        private readonly string $content,
        private readonly ?string $description = null,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/v1/sieve-scripts';
    }

    protected function defaultBody(): array
    {
        $body = [
            'name' => $this->name,
            'content' => $this->content,
            'description' => $this->description,
        ];

        return array_filter($body, static fn ($value) => $value !== null);
    }

    public function createDtoFromResponse(Response $response): SieveScriptDto
    {
        return SieveScriptDto::fromArray($response->json());
    }
}
