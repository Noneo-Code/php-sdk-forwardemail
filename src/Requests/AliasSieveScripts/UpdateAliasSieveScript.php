<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Requests\AliasSieveScripts;

use Noneo\Sdk\ForwardEmail\Dto\SieveScript\SieveScriptDto;
use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response;
use Saloon\Traits\Body\HasJsonBody;

class UpdateAliasSieveScript extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::PUT;

    public function __construct(
        private readonly string $scriptId,
        private readonly ?string $content = null,
        private readonly ?string $description = null,
        private readonly ?bool $activate = null,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return sprintf('/v1/sieve-scripts/%s', $this->scriptId);
    }

    protected function defaultBody(): array
    {
        $body = [
            'content' => $this->content,
            'description' => $this->description,
            'activate' => $this->activate,
        ];

        return array_filter($body, static fn ($value) => $value !== null);
    }

    public function createDtoFromResponse(Response $response): SieveScriptDto
    {
        return SieveScriptDto::fromArray($response->json());
    }
}
