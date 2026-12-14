<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Resource;

use Noneo\Sdk\ForwardEmail\Dto\CalendarDto;
use Noneo\Sdk\ForwardEmail\Http\Connector\ForwardEmailConnector;
use Noneo\Sdk\ForwardEmail\Http\Connector\ResponseDecoder;
use Noneo\Sdk\ForwardEmail\Requests\Calendars\CreateCalendar;
use Noneo\Sdk\ForwardEmail\Requests\Calendars\DeleteCalendar;
use Noneo\Sdk\ForwardEmail\Requests\Calendars\GetCalendar;
use Noneo\Sdk\ForwardEmail\Requests\Calendars\ListCalendars;
use Noneo\Sdk\ForwardEmail\Requests\Calendars\UpdateCalendar;

/**
 * Section « Calendars » de l'API Forward Email.
 *
 * Fichier généré par `composer generate` : toute modification manuelle sera écrasée.
 */
final class Calendars
{
    /**
     * @internal
     */
    public function __construct(private readonly ForwardEmailConnector $connector)
    {
    }

    /**
     * Liste des calendriers.
     *
     * `GET /v1/calendars`
     *
     * Authentification : identifiants d'alias.
     *
     * @param int|null $page  Nombre de pages de résultats à retourner
     * @param int|null $limit Nombre de résultats à afficher par page
     *
     * @return list<CalendarDto>
     */
    public function listCalendars(?int $page = null, ?int $limit = null): array
    {
        $response = $this->connector->send(new ListCalendars(page: $page, limit: $limit));

        return array_map(CalendarDto::fromArray(...), ResponseDecoder::items($response));
    }

    /**
     * Créer un calendrier.
     *
     * `POST /v1/calendars`
     *
     * Authentification : identifiants d'alias.
     *
     * @param string      $name        Nom du calendrier
     * @param string|null $calendarId  Identifiant personnalisé du calendrier (s'il n'est pas fourni, il sera généré automatiquement)
     * @param string|null $description Description du calendrier
     * @param string|null $color       Couleur du calendrier (format hexadécimal, généré automatiquement si non fourni)
     * @param string|null $timezone    Fuseau horaire du calendrier (par défaut : fuseau horaire de l’utilisateur ou UTC)
     * @param int|null    $order       Ordre d'affichage du calendrier (par défaut : 0)
     */
    public function createCalendar(
        string $name,
        ?string $calendarId = null,
        ?string $description = null,
        ?string $color = null,
        ?string $timezone = null,
        ?int $order = null,
    ): CalendarDto {
        $response = $this->connector->send(new CreateCalendar(
            name: $name,
            calendarId: $calendarId,
            description: $description,
            color: $color,
            timezone: $timezone,
            order: $order,
        ));

        return CalendarDto::fromArray(ResponseDecoder::object($response));
    }

    /**
     * Récupérer le calendrier.
     *
     * `GET /v1/calendars/{id}`
     *
     * Authentification : identifiants d'alias.
     *
     * @param string $id ID du calendrier
     */
    public function getCalendar(string $id): CalendarDto
    {
        $response = $this->connector->send(new GetCalendar(id: $id));

        return CalendarDto::fromArray(ResponseDecoder::object($response));
    }

    /**
     * Mettre à jour le calendrier.
     *
     * `PUT /v1/calendars/{id}`
     *
     * Authentification : identifiants d'alias.
     *
     * @param string      $id          ID du calendrier
     * @param string|null $name        Nom du calendrier
     * @param string|null $description Description du calendrier
     * @param string|null $color       Couleur du calendrier (format hexadécimal)
     * @param string|null $timezone    fuseau horaire du calendrier
     * @param int|null    $order       Ordre d'affichage du calendrier
     */
    public function updateCalendar(
        string $id,
        ?string $name = null,
        ?string $description = null,
        ?string $color = null,
        ?string $timezone = null,
        ?int $order = null,
    ): CalendarDto {
        $response = $this->connector->send(new UpdateCalendar(
            id: $id,
            name: $name,
            description: $description,
            color: $color,
            timezone: $timezone,
            order: $order,
        ));

        return CalendarDto::fromArray(ResponseDecoder::object($response));
    }

    /**
     * Supprimer le calendrier.
     *
     * `DELETE /v1/calendars/{id}`
     *
     * Authentification : identifiants d'alias.
     *
     * @param string $id ID du calendrier
     */
    public function deleteCalendar(string $id): CalendarDto
    {
        $response = $this->connector->send(new DeleteCalendar(id: $id));

        return CalendarDto::fromArray(ResponseDecoder::object($response));
    }
}
