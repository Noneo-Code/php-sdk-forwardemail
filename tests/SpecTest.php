<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Tests;

use PHPUnit\Framework\TestCase;

/**
 * Le SDK se construit depuis la spec committée : elle doit être là, complète,
 * et rester une OpenAPI 3.0 décrivant les deux authentifications de l'API.
 */
final class SpecTest extends TestCase
{
    private const string SPEC = __DIR__.'/../forward-email-api.json';

    public function testLaSpecEstUneOpenApi30VisantLApiForwardEmail(): void
    {
        $spec = self::spec();

        self::assertIsString($spec['openapi'] ?? null);
        self::assertStringStartsWith('3.0.', $spec['openapi']);
        self::assertSame('https://api.forwardemail.net', self::dig($spec, 'servers', 0, 'url'));
    }

    public function testLaSpecDecritLesDeuxAuthentifications(): void
    {
        foreach (['ApiKeyAuth', 'AliasAuth'] as $scheme) {
            self::assertSame('http', self::dig(self::spec(), 'components', 'securitySchemes', $scheme, 'type'), $scheme);
            self::assertSame('basic', self::dig(self::spec(), 'components', 'securitySchemes', $scheme, 'scheme'), $scheme);
        }
    }

    public function testLaSpecCouvreLesSectionsAttendues(): void
    {
        $paths = self::spec()['paths'] ?? null;
        self::assertIsArray($paths);

        foreach ([
            '/v1/account',
            '/v1/domains',
            '/v1/domains/{domain_id}/aliases',
            '/v1/domains/{domain_id}/aliases/{alias_id}',
            '/v1/emails',
            '/v1/messages',
            '/v1/contacts',
            '/v1/calendars',
            '/v1/folders',
            '/v1/sieve-scripts',
        ] as $path) {
            self::assertArrayHasKey($path, $paths, $path);
        }
    }

    private static function dig(mixed $value, string|int ...$keys): mixed
    {
        foreach ($keys as $key) {
            if (!is_array($value)) {
                return null;
            }

            $value = $value[$key] ?? null;
        }

        return $value;
    }

    /**
     * @return array<array-key, mixed>
     */
    private static function spec(): array
    {
        $spec = json_decode((string) file_get_contents(self::SPEC), true, flags: \JSON_THROW_ON_ERROR);
        self::assertIsArray($spec);

        return $spec;
    }
}
