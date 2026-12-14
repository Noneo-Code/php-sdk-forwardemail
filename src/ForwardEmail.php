<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail;

use Noneo\Sdk\ForwardEmail\Http\Connector\ForwardEmailConnector;
use Noneo\Sdk\ForwardEmail\Resource\ResourceAccessors;

/**
 * Client de l'API Forward Email. Façade sans héritage Saloon : le transport
 * est un détail d'implémentation, remplaçable sans toucher au contrat public.
 *
 * Toutes les sections de l'API y sont accessibles, quelle que soit
 * l'authentification du client ; chaque opération accepte la clé d'API, les
 * identifiants d'un alias, ou les deux. Appeler une opération avec la mauvaise
 * lève une `AuthenticationMismatchException` avant tout envoi.
 *
 * ```php
 * $forwardEmail = new ForwardEmail($apiKey);                      // domaines, alias, e-mails…
 * $mailbox = ForwardEmail::alias('contact@example.com', $password); // messages, contacts…
 * ```
 */
final class ForwardEmail
{
    use ResourceAccessors;

    /**
     * Version du paquet, telle qu'annoncée dans le `User-Agent`.
     */
    public const string VERSION = '2.0.0';

    public const string BASE_URL = ForwardEmailConnector::BASE_URL;

    public const int DEFAULT_MAX_RETRIES = ForwardEmailConnector::DEFAULT_MAX_RETRIES;

    private ForwardEmailConnector $connector;

    /**
     * Client authentifié par la clé d'API du compte Forward Email.
     *
     * `$apiKey` est marquée sensible : une trace conservant les arguments
     * l'afficherait en clair.
     *
     * @param string     $apiKey         clé d'API du compte Forward Email
     * @param int        $maxRetries     nouvelles tentatives sur un 429 ou un 5xx ; `0` les désactive
     * @param float|null $requestTimeout délai maximal d'un échange, en secondes (60 par défaut)
     * @param float|null $connectTimeout délai maximal d'établissement de la connexion, en secondes (10 par défaut)
     *
     * @throws \InvalidArgumentException si `$apiKey` est vide
     */
    public function __construct(
        #[\SensitiveParameter] string $apiKey,
        int $maxRetries = self::DEFAULT_MAX_RETRIES,
        ?float $requestTimeout = null,
        ?float $connectTimeout = null,
    ) {
        $this->connector = new ForwardEmailConnector(
            Authentication::ApiKey,
            $apiKey,
            '',
            $maxRetries,
            $requestTimeout,
            $connectTimeout,
        );
    }

    /**
     * Client authentifié par les identifiants d'un alias : son adresse et le
     * mot de passe généré pour lui (`aliases()->generateAliasPassword()`).
     * C'est l'authentification de sa boîte aux lettres — messages, dossiers —,
     * de ses contacts, de ses calendriers et de ses scripts Sieve.
     *
     * `$password` est marqué sensible : une trace conservant les arguments
     * l'afficherait en clair.
     *
     * @param string     $username       adresse de l'alias, `contact@example.com`
     * @param string     $password       mot de passe généré de l'alias
     * @param int        $maxRetries     nouvelles tentatives sur un 429 ou un 5xx ; `0` les désactive
     * @param float|null $requestTimeout délai maximal d'un échange, en secondes (60 par défaut)
     * @param float|null $connectTimeout délai maximal d'établissement de la connexion, en secondes (10 par défaut)
     *
     * @throws \InvalidArgumentException si `$username` ou `$password` est vide
     */
    public static function alias(
        string $username,
        #[\SensitiveParameter] string $password,
        int $maxRetries = self::DEFAULT_MAX_RETRIES,
        ?float $requestTimeout = null,
        ?float $connectTimeout = null,
    ): self {
        // Le constructeur public reste celui de la clé d'API : l'instance est
        // créée sans lui, puis reçoit son connecteur.
        $client = (new \ReflectionClass(self::class))->newInstanceWithoutConstructor();
        $client->connector = new ForwardEmailConnector(
            Authentication::Alias,
            $username,
            $password,
            $maxRetries,
            $requestTimeout,
            $connectTimeout,
        );

        return $client;
    }

    /**
     * L'authentification que porte le client.
     */
    public function authentication(): Authentication
    {
        return $this->connector->authentication();
    }

    /**
     * Accès au transport Saloon sous-jacent, hors contrat de compatibilité.
     *
     * @internal réservé à `Pagination\`, `Testing\` et aux tests du SDK
     */
    public function connector(): ForwardEmailConnector
    {
        return $this->connector;
    }
}
