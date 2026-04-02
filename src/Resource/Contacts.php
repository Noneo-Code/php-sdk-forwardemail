<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Resource;

use Noneo\Sdk\ForwardEmail\ForwardEmailAlias;
use Noneo\Sdk\ForwardEmail\Requests\Contacts\CreateContact;
use Noneo\Sdk\ForwardEmail\Requests\Contacts\DeleteContact;
use Noneo\Sdk\ForwardEmail\Requests\Contacts\GetContact;
use Noneo\Sdk\ForwardEmail\Requests\Contacts\ListContacts;
use Noneo\Sdk\ForwardEmail\Requests\Contacts\UpdateContact;
use Saloon\Http\BaseResource;
use Saloon\Http\Response;

class Contacts extends BaseResource
{
    public function __construct(ForwardEmailAlias $connector)
    {
        parent::__construct($connector);
    }

    public function listContacts(
        ?int $page = null,
        ?int $limit = null,
    ): Response {
        return $this->connector->send(new ListContacts($page, $limit));
    }

    public function createContact(
        ?string $content = null,
        ?string $full_name = null,
        ?string $contact_id = null,
        ?string $uid = null,
        ?array $emails = null,
        ?array $phone_numbers = null,
        ?array $phones = null,
        ?array $addresses = null,
        ?bool $is_group = null,
    ): Response {
        return $this->connector->send(new CreateContact($content, $full_name, $contact_id, $uid, $emails, $phone_numbers, $phones, $addresses, $is_group));
    }

    public function getContact(string $id): Response
    {
        return $this->connector->send(new GetContact($id));
    }

    public function updateContact(
        string $id,
        ?string $content = null,
        ?string $full_name = null,
        ?array $emails = null,
        ?array $phone_numbers = null,
        ?array $phones = null,
        ?array $addresses = null,
        ?bool $is_group = null,
    ): Response {
        return $this->connector->send(new UpdateContact($id, $content, $full_name, $emails, $phone_numbers, $phones, $addresses, $is_group));
    }

    public function deleteContact(string $id): Response
    {
        return $this->connector->send(new DeleteContact($id));
    }
}
