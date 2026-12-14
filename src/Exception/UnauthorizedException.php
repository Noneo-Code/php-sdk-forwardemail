<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Exception;

/**
 * Identifiants refusés (401) : clé d'API invalide ou désactivée, mot de passe
 * d'alias erroné ou régénéré depuis.
 */
final class UnauthorizedException extends ForwardEmailException
{
}
