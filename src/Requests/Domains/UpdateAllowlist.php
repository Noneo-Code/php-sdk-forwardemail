<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Requests\Domains;

use Noneo\Sdk\ForwardEmail\Dto\Domain\DomainDto;
use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response;
use Saloon\Traits\Body\HasJsonBody;

class UpdateAllowlist extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::PUT;

    public function __construct(
        private readonly string $domainId,
        private readonly array $allowlist,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return sprintf('/v1/domains/%s/allowlist', $this->domainId);
    }

    protected function defaultBody(): array
    {
        return [
            'allowlist' => $this->allowlist,
        ];
    }

    public function createDtoFromResponse(Response $response): DomainDto
    {
        return DomainDto::fromArray($response->json());
    }
}
