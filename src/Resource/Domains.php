<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Resource;

use Noneo\Sdk\ForwardEmail\Dto\DomainDto;
use Noneo\Sdk\ForwardEmail\Http\Connector\ForwardEmailConnector;
use Noneo\Sdk\ForwardEmail\Http\Connector\ResponseDecoder;
use Noneo\Sdk\ForwardEmail\Requests\Domains\CreateCatchAllPassword;
use Noneo\Sdk\ForwardEmail\Requests\Domains\CreateDomain;
use Noneo\Sdk\ForwardEmail\Requests\Domains\DeleteCatchAllPassword;
use Noneo\Sdk\ForwardEmail\Requests\Domains\DeleteDomain;
use Noneo\Sdk\ForwardEmail\Requests\Domains\GetDomain;
use Noneo\Sdk\ForwardEmail\Requests\Domains\GetTunnelStatus;
use Noneo\Sdk\ForwardEmail\Requests\Domains\ListCatchAllPasswords;
use Noneo\Sdk\ForwardEmail\Requests\Domains\ListDomains;
use Noneo\Sdk\ForwardEmail\Requests\Domains\RunTunnelImapCommand;
use Noneo\Sdk\ForwardEmail\Requests\Domains\TestS3Connection;
use Noneo\Sdk\ForwardEmail\Requests\Domains\UpdateAllowlist;
use Noneo\Sdk\ForwardEmail\Requests\Domains\UpdateDenylist;
use Noneo\Sdk\ForwardEmail\Requests\Domains\UpdateDomain;
use Noneo\Sdk\ForwardEmail\Requests\Domains\VerifyRecords;
use Noneo\Sdk\ForwardEmail\Requests\Domains\VerifySmtp;

/**
 * Section « Domains » de l'API Forward Email.
 *
 * Fichier généré par `composer generate` : toute modification manuelle sera écrasée.
 */
final class Domains
{
    /**
     * @internal
     */
    public function __construct(private readonly ForwardEmailConnector $connector)
    {
    }

    /**
     * Liste des domaines.
     *
     * `GET /v1/domains`
     *
     * Authentification : clé d'API.
     *
     * @param string|null $q      Recherche de domaines par métadonnées
     * @param string|null $domain Rechercher des domaines par nom de domaine
     * @param string|null $sort   Trier selon un champ spécifique (préfixer par un tiret simple pour trier dans le sens inverse de ce champ)
     * @param string|null $page   Consultez la pagination pour plus d'informations
     * @param string|null $limit  Consultez la pagination pour plus d'informations
     *
     * @return list<DomainDto>
     */
    public function listDomains(
        ?string $q = null,
        ?string $domain = null,
        ?string $sort = null,
        ?string $page = null,
        ?string $limit = null,
    ): array {
        $response = $this->connector->send(new ListDomains(
            q: $q,
            domain: $domain,
            sort: $sort,
            page: $page,
            limit: $limit,
        ));

        return array_map(DomainDto::fromArray(...), ResponseDecoder::items($response));
    }

    /**
     * Créer un domaine.
     *
     * `POST /v1/domains`
     *
     * Authentification : clé d'API.
     *
     * @param string      $domain                    Nom de domaine pleinement qualifié (FQDN) ou adresse IP
     * @param string|null $teamDomain                Attribuer à la même équipe depuis un autre domaine ; peut être un ID de domaine ou un nom de domaine complet (FQDN)
     * @param string|null $plan                      Type de forfait (par défaut : « gratuit » ou le forfait payant actuel de l’utilisateur) (valeurs : free, enhanced_protection, team)
     * @param mixed       $catchall                  Créer un alias par défaut générique (activé par défaut)
     * @param bool|null   $hasAdultContentProtection Bloquer ou non les e-mails envoyés contenant un lien vers un site que le filtre familial de Cloudflare bloque pour contenu pour adultes ou logiciel malveillant…
     * @param bool|null   $hasPhishingProtection     Obsolète et ignoré
     * @param bool|null   $hasExecutableProtection   Bloquer ou non les e-mails envoyés avec des pièces jointes exécutables, comme des fichiers .exe, .js ou .bat (true par défaut)
     * @param bool|null   $hasVirusProtection        Obsolète et ignoré
     * @param bool|null   $hasRecipientVerification  Exiger que les destinataires utilisant un alias cliquent sur le lien de vérification par e-mail
     * @param bool|null   $ignoreMxCheck             Ignorer la vérification de l'enregistrement MX pour les configurations de routage de courrier avancées
     * @param bool|null   $allowSubdomainForwarding  Autoriser le transfert des sous-domaines génériques (wildcard)
     * @param bool|null   $hasDeliveryLogs           Activez l'option permettant de conserver les en-têtes et les métadonnées (à l'exclusion du contenu des messages) des e-mails transférés, envoyés via webhook, S…
     * @param int|null    $retentionDays             Nombre de jours de conservation des journaux SMTP sortants (0–30, par défaut : 0)
     * @param string|null $maxQuotaPerAlias          Quota de stockage maximal par alias (ex. : « 1 Go »)
     */
    public function createDomain(
        string $domain,
        ?string $teamDomain = null,
        ?string $plan = null,
        mixed $catchall = null,
        ?bool $hasAdultContentProtection = null,
        ?bool $hasPhishingProtection = null,
        ?bool $hasExecutableProtection = null,
        ?bool $hasVirusProtection = null,
        ?bool $hasRecipientVerification = null,
        ?bool $ignoreMxCheck = null,
        ?bool $allowSubdomainForwarding = null,
        ?bool $hasDeliveryLogs = null,
        ?int $retentionDays = null,
        mixed $bounceWebhook = null,
        ?string $maxQuotaPerAlias = null,
    ): DomainDto {
        $response = $this->connector->send(new CreateDomain(
            domain: $domain,
            teamDomain: $teamDomain,
            plan: $plan,
            catchall: $catchall,
            hasAdultContentProtection: $hasAdultContentProtection,
            hasPhishingProtection: $hasPhishingProtection,
            hasExecutableProtection: $hasExecutableProtection,
            hasVirusProtection: $hasVirusProtection,
            hasRecipientVerification: $hasRecipientVerification,
            ignoreMxCheck: $ignoreMxCheck,
            allowSubdomainForwarding: $allowSubdomainForwarding,
            hasDeliveryLogs: $hasDeliveryLogs,
            retentionDays: $retentionDays,
            bounceWebhook: $bounceWebhook,
            maxQuotaPerAlias: $maxQuotaPerAlias,
        ));

        return DomainDto::fromArray(ResponseDecoder::object($response));
    }

    /**
     * Récupérer le domaine.
     *
     * `GET /v1/domains/{domain_id}`
     *
     * Authentification : clé d'API.
     *
     * @param string $domainId ID de domaine
     */
    public function getDomain(string $domainId): DomainDto
    {
        $response = $this->connector->send(new GetDomain(domainId: $domainId));

        return DomainDto::fromArray(ResponseDecoder::object($response));
    }

    /**
     * Mettre à jour le domaine.
     *
     * `PUT /v1/domains/{domain_id}`
     *
     * Authentification : clé d'API.
     *
     * @param string            $domainId                  ID de domaine
     * @param mixed             $smtpPort                  Port personnalisé à configurer pour le transfert SMTP (par défaut : « 25 »)
     * @param bool|null         $hasAdultContentProtection Bloquer ou non les e-mails envoyés contenant un lien vers un site que le filtre familial de Cloudflare bloque pour contenu pour adultes ou logiciel malveillant…
     * @param bool|null         $hasPhishingProtection     Obsolète et ignoré
     * @param bool|null         $hasExecutableProtection   Bloquer ou non les e-mails envoyés avec des pièces jointes exécutables, comme des fichiers .exe, .js ou .bat (true par défaut)
     * @param bool|null         $hasVirusProtection        Obsolète et ignoré
     * @param bool|null         $hasRecipientVerification  Paramètre par défaut du domaine global indiquant si les destinataires d'alias doivent cliquer sur un lien de vérification pour que les e-mails soient acheminés
     * @param bool|null         $ignoreMxCheck             Faut-il ignorer la vérification de l'enregistrement MX sur le domaine à des fins de vérification (principalement pour les configurations de routage MX avancées…
     * @param bool|null         $allowSubdomainForwarding  Autoriser le transfert des sous-domaines génériques (wildcard)
     * @param bool|null         $hasDeliveryLogs           Activez l'option permettant de conserver les en-têtes et les métadonnées (à l'exclusion du contenu des messages) des e-mails transférés, envoyés via webhook, S…
     * @param int|null          $retentionDays             Nombre de jours de conservation des e-mails SMTP sortants (0 = suppression immédiate)
     * @param mixed             $bounceWebhook             URL du webhook pour recevoir les notifications de rebond, ou false pour désactiver
     * @param string|null       $maxQuotaPerAlias          Quota de stockage par alias (par exemple « 1 Go », converti en octets)
     * @param bool|null         $hasCustomS3               Faut-il activer un stockage personnalisé compatible S3 pour les sauvegardes IMAP/SQLite sur ce domaine ?
     * @param string|null       $s3Endpoint                URL de point de terminaison personnalisée compatible avec S3 (par exemple : https://s3.us-east-1.amazonaws.com)
     * @param string|null       $s3AccessKeyId             Identifiant de la clé d'accès S3
     * @param string|null       $s3SecretAccessKey         Clé d'accès secrète S3
     * @param string|null       $s3Region                  Région S3 (par exemple, us-east-1, automatique)
     * @param string|null       $s3Bucket                  Nom du compartiment S3 destiné au stockage des sauvegardes
     * @param list<string>|null $allowlist                 Liste des expéditeurs autorisés (adresses IP, noms de domaine complets, adresses e-mail ou TLD génériques)
     * @param list<string>|null $denylist                  Liste des expéditeurs bloqués (adresses IP, noms de domaine complets, adresses e-mail ou TLD génériques)
     */
    public function updateDomain(
        string $domainId,
        mixed $smtpPort = null,
        ?bool $hasAdultContentProtection = null,
        ?bool $hasPhishingProtection = null,
        ?bool $hasExecutableProtection = null,
        ?bool $hasVirusProtection = null,
        ?bool $hasRecipientVerification = null,
        ?bool $ignoreMxCheck = null,
        ?bool $allowSubdomainForwarding = null,
        ?bool $hasDeliveryLogs = null,
        ?int $retentionDays = null,
        mixed $bounceWebhook = null,
        ?string $maxQuotaPerAlias = null,
        ?bool $hasCustomS3 = null,
        ?string $s3Endpoint = null,
        ?string $s3AccessKeyId = null,
        #[\SensitiveParameter] ?string $s3SecretAccessKey = null,
        ?string $s3Region = null,
        ?string $s3Bucket = null,
        ?array $allowlist = null,
        ?array $denylist = null,
    ): DomainDto {
        $response = $this->connector->send(new UpdateDomain(
            domainId: $domainId,
            smtpPort: $smtpPort,
            hasAdultContentProtection: $hasAdultContentProtection,
            hasPhishingProtection: $hasPhishingProtection,
            hasExecutableProtection: $hasExecutableProtection,
            hasVirusProtection: $hasVirusProtection,
            hasRecipientVerification: $hasRecipientVerification,
            ignoreMxCheck: $ignoreMxCheck,
            allowSubdomainForwarding: $allowSubdomainForwarding,
            hasDeliveryLogs: $hasDeliveryLogs,
            retentionDays: $retentionDays,
            bounceWebhook: $bounceWebhook,
            maxQuotaPerAlias: $maxQuotaPerAlias,
            hasCustomS3: $hasCustomS3,
            s3Endpoint: $s3Endpoint,
            s3AccessKeyId: $s3AccessKeyId,
            s3SecretAccessKey: $s3SecretAccessKey,
            s3Region: $s3Region,
            s3Bucket: $s3Bucket,
            allowlist: $allowlist,
            denylist: $denylist,
        ));

        return DomainDto::fromArray(ResponseDecoder::object($response));
    }

    /**
     * Supprimer le domaine.
     *
     * `DELETE /v1/domains/{domain_id}`
     *
     * Authentification : clé d'API.
     *
     * @param string $domainId ID de domaine
     *
     * @return array<array-key, mixed>
     */
    public function deleteDomain(string $domainId): array
    {
        $response = $this->connector->send(new DeleteDomain(domainId: $domainId));

        return ResponseDecoder::object($response);
    }

    /**
     * Vérifier les enregistrements de domaine.
     *
     * `GET /v1/domains/{domain_id}/verify-records`
     *
     * Authentification : clé d'API.
     *
     * @param string $domainId ID de domaine
     */
    public function verifyRecords(string $domainId): string
    {
        $response = $this->connector->send(new VerifyRecords(domainId: $domainId));

        return ResponseDecoder::text($response);
    }

    /**
     * Vérifier les enregistrements SMTP du domaine.
     *
     * `GET /v1/domains/{domain_id}/verify-smtp`
     *
     * Authentification : clé d'API.
     *
     * @param string $domainId Nom de domaine pleinement qualifié (FQDN) à vérifier
     */
    public function verifySmtp(string $domainId): string
    {
        $response = $this->connector->send(new VerifySmtp(domainId: $domainId));

        return ResponseDecoder::text($response);
    }

    /**
     * Obtenir l'état de Mail Server Tunnel.
     *
     * `GET /v1/domains/{domain_id}/tunnel`
     *
     * Authentification : clé d'API.
     *
     * @param string $domainId Nom de domaine pleinement qualifié (FQDN) à vérifier
     *
     * @return array<array-key, mixed>
     */
    public function getTunnelStatus(string $domainId): array
    {
        $response = $this->connector->send(new GetTunnelStatus(domainId: $domainId));

        return ResponseDecoder::object($response);
    }

    /**
     * Exécuter une commande IMAP via Mail Server Tunnel.
     *
     * `POST /v1/domains/{domain_id}/tunnel/imap`
     *
     * Authentification : clé d'API.
     *
     * @param string                    $domainId Nom de domaine pleinement qualifié (FQDN) à vérifier
     * @param array<string, mixed>|null $args
     *
     * @return array<array-key, mixed>
     */
    public function runTunnelImapCommand(
        string $domainId,
        string $command,
        string $username,
        #[\SensitiveParameter] string $password,
        ?array $args = null,
    ): array {
        $response = $this->connector->send(new RunTunnelImapCommand(
            domainId: $domainId,
            command: $command,
            username: $username,
            password: $password,
            args: $args,
        ));

        return ResponseDecoder::object($response);
    }

    /**
     * Test de connexion S3 personnalisée.
     *
     * `POST /v1/domains/{domain_id}/test-s3-connection`
     *
     * Authentification : clé d'API.
     *
     * @param string $domainId nom de domaine pleinement qualifié (FQDN) ou identifiant de domaine
     *
     * @return array<array-key, mixed>
     */
    public function testS3Connection(string $domainId): array
    {
        $response = $this->connector->send(new TestS3Connection(domainId: $domainId));

        return ResponseDecoder::object($response);
    }

    /**
     * Liste des mots de passe génériques à l'échelle du domaine.
     *
     * `GET /v1/domains/{domain_id}/catch-all-passwords`
     *
     * Authentification : clé d'API.
     *
     * @param string $domainId Nom de domaine pleinement qualifié (FQDN) pour lequel lister les mots de passe génériques
     *
     * @return array<array-key, mixed>
     */
    public function listCatchAllPasswords(string $domainId): array
    {
        $response = $this->connector->send(new ListCatchAllPasswords(domainId: $domainId));

        return ResponseDecoder::object($response);
    }

    /**
     * Créer un mot de passe générique pour l'ensemble du domaine.
     *
     * `POST /v1/domains/{domain_id}/catch-all-passwords`
     *
     * Authentification : aucune.
     *
     * @param string      $domainId    Le nom de domaine pour créer le mot de passe par défaut de
     * @param string|null $newPassword Votre nouveau mot de passe personnalisé à utiliser comme mot de passe générique pour l'ensemble du domaine
     * @param string|null $description Description à des fins d'organisation uniquement
     *
     * @return array<array-key, mixed>
     */
    public function createCatchAllPassword(
        string $domainId,
        #[\SensitiveParameter] ?string $newPassword = null,
        ?string $description = null,
    ): array {
        $response = $this->connector->send(new CreateCatchAllPassword(
            domainId: $domainId,
            newPassword: $newPassword,
            description: $description,
        ));

        return ResponseDecoder::object($response);
    }

    /**
     * Supprimer le mot de passe générique à l'échelle du domaine.
     *
     * `DELETE /v1/domains/{domain_id}/catch-all-passwords/{token_id}`
     *
     * Authentification : aucune.
     *
     * @param string $domainId Le nom de domaine associé au mot de passe générique
     * @param string $tokenId  L'identifiant du jeton du mot de passe générique à supprimer pour l'ensemble du domaine
     *
     * @return array<array-key, mixed>
     */
    public function deleteCatchAllPassword(string $domainId, #[\SensitiveParameter] string $tokenId): array
    {
        $response = $this->connector->send(new DeleteCatchAllPassword(domainId: $domainId, tokenId: $tokenId));

        return ResponseDecoder::object($response);
    }

    /**
     * Mettre à jour la liste blanche des domaines.
     *
     * `PUT /v1/domains/{domain_id}/allowlist`
     *
     * Authentification : clé d'API.
     *
     * @param string       $domainId  nom de domaine pleinement qualifié (FQDN) ou identifiant de domaine
     * @param list<string> $allowlist Tableau des expéditeurs autorisés (adresses IP, noms de domaine pleinement qualifiés, adresses e-mail ou extensions génériques telles que `*.com`)
     */
    public function updateAllowlist(string $domainId, array $allowlist): DomainDto
    {
        $response = $this->connector->send(new UpdateAllowlist(domainId: $domainId, allowlist: $allowlist));

        return DomainDto::fromArray(ResponseDecoder::object($response));
    }

    /**
     * Mise à jour de la liste noire des domaines.
     *
     * `PUT /v1/domains/{domain_id}/denylist`
     *
     * Authentification : clé d'API.
     *
     * @param string       $domainId nom de domaine pleinement qualifié (FQDN) ou identifiant de domaine
     * @param list<string> $denylist Tableau des expéditeurs bloqués (adresses IP, noms de domaine pleinement qualifiés, adresses e-mail ou extensions génériques telles que `*.com`)
     */
    public function updateDenylist(string $domainId, array $denylist): DomainDto
    {
        $response = $this->connector->send(new UpdateDenylist(domainId: $domainId, denylist: $denylist));

        return DomainDto::fromArray(ResponseDecoder::object($response));
    }
}
