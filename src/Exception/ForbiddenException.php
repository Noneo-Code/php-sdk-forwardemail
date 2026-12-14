<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Exception;

/**
 * Action refusée (403) : l'offre du compte ou le rôle sur le domaine ne
 * permettent pas l'action.
 */
final class ForbiddenException extends ForwardEmailException
{
}
