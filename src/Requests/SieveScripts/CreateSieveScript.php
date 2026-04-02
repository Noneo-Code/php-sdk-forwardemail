<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Requests\SieveScripts;

use Noneo\Sdk\ForwardEmail\Dto\SieveScript\SieveScriptDto;
use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response;
use Saloon\Traits\Body\HasJsonBody;

class CreateSieveScript extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

    public function __construct(
        private readonly string $domainId,
        private readonly string $aliasId,
        private readonly string $name,
        private readonly string $content,
        private readonly ?bool $is_active = null,
        private readonly ?int $priority = null,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return sprintf('/v1/domains/%s/aliases/%s/sieve', $this->domainId, $this->aliasId);
    }

    protected function defaultBody(): array
    {
        $body = [
            'name' => $this->name,
            'content' => $this->content,
            'is_active' => $this->is_active,
            'priority' => $this->priority,
        ];

        return array_filter($body, static fn ($value) => $value !== null);
    }

    public function createDtoFromResponse(Response $response): SieveScriptDto
    {
        return SieveScriptDto::fromArray($response->json());
    }
}
