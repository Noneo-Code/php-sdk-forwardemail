<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Resource;

use Noneo\Sdk\ForwardEmail\ForwardEmail;
use Noneo\Sdk\ForwardEmail\Requests\Aliases\CreateAlias;
use Noneo\Sdk\ForwardEmail\Requests\Aliases\DeleteAlias;
use Noneo\Sdk\ForwardEmail\Requests\Aliases\GenerateAliasPassword;
use Noneo\Sdk\ForwardEmail\Requests\Aliases\GetAlias;
use Noneo\Sdk\ForwardEmail\Requests\Aliases\ListAliases;
use Noneo\Sdk\ForwardEmail\Requests\Aliases\UpdateAlias;
use Saloon\Http\BaseResource;
use Saloon\Http\Response;

class Aliases extends BaseResource
{
    public function __construct(ForwardEmail $connector)
    {
        parent::__construct($connector);
    }

    public function listAliases(
        string $domainId,
        ?string $q = null,
        ?string $name = null,
        ?string $recipient = null,
        ?string $sort = null,
        ?int $page = null,
        ?int $limit = null,
    ): Response {
        return $this->connector->send(new ListAliases($domainId, $q, $name, $recipient, $sort, $page, $limit));
    }

    public function createAlias(
        string $domainId,
        ?string $name = null,
        ?array $recipients = null,
        ?string $description = null,
        ?array $labels = null,
        ?bool $has_recipient_verification = null,
        ?bool $is_enabled = null,
        ?int $error_code_if_disabled = null,
        ?bool $has_imap = null,
        ?bool $has_pgp = null,
        ?string $public_key = null,
    ): Response {
        return $this->connector->send(new CreateAlias($domainId, $name, $recipients, $description, $labels, $has_recipient_verification, $is_enabled, $error_code_if_disabled, $has_imap, $has_pgp, $public_key));
    }

    public function getAlias(string $domainId, string $aliasId): Response
    {
        return $this->connector->send(new GetAlias($domainId, $aliasId));
    }

    public function updateAlias(
        string $domainId,
        string $aliasId,
        ?string $name = null,
        ?array $recipients = null,
        ?string $description = null,
        ?array $labels = null,
        ?bool $has_recipient_verification = null,
        ?bool $is_enabled = null,
        ?int $error_code_if_disabled = null,
        ?bool $has_imap = null,
        ?bool $has_pgp = null,
        ?string $public_key = null,
    ): Response {
        return $this->connector->send(new UpdateAlias($domainId, $aliasId, $name, $recipients, $description, $labels, $has_recipient_verification, $is_enabled, $error_code_if_disabled, $has_imap, $has_pgp, $public_key));
    }

    public function deleteAlias(string $domainId, string $aliasId): Response
    {
        return $this->connector->send(new DeleteAlias($domainId, $aliasId));
    }

    public function generateAliasPassword(
        string $domainId,
        string $aliasId,
        ?string $new_password = null,
        ?string $password = null,
        ?bool $is_override = null,
        ?string $emailed_instructions = null,
    ): Response {
        return $this->connector->send(new GenerateAliasPassword($domainId, $aliasId, $new_password, $password, $is_override, $emailed_instructions));
    }
}
