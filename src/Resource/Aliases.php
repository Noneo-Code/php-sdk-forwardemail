<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Resource;

use Noneo\Sdk\ForwardEmail\Dto\AliasDto;
use Noneo\Sdk\ForwardEmail\Http\Connector\ForwardEmailConnector;
use Noneo\Sdk\ForwardEmail\Http\Connector\ResponseDecoder;
use Noneo\Sdk\ForwardEmail\Requests\Aliases\CreateAlias;
use Noneo\Sdk\ForwardEmail\Requests\Aliases\DeleteAlias;
use Noneo\Sdk\ForwardEmail\Requests\Aliases\GenerateAliasPassword;
use Noneo\Sdk\ForwardEmail\Requests\Aliases\GetAlias;
use Noneo\Sdk\ForwardEmail\Requests\Aliases\ListAliases;
use Noneo\Sdk\ForwardEmail\Requests\Aliases\UpdateAlias;

/**
 * Section « Aliases » de l'API Forward Email.
 *
 * Fichier généré par `composer generate` : toute modification manuelle sera écrasée.
 */
final class Aliases
{
    /**
     * @internal
     */
    public function __construct(private readonly ForwardEmailConnector $connector)
    {
    }

    /**
     * Générer un alias de mot de passe.
     *
     * `POST /v1/domains/{domain_id}/aliases/{alias_id}/generate-password`
     *
     * Authentification : aucune.
     *
     * @param string      $domainId            Nom de domaine pleinement qualifié (FQDN)
     * @param string      $aliasId             Identifiant unique de l'alias
     * @param string|null $newPassword         Votre nouveau mot de passe personnalisé à utiliser pour l'alias
     * @param string|null $password            Mot de passe existant pour l'alias : à modifier sans supprimer le stockage de la boîte aux lettres
     * @param bool|null   $isOverride          Remplacer le mot de passe existant et supprimer le stockage IMAP (à utiliser avec précaution)
     * @param string|null $emailedInstructions Adresse e-mail pour envoyer le mot de passe de l'alias et les instructions de configuration
     *
     * @return array<array-key, mixed>
     */
    public function generateAliasPassword(
        string $domainId,
        string $aliasId,
        #[\SensitiveParameter] ?string $newPassword = null,
        #[\SensitiveParameter] ?string $password = null,
        ?bool $isOverride = null,
        ?string $emailedInstructions = null,
    ): array {
        $response = $this->connector->send(new GenerateAliasPassword(
            domainId: $domainId,
            aliasId: $aliasId,
            newPassword: $newPassword,
            password: $password,
            isOverride: $isOverride,
            emailedInstructions: $emailedInstructions,
        ));

        return ResponseDecoder::object($response);
    }

    /**
     * Liste des alias de domaine.
     *
     * `GET /v1/domains/{domain_id}/aliases`
     *
     * Authentification : clé d'API.
     *
     * @param string      $domainId  ID de domaine
     * @param string|null $q         Recherche d'alias dans un domaine par nom, libellé ou destinataire
     * @param string|null $name      Recherche d'alias dans un domaine par nom
     * @param string|null $recipient Recherche d'alias dans un domaine par destinataire
     * @param string|null $sort      Trier selon un champ spécifique (préfixer par un seul tiret pour un tri inverse)
     * @param int|null    $page      Nombre de pages de résultats à retourner
     * @param int|null    $limit     Nombre de résultats à afficher par page
     *
     * @return list<AliasDto>
     */
    public function listAliases(
        string $domainId,
        ?string $q = null,
        ?string $name = null,
        ?string $recipient = null,
        ?string $sort = null,
        ?int $page = null,
        ?int $limit = null,
    ): array {
        $response = $this->connector->send(new ListAliases(
            domainId: $domainId,
            q: $q,
            name: $name,
            recipient: $recipient,
            sort: $sort,
            page: $page,
            limit: $limit,
        ));

        return array_map(AliasDto::fromArray(...), ResponseDecoder::items($response));
    }

    /**
     * Créer un nouvel alias de domaine.
     *
     * `POST /v1/domains/{domain_id}/aliases`
     *
     * Authentification : clé d'API.
     *
     * @param string                   $domainId                   ID de domaine
     * @param string|null              $name                       Nom d'alias (si non fourni ou si vide, un alias aléatoire est généré)
     * @param string|list<string>|null $recipients                 Liste des destinataires
     * @param string|null              $description                Description de l'alias
     * @param string|list<string>|null $labels
     * @param bool|null                $hasRecipientVerification   Exiger que les destinataires cliquent sur le lien de vérification (paramètre par défaut du domaine)
     * @param bool|null                $isEnabled                  Faut-il activer ou désactiver cet alias ?
     * @param float|null               $errorCodeIfDisabled        Code d'erreur si l'alias est désactivé (valeurs : 250, 421, 550)
     * @param bool|null                $hasImap                    Activer ou désactiver le stockage IMAP pour cet alias
     * @param bool|null                $hasPgp                     Activer ou désactiver le chiffrement OpenPGP pour cet alias
     * @param string|null              $publicKey                  Clé publique OpenPGP au format ASCII Armor
     * @param bool|null                $hasSmime                   Activer ou désactiver le chiffrement S/MIME pour cet alias
     * @param string|null              $smimeCertificate           Certificat S/MIME X.509 au format PEM
     * @param bool|null                $hasWkdDisabled             Si la recherche de clé publique WKD (Web Key Directory) est désactivée pour cet alias
     * @param string|null              $maxQuota                   Quota de stockage maximal (ex. : « 1 Go »)
     * @param bool|null                $vacationResponderIsEnabled Activer ou désactiver le répondeur automatique en cas d'absence
     * @param string|null              $vacationResponderStartDate Date de début (ex. : AAAA-MM-JJ) pour la personne répondant pendant les vacances
     * @param string|null              $vacationResponderEndDate   Date de fin (par exemple, « AAAA-MM-JJ ») pour la personne répondant aux congés
     * @param string|null              $vacationResponderSubject   Objet en texte clair pour réponse aux vacances
     * @param string|null              $vacationResponderMessage   Message en clair pour le répondeur de vacances
     * @param int|null                 $retention                  Période de rétention en jours (0-365) pour le nettoyage automatique de la Corbeille et du Courrier indésirable
     * @param int|null                 $smtpLimit                  Limite quotidienne de messages SMTP sortants par alias
     */
    public function createAlias(
        string $domainId,
        ?string $name = null,
        string|array|null $recipients = null,
        ?string $description = null,
        string|array|null $labels = null,
        ?bool $hasRecipientVerification = null,
        ?bool $isEnabled = null,
        ?float $errorCodeIfDisabled = null,
        ?bool $hasImap = null,
        ?bool $hasPgp = null,
        ?string $publicKey = null,
        ?bool $hasSmime = null,
        ?string $smimeCertificate = null,
        ?bool $hasWkdDisabled = null,
        ?string $maxQuota = null,
        ?bool $vacationResponderIsEnabled = null,
        ?string $vacationResponderStartDate = null,
        ?string $vacationResponderEndDate = null,
        ?string $vacationResponderSubject = null,
        ?string $vacationResponderMessage = null,
        ?int $retention = null,
        ?int $smtpLimit = null,
    ): AliasDto {
        $response = $this->connector->send(new CreateAlias(
            domainId: $domainId,
            name: $name,
            recipients: $recipients,
            description: $description,
            labels: $labels,
            hasRecipientVerification: $hasRecipientVerification,
            isEnabled: $isEnabled,
            errorCodeIfDisabled: $errorCodeIfDisabled,
            hasImap: $hasImap,
            hasPgp: $hasPgp,
            publicKey: $publicKey,
            hasSmime: $hasSmime,
            smimeCertificate: $smimeCertificate,
            hasWkdDisabled: $hasWkdDisabled,
            maxQuota: $maxQuota,
            vacationResponderIsEnabled: $vacationResponderIsEnabled,
            vacationResponderStartDate: $vacationResponderStartDate,
            vacationResponderEndDate: $vacationResponderEndDate,
            vacationResponderSubject: $vacationResponderSubject,
            vacationResponderMessage: $vacationResponderMessage,
            retention: $retention,
            smtpLimit: $smtpLimit,
        ));

        return AliasDto::fromArray(ResponseDecoder::object($response));
    }

    /**
     * Récupérer l'alias du domaine.
     *
     * `GET /v1/domains/{domain_id}/aliases/{alias_id}`
     *
     * Authentification : clé d'API.
     *
     * @param string $domainId ID de domaine
     * @param string $aliasId  Alias ID
     */
    public function getAlias(string $domainId, string $aliasId): AliasDto
    {
        $response = $this->connector->send(new GetAlias(domainId: $domainId, aliasId: $aliasId));

        return AliasDto::fromArray(ResponseDecoder::object($response));
    }

    /**
     * Mettre à jour l'alias du domaine.
     *
     * `PUT /v1/domains/{domain_id}/aliases/{alias_id}`
     *
     * Authentification : clé d'API.
     *
     * @param string                   $domainId                   ID de domaine
     * @param string                   $aliasId                    Alias ID
     * @param string|null              $name                       Alias
     * @param string|list<string>|null $recipients                 Si cette option est omise, les destinataires existants sont conservés
     * @param string|null              $description                Description de l'alias
     * @param string|list<string>|null $labels
     * @param bool|null                $hasRecipientVerification   Exiger que les destinataires cliquent sur le lien de vérification (paramètre par défaut du domaine)
     * @param bool|null                $isEnabled                  Activer ou désactiver l'alias
     * @param float|null               $errorCodeIfDisabled        Code d'erreur à utiliser si l'alias est désactivé (par défaut : 250) (valeurs : 250, 421, 550)
     * @param bool|null                $hasImap                    Activer ou désactiver le stockage IMAP
     * @param bool|null                $hasPgp                     Activer ou désactiver le chiffrement OpenPGP
     * @param string|null              $publicKey                  Clé publique OpenPGP au format ASCII Armor
     * @param bool|null                $hasSmime                   Activer ou désactiver le chiffrement S/MIME
     * @param string|null              $smimeCertificate           Certificat S/MIME X.509 au format PEM
     * @param bool|null                $hasWkdDisabled             Si la recherche de clé publique WKD (Web Key Directory) est désactivée pour cet alias
     * @param string|null              $maxQuota                   Quota de stockage maximal (par exemple, « 1 Go »)
     * @param bool|null                $vacationResponderIsEnabled Activer ou désactiver le répondeur automatique en cas d'absence
     * @param string|null              $vacationResponderStartDate Date de début de l'intervention pendant les vacances (ex
     * @param string|null              $vacationResponderEndDate   Date de fin de la période de réponse pendant les vacances (ex
     * @param string|null              $vacationResponderSubject   Sujet en clair de réponse aux vacances
     * @param string|null              $vacationResponderMessage   Message en clair du répondeur de vacances
     * @param int|null                 $retention                  Période de rétention en jours (0-365) pour le nettoyage automatique de la Corbeille et du Courrier indésirable
     * @param int|null                 $smtpLimit                  Limite quotidienne de messages SMTP sortants par alias
     */
    public function updateAlias(
        string $domainId,
        string $aliasId,
        ?string $name = null,
        string|array|null $recipients = null,
        ?string $description = null,
        string|array|null $labels = null,
        ?bool $hasRecipientVerification = null,
        ?bool $isEnabled = null,
        ?float $errorCodeIfDisabled = null,
        ?bool $hasImap = null,
        ?bool $hasPgp = null,
        ?string $publicKey = null,
        ?bool $hasSmime = null,
        ?string $smimeCertificate = null,
        ?bool $hasWkdDisabled = null,
        ?string $maxQuota = null,
        ?bool $vacationResponderIsEnabled = null,
        ?string $vacationResponderStartDate = null,
        ?string $vacationResponderEndDate = null,
        ?string $vacationResponderSubject = null,
        ?string $vacationResponderMessage = null,
        ?int $retention = null,
        ?int $smtpLimit = null,
    ): AliasDto {
        $response = $this->connector->send(new UpdateAlias(
            domainId: $domainId,
            aliasId: $aliasId,
            name: $name,
            recipients: $recipients,
            description: $description,
            labels: $labels,
            hasRecipientVerification: $hasRecipientVerification,
            isEnabled: $isEnabled,
            errorCodeIfDisabled: $errorCodeIfDisabled,
            hasImap: $hasImap,
            hasPgp: $hasPgp,
            publicKey: $publicKey,
            hasSmime: $hasSmime,
            smimeCertificate: $smimeCertificate,
            hasWkdDisabled: $hasWkdDisabled,
            maxQuota: $maxQuota,
            vacationResponderIsEnabled: $vacationResponderIsEnabled,
            vacationResponderStartDate: $vacationResponderStartDate,
            vacationResponderEndDate: $vacationResponderEndDate,
            vacationResponderSubject: $vacationResponderSubject,
            vacationResponderMessage: $vacationResponderMessage,
            retention: $retention,
            smtpLimit: $smtpLimit,
        ));

        return AliasDto::fromArray(ResponseDecoder::object($response));
    }

    /**
     * Supprimer l'alias de domaine.
     *
     * `DELETE /v1/domains/{domain_id}/aliases/{alias_id}`
     *
     * Authentification : clé d'API.
     *
     * @param string $domainId ID de domaine
     * @param string $aliasId  Alias ID
     *
     * @return array<array-key, mixed>
     */
    public function deleteAlias(string $domainId, string $aliasId): array
    {
        $response = $this->connector->send(new DeleteAlias(domainId: $domainId, aliasId: $aliasId));

        return ResponseDecoder::object($response);
    }
}
