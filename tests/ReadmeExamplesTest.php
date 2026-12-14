<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Tests;

use Noneo\Sdk\ForwardEmail\Exception\AuthenticationMismatchException;
use Noneo\Sdk\ForwardEmail\ForwardEmail;
use Noneo\Sdk\ForwardEmail\Testing\MockForwardEmail;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * Une documentation qui ment coûte plus cher qu'une documentation absente :
 * le lecteur copie, colle, et découvre l'erreur en production. Les blocs PHP
 * du README sont donc confrontés aux signatures réelles : appels de
 * ressource, `use` du SDK, constructeurs, constantes, cas d'enum et méthodes
 * statiques.
 *
 * Le README nomme `$forwardEmail` un client par clé d'API et `$mailbox` un
 * client par identifiants d'alias ; leurs appels doivent de plus respecter
 * l'authentification que la spec accepte pour l'opération.
 */
final class ReadmeExamplesTest extends TestCase
{
    /**
     * Les arguments d'un appel, parenthèses comprises et imbrications
     * équilibrées.
     */
    private const string ARGUMENTS = '(?<arguments>\((?:[^()]++|(?&arguments))*\))';

    /**
     * Accès à une ressource depuis l'un des deux clients du README, sans les
     * arguments de l'appel final.
     */
    private const string RESOURCE_ACCESS = '\$(?<client>forwardEmail|mailbox)->(\w+)\(\)\s*->\s*(\w+)\s*';

    /**
     * Authentification de chaque client du README.
     */
    private const array CLIENT_SCHEMES = ['forwardEmail' => 'ApiKeyAuth', 'mailbox' => 'AliasAuth'];

    private const int MINIMUM_DOCUMENTED_CALLS = 12;

    private const string SDK_NAMESPACE = 'Noneo\\Sdk\\ForwardEmail\\';

    /**
     * Appels que le README montre pour illustrer la garde : l'opération doit
     * au contraire refuser ce client.
     */
    private const array DOCUMENTED_REFUSALS = ['$forwardEmail->contacts()->listContacts()'];

    /**
     * @param list<string> $namedArguments
     */
    #[DataProvider('documentedCalls')]
    public function testEveryDocumentedResourceCallMatchesTheRealSignature(string $client, string $resource, string $method, array $namedArguments): void
    {
        self::assertTrue(
            method_exists(ForwardEmail::class, $resource),
            sprintf('Le README appelle ForwardEmail::%s(), qui n\'existe pas.', $resource),
        );

        $returnType = (new \ReflectionMethod(ForwardEmail::class, $resource))->getReturnType();
        self::assertInstanceOf(\ReflectionNamedType::class, $returnType);
        $resourceClass = $returnType->getName();

        self::assertTrue(
            method_exists($resourceClass, $method),
            sprintf('Le README appelle %s::%s(), qui n\'existe pas.', $resourceClass, $method),
        );

        self::assertAcceptsNamedArguments(new \ReflectionMethod($resourceClass, $method), $namedArguments);

        $request = sprintf('Noneo\\Sdk\\ForwardEmail\\Requests\\%s\\%s', substr($resourceClass, (int) strrpos($resourceClass, '\\') + 1), ucfirst($method));
        self::assertTrue(defined($request.'::SECURITY'), sprintf('%s::SECURITY absente.', $request));
        $accepted = constant($request.'::SECURITY');
        self::assertIsArray($accepted);

        $call = sprintf('$%s->%s()->%s()', $client, $resource, $method);

        if (in_array($call, self::DOCUMENTED_REFUSALS, true)) {
            self::assertNotContains(self::CLIENT_SCHEMES[$client], $accepted, sprintf('Le README montre %s comme refusé.', $call));

            return;
        }

        if ([] !== $accepted) {
            self::assertContains(
                self::CLIENT_SCHEMES[$client],
                $accepted,
                sprintf('Le README appelle %s depuis un client que l\'opération refuserait.', $call),
            );
        }
    }

    /**
     * @return iterable<string, array{string, string, string, list<string>}>
     */
    public static function documentedCalls(): iterable
    {
        $seen = 0;

        preg_match_all('/'.self::RESOURCE_ACCESS.'(?='.self::ARGUMENTS.')/', self::phpBlocks(), $matches, \PREG_SET_ORDER);

        foreach ($matches as $match) {
            $label = sprintf('$%s->%s()->%s() #%d', $match['client'], $match[2], $match[3], ++$seen);

            yield $label => [$match['client'], $match[2], $match[3], self::namedArguments($match['arguments'])];
        }
    }

    public function testTheReadmeActuallyContainsDocumentedCalls(): void
    {
        self::assertGreaterThanOrEqual(self::MINIMUM_DOCUMENTED_CALLS, iterator_count(self::documentedCalls()));
    }

    /**
     * Un appel que l'extraction ne sait pas lire — parenthèse déséquilibrée,
     * forme d'appel inattendue — échapperait au contrôle sans bruit.
     */
    public function testNoDocumentedResourceCallEscapesTheCheck(): void
    {
        $code = self::phpBlocks();

        self::assertSame(
            preg_match_all('/'.self::RESOURCE_ACCESS.'\(/', $code),
            preg_match_all('/'.self::RESOURCE_ACCESS.'(?='.self::ARGUMENTS.')/', $code),
        );
    }

    #[DataProvider('documentedImports')]
    public function testEveryDocumentedImportNamesARealSymbol(string $symbol): void
    {
        self::assertTrue(
            class_exists($symbol) || interface_exists($symbol) || enum_exists($symbol),
            sprintf('Le README importe %s, qui n\'existe pas.', $symbol),
        );
    }

    /**
     * @return iterable<string, array{string}>
     */
    public static function documentedImports(): iterable
    {
        foreach (self::imports(self::phpBlocks()) as $symbol) {
            yield $symbol => [$symbol];
        }
    }

    /**
     * @param list<string> $namedArguments
     */
    #[DataProvider('documentedConstructions')]
    public function testEveryDocumentedConstructionMatchesTheRealSignature(string $class, array $namedArguments): void
    {
        self::assertTrue(class_exists($class), sprintf('Le README instancie %s, qui n\'existe pas.', $class));

        $constructor = (new \ReflectionClass($class))->getConstructor();
        self::assertNotNull($constructor);
        self::assertTrue($constructor->isPublic(), sprintf('Le constructeur de %s n\'est pas public.', $class));

        self::assertAcceptsNamedArguments($constructor, $namedArguments);
    }

    /**
     * @return iterable<string, array{string, list<string>}>
     */
    public static function documentedConstructions(): iterable
    {
        $code = self::phpBlocks();
        $seen = 0;

        preg_match_all('/\bnew\s+(\\\\?[A-Z][\w\\\\]*)(?=\s*'.self::ARGUMENTS.')/', $code, $matches, \PREG_SET_ORDER);

        foreach ($matches as $match) {
            $class = self::resolve($match[1], $code);

            if (null !== $class) {
                yield sprintf('new %s() #%d', ltrim($match[1], '\\'), ++$seen) => [$class, self::namedArguments($match['arguments'])];
            }
        }
    }

    /**
     * @param list<string> $namedArguments
     */
    #[DataProvider('documentedStaticMembers')]
    public function testEveryDocumentedStaticMemberExists(string $class, string $member, bool $called, array $namedArguments): void
    {
        self::assertTrue(class_exists($class), sprintf('Le README référence %s, qui n\'existe pas.', $class));

        if (!$called) {
            self::assertTrue(defined($class.'::'.$member), sprintf('Le README référence %s::%s, ni constante ni cas d\'enum.', $class, $member));

            return;
        }

        self::assertTrue(method_exists($class, $member), sprintf('Le README appelle %s::%s(), qui n\'existe pas.', $class, $member));

        $method = new \ReflectionMethod($class, $member);
        self::assertTrue($method->isStatic() && $method->isPublic(), sprintf('%s::%s() ne s\'appelle pas statiquement.', $class, $member));

        self::assertAcceptsNamedArguments($method, $namedArguments);
    }

    /**
     * @return iterable<string, array{string, string, bool, list<string>}>
     */
    public static function documentedStaticMembers(): iterable
    {
        $code = self::phpBlocks();
        $seen = 0;

        // Les arguments sont lus par anticipation : un appel imbriqué dans
        // les arguments d'un autre (`MockForwardEmail::json()` dans
        // `MockForwardEmail::create([…])`) est extrait lui aussi.
        preg_match_all('/(?<![\w\\\\$])(\\\\?[A-Z][\w\\\\]*)::(\w+)(?=(?:\s*'.self::ARGUMENTS.')?)/', $code, $matches, \PREG_SET_ORDER);

        foreach ($matches as $match) {
            $class = self::resolve($match[1], $code);

            if (null === $class || 'class' === $match[2]) {
                continue;
            }

            $called = isset($match['arguments']) && '' !== $match['arguments'];
            $label = sprintf('%s::%s%s #%d', ltrim($match[1], '\\'), $match[2], $called ? '()' : '', ++$seen);

            yield $label => [$class, $match[2], $called, $called ? self::namedArguments($match['arguments']) : []];
        }
    }

    /**
     * Le message de refus que cite le README est bien celui que lève la
     * garde.
     */
    public function testTheGuardExampleBehavesAsDocumented(): void
    {
        $forwardEmail = MockForwardEmail::create()->forwardEmail();

        try {
            $forwardEmail->contacts()->listContacts();
            self::fail('Une exception était attendue.');
        } catch (AuthenticationMismatchException $exception) {
            self::assertStringContainsString($exception->getMessage(), str_replace(["\n    // ", "\n"], [' ', ' '], (string) file_get_contents(__DIR__.'/../README.md')));
        }
    }

    /**
     * @param list<string> $namedArguments
     */
    private static function assertAcceptsNamedArguments(\ReflectionFunctionAbstract $function, array $namedArguments): void
    {
        $accepted = array_map(
            static fn (\ReflectionParameter $parameter): string => $parameter->getName(),
            $function->getParameters(),
        );

        $callee = $function instanceof \ReflectionMethod
            ? sprintf('%s::%s()', $function->getDeclaringClass()->getName(), $function->getName())
            : $function->getName().'()';

        foreach ($namedArguments as $argument) {
            self::assertContains($argument, $accepted, sprintf('Le README passe « %s: » à %s, qui ne l\'accepte pas.', $argument, $callee));
        }
    }

    /**
     * Le code des blocs ```php du README, concaténé : un `use` posé dans un
     * premier bloc vaut pour les suivants.
     */
    private static function phpBlocks(): string
    {
        preg_match_all('/^```php\n(.*?)^```$/ms', (string) file_get_contents(__DIR__.'/../README.md'), $matches);

        return implode("\n", $matches[1]);
    }

    /**
     * Le nom complet d'une classe du SDK, nommée en entier ou importée par un
     * `use` ; `null` pour une classe étrangère au SDK (`MonService`…).
     */
    private static function resolve(string $name, string $code): ?string
    {
        $name = ltrim($name, '\\');

        if (str_starts_with($name, self::SDK_NAMESPACE)) {
            return $name;
        }

        foreach (self::imports($code) as $symbol) {
            if (str_ends_with('\\'.$symbol, '\\'.$name)) {
                return $symbol;
            }
        }

        return null;
    }

    /**
     * @return list<string> les symboles du SDK importés par `use`
     */
    private static function imports(string $code): array
    {
        preg_match_all('/^use\s+(Noneo\\\\Sdk\\\\ForwardEmail\\\\[\w\\\\]+)(?:\s+as\s+\w+)?;$/m', $code, $matches);

        return array_values(array_unique($matches[1]));
    }

    /**
     * @param string $arguments la liste d'arguments, parenthèses comprises
     *
     * @return list<string>
     */
    private static function namedArguments(string $arguments): array
    {
        // Un nom d'argument est un identifiant collé à « : », suivi d'une
        // espace — ce qui écarte les « https:// » des URL et les « :: ».
        preg_match_all('/(?:^|[,\s])(\w+):\s/', self::onlyTopLevel(substr($arguments, 1, -1)), $named);

        return $named[1];
    }

    /**
     * Neutralise, en les remplaçant par des espaces, les caractères imbriqués
     * dans un appel, une chaîne littérale ou un commentaire.
     */
    private static function onlyTopLevel(string $arguments): string
    {
        $depth = 0;
        $quote = null;
        $comment = false;
        $result = '';

        foreach (str_split($arguments) as $index => $character) {
            if ($comment) {
                $comment = "\n" !== $character;
                $result .= $comment ? ' ' : $character;

                continue;
            }

            if (null !== $quote) {
                $result .= ' ';

                if ($character === $quote && '\\' !== ($arguments[$index - 1] ?? '')) {
                    $quote = null;
                }

                continue;
            }

            if ('/' === $character && '/' === ($arguments[$index + 1] ?? '')) {
                $comment = true;
                $result .= ' ';

                continue;
            }

            if ("'" === $character || '"' === $character) {
                $quote = $character;
                $result .= ' ';

                continue;
            }

            if ('(' === $character || '[' === $character) {
                ++$depth;
                $result .= ' ';

                continue;
            }

            if (')' === $character || ']' === $character) {
                --$depth;
                $result .= ' ';

                continue;
            }

            $result .= $depth > 0 ? ' ' : $character;
        }

        return $result;
    }
}
