<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Requests\Messages;

use Noneo\Sdk\ForwardEmail\Dto\Message\MessageDto;
use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response;
use Saloon\Traits\Body\HasJsonBody;

class CreateMessage extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

    public function __construct(
        private readonly ?string $from = null,
        private readonly ?string $to = null,
        private readonly ?string $cc = null,
        private readonly ?string $bcc = null,
        private readonly ?string $subject = null,
        private readonly ?string $text = null,
        private readonly ?string $html = null,
        private readonly ?array $attachments = null,
        private readonly ?string $folder = null,
        private readonly ?array $flags = null,
        private readonly ?array $labels = null,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/v1/messages';
    }

    protected function defaultBody(): array
    {
        $body = [
            'from' => $this->from,
            'to' => $this->to,
            'cc' => $this->cc,
            'bcc' => $this->bcc,
            'subject' => $this->subject,
            'text' => $this->text,
            'html' => $this->html,
            'attachments' => $this->attachments,
            'folder' => $this->folder,
            'flags' => $this->flags,
            'labels' => $this->labels,
        ];

        return array_filter($body, static fn ($value) => $value !== null);
    }

    public function createDtoFromResponse(Response $response): MessageDto
    {
        return MessageDto::fromArray($response->json());
    }
}
