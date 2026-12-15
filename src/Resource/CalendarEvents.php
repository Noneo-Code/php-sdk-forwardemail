<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Resource;

use Noneo\Sdk\ForwardEmail\Dto\CalendarEventDto;
use Noneo\Sdk\ForwardEmail\Http\Connector\ForwardEmailConnector;
use Noneo\Sdk\ForwardEmail\Http\Connector\ResponseDecoder;
use Noneo\Sdk\ForwardEmail\Requests\CalendarEvents\CreateCalendarEvent;
use Noneo\Sdk\ForwardEmail\Requests\CalendarEvents\DeleteCalendarEvent;
use Noneo\Sdk\ForwardEmail\Requests\CalendarEvents\GetCalendarEvent;
use Noneo\Sdk\ForwardEmail\Requests\CalendarEvents\ListCalendarEvents;
use Noneo\Sdk\ForwardEmail\Requests\CalendarEvents\UpdateCalendarEvent;

/**
 * Section « CalendarEvents » de l'API Forward Email.
 *
 * Fichier généré par `composer generate` : toute modification manuelle sera écrasée.
 */
final class CalendarEvents
{
    /**
     * @internal
     */
    public function __construct(private readonly ForwardEmailConnector $connector)
    {
    }

    /**
     * Liste des événements du calendrier.
     *
     * `GET /v1/calendar-events`
     *
     * Authentification : identifiants d'alias.
     *
     * @param string|null                    $calendarId     Filtrer les événements par identifiant de calendrier
     * @param \DateTimeInterface|string|null $startDate      Filtrer les événements commençant à partir de cette date (format ISO 8601)
     * @param \DateTimeInterface|string|null $endDate        Filtrer les événements se terminant avant cette date (format ISO 8601)
     * @param bool|null                      $includeDeleted Inclure les événements supprimés de manière logique dans les résultats
     * @param int|null                       $page           Nombre de pages de résultats à retourner
     * @param int|null                       $limit          Nombre de résultats à afficher par page
     *
     * @return list<CalendarEventDto>
     */
    public function listCalendarEvents(
        ?string $calendarId = null,
        \DateTimeInterface|string|null $startDate = null,
        \DateTimeInterface|string|null $endDate = null,
        ?bool $includeDeleted = null,
        ?int $page = null,
        ?int $limit = null,
    ): array {
        $response = $this->connector->send(new ListCalendarEvents(
            calendarId: $calendarId,
            startDate: $startDate,
            endDate: $endDate,
            includeDeleted: $includeDeleted,
            page: $page,
            limit: $limit,
        ));

        return array_map(CalendarEventDto::fromArray(...), ResponseDecoder::items($response));
    }

    /**
     * Créer un événement dans le calendrier.
     *
     * `POST /v1/calendar-events`
     *
     * Authentification : identifiants d'alias.
     *
     * @param string      $calendarId Identifiant du calendrier auquel ajouter l'événement
     * @param string      $ical       Données iCalendar (RFC 5545) pour l'événement
     * @param string|null $eventId    ID d'événement personnalisé (s'il n'est pas fourni, il sera généré automatiquement)
     */
    public function createCalendarEvent(
        string $calendarId,
        string $ical,
        ?string $eventId = null,
    ): CalendarEventDto {
        $response = $this->connector->send(new CreateCalendarEvent(
            calendarId: $calendarId,
            ical: $ical,
            eventId: $eventId,
        ));

        return CalendarEventDto::fromArray(ResponseDecoder::object($response));
    }

    /**
     * Récupérer l'événement du calendrier.
     *
     * `GET /v1/calendar-events/{id}`
     *
     * Authentification : identifiants d'alias.
     *
     * @param string $id ID de l'événement du calendrier
     */
    public function getCalendarEvent(string $id): CalendarEventDto
    {
        $response = $this->connector->send(new GetCalendarEvent(id: $id));

        return CalendarEventDto::fromArray(ResponseDecoder::object($response));
    }

    /**
     * Mettre à jour l'événement du calendrier.
     *
     * `PUT /v1/calendar-events/{id}`
     *
     * Authentification : identifiants d'alias.
     *
     * @param string      $id         ID de l'événement du calendrier
     * @param string|null $calendarId Déplacer l'événement vers un autre calendrier
     * @param string|null $ical       Données iCalendar (RFC 5545) mises à jour pour l'événement
     */
    public function updateCalendarEvent(
        string $id,
        ?string $calendarId = null,
        ?string $ical = null,
    ): CalendarEventDto {
        $response = $this->connector->send(new UpdateCalendarEvent(
            id: $id,
            calendarId: $calendarId,
            ical: $ical,
        ));

        return CalendarEventDto::fromArray(ResponseDecoder::object($response));
    }

    /**
     * Supprimer l'événement du calendrier.
     *
     * `DELETE /v1/calendar-events/{id}`
     *
     * Authentification : identifiants d'alias.
     *
     * @param string $id ID de l'événement du calendrier
     */
    public function deleteCalendarEvent(string $id): CalendarEventDto
    {
        $response = $this->connector->send(new DeleteCalendarEvent(id: $id));

        return CalendarEventDto::fromArray(ResponseDecoder::object($response));
    }
}
