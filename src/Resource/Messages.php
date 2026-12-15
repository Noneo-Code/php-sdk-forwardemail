<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Resource;

use Noneo\Sdk\ForwardEmail\Dto\MessageDto;
use Noneo\Sdk\ForwardEmail\Http\Connector\ForwardEmailConnector;
use Noneo\Sdk\ForwardEmail\Http\Connector\ResponseDecoder;
use Noneo\Sdk\ForwardEmail\Requests\Messages\CreateMessage;
use Noneo\Sdk\ForwardEmail\Requests\Messages\DeleteMessage;
use Noneo\Sdk\ForwardEmail\Requests\Messages\GetMessage;
use Noneo\Sdk\ForwardEmail\Requests\Messages\ListMessages;
use Noneo\Sdk\ForwardEmail\Requests\Messages\UpdateMessage;

/**
 * Section « Messages » de l'API Forward Email.
 *
 * Fichier généré par `composer generate` : toute modification manuelle sera écrasée.
 */
final class Messages
{
    /**
     * @internal
     */
    public function __construct(private readonly ForwardEmailConnector $connector)
    {
    }

    /**
     * Liste et recherche de messages.
     *
     * `GET /v1/messages`
     *
     * Authentification : identifiants d'alias.
     *
     * @param int|null                       $page           Nombre de pages de résultats à retourner
     * @param int|null                       $limit          Nombre de résultats à afficher par page
     * @param string|null                    $folder         Filtrer les messages par chemin de dossier
     * @param bool|null                      $isUnread       Filtrer par état de lecture
     * @param bool|null                      $isFlagged      Filtrer par statut signalé
     * @param bool|null                      $isDeleted      Filtrer par statut supprimé
     * @param bool|null                      $isDraft        Filtrer par statut de brouillon
     * @param bool|null                      $isJunk         Filtrer par statut indésirable/spam
     * @param bool|null                      $isCopied       Filtrer par statut de copie
     * @param bool|null                      $isEncrypted    Filtrer par état de chiffrement (PGP/MIME ou S/MIME)
     * @param bool|null                      $isSearchable   Filtrer par statut consultable
     * @param bool|null                      $isExpired      Filtrer par statut expiré
     * @param bool|null                      $hasAttachments Filtrer par présence de pièces jointes
     * @param bool|null                      $hasAttachment  Filtrer par présence de pièces jointes (alias pour has_attachments)
     * @param string|null                    $subject        Recherche dans l'objet du message
     * @param string|null                    $body           Recherche dans le corps/texte du message
     * @param string|null                    $text           Recherche dans le texte du message (alias pour corps)
     * @param string|null                    $headers        Recherche dans tous les en-têtes de messages
     * @param string|null                    $messageId      Recherche par en-tête Message-ID
     * @param string|null                    $search         Recherche générale dans les en-têtes et le texte
     * @param string|null                    $q              Recherche générale (alias de recherche)
     * @param \DateTimeInterface|string|null $since          Filtrer les messages depuis cette date (format ISO 8601)
     * @param \DateTimeInterface|string|null $before         Filtrer les messages antérieurs à cette date (format ISO 8601)
     * @param int|null                       $minSize        Filtrer les messages avec une taille minimale en octets
     * @param int|null                       $maxSize        Filtrer les messages en fonction de leur taille maximale en octets
     * @param string|null                    $from           Recherche par en-tête « De »
     * @param string|null                    $to             Recherche par en-tête « À »
     * @param string|null                    $cc             Recherche par en-tête CC
     * @param string|null                    $bcc            Recherche par en-tête BCC
     * @param string|null                    $date           Recherche par en-tête de date
     * @param string|null                    $replyTo        Recherche par en-tête Répondre à
     * @param bool|null                      $lightweight    Lorsque défini sur "true", renvoie des réponses contenant uniquement les métadonnées sans les champs nodemailer ou raw
     * @param int|null                       $sinceModseq    Liste uniquement les messages du dossier modifiés ou arrivés après ce MODSEQ, comme CHANGEDSINCE en IMAP (RFC 7162) : modifications d’indicateurs et de libellé…
     *
     * @return list<MessageDto>
     */
    public function listMessages(
        ?int $page = null,
        ?int $limit = null,
        ?string $folder = null,
        ?bool $isUnread = null,
        ?bool $isFlagged = null,
        ?bool $isDeleted = null,
        ?bool $isDraft = null,
        ?bool $isJunk = null,
        ?bool $isCopied = null,
        ?bool $isEncrypted = null,
        ?bool $isSearchable = null,
        ?bool $isExpired = null,
        ?bool $hasAttachments = null,
        ?bool $hasAttachment = null,
        ?string $subject = null,
        ?string $body = null,
        ?string $text = null,
        ?string $headers = null,
        ?string $messageId = null,
        ?string $search = null,
        ?string $q = null,
        \DateTimeInterface|string|null $since = null,
        \DateTimeInterface|string|null $before = null,
        ?int $minSize = null,
        ?int $maxSize = null,
        ?string $from = null,
        ?string $to = null,
        ?string $cc = null,
        ?string $bcc = null,
        ?string $date = null,
        ?string $replyTo = null,
        ?bool $lightweight = null,
        ?int $sinceModseq = null,
    ): array {
        $response = $this->connector->send(new ListMessages(
            page: $page,
            limit: $limit,
            folder: $folder,
            isUnread: $isUnread,
            isFlagged: $isFlagged,
            isDeleted: $isDeleted,
            isDraft: $isDraft,
            isJunk: $isJunk,
            isCopied: $isCopied,
            isEncrypted: $isEncrypted,
            isSearchable: $isSearchable,
            isExpired: $isExpired,
            hasAttachments: $hasAttachments,
            hasAttachment: $hasAttachment,
            subject: $subject,
            bodyValue: $body,
            text: $text,
            headersValue: $headers,
            messageId: $messageId,
            search: $search,
            q: $q,
            since: $since,
            before: $before,
            minSize: $minSize,
            maxSize: $maxSize,
            from: $from,
            to: $to,
            cc: $cc,
            bcc: $bcc,
            date: $date,
            replyTo: $replyTo,
            lightweight: $lightweight,
            sinceModseq: $sinceModseq,
        ));

        return array_map(MessageDto::fromArray(...), ResponseDecoder::items($response));
    }

    /**
     * Créer un message.
     *
     * `POST /v1/messages`
     *
     * Authentification : identifiants d'alias.
     *
     * @param string|null                     $from        Adresse e-mail de l'expéditeur
     * @param string|list<string>|null        $to          Adresses électroniques des destinataires
     * @param string|list<string>|null        $cc          Adresses e-mail des destinataires en copie
     * @param string|list<string>|null        $bcc         Adresses e-mail des destinataires en copie cachée (BCC)
     * @param string|null                     $subject     Sujet du message
     * @param string|null                     $text        Contenu en texte brut
     * @param string|null                     $html        Contenu HTML
     * @param list<array<string, mixed>>|null $attachments Pièces jointes (format Nodemailer)
     * @param string|null                     $folder      Dossier cible (par défaut : BOÎTE DE RÉCEPTION)
     * @param string|list<string>|null        $flags       Indicateurs IMAP à définir sur le message
     * @param string|list<string>|null        $labels      Étiquettes personnalisées à ajouter au message
     */
    public function createMessage(
        ?string $from = null,
        string|array|null $to = null,
        string|array|null $cc = null,
        string|array|null $bcc = null,
        ?string $subject = null,
        ?string $text = null,
        ?string $html = null,
        ?array $attachments = null,
        ?string $folder = null,
        string|array|null $flags = null,
        string|array|null $labels = null,
    ): MessageDto {
        $response = $this->connector->send(new CreateMessage(
            from: $from,
            to: $to,
            cc: $cc,
            bcc: $bcc,
            subject: $subject,
            text: $text,
            html: $html,
            attachments: $attachments,
            folder: $folder,
            flags: $flags,
            labels: $labels,
        ));

        return MessageDto::fromArray(ResponseDecoder::object($response));
    }

    /**
     * Récupérer le message.
     *
     * `GET /v1/messages/{id}`
     *
     * Authentification : identifiants d'alias.
     *
     * @param string    $id          ID du message
     * @param bool|null $eml         Renvoyer le format EML brut au lieu du JSON
     * @param bool|null $nodemailer  Inclure l'objet Nodemailer analysé
     * @param bool|null $attachments Inclure les pièces jointes dans l'objet Nodemailer
     * @param bool|null $raw         Inclure le contenu brut du message
     */
    public function getMessage(
        string $id,
        ?bool $eml = null,
        ?bool $nodemailer = null,
        ?bool $attachments = null,
        ?bool $raw = null,
    ): mixed {
        $response = $this->connector->send(new GetMessage(
            id: $id,
            eml: $eml,
            nodemailer: $nodemailer,
            attachments: $attachments,
            raw: $raw,
        ));

        return ResponseDecoder::value($response);
    }

    /**
     * Message de mise à jour.
     *
     * `PUT /v1/messages/{id}`
     *
     * Authentification : identifiants d'alias.
     *
     * @param string                   $id           ID du message
     * @param list<string>|null        $flags        Indicateurs IMAP à définir sur le message
     * @param list<string>|null        $flagsAdd     Indicateurs IMAP à ajouter au message
     * @param list<string>|null        $flagsRemove  Indicateurs IMAP à retirer du message
     * @param string|list<string>|null $labels       Étiquettes personnalisées à ajouter au message
     * @param list<string>|null        $labelsAdd    Étiquettes à ajouter au message
     * @param list<string>|null        $labelsRemove Étiquettes à retirer du message, y compris pour les clients IMAP (qui voient les étiquettes comme des mots-clés)
     * @param string|null              $folder       Déplacer le message vers ce dossier
     * @param bool|null                $eml          Renvoyer le format EML brut au lieu du JSON
     * @param bool|null                $lightweight  Lorsque défini sur "true", renvoie uniquement les métadonnées, sans les champs nodemailer ou raw
     */
    public function updateMessage(
        string $id,
        ?array $flags = null,
        ?array $flagsAdd = null,
        ?array $flagsRemove = null,
        string|array|null $labels = null,
        ?array $labelsAdd = null,
        ?array $labelsRemove = null,
        ?string $folder = null,
        ?bool $eml = null,
        ?bool $lightweight = null,
    ): mixed {
        $response = $this->connector->send(new UpdateMessage(
            id: $id,
            flags: $flags,
            flagsAdd: $flagsAdd,
            flagsRemove: $flagsRemove,
            labels: $labels,
            labelsAdd: $labelsAdd,
            labelsRemove: $labelsRemove,
            folder: $folder,
            eml: $eml,
            lightweight: $lightweight,
        ));

        return ResponseDecoder::value($response);
    }

    /**
     * Supprimer le message.
     *
     * `DELETE /v1/messages/{id}`
     *
     * Authentification : identifiants d'alias.
     *
     * @param string $id ID du message
     */
    public function deleteMessage(string $id): MessageDto
    {
        $response = $this->connector->send(new DeleteMessage(id: $id));

        return MessageDto::fromArray(ResponseDecoder::object($response));
    }
}
