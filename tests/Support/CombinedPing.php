<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Tests\Support;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Requête dont la seule alternative combine les deux schémas : aucun client,
 * qui n'en porte qu'un, ne la satisfait.
 */
final class CombinedPing extends Request
{
    /**
     * @var list<string>
     */
    public const array SECURITY = ['ApiKeyAuth+AliasAuth'];

    protected Method $method = Method::GET;

    public function resolveEndpoint(): string
    {
        return '/ping';
    }
}
