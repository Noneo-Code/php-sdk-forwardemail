<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Requests\Emails;

use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

class CreateEmail extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

    public function __construct(
        private readonly string $from,
        private readonly string|array $to,
        private readonly ?string $subject = null,
        private readonly ?string $text = null,
        private readonly ?string $html = null,
        private readonly string|array|null $cc = null,
        private readonly string|array|null $bcc = null,
        private readonly ?array $attachments = null,
        private readonly ?string $replyTo = null,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/v1/emails';
    }

    protected function defaultBody(): array
    {
        $body = [
            'from' => $this->from,
            'to' => $this->to,
        ];

        if ($this->subject !== null) {
            $body['subject'] = $this->subject;
        }

        if ($this->text !== null) {
            $body['text'] = $this->text;
        }

        if ($this->html !== null) {
            $body['html'] = $this->html;
        }

        if ($this->cc !== null) {
            $body['cc'] = $this->cc;
        }

        if ($this->bcc !== null) {
            $body['bcc'] = $this->bcc;
        }

        if ($this->attachments !== null) {
            $body['attachments'] = $this->attachments;
        }

        if ($this->replyTo !== null) {
            $body['replyTo'] = $this->replyTo;
        }

        return $body;
    }
}
