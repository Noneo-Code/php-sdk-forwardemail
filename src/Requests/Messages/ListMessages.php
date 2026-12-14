<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Requests\Messages;

use Noneo\Sdk\ForwardEmail\Support\Payload;
use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Liste et recherche de messages — `GET /v1/messages`.
 *
 * Fichier généré par `composer generate` : toute modification manuelle sera écrasée.
 *
 * @internal
 */
final class ListMessages extends Request
{
    /**
     * Authentifications acceptées, d'après la spec : `AliasAuth`.
     * Une liste vide : aucune n'est exigée.
     *
     * @var list<string>
     */
    public const array SECURITY = ['AliasAuth'];

    protected Method $method = Method::GET;

    public function __construct(
        private readonly ?int $page = null,
        private readonly ?int $limit = null,
        private readonly ?string $folder = null,
        private readonly ?bool $isUnread = null,
        private readonly ?bool $isFlagged = null,
        private readonly ?bool $isDeleted = null,
        private readonly ?bool $isDraft = null,
        private readonly ?bool $isJunk = null,
        private readonly ?bool $isCopied = null,
        private readonly ?bool $isEncrypted = null,
        private readonly ?bool $isSearchable = null,
        private readonly ?bool $isExpired = null,
        private readonly ?bool $hasAttachments = null,
        private readonly ?bool $hasAttachment = null,
        private readonly ?string $subject = null,
        private readonly ?string $bodyValue = null,
        private readonly ?string $text = null,
        private readonly ?string $headersValue = null,
        private readonly ?string $messageId = null,
        private readonly ?string $search = null,
        private readonly ?string $q = null,
        private readonly \DateTimeInterface|string|null $since = null,
        private readonly \DateTimeInterface|string|null $before = null,
        private readonly ?int $minSize = null,
        private readonly ?int $maxSize = null,
        private readonly ?string $from = null,
        private readonly ?string $to = null,
        private readonly ?string $cc = null,
        private readonly ?string $bcc = null,
        private readonly ?string $date = null,
        private readonly ?string $replyTo = null,
        private readonly ?bool $lightweight = null,
        private readonly ?int $sinceModseq = null,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/v1/messages';
    }

    /**
     * @return array<string, mixed>
     */
    protected function defaultQuery(): array
    {
        return Payload::query([
            'page' => $this->page,
            'limit' => $this->limit,
            'folder' => $this->folder,
            'is_unread' => $this->isUnread,
            'is_flagged' => $this->isFlagged,
            'is_deleted' => $this->isDeleted,
            'is_draft' => $this->isDraft,
            'is_junk' => $this->isJunk,
            'is_copied' => $this->isCopied,
            'is_encrypted' => $this->isEncrypted,
            'is_searchable' => $this->isSearchable,
            'is_expired' => $this->isExpired,
            'has_attachments' => $this->hasAttachments,
            'has_attachment' => $this->hasAttachment,
            'subject' => $this->subject,
            'body' => $this->bodyValue,
            'text' => $this->text,
            'headers' => $this->headersValue,
            'message_id' => $this->messageId,
            'search' => $this->search,
            'q' => $this->q,
            'since' => $this->since,
            'before' => $this->before,
            'min_size' => $this->minSize,
            'max_size' => $this->maxSize,
            'from' => $this->from,
            'to' => $this->to,
            'cc' => $this->cc,
            'bcc' => $this->bcc,
            'date' => $this->date,
            'reply-to' => $this->replyTo,
            'lightweight' => $this->lightweight,
            'since_modseq' => $this->sinceModseq,
        ]);
    }
}
