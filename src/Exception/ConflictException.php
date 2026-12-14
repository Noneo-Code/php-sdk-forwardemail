<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Exception;

/**
 * Conflit avec l'état actuel de la ressource (409) : contact, calendrier ou
 * événement qui existe déjà.
 */
final class ConflictException extends ForwardEmailException
{
}
