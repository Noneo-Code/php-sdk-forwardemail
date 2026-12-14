<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Tests\Support;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Requête qui déclare, comme une requête générée, n'accepter que les
 * identifiants d'alias.
 */
final class AliasOnlyPing extends Request
{
    /**
     * @var list<string>
     */
    public const array SECURITY = ['AliasAuth'];

    protected Method $method = Method::GET;

    public function resolveEndpoint(): string
    {
        return '/ping';
    }
}
