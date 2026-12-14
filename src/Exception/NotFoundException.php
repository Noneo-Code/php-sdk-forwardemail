<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Exception;

/**
 * Ressource introuvable (404) — ou hors de portée de la clé d'API : Forward
 * Email ne distingue pas un domaine inexistant d'un domaine d'un autre compte.
 */
final class NotFoundException extends ForwardEmailException
{
}
