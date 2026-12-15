<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Requests\Emails;

use Noneo\Sdk\ForwardEmail\Support\Payload;
use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Liste des e-mails SMTP sortants — `GET /v1/emails`.
 *
 * Fichier généré par `composer generate` : toute modification manuelle sera écrasée.
 *
 * @internal
 */
final class ListEmails extends Request
{
    /**
     * Authentifications acceptées, d'après la spec : `ApiKeyAuth`.
     * Une liste vide : aucune n'est exigée.
     *
     * @var list<string>
     */
    public const array SECURITY = ['ApiKeyAuth'];

    protected Method $method = Method::GET;

    public function __construct(
        private readonly ?string $q = null,
        private readonly ?string $domain = null,
        private readonly ?bool $isScheduled = null,
        private readonly ?string $status = null,
        private readonly ?string $responseCodes = null,
        private readonly ?string $startDate = null,
        private readonly ?string $endDate = null,
        private readonly ?string $sort = null,
        private readonly ?string $page = null,
        private readonly ?string $limit = null,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/v1/emails';
    }

    /**
     * @return array<string, mixed>
     */
    protected function defaultQuery(): array
    {
        return Payload::query([
            'q' => $this->q,
            'domain' => $this->domain,
            'is_scheduled' => $this->isScheduled,
            'status' => $this->status,
            'response_codes' => $this->responseCodes,
            'start_date' => $this->startDate,
            'end_date' => $this->endDate,
            'sort' => $this->sort,
            'page' => $this->page,
            'limit' => $this->limit,
        ]);
    }
}
