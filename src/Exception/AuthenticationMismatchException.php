<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Exception;

use Noneo\Sdk\ForwardEmail\Authentication;

/**
 * L'opération n'accepte pas l'authentification du client : un client créé
 * avec une clé d'API a appelé une opération réservée aux identifiants d'alias
 * (messages, contacts…), ou l'inverse. **Rien n'a été envoyé** : le SDK lit
 * dans la spec les authentifications que chaque opération accepte et refuse
 * l'appel avant de toucher au réseau. `status()` vaut `0`.
 */
final class AuthenticationMismatchException extends ForwardEmailException
{
    /**
     * @internal
     *
     * @param list<Authentication> $accepted
     */
    public static function forOperation(string $operation, Authentication $current, array $accepted): self
    {
        $required = implode(' ou ', array_map(
            static fn (Authentication $authentication): string => match ($authentication) {
                Authentication::ApiKey => 'une clé d\'API',
                Authentication::Alias => 'des identifiants d\'alias',
            },
            $accepted,
        ));

        $hint = in_array(Authentication::Alias, $accepted, true)
            ? 'ForwardEmail::alias($username, $password)'
            : 'new ForwardEmail($apiKey)';

        return new self(
            sprintf(
                '%s exige %s, or ce client est authentifié par %s : créez-le avec %s. Rien n\'a été envoyé.',
                $operation,
                $required,
                $current->label(),
                $hint,
            ),
            0,
            [
                'operation' => $operation,
                'authentication' => $current->value,
                'accepted' => array_map(static fn (Authentication $authentication): string => $authentication->value, $accepted),
            ],
        );
    }

    /**
     * La méthode refusée, telle qu'on l'appelle : `contacts()->listContacts()`.
     */
    public function operation(): string
    {
        $operation = $this->details()['operation'] ?? null;

        return is_string($operation) ? $operation : '';
    }

    /**
     * L'authentification que porte le client.
     */
    public function authentication(): ?Authentication
    {
        $authentication = $this->details()['authentication'] ?? null;

        return is_string($authentication) ? Authentication::tryFrom($authentication) : null;
    }

    /**
     * Les authentifications que l'opération accepte.
     *
     * @return list<Authentication>
     */
    public function acceptedAuthentications(): array
    {
        $accepted = $this->details()['accepted'] ?? null;

        if (!is_array($accepted)) {
            return [];
        }

        return array_values(array_filter(array_map(
            static fn (mixed $value): ?Authentication => is_string($value) ? Authentication::tryFrom($value) : null,
            $accepted,
        )));
    }
}
