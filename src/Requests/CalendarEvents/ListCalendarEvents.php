<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Requests\CalendarEvents;

use Noneo\Sdk\ForwardEmail\Support\Payload;
use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Liste des événements du calendrier — `GET /v1/calendar-events`.
 *
 * Fichier généré par `composer generate` : toute modification manuelle sera écrasée.
 *
 * @internal
 */
final class ListCalendarEvents extends Request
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
        private readonly ?string $calendarId = null,
        private readonly \DateTimeInterface|string|null $startDate = null,
        private readonly \DateTimeInterface|string|null $endDate = null,
        private readonly ?bool $includeDeleted = null,
        private readonly ?int $page = null,
        private readonly ?int $limit = null,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/v1/calendar-events';
    }

    /**
     * @return array<string, mixed>
     */
    protected function defaultQuery(): array
    {
        return Payload::query([
            'calendar_id' => $this->calendarId,
            'start_date' => $this->startDate,
            'end_date' => $this->endDate,
            'include_deleted' => $this->includeDeleted,
            'page' => $this->page,
            'limit' => $this->limit,
        ]);
    }
}
