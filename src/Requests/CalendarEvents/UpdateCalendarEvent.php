<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Requests\CalendarEvents;

use Noneo\Sdk\ForwardEmail\Support\Payload;
use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

/**
 * Mettre à jour l'événement du calendrier — `PUT /v1/calendar-events/{id}`.
 *
 * Fichier généré par `composer generate` : toute modification manuelle sera écrasée.
 *
 * @internal
 */
final class UpdateCalendarEvent extends Request implements HasBody
{
    use HasJsonBody;

    /**
     * Authentifications acceptées, d'après la spec : `AliasAuth`.
     * Une liste vide : aucune n'est exigée.
     *
     * @var list<string>
     */
    public const array SECURITY = ['AliasAuth'];

    protected Method $method = Method::PUT;

    public function __construct(
        private readonly string $id,
        private readonly ?string $calendarId = null,
        private readonly ?string $ical = null,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/v1/calendar-events/'.rawurlencode($this->id);
    }

    /**
     * @return array<string, mixed>
     */
    protected function defaultBody(): array
    {
        return Payload::body([
            'calendar_id' => $this->calendarId,
            'ical' => $this->ical,
        ]);
    }
}
