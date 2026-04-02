<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Requests\Aliases;

use Noneo\Sdk\ForwardEmail\Dto\Alias\AliasDto;
use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response;
use Saloon\Traits\Body\HasJsonBody;

class UpdateAlias extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::PUT;

    public function __construct(
        private readonly string $domainId,
        private readonly string $aliasId,
        private readonly ?string $name = null,
        private readonly ?array $recipients = null,
        private readonly ?string $description = null,
        private readonly ?array $labels = null,
        private readonly ?bool $has_recipient_verification = null,
        private readonly ?bool $is_enabled = null,
        private readonly ?int $error_code_if_disabled = null,
        private readonly ?bool $has_imap = null,
        private readonly ?bool $has_pgp = null,
        private readonly ?string $public_key = null,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/v1/domains/' . $this->domainId . '/aliases/' . $this->aliasId;
    }

    protected function defaultBody(): array
    {
        $body = [];

        if ($this->name !== null) {
            $body['name'] = $this->name;
        }

        if ($this->recipients !== null) {
            $body['recipients'] = $this->recipients;
        }

        if ($this->description !== null) {
            $body['description'] = $this->description;
        }

        if ($this->labels !== null) {
            $body['labels'] = $this->labels;
        }

        if ($this->has_recipient_verification !== null) {
            $body['has_recipient_verification'] = $this->has_recipient_verification;
        }

        if ($this->is_enabled !== null) {
            $body['is_enabled'] = $this->is_enabled;
        }

        if ($this->error_code_if_disabled !== null) {
            $body['error_code_if_disabled'] = $this->error_code_if_disabled;
        }

        if ($this->has_imap !== null) {
            $body['has_imap'] = $this->has_imap;
        }

        if ($this->has_pgp !== null) {
            $body['has_pgp'] = $this->has_pgp;
        }

        if ($this->public_key !== null) {
            $body['public_key'] = $this->public_key;
        }

        return $body;
    }

    public function createDtoFromResponse(Response $response): AliasDto
    {
        return AliasDto::fromArray($response->json());
    }
}
