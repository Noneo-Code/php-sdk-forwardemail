<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Tests\Generated;

use Noneo\Sdk\ForwardEmail\Exception\AuthenticationMismatchException;
use Noneo\Sdk\ForwardEmail\ForwardEmail;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Saloon\Contracts\Body\HasBody;
use Saloon\Http\Faking\MockClient;
use Saloon\Http\Faking\MockResponse;
use Saloon\Http\Request;

/**
 * Confronte le code généré à la spec OpenAPI committée, relue ici sans passer
 * par le générateur : une erreur de lecture de celui-ci ne peut donc pas se
 * valider elle-même. Seuls `generator/operations.json` — la table des noms —
 * et le réglage `excludeOperations` font le lien entre la spec et le code.
 */
final class SpecConformityTest extends TestCase
{
    private const array HTTP_METHODS = ['get', 'post', 'put', 'patch', 'delete'];

    private const array SUPPORTED_SCHEMES = ['ApiKeyAuth', 'AliasAuth'];

    /**
     * Valeur donnée à toute chaîne d'une réponse fabriquée : un horodatage
     * valide reste une chaîne valide, si bien qu'une propriété texte comme une
     * propriété date doit la recevoir.
     */
    private const string SAMPLE_STRING = '2026-02-26T17:17:17Z';

    private const int MAX_SAMPLE_DEPTH = 8;

    /**
     * Noms que le DTO réserve à son propre usage : la propriété prend le
     * suffixe `Value`.
     */
    private const array RESERVED_PROPERTIES = ['raw', 'this'];

    public function testTheSpecIsFullyCovered(): void
    {
        $documented = array_keys(iterator_to_array(self::operations()));
        $named = array_keys(self::names());
        sort($documented);
        sort($named);

        self::assertGreaterThan(70, count($documented));
        self::assertSame(
            $documented,
            $named,
            'generator/operations.json doit lister exactement les opérations non dépréciées et non écartées de la spec.',
        );
    }

    public function testOnlyTheWebSocketIsExcluded(): void
    {
        self::assertSame(['GET /v1/ws'], self::excluded());
    }

    /**
     * @param array<array-key, mixed> $operation
     * @param array<array-key, mixed> $pathItem
     */
    #[DataProvider('operations')]
    public function testEveryOperationHasAConformingRequest(string $method, string $path, array $operation, array $pathItem): void
    {
        $class = self::requestClass($method, $path);
        self::assertTrue(class_exists($class), sprintf('Classe %s absente.', $class));

        $request = new $class(...self::placeholders((new \ReflectionClass($class))->getConstructor()));
        self::assertInstanceOf(Request::class, $request);

        self::assertSame($method, $request->getMethod()->value);
        // Chaque paramètre de chemin reçoit pour valeur `{nomPhp}` : le gabarit
        // de la spec, `{domain_id}`, se retrouve donc en `{domainId}`.
        $expectedPath = (string) preg_replace_callback('/\{([^}]+)\}/', static fn (array $match): string => '{'.self::propertyName($match[1]).'}', $path);
        self::assertSame($expectedPath, rawurldecode($request->resolveEndpoint()));
        self::assertSame(self::expectedSecurity($operation), constant($class.'::SECURITY'), 'Authentifications acceptées.');

        $expectedQuery = self::parameterNames($operation, $pathItem, 'query');
        $actualQuery = array_keys($request->query()->all());
        sort($actualQuery);
        self::assertSame($expectedQuery, $actualQuery, 'Paramètres de requête.');

        $expectedBody = self::bodyFields($operation);

        if (null === $expectedBody) {
            self::assertNotInstanceOf(HasBody::class, $request);

            return;
        }

        self::assertInstanceOf(HasBody::class, $request);
        $sent = $request->body()->all();
        self::assertIsArray($sent);

        $actualBody = array_keys($sent);
        sort($actualBody);
        self::assertSame($expectedBody, $actualBody, 'Champs du corps.');
    }

    /**
     * Chaque opération s'appelle depuis la façade, avec un client dont
     * l'authentification est acceptée, reçoit une réponse fabriquée d'après
     * son schéma, et la rend sous le type attendu.
     *
     * @param array<array-key, mixed> $operation
     */
    #[DataProvider('operations')]
    public function testEveryOperationIsCallableFromTheFacade(string $method, string $path, array $operation): void
    {
        [$api, $reflection] = self::method($method, $path);
        $mockClient = new MockClient(['*' => self::sampleResponse($operation)]);
        $forwardEmail = self::acceptedClient($operation);
        $forwardEmail->connector()->withMockClient($mockClient);

        $api = $forwardEmail->{lcfirst($api)}();
        self::assertIsObject($api);
        $reflection->invokeArgs($api, self::placeholders($reflection));

        $mockClient->assertSent(self::requestClass($method, $path));
        self::assertSame(self::expectedReturnType($operation), (string) $reflection->getReturnType());
    }

    /**
     * Une opération qui n'accepte qu'une des deux authentifications est
     * refusée, avant tout envoi, à un client qui porte l'autre.
     *
     * @param array<array-key, mixed> $operation
     */
    #[DataProvider('operations')]
    public function testEveryOperationRefusesAnAuthenticationItDoesNotAccept(string $method, string $path, array $operation): void
    {
        $refused = array_values(array_diff(self::SUPPORTED_SCHEMES, self::expectedSecurity($operation)));

        if ([] === self::expectedSecurity($operation) || [] === $refused) {
            $this->addToAssertionCount(1);

            return;
        }

        [$api, $reflection] = self::method($method, $path);
        $mockClient = new MockClient(['*' => self::sampleResponse($operation)]);
        $forwardEmail = self::client($refused[0]);
        $forwardEmail->connector()->withMockClient($mockClient);

        $api = $forwardEmail->{lcfirst($api)}();
        self::assertIsObject($api);

        try {
            $reflection->invokeArgs($api, self::placeholders($reflection));
            self::fail('Une AuthenticationMismatchException était attendue.');
        } catch (AuthenticationMismatchException $exception) {
            $mockClient->assertNothingSent();
            [$resource, $name] = explode('/', self::names()[$method.' '.$path]);
            self::assertSame(sprintf('%s()->%s()', lcfirst($resource), lcfirst($name)), $exception->operation());
        }
    }

    /**
     * Une réponse où chaque champ documenté est renseigné doit se retrouver,
     * champ par champ, dans les propriétés du DTO — objets imbriqués compris.
     * C'est ce qui vérifie la correspondance entre `snake_case` de l'API et
     * `camelCase` du SDK.
     *
     * @param array<array-key, mixed> $operation
     */
    #[DataProvider('operations')]
    public function testEveryDocumentedFieldReachesItsDto(string $method, string $path, array $operation): void
    {
        [$api, $reflection] = self::method($method, $path);
        $sample = self::sampleBody($operation);
        $forwardEmail = self::acceptedClient($operation);
        $forwardEmail->connector()->withMockClient(new MockClient(['*' => MockResponse::make(self::encode($sample))]));

        $api = $forwardEmail->{lcfirst($api)}();
        self::assertIsObject($api);
        $result = $reflection->invokeArgs($api, self::placeholders($reflection));

        if (!is_array($sample)) {
            $this->addToAssertionCount(1);

            return;
        }

        match (true) {
            is_object($result) => self::assertDtoMatches($result, $sample),
            is_array($result) && array_is_list($result) && is_object($result[0] ?? null) => self::assertDtoMatches($result[0], $sample[0] ?? null),
            default => self::assertNotNull($result),
        };
    }

    /**
     * @return \Generator<string, array{string, string, array<array-key, mixed>, array<array-key, mixed>}>
     */
    public static function operations(): \Generator
    {
        $paths = self::spec()['paths'] ?? null;
        self::assertIsArray($paths);
        $excluded = self::excluded();

        foreach ($paths as $path => $pathItem) {
            self::assertIsString($path);
            self::assertIsArray($pathItem);

            foreach (self::HTTP_METHODS as $method) {
                $operation = $pathItem[$method] ?? null;
                $key = strtoupper($method).' '.$path;

                if (!is_array($operation) || true === ($operation['deprecated'] ?? false) || in_array($key, $excluded, true)) {
                    continue;
                }

                yield $key => [strtoupper($method), $path, $operation, $pathItem];
            }
        }
    }

    private static function assertDtoMatches(mixed $dto, mixed $raw): void
    {
        self::assertIsObject($dto);
        self::assertIsArray($raw);
        self::assertSame($raw, (new \ReflectionProperty($dto, 'raw'))->getValue($dto));

        foreach ($raw as $wire => $value) {
            $name = self::propertyName((string) $wire);
            $label = sprintf('%s::$%s (« %s »)', $dto::class, $name, $wire);

            self::assertTrue(property_exists($dto, $name), $label.' absente.');

            $actual = (new \ReflectionProperty($dto, $name))->getValue($dto);

            if (null === $value) {
                continue;
            }

            self::assertNotNull($actual, $label.' devait être renseignée.');

            if (is_object($actual) && !$actual instanceof \DateTimeInterface) {
                self::assertDtoMatches($actual, $value);
            } elseif (is_array($actual) && is_object($actual[0] ?? null)) {
                self::assertIsArray($value);
                self::assertDtoMatches($actual[0], $value[0] ?? null);
            }
        }
    }

    /**
     * `has_recipient_verification` → `hasRecipientVerification`, `reply-to`
     * → `replyTo` ; `raw` → `rawValue`.
     */
    private static function propertyName(string $wire): string
    {
        $parts = preg_split('/[^A-Za-z0-9]+/', $wire, flags: \PREG_SPLIT_NO_EMPTY) ?: [$wire];
        $name = lcfirst(implode('', array_map(ucfirst(...), $parts)));

        return in_array($name, self::RESERVED_PROPERTIES, true) ? $name.'Value' : $name;
    }

    /**
     * @return array{string, \ReflectionMethod}
     */
    private static function method(string $method, string $path): array
    {
        [$resource, $name] = explode('/', self::names()[$method.' '.$path]);
        $class = 'Noneo\\Sdk\\ForwardEmail\\Resource\\'.$resource;

        self::assertTrue(method_exists(ForwardEmail::class, lcfirst($resource)), sprintf('ForwardEmail::%s() absente.', lcfirst($resource)));
        self::assertTrue(method_exists($class, lcfirst($name)), sprintf('%s::%s() absente.', $class, lcfirst($name)));

        return [$resource, new \ReflectionMethod($class, lcfirst($name))];
    }

    /**
     * @return class-string
     */
    private static function requestClass(string $method, string $path): string
    {
        $name = self::names()[$method.' '.$path] ?? null;
        self::assertIsString($name, sprintf('%s %s absent de generator/operations.json.', $method, $path));

        /** @var class-string $class */
        $class = 'Noneo\\Sdk\\ForwardEmail\\Requests\\'.str_replace('/', '\\', $name);

        return $class;
    }

    /**
     * Les alternatives d'authentification de l'opération (à défaut, de la
     * racine de la spec), dans l'ordre de la spec ; une combinaison s'écrit
     * `A+B`, une alternative anonyme `{}` est écartée.
     *
     * @param array<array-key, mixed> $operation
     *
     * @return list<string>
     */
    private static function expectedSecurity(array $operation): array
    {
        $requirements = array_key_exists('security', $operation) ? $operation['security'] : (self::spec()['security'] ?? []);
        self::assertIsArray($requirements);
        $accepted = [];

        foreach ($requirements as $requirement) {
            self::assertIsArray($requirement);
            $schemes = array_map(strval(...), array_keys($requirement));

            if ([] !== $schemes && [] === array_diff($schemes, self::SUPPORTED_SCHEMES)) {
                $accepted[] = implode('+', $schemes);
            }
        }

        return $accepted;
    }

    /**
     * @param array<array-key, mixed> $operation
     */
    private static function acceptedClient(array $operation): ForwardEmail
    {
        return self::client(self::expectedSecurity($operation)[0] ?? 'ApiKeyAuth');
    }

    private static function client(string $scheme): ForwardEmail
    {
        return 'AliasAuth' === $scheme
            ? ForwardEmail::alias('alias@example.com', 'secret-password', maxRetries: 0)
            : new ForwardEmail('secret-api-key', maxRetries: 0);
    }

    /**
     * Une valeur par paramètre, optionnels compris, pour que requête et corps
     * portent tout ce que la classe sait envoyer.
     *
     * @return array<string, mixed>
     */
    private static function placeholders(?\ReflectionMethod $method): array
    {
        $arguments = [];

        foreach ($method?->getParameters() ?? [] as $parameter) {
            $name = $parameter->getName();
            $types = array_map(
                static fn (string $type): string => ltrim($type, '?'),
                explode('|', (string) $parameter->getType()),
            );

            $arguments[$name] = match (true) {
                'additional' === $name => ['additional_key' => 'value'],
                in_array('string', $types, true) => '{'.$name.'}',
                in_array('int', $types, true) => 7,
                in_array('float', $types, true) => 1.5,
                in_array('bool', $types, true) => true,
                in_array('array', $types, true) => ['value'],
                default => 'value',
            };
        }

        return $arguments;
    }

    /**
     * @param array<array-key, mixed> $operation
     * @param array<array-key, mixed> $pathItem
     *
     * @return list<string>
     */
    private static function parameterNames(array $operation, array $pathItem, string $in): array
    {
        $names = [];

        foreach ([$pathItem['parameters'] ?? [], $operation['parameters'] ?? []] as $parameters) {
            self::assertIsArray($parameters);

            foreach ($parameters as $parameter) {
                $parameter = self::resolve($parameter, 'parameters');

                if ($in === ($parameter['in'] ?? null) && is_string($parameter['name'] ?? null)) {
                    $names[preg_replace('/\[\]$/', '', $parameter['name'])] = true;
                }
            }
        }

        $names = array_map(strval(...), array_keys($names));
        sort($names);

        return $names;
    }

    /**
     * @param array<array-key, mixed> $operation
     *
     * @return list<string>|null
     */
    private static function bodyFields(array $operation): ?array
    {
        $schema = self::dig($operation, 'requestBody', 'content', 'application/json', 'schema');

        if (null === $schema) {
            return null;
        }

        $schema = self::resolve($schema);
        $properties = $schema['properties'] ?? [];
        self::assertIsArray($properties);
        $fields = array_map(strval(...), array_keys($properties));

        if (false !== ($schema['additionalProperties'] ?? false)) {
            $fields[] = 'additional_key';
        }

        sort($fields);

        return $fields;
    }

    /**
     * Le contrat de retour : un DTO là où la spec nomme un schéma objet, une
     * liste là où elle décrit un tableau, `void` pour un 204, un tableau
     * décodé là où la réponse est décrite de façon anonyme, une chaîne pour
     * une réponse qui n'est pas du JSON.
     *
     * @param array<array-key, mixed> $operation
     */
    private static function expectedReturnType(array $operation): string
    {
        $code = self::successCode($operation);

        if ('204' === $code) {
            return 'void';
        }

        $content = self::dig($operation, 'responses', $code, 'content');

        if (!is_array($content) || [] === $content) {
            return 'mixed';
        }

        $schema = $content['application/json'] ?? null;

        if (!is_array($schema)) {
            return 'string';
        }

        if (count($content) > 1) {
            return 'mixed';
        }

        $schema = $schema['schema'] ?? [];
        self::assertIsArray($schema);

        if (null !== self::referenceName($schema) && self::describesObject(self::resolve($schema))) {
            return 'Noneo\\Sdk\\ForwardEmail\\Dto\\'.self::referenceName($schema).'Dto';
        }

        $resolved = self::resolve($schema);

        return match (true) {
            self::describesObject($resolved), isset($resolved['anyOf']), isset($resolved['oneOf']), 'array' === ($resolved['type'] ?? null) => 'array',
            'integer' === ($resolved['type'] ?? null) => 'int',
            default => 'mixed',
        };
    }

    /**
     * @param array<array-key, mixed> $operation
     */
    private static function sampleResponse(array $operation): MockResponse
    {
        return MockResponse::make(self::encode(self::sampleBody($operation)), (int) self::successCode($operation));
    }

    /**
     * @return array<array-key, mixed>|string
     */
    private static function encode(mixed $body): array|string
    {
        return match (true) {
            null === $body => '',
            is_array($body) => $body,
            default => json_encode($body, \JSON_THROW_ON_ERROR),
        };
    }

    /**
     * Corps de réponse fabriqué d'après le schéma de succès documenté : chaque
     * champ décrit y est présent et non nul.
     *
     * @param array<array-key, mixed> $operation
     */
    private static function sampleBody(array $operation): mixed
    {
        $schema = self::dig($operation, 'responses', self::successCode($operation), 'content', 'application/json', 'schema');

        return null === $schema ? null : self::sample($schema, 0);
    }

    private static function sample(mixed $schema, int $depth): mixed
    {
        $schema = self::resolve($schema);

        if ($depth > self::MAX_SAMPLE_DEPTH) {
            return null;
        }

        foreach (['anyOf', 'oneOf'] as $keyword) {
            if (is_array($schema[$keyword] ?? null)) {
                foreach ($schema[$keyword] as $alternative) {
                    if ('null' !== (self::resolve($alternative)['type'] ?? null)) {
                        return self::sample($alternative, $depth);
                    }
                }

                return self::SAMPLE_STRING;
            }
        }

        $type = $schema['type'] ?? null;

        if ('object' === $type || is_array($schema['properties'] ?? null)) {
            $object = [];

            foreach ((array) ($schema['properties'] ?? []) as $name => $property) {
                $object[$name] = self::sample($property, $depth + 1);
            }

            return $object;
        }

        return match ($type) {
            'array' => [self::sample($schema['items'] ?? [], $depth + 1)],
            'integer' => 7,
            'number' => 1.5,
            'boolean' => true,
            default => self::SAMPLE_STRING,
        };
    }

    /**
     * @param array<array-key, mixed> $operation
     */
    private static function successCode(array $operation): string
    {
        $responses = $operation['responses'] ?? [];
        self::assertIsArray($responses);
        $codes = array_values(array_filter(array_map(strval(...), array_keys($responses)), static fn (string $code): bool => str_starts_with($code, '2')));
        sort($codes);
        self::assertNotSame([], $codes);

        return $codes[0];
    }

    /**
     * @param array<array-key, mixed> $schema
     */
    private static function describesObject(array $schema): bool
    {
        return 'object' === ($schema['type'] ?? null) || (is_array($schema['properties'] ?? null) && [] !== $schema['properties']);
    }

    /**
     * @param array<array-key, mixed> $schema
     */
    private static function referenceName(array $schema): ?string
    {
        $reference = $schema['$ref'] ?? null;

        return is_string($reference) ? substr($reference, (int) strrpos($reference, '/') + 1) : null;
    }

    /**
     * @return array<array-key, mixed>
     */
    private static function resolve(mixed $node, string $section = 'schemas'): array
    {
        if (!is_array($node)) {
            return [];
        }

        $name = self::referenceName($node);

        if (null === $name) {
            return $node;
        }

        return self::resolve(self::dig(self::spec(), 'components', $section, $name), $section);
    }

    private static function dig(mixed $value, string ...$keys): mixed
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
     * @return array<string, string>
     */
    private static function names(): array
    {
        /** @var array<string, string>|null $names */
        static $names = null;

        if (null === $names) {
            $names = [];

            foreach (self::json(__DIR__.'/../../generator/operations.json') as $key => $name) {
                self::assertIsString($key);
                self::assertIsString($name);
                $names[$key] = $name;
            }
        }

        return $names;
    }

    /**
     * @return list<string>
     */
    private static function excluded(): array
    {
        $excluded = self::json(__DIR__.'/../../generator/config.json')['excludeOperations'] ?? [];
        self::assertIsArray($excluded);

        return array_values(array_filter($excluded, is_string(...)));
    }

    /**
     * @return array<array-key, mixed>
     */
    private static function spec(): array
    {
        /** @var array<array-key, mixed>|null $spec */
        static $spec = null;

        return $spec ??= self::json(__DIR__.'/../../forward-email-api.json');
    }

    /**
     * @return array<array-key, mixed>
     */
    private static function json(string $file): array
    {
        $decoded = json_decode((string) file_get_contents($file), true, flags: \JSON_THROW_ON_ERROR);
        self::assertIsArray($decoded);

        return $decoded;
    }
}
