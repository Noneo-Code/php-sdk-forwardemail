<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Requests\Messages;

use Noneo\Sdk\ForwardEmail\Dto\Message\MessageDto;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response;
use Saloon\PaginationPlugin\Contracts\Paginatable;

class ListMessages extends Request implements Paginatable
{
    protected Method $method = Method::GET;

    public function __construct(
        private readonly ?int $page = null,
        private readonly ?int $limit = null,
        private readonly ?string $folder = null,
        private readonly ?bool $is_unread = null,
        private readonly ?bool $is_flagged = null,
        private readonly ?bool $is_deleted = null,
        private readonly ?bool $is_draft = null,
        private readonly ?bool $is_junk = null,
        private readonly ?bool $has_attachment = null,
        private readonly ?string $subject = null,
        private readonly ?string $q = null,
        private readonly ?string $since = null,
        private readonly ?string $before = null,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/v1/messages';
    }

    public function defaultQuery(): array
    {
        $query = [
            'page' => $this->page,
            'limit' => $this->limit,
            'folder' => $this->folder,
            'is_unread' => $this->is_unread,
            'is_flagged' => $this->is_flagged,
            'is_deleted' => $this->is_deleted,
            'is_draft' => $this->is_draft,
            'is_junk' => $this->is_junk,
            'has_attachment' => $this->has_attachment,
            'subject' => $this->subject,
            'q' => $this->q,
            'since' => $this->since,
            'before' => $this->before,
        ];

        return array_filter($query, static fn ($value) => $value !== null);
    }

    /**
     * @return MessageDto[]
     */
    public function createDtoFromResponse(Response $response): array
    {
        return array_map(fn (array $data) => MessageDto::fromArray($data), $response->json());
    }
}
