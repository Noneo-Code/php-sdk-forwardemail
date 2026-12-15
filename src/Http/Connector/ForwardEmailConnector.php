<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Http\Connector;

use Noneo\Sdk\ForwardEmail\Authentication;
use Noneo\Sdk\ForwardEmail\Concerns\AppliesForwardEmailTimeouts;
use Noneo\Sdk\ForwardEmail\Concerns\GuardsForwardEmailAuthentication;
use Noneo\Sdk\ForwardEmail\Concerns\HandlesForwardEmailErrors;
use Noneo\Sdk\ForwardEmail\Concerns\RetriesForwardEmailRequests;
use Noneo\Sdk\ForwardEmail\Concerns\SecuresForwardEmailTransport;
use Noneo\Sdk\ForwardEmail\Concerns\TracksForwardEmailPagination;
use Noneo\Sdk\ForwardEmail\Exception\ConnectionException;
use Noneo\Sdk\ForwardEmail\Exception\ForwardEmailException;
use Saloon\Exceptions\Request\FatalRequestException;
use Saloon\Http\Auth\BasicAuthenticator;
use Saloon\Http\Connector;
use Saloon\Http\Faking\MockClient;
use Saloon\Http\Request;
use Saloon\Http\Response;

/**
 * Transport Saloon de l'API Forward Email. Détail d'implémentation : rien ici
 * n'appartient au contrat public du SDK, qui s'arrête à la façade
 * {@see \Noneo\Sdk\ForwardEmail\ForwardEmail}.
 *
 * Les deux authentifications de l'API sont du HTTP Basic : la clé d'API en
 * nom d'utilisateur et un mot de passe vide, ou l'adresse d'un alias et son
 * mot de passe généré. Un connecteur porte l'une ou l'autre, jamais les deux.
 *
 * @internal
 */
final class ForwardEmailConnector extends Connector
{
    use AppliesForwardEmailTimeouts;
    use GuardsForwardEmailAuthentication;
    use HandlesForwardEmailErrors;
    use RetriesForwardEmailRequests;
    use SecuresForwardEmailTransport;
    use TracksForwardEmailPagination;

    public const string BASE_URL = 'https://api.forwardemail.net';

    /**
     * `$password` est marqué sensible : une trace conservant les arguments
     * l'afficherait en clair. Pour une clé d'API, c'est `$username` qui porte
     * le secret ; il est marqué pour la même raison.
     *
     * @throws \InvalidArgumentException si un identifiant requis est vide
     */
    public function __construct(
        private readonly Authentication $authentication,
        #[\SensitiveParameter] string $username,
        #[\SensitiveParameter] string $password = '',
        int $maxRetries = self::DEFAULT_MAX_RETRIES,
        ?float $requestTimeout = null,
        ?float $connectTimeout = null,
    ) {
        if ('' === trim($username)) {
            throw new \InvalidArgumentException(Authentication::ApiKey === $authentication ? 'Clé d\'API Forward Email vide.' : 'Adresse d\'alias Forward Email vide.');
        }

        if (Authentication::Alias === $authentication && '' === $password) {
            throw new \InvalidArgumentException('Mot de passe d\'alias Forward Email vide.');
        }

        $this->authenticate(new BasicAuthenticator($username, Authentication::ApiKey === $authentication ? '' : $password));
        $this->useMaxRetries($maxRetries);
        $this->useTimeouts($requestTimeout, $connectTimeout);
    }

    public function resolveBaseUrl(): string
    {
        return self::BASE_URL;
    }

    public function authentication(): Authentication
    {
        return $this->authentication;
    }

    /**
     * Quatre étapes autour de l'envoi Saloon :
     *
     * - la garde d'authentification, **avant** tout envoi ;
     * - la traduction d'une panne réseau, que Saloon remonte sous la forme
     *   d'une exception qui retient la requête signée, en
     *   `ConnectionException` — le consommateur ne reçoit que des
     *   `ForwardEmailException` ;
     * - le remplacement d'une erreur HTTP, levée au cœur de Saloon, par une
     *   copie levée d'ici : sa trace ne traverse plus les frames de Saloon,
     *   dont les arguments mènent aux identifiants ;
     * - la lecture des en-têtes de pagination de la réponse.
     *
     * `$request` est marquée sensible : un corps peut porter un secret (le
     * nouveau mot de passe d'un alias).
     */
    public function send(#[\SensitiveParameter] Request $request, ?MockClient $mockClient = null, ?callable $handleRetry = null): Response
    {
        $this->assertAuthenticationAccepted($request);

        try {
            $response = parent::send($request, $mockClient, $handleRetry);
        } catch (FatalRequestException $exception) {
            throw ConnectionException::fromMessage($exception->getMessage());
        } catch (ForwardEmailException $exception) {
            throw $exception->detached();
        }

        $this->rememberPagination($response);

        return $response;
    }
}
