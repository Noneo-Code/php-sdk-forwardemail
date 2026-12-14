<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Concerns;

use Noneo\Sdk\ForwardEmail\Authentication;
use Noneo\Sdk\ForwardEmail\Exception\AuthenticationMismatchException;
use Saloon\Http\Request;

/**
 * Garde d'authentification : chaque requête générée porte, dans sa constante
 * `SECURITY`, les authentifications que la spec accepte pour l'opération
 * (`['AliasAuth']`, `['ApiKeyAuth', 'AliasAuth']`…). Un client qui n'en porte
 * aucune est arrêté **avant l'envoi** : Forward Email répondrait de toute
 * façon un 401 peu parlant, après un aller-retour réseau.
 *
 * Une liste vide — opération sans exigence déclarée — laisse passer : les
 * identifiants du client sont envoyés quand même.
 */
trait GuardsForwardEmailAuthentication
{
    private const string GENERATED_REQUESTS_NAMESPACE = 'Noneo\\Sdk\\ForwardEmail\\Requests\\';

    abstract public function authentication(): Authentication;

    private function assertAuthenticationAccepted(#[\SensitiveParameter] Request $request): void
    {
        $constant = $request::class.'::SECURITY';

        if (!defined($constant)) {
            return;
        }

        $alternatives = constant($constant);

        if (!is_array($alternatives) || [] === $alternatives) {
            return;
        }

        $current = $this->authentication();
        $accepted = [];

        foreach ($alternatives as $alternative) {
            if (!is_string($alternative)) {
                continue;
            }

            // Une alternative `A+B` exige les deux schémas à la fois : un
            // client qui n'en porte qu'un ne la satisfait pas.
            $schemes = explode('+', $alternative);

            if ([$current->value] === $schemes) {
                return;
            }

            foreach ($schemes as $scheme) {
                $authentication = Authentication::tryFrom($scheme);

                if (null !== $authentication && !in_array($authentication, $accepted, true)) {
                    $accepted[] = $authentication;
                }
            }
        }

        throw AuthenticationMismatchException::forOperation(self::describe($request), $current, $accepted);
    }

    /**
     * La méthode publique qui a construit la requête, telle que l'appelant
     * l'écrit : `Requests\Contacts\ListContacts` vient de
     * `contacts()->listContacts()`. Le chemin résolu n'est volontairement pas
     * cité : il peut porter un secret (le jeton d'une invitation).
     */
    private static function describe(#[\SensitiveParameter] Request $request): string
    {
        $class = $request::class;

        if (!str_starts_with($class, self::GENERATED_REQUESTS_NAMESPACE)) {
            return substr($class, (int) strrpos($class, '\\') + 1);
        }

        $parts = explode('\\', substr($class, strlen(self::GENERATED_REQUESTS_NAMESPACE)));

        if (2 !== count($parts)) {
            return $class;
        }

        return sprintf('%s()->%s()', lcfirst($parts[0]), lcfirst($parts[1]));
    }
}
