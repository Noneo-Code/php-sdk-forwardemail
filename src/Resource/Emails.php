<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Resource;

use Noneo\Sdk\ForwardEmail\Dto\EmailDto;
use Noneo\Sdk\ForwardEmail\Dto\EmailLimitDto;
use Noneo\Sdk\ForwardEmail\Http\Connector\ForwardEmailConnector;
use Noneo\Sdk\ForwardEmail\Http\Connector\ResponseDecoder;
use Noneo\Sdk\ForwardEmail\Requests\Emails\CreateEmail;
use Noneo\Sdk\ForwardEmail\Requests\Emails\DeleteEmail;
use Noneo\Sdk\ForwardEmail\Requests\Emails\GetEmail;
use Noneo\Sdk\ForwardEmail\Requests\Emails\GetEmailLimit;
use Noneo\Sdk\ForwardEmail\Requests\Emails\ListEmails;

/**
 * Section « Emails » de l'API Forward Email.
 *
 * Fichier généré par `composer generate` : toute modification manuelle sera écrasée.
 */
final class Emails
{
    /**
     * @internal
     */
    public function __construct(private readonly ForwardEmailConnector $connector)
    {
    }

    /**
     * Liste des e-mails SMTP sortants.
     *
     * `GET /v1/emails`
     *
     * Authentification : clé d'API.
     *
     * @param string|null $q             Rechercher des e-mails par métadonnées
     * @param string|null $domain        Rechercher des adresses e-mail par nom de domaine
     * @param bool|null   $isScheduled   Filtrer les e-mails programmés (e-mails dont la date d'envoi est ultérieure)
     * @param string|null $status        Filtrer par statut : pending, queued, sent, partially_sent, deferred, bounced ou rejected (plusieurs séparés par des virgules)
     * @param string|null $responseCodes Filtrer par code de réponse SMTP, par exemple 421 ou 550 (plusieurs séparés par des virgules)
     * @param string|null $startDate     Lister uniquement les e-mails créés à cette date ou après (YYYY-MM-DD), dans le fuseau horaire de votre compte (UTC s'il n'est pas défini)
     * @param string|null $endDate       Lister uniquement les e-mails créés à cette date ou avant (YYYY-MM-DD), dans le fuseau horaire de votre compte (UTC s'il n'est pas défini)
     * @param string|null $sort          Trier selon un champ spécifique (préfixer par un tiret simple pour trier dans le sens inverse de ce champ)
     * @param string|null $page          Consultez la pagination pour plus d'informations
     * @param string|null $limit         Consultez la pagination pour plus d'informations
     *
     * @return list<EmailDto>
     */
    public function listEmails(
        ?string $q = null,
        ?string $domain = null,
        ?bool $isScheduled = null,
        ?string $status = null,
        ?string $responseCodes = null,
        ?string $startDate = null,
        ?string $endDate = null,
        ?string $sort = null,
        ?string $page = null,
        ?string $limit = null,
    ): array {
        $response = $this->connector->send(new ListEmails(
            q: $q,
            domain: $domain,
            isScheduled: $isScheduled,
            status: $status,
            responseCodes: $responseCodes,
            startDate: $startDate,
            endDate: $endDate,
            sort: $sort,
            page: $page,
            limit: $limit,
        ));

        return array_map(EmailDto::fromArray(...), ResponseDecoder::items($response));
    }

    /**
     * Créer un e-mail SMTP sortant.
     *
     * `POST /v1/emails`
     *
     * Authentification : clé d'API ou identifiants d'alias.
     *
     * @param string|null                     $from           L'adresse électronique de l'expéditeur (doit exister en tant qu'alias du domaine)
     * @param string|list<string>|null        $to             Liste de destinataires séparés par des virgules ou tableau de destinataires pour l'en-tête « À »
     * @param string|list<string>|null        $cc             Liste de destinataires séparés par des virgules ou tableau de destinataires pour l'en-tête « Cc »
     * @param string|list<string>|null        $bcc            Liste de destinataires séparés par des virgules ou tableau de destinataires pour l'en-tête « Cci »
     * @param string|null                     $subject        Objet du courriel
     * @param string|null                     $text           Version en texte clair du message
     * @param string|null                     $html           Version HTML du message
     * @param list<array<string, mixed>>|null $attachments    Un tableau d'objets de pièces jointes (voir les champs communs de Nodemailer)
     * @param string|null                     $sender         L'adresse électronique de l'en-tête « Expéditeur »
     * @param string|null                     $replyTo        Adresse électronique pour l'en-tête « Répondre à »
     * @param string|null                     $inReplyTo      L'identifiant du message auquel ce message répond
     * @param string|list<string>|null        $references     Liste ou tableau d'identifiants de messages séparés par des espaces
     * @param bool|null                       $attachDataUrls Si la valeur est vraie, convertit les données : les images du contenu HTML en pièces jointes intégrées
     * @param string|null                     $watchHtml      Version HTML spécifique à l'Apple Watch du message
     * @param string|null                     $amp            Version HTML spécifique du message pour AMP4EMAIL
     * @param array<string, mixed>|null       $icalEvent      Un événement iCalendar comme contenu alternatif du message
     * @param list<array<string, mixed>>|null $alternatives   Un ensemble de contenus de messages alternatifs
     * @param string|null                     $encoding       Encodage des chaînes de texte et HTML (par exemple, 'utf-8', 'hex', 'base64')
     * @param string|null                     $raw            Message personnalisé au format RFC822 (au lieu d'utiliser la génération Nodemailer)
     * @param string|null                     $textEncoding   Encodage imposé pour les valeurs textuelles (valeurs : quoted-printable, base64)
     * @param string|null                     $priority       Niveau de priorité de l'e-mail (valeurs : high, normal, low)
     * @param mixed                           $headers        Objet ou tableau de champs d'en-tête supplémentaires
     * @param string|null                     $messageId      ID de message facultatif pour l'en-tête « ID de message »
     * @param string|null                     $date           En-tête Date facultatif
     * @param array<string, mixed>|null       $list           Objet optionnel d'en-têtes List-*
     * @param bool|null                       $requireTLS     Si cela s'avère exact, le protocole TLS est requis pour l'ensemble de la chaîne de transmission (RFC 8689)
     *
     * @return array<array-key, mixed>
     */
    public function createEmail(
        ?string $from = null,
        string|array|null $to = null,
        string|array|null $cc = null,
        string|array|null $bcc = null,
        ?string $subject = null,
        ?string $text = null,
        ?string $html = null,
        ?array $attachments = null,
        ?string $sender = null,
        ?string $replyTo = null,
        ?string $inReplyTo = null,
        string|array|null $references = null,
        ?bool $attachDataUrls = null,
        ?string $watchHtml = null,
        ?string $amp = null,
        ?array $icalEvent = null,
        ?array $alternatives = null,
        ?string $encoding = null,
        ?string $raw = null,
        ?string $textEncoding = null,
        ?string $priority = null,
        mixed $headers = null,
        ?string $messageId = null,
        ?string $date = null,
        ?array $list = null,
        ?bool $requireTLS = null,
    ): array {
        $response = $this->connector->send(new CreateEmail(
            from: $from,
            to: $to,
            cc: $cc,
            bcc: $bcc,
            subject: $subject,
            text: $text,
            html: $html,
            attachments: $attachments,
            sender: $sender,
            replyTo: $replyTo,
            inReplyTo: $inReplyTo,
            references: $references,
            attachDataUrls: $attachDataUrls,
            watchHtml: $watchHtml,
            amp: $amp,
            icalEvent: $icalEvent,
            alternatives: $alternatives,
            encoding: $encoding,
            raw: $raw,
            textEncoding: $textEncoding,
            priority: $priority,
            headersValue: $headers,
            messageId: $messageId,
            date: $date,
            list: $list,
            requireTLS: $requireTLS,
        ));

        return ResponseDecoder::object($response);
    }

    /**
     * Limite d'envoi d'e-mails SMTP sortants.
     *
     * `GET /v1/emails/limit`
     *
     * Authentification : clé d'API.
     */
    public function getEmailLimit(): EmailLimitDto
    {
        $response = $this->connector->send(new GetEmailLimit());

        return EmailLimitDto::fromArray(ResponseDecoder::object($response));
    }

    /**
     * Récupérer les e-mails SMTP sortants.
     *
     * `GET /v1/emails/{id}`
     *
     * Authentification : clé d'API.
     *
     * @param string $id Identifiant de l'e-mail ou identifiant du message
     */
    public function getEmail(string $id): EmailDto
    {
        $response = $this->connector->send(new GetEmail(id: $id));

        return EmailDto::fromArray(ResponseDecoder::object($response));
    }

    /**
     * Supprimer les e-mails SMTP sortants.
     *
     * `DELETE /v1/emails/{id}`
     *
     * Authentification : clé d'API.
     *
     * @param string $id Identifiant de l'e-mail ou identifiant du message
     *
     * @return array<array-key, mixed>
     */
    public function deleteEmail(string $id): array
    {
        $response = $this->connector->send(new DeleteEmail(id: $id));

        return ResponseDecoder::object($response);
    }
}
