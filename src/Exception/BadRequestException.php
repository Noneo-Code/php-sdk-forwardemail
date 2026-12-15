<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Exception;

/**
 * Requête refusée (400) : paramètre invalide, alias déjà existant, règle de
 * l'offre enfreinte… Forward Email n'en donne la cause que dans le message.
 */
final class BadRequestException extends ForwardEmailException
{
}
