<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Requests\Members;

use Noneo\Sdk\ForwardEmail\Dto\Domain\MemberDto;
use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response;
use Saloon\Traits\Body\HasJsonBody;

class UpdateMember extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::PUT;

    public function __construct(
        private readonly string $domainId,
        private readonly string $memberId,
        private readonly string $group,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/v1/domains/' . $this->domainId . '/members/' . $this->memberId;
    }

    protected function defaultBody(): array
    {
        return [
            'group' => $this->group,
        ];
    }

    public function createDtoFromResponse(Response $response): MemberDto
    {
        return MemberDto::fromArray($response->json());
    }
}
