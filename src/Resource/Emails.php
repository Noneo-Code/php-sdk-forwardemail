<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Resource;

use Noneo\Sdk\ForwardEmail\ForwardEmail;
use Noneo\Sdk\ForwardEmail\Requests\Emails\CreateEmail;
use Noneo\Sdk\ForwardEmail\Requests\Emails\DeleteEmail;
use Noneo\Sdk\ForwardEmail\Requests\Emails\GetEmail;
use Noneo\Sdk\ForwardEmail\Requests\Emails\GetEmailLimit;
use Noneo\Sdk\ForwardEmail\Requests\Emails\ListEmails;
use Saloon\Http\BaseResource;
use Saloon\Http\Response;

class Emails extends BaseResource
{
    public function __construct(ForwardEmail $connector)
    {
        parent::__construct($connector);
    }

    public function listEmails(
        ?string $q = null,
        ?string $domain = null,
        ?bool $is_scheduled = null,
        ?string $sort = null,
        ?int $page = null,
        ?int $limit = null,
    ): Response {
        return $this->connector->send(new ListEmails($q, $domain, $is_scheduled, $sort, $page, $limit));
    }

    public function createEmail(
        string $from,
        string|array $to,
        ?string $subject = null,
        ?string $text = null,
        ?string $html = null,
        string|array|null $cc = null,
        string|array|null $bcc = null,
        ?array $attachments = null,
        ?string $replyTo = null,
    ): Response {
        return $this->connector->send(new CreateEmail($from, $to, $subject, $text, $html, $cc, $bcc, $attachments, $replyTo));
    }

    public function getEmail(string $id): Response
    {
        return $this->connector->send(new GetEmail($id));
    }

    public function deleteEmail(string $id): Response
    {
        return $this->connector->send(new DeleteEmail($id));
    }

    public function getEmailLimit(): Response
    {
        return $this->connector->send(new GetEmailLimit());
    }
}
