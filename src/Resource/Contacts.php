<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Resource;

use Noneo\Sdk\ForwardEmail\Dto\ContactDto;
use Noneo\Sdk\ForwardEmail\Http\Connector\ForwardEmailConnector;
use Noneo\Sdk\ForwardEmail\Http\Connector\ResponseDecoder;
use Noneo\Sdk\ForwardEmail\Requests\Contacts\CreateContact;
use Noneo\Sdk\ForwardEmail\Requests\Contacts\DeleteContact;
use Noneo\Sdk\ForwardEmail\Requests\Contacts\GetContact;
use Noneo\Sdk\ForwardEmail\Requests\Contacts\ListContacts;
use Noneo\Sdk\ForwardEmail\Requests\Contacts\UpdateContact;

/**
 * Section « Contacts » de l'API Forward Email.
 *
 * Fichier généré par `composer generate` : toute modification manuelle sera écrasée.
 */
final class Contacts
{
    /**
     * @internal
     */
    public function __construct(private readonly ForwardEmailConnector $connector)
    {
    }

    /**
     * Liste de contacts.
     *
     * `GET /v1/contacts`
     *
     * Authentification : identifiants d'alias.
     *
     * @param int|null $page  Nombre de pages de résultats à retourner
     * @param int|null $limit Nombre de résultats à afficher par page
     *
     * @return list<ContactDto>
     */
    public function listContacts(?int $page = null, ?int $limit = null): array
    {
        $response = $this->connector->send(new ListContacts(page: $page, limit: $limit));

        return array_map(ContactDto::fromArray(...), ResponseDecoder::items($response));
    }

    /**
     * Créer un contact.
     *
     * `POST /v1/contacts`
     *
     * Authentification : identifiants d'alias.
     *
     * @param string|null                     $content      Contenu de la vCard (si non fourni, il sera généré à partir d'autres champs)
     * @param string|null                     $fullName     Nom complet du contact
     * @param string|null                     $contactId    Identifiant de contact personnalisé (s'il n'est pas fourni, il sera généré automatiquement)
     * @param string|null                     $uid          Identifiant unique du contact (s'il n'est pas fourni, il sera généré automatiquement)
     * @param list<array<string, mixed>>|null $emails       Tableau d'adresses électroniques
     * @param list<array<string, mixed>>|null $phoneNumbers Tableau de numéros de téléphone
     * @param list<array<string, mixed>>|null $phones       Tableau de numéros de téléphone (alias pour phone_numbers)
     * @param list<array<string, mixed>>|null $addresses    Tableau d'adresses
     * @param bool|null                       $isGroup      Que le contact soit un groupe
     */
    public function createContact(
        ?string $content = null,
        ?string $fullName = null,
        ?string $contactId = null,
        ?string $uid = null,
        ?array $emails = null,
        ?array $phoneNumbers = null,
        ?array $phones = null,
        ?array $addresses = null,
        ?bool $isGroup = null,
    ): ContactDto {
        $response = $this->connector->send(new CreateContact(
            content: $content,
            fullName: $fullName,
            contactId: $contactId,
            uid: $uid,
            emails: $emails,
            phoneNumbers: $phoneNumbers,
            phones: $phones,
            addresses: $addresses,
            isGroup: $isGroup,
        ));

        return ContactDto::fromArray(ResponseDecoder::object($response));
    }

    /**
     * Récupérer les contacts.
     *
     * `GET /v1/contacts/{id}`
     *
     * Authentification : identifiants d'alias.
     *
     * @param string $id Identifiant de contact
     */
    public function getContact(string $id): ContactDto
    {
        $response = $this->connector->send(new GetContact(id: $id));

        return ContactDto::fromArray(ResponseDecoder::object($response));
    }

    /**
     * Mettre à jour les coordonnées.
     *
     * `PUT /v1/contacts/{id}`
     *
     * Authentification : identifiants d'alias.
     *
     * @param string                          $id           Identifiant de contact
     * @param string|null                     $content      Contenu de la vCard
     * @param string|null                     $fullName     Nom complet du contact
     * @param list<array<string, mixed>>|null $emails       Tableau d'adresses électroniques
     * @param list<array<string, mixed>>|null $phoneNumbers Tableau de numéros de téléphone
     * @param list<array<string, mixed>>|null $phones       Tableau de numéros de téléphone (alias pour phone_numbers)
     * @param list<array<string, mixed>>|null $addresses    Tableau d'adresses
     * @param bool|null                       $isGroup      Que le contact soit un groupe
     */
    public function updateContact(
        string $id,
        ?string $content = null,
        ?string $fullName = null,
        ?array $emails = null,
        ?array $phoneNumbers = null,
        ?array $phones = null,
        ?array $addresses = null,
        ?bool $isGroup = null,
    ): ContactDto {
        $response = $this->connector->send(new UpdateContact(
            id: $id,
            content: $content,
            fullName: $fullName,
            emails: $emails,
            phoneNumbers: $phoneNumbers,
            phones: $phones,
            addresses: $addresses,
            isGroup: $isGroup,
        ));

        return ContactDto::fromArray(ResponseDecoder::object($response));
    }

    /**
     * Supprimer le contact.
     *
     * `DELETE /v1/contacts/{id}`
     *
     * Authentification : identifiants d'alias.
     *
     * @param string $id Identifiant de contact
     */
    public function deleteContact(string $id): ContactDto
    {
        $response = $this->connector->send(new DeleteContact(id: $id));

        return ContactDto::fromArray(ResponseDecoder::object($response));
    }
}
