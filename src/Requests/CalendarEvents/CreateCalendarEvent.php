<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Requests\CalendarEvents;

use Noneo\Sdk\ForwardEmail\Support\Payload;
use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

/**
 * Créer un événement dans le calendrier — `POST /v1/calendar-events`.
 *
 * Fichier généré par `composer generate` : toute modification manuelle sera écrasée.
 *
 * @internal
 */
final class CreateCalendarEvent extends Request implements HasBody
{
    use HasJsonBody;

    /**
     * Authentifications acceptées, d'après la spec : `AliasAuth`.
     * Une liste vide : aucune n'est exigée.
     *
     * @var list<string>
     */
    public const array SECURITY = ['AliasAuth'];

    protected Method $method = Method::POST;

    public function __construct(
        private readonly string $calendarId,
        private readonly string $ical,
        private readonly ?string $eventId = null,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/v1/calendar-events';
    }

    /**
     * @return array<string, mixed>
     */
    protected function defaultBody(): array
    {
        return Payload::body([
            'calendar_id' => $this->calendarId,
            'ical' => $this->ical,
            'event_id' => $this->eventId,
        ]);
    }
}
