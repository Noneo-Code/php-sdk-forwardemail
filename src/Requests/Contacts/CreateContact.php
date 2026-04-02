<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Requests\Contacts;

use Noneo\Sdk\ForwardEmail\Dto\Contact\ContactDto;
use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response;
use Saloon\Traits\Body\HasJsonBody;

class CreateContact extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

    public function __construct(
        private readonly ?string $content = null,
        private readonly ?string $full_name = null,
        private readonly ?string $contact_id = null,
        private readonly ?string $uid = null,
        private readonly ?array $emails = null,
        private readonly ?array $phone_numbers = null,
        private readonly ?array $phones = null,
        private readonly ?array $addresses = null,
        private readonly ?bool $is_group = null,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/v1/contacts';
    }

    protected function defaultBody(): array
    {
        $body = [];

        if ($this->content !== null) {
            $body['content'] = $this->content;
        }

        if ($this->full_name !== null) {
            $body['full_name'] = $this->full_name;
        }

        if ($this->contact_id !== null) {
            $body['contact_id'] = $this->contact_id;
        }

        if ($this->uid !== null) {
            $body['uid'] = $this->uid;
        }

        if ($this->emails !== null) {
            $body['emails'] = $this->emails;
        }

        if ($this->phone_numbers !== null) {
            $body['phone_numbers'] = $this->phone_numbers;
        }

        if ($this->phones !== null) {
            $body['phones'] = $this->phones;
        }

        if ($this->addresses !== null) {
            $body['addresses'] = $this->addresses;
        }

        if ($this->is_group !== null) {
            $body['is_group'] = $this->is_group;
        }

        return $body;
    }

    public function createDtoFromResponse(Response $response): ContactDto
    {
        return ContactDto::fromArray($response->json());
    }
}
