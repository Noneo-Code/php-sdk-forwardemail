<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Tests;

use Noneo\Sdk\ForwardEmail\Authentication;
use Noneo\Sdk\ForwardEmail\Exception\ForwardEmailException;
use Noneo\Sdk\ForwardEmail\ForwardEmail;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Saloon\Http\Faking\MockClient;
use Saloon\Http\Faking\MockResponse;

/**
 * Sans `#[\SensitiveParameter]`, un secret passé en argument apparaît en clair
 * dans toute trace qui conserve ses arguments — et donc dans Sentry, Bugsink
 * et les journaux applicatifs. Ce test relit `src/` et impose l'attribut sur
 * tout paramètre dont le nom annonce un secret : la clé d'API et le mot de
 * passe d'alias de la façade comme le jeton d'une invitation. Il vérifie
 * ensuite, traces à l'appui, que ni la clé d'API ni le mot de passe d'un
 * alias n'apparaissent dans une exception levée par un appel.
 */
final class SensitiveParametersTest extends TestCase
{
    private const string SECRET_NAME_PATTERN = '/password|secret|token|api_?key|credential|authenticator/i';

    private const string API_KEY = 'cle-api-tres-secrete';

    private const string ALIAS_PASSWORD = 'mot-de-passe-tres-secret';

    private const string NEW_PASSWORD = 'nouveau-mot-de-passe-secret';

    private string|false $ignoreArgs = false;

    protected function setUp(): void
    {
        // Les traces doivent garder leurs arguments pour que le test ait un
        // sens : c'est le réglage par défaut hors production.
        $this->ignoreArgs = ini_set('zend.exception_ignore_args', '0');
    }

    protected function tearDown(): void
    {
        if (false !== $this->ignoreArgs) {
            ini_set('zend.exception_ignore_args', $this->ignoreArgs);
        }
    }

    public function testEverySecretBearingParameterIsMarkedSensitive(): void
    {
        $offenders = [];
        $marked = 0;

        foreach ($this->sdkMethods() as [$class, $method]) {
            foreach ($method->getParameters() as $parameter) {
                if (1 !== preg_match(self::SECRET_NAME_PATTERN, $parameter->getName())) {
                    continue;
                }

                if ([] === $parameter->getAttributes(\SensitiveParameter::class)) {
                    $offenders[] = sprintf('%s::%s($%s)', $class, $method->getName(), $parameter->getName());
                } else {
                    ++$marked;
                }
            }
        }

        self::assertSame([], $offenders, sprintf(
            "Ces paramètres portent un secret sans #[\\SensitiveParameter] :\n- %s",
            implode("\n- ", $offenders),
        ));
        // La façade, le connecteur, et des endpoints générés.
        self::assertGreaterThan(5, $marked);
    }

    /**
     * @return iterable<string, array{\Closure(): ForwardEmail, int}>
     */
    public static function failures(): iterable
    {
        $apiKey = static fn (): ForwardEmail => new ForwardEmail(self::API_KEY, maxRetries: 0);
        $alias = static fn (): ForwardEmail => ForwardEmail::alias('contact@example.com', self::ALIAS_PASSWORD, maxRetries: 0);

        yield 'clé d\'API, 401' => [$apiKey, 401];
        yield 'clé d\'API, 404' => [$apiKey, 404];
        yield 'clé d\'API, 502' => [$apiKey, 502];
        yield 'alias, 401' => [$alias, 401];
        yield 'alias, 403' => [$alias, 403];
    }

    /**
     * @param \Closure(): ForwardEmail $client
     */
    #[DataProvider('failures')]
    public function testNoCredentialAppearsInTheTraceOfAFailedCall(\Closure $client, int $status): void
    {
        $forwardEmail = $client();
        $forwardEmail->connector()->withMockClient(new MockClient([MockResponse::make(['message' => 'refusé'], $status)]));

        try {
            if (Authentication::ApiKey === $forwardEmail->authentication()) {
                $forwardEmail->aliases()->generateAliasPassword('example.com', 'alias_1', newPassword: self::NEW_PASSWORD, isOverride: true);
            } else {
                $forwardEmail->messages()->listMessages(folder: 'INBOX');
            }
            self::fail('Une exception était attendue.');
        } catch (ForwardEmailException $exception) {
            self::assertNoSecretIn($exception);
        }
    }

    public function testNoCredentialAppearsInTheTraceOfARefusedConstruction(): void
    {
        try {
            ForwardEmail::alias(' ', self::ALIAS_PASSWORD);
            self::fail('Une exception était attendue.');
        } catch (\InvalidArgumentException $exception) {
            self::assertNoSecretIn($exception);
        }
    }

    public function testNoCredentialAppearsInTheTraceOfAGuardRefusal(): void
    {
        $forwardEmail = new ForwardEmail(self::API_KEY);

        try {
            $forwardEmail->contacts()->listContacts();
            self::fail('Une exception était attendue.');
        } catch (ForwardEmailException $exception) {
            self::assertNoSecretIn($exception);
        }
    }

    /**
     * La trace est sérialisée en profondeur, objets compris, comme le ferait
     * un collecteur d'erreurs qui garde les arguments. Les frames du lanceur
     * PHPUnit sont écartées : elles ne relèvent pas du SDK.
     */
    private static function assertNoSecretIn(\Throwable $exception): void
    {
        $frames = array_filter(
            $exception->getTrace(),
            static fn (array $frame): bool => !str_starts_with($frame['class'] ?? '', 'PHPUnit\\'),
        );
        $dump = print_r($frames, true).$exception->getTraceAsString().$exception->getMessage();

        foreach ([self::API_KEY, self::ALIAS_PASSWORD, self::NEW_PASSWORD, base64_encode(self::API_KEY.':'), base64_encode('contact@example.com:'.self::ALIAS_PASSWORD)] as $secret) {
            self::assertStringNotContainsString($secret, $dump);
        }
    }

    /**
     * @return \Generator<int, array{class-string, \ReflectionMethod}>
     */
    private function sdkMethods(): \Generator
    {
        $src = realpath(__DIR__.'/../src');
        self::assertIsString($src);

        /** @var iterable<\SplFileInfo> $files */
        $files = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($src));

        foreach ($files as $file) {
            if ('php' !== $file->getExtension()) {
                continue;
            }

            $relative = substr($file->getPathname(), strlen($src) + 1, -4);
            /** @var class-string $class */
            $class = 'Noneo\\Sdk\\ForwardEmail\\'.str_replace(\DIRECTORY_SEPARATOR, '\\', $relative);

            if (!class_exists($class) && !interface_exists($class) && !trait_exists($class)) {
                continue;
            }

            foreach ((new \ReflectionClass($class))->getMethods() as $method) {
                // Une méthode héritée de Saloon vit dans `vendor/` : nous ne
                // pouvons pas l'annoter.
                if (str_starts_with((string) $method->getFileName(), $src)) {
                    yield [$class, $method];
                }
            }
        }
    }
}
