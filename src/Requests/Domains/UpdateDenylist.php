<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Requests\Domains;

use Noneo\Sdk\ForwardEmail\Dto\Domain\DomainDto;
use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response;
use Saloon\Traits\Body\HasJsonBody;

class UpdateDenylist extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::PUT;

    public function __construct(
        private readonly string $domainId,
        private readonly array $denylist,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return sprintf('/v1/domains/%s/denylist', $this->domainId);
    }

    protected function defaultBody(): array
    {
        return [
            'denylist' => $this->denylist,
        ];
    }

    public function createDtoFromResponse(Response $response): DomainDto
    {
        return DomainDto::fromArray($response->json());
    }
}
