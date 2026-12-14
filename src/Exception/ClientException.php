<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Exception;

/**
 * Erreur 4xx sans exception dédiée (410, 412, 413…). Garantit qu'aucune
 * réponse en échec ne s'échappe sous la forme d'une exception Saloon :
 * `catch (ForwardEmailException)` couvre toute la surface d'erreur du SDK.
 */
final class ClientException extends ForwardEmailException
{
}
