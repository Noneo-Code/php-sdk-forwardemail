<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Resource;

use Noneo\Sdk\ForwardEmail\ForwardEmailAlias;
use Noneo\Sdk\ForwardEmail\Requests\Messages\CreateMessage;
use Noneo\Sdk\ForwardEmail\Requests\Messages\DeleteMessage;
use Noneo\Sdk\ForwardEmail\Requests\Messages\GetMessage;
use Noneo\Sdk\ForwardEmail\Requests\Messages\ListMessages;
use Noneo\Sdk\ForwardEmail\Requests\Messages\UpdateMessage;
use Saloon\Http\BaseResource;
use Saloon\Http\Response;

class Messages extends BaseResource
{
    public function __construct(ForwardEmailAlias $connector)
    {
        parent::__construct($connector);
    }

    public function listMessages(
        ?int $page = null,
        ?int $limit = null,
        ?string $folder = null,
        ?bool $isUnread = null,
        ?bool $isFlagged = null,
        ?bool $isDeleted = null,
        ?bool $isDraft = null,
        ?bool $isJunk = null,
        ?bool $hasAttachment = null,
        ?string $subject = null,
        ?string $q = null,
        ?string $since = null,
        ?string $before = null,
    ): Response {
        return $this->connector->send(new ListMessages(
            $page,
            $limit,
            $folder,
            $isUnread,
            $isFlagged,
            $isDeleted,
            $isDraft,
            $isJunk,
            $hasAttachment,
            $subject,
            $q,
            $since,
            $before,
        ));
    }

    public function createMessage(
        ?string $from = null,
        ?string $to = null,
        ?string $cc = null,
        ?string $bcc = null,
        ?string $subject = null,
        ?string $text = null,
        ?string $html = null,
        ?array $attachments = null,
        ?string $folder = null,
        ?array $flags = null,
        ?array $labels = null,
    ): Response {
        return $this->connector->send(new CreateMessage(
            $from,
            $to,
            $cc,
            $bcc,
            $subject,
            $text,
            $html,
            $attachments,
            $folder,
            $flags,
            $labels,
        ));
    }

    public function getMessage(string $id): Response
    {
        return $this->connector->send(new GetMessage($id));
    }

    public function updateMessage(
        string $id,
        ?array $flags = null,
        ?array $labels = null,
        ?string $folder = null,
    ): Response {
        return $this->connector->send(new UpdateMessage($id, $flags, $labels, $folder));
    }

    public function deleteMessage(string $id): Response
    {
        return $this->connector->send(new DeleteMessage($id));
    }
}
