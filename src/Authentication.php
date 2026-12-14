<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail;

/**
 * Les deux authentifications HTTP Basic de l'API Forward Email. La valeur est
 * le nom du schéma dans la spec (`components.securitySchemes`) ; chaque
 * opération déclare celles qu'elle accepte.
 */
enum Authentication: string
{
    /**
     * Clé d'API du compte en nom d'utilisateur, mot de passe vide : domaines,
     * alias, e-mails sortants, journaux, etc.
     */
    case ApiKey = 'ApiKeyAuth';

    /**
     * Adresse et mot de passe généré d'un alias : sa boîte aux lettres
     * (messages, dossiers), ses contacts, ses calendriers, ses scripts Sieve.
     */
    case Alias = 'AliasAuth';

    /**
     * Libellé, tel qu'il apparaît dans la documentation des méthodes.
     */
    public function label(): string
    {
        return match ($this) {
            self::ApiKey => 'clé d\'API',
            self::Alias => 'identifiants d\'alias',
        };
    }
}
