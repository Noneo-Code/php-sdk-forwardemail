# noneo/sdk-forwardemail

SDK PHP pour l'API [Forward Email](https://forwardemail.net/fr/email-api) :
domaines, alias et e-mails sortants, plus messages, contacts et calendriers
d'un alias — les 77 opérations de la spec OpenAPI, réparties en 16
ressources, derrière une seule façade qui s'authentifie par clé d'API ou par
identifiants d'alias.

> [!IMPORTANT]
> Le dépôt d'origine vit sur
> **<https://gitlab.noneo.fr/noneo/php-packages/php-sdk-forwardemail>**. Le
> dépôt GitHub n'en est qu'un **miroir en lecture seule** : issues et merge
> requests se font sur le GitLab.

Le paquet est **agnostique de tout framework** : il ne dépend ni de Symfony, ni
de Laravel, et s'utilise par simple injection de dépendances.

## Installation

```bash
composer require noneo/sdk-forwardemail
```

Requiert PHP `>=8.3`.

## Démarrage

Forward Email connaît deux authentifications HTTP Basic. Le client se crée
avec l'une ou l'autre :

```php
use Noneo\Sdk\ForwardEmail\ForwardEmail;

// Clé d'API du compte : domaines, alias, e-mails sortants, journaux…
$forwardEmail = new ForwardEmail($apiKey);

// Identifiants d'un alias (son adresse et son mot de passe généré) :
// sa boîte aux lettres, ses contacts, ses calendriers, ses scripts Sieve
$mailbox = ForwardEmail::alias('contact@example.com', $aliasPassword);
```

Les deux exposent **toutes** les ressources ; c'est l'opération appelée qui
décide de l'authentification qu'elle accepte (voir
[Authentification](#authentification)).

```php
// Créer un alias qui fait suivre vers une adresse externe
$alias = $forwardEmail->aliases()->createAlias(
    domainId: 'example.com',
    name: 'dupont',
    recipients: ['dupont@example.org'],
);

$alias->id;         // ?string
$alias->recipients; // ['dupont@example.org']

// Lui générer un mot de passe, pour ouvrir sa boîte aux lettres
$credentials = $forwardEmail->aliases()->generateAliasPassword(
    domainId: 'example.com',
    aliasId: (string) $alias->id,
);

// Lire les messages non lus de la boîte de réception
$messages = $mailbox->messages()->listMessages(folder: 'INBOX', isUnread: true);

foreach ($messages as $message) {
    echo $message->subject, "\n";
}
```

Chaque section de l'API a son point d'entrée (`domains()`, `aliases()`,
`emails()`, `messages()`, `contacts()`…), et chaque méthode porte un verbe
explicite : `listAliases()`, `getAlias()`, `createAlias()`, `updateAlias()`,
`deleteAlias()`. Les noms reprennent ceux de la 1.x.

**Appelez les méthodes avec des arguments nommés.** Les signatures suivent la
spec, l'ordre des arguments optionnels peut évoluer avec elle. Les arguments
sont en `camelCase` (`hasRecipientVerification`, `domainId`) ; le SDK les
envoie sous leur nom d'API (`has_recipient_verification`, `{domain_id}`).

### Sous Symfony

Le client se déclare comme n'importe quel service ; un client d'alias passe
par la méthode `alias()` :

```yaml
# config/services.yaml
services:
    Noneo\Sdk\ForwardEmail\ForwardEmail:
        arguments:
            $apiKey: '%env(FORWARD_EMAIL_API_KEY)%'

    app.forward_email.boite_contact:
        class: Noneo\Sdk\ForwardEmail\ForwardEmail
        factory: ['Noneo\Sdk\ForwardEmail\ForwardEmail', 'alias']
        arguments:
            $username: '%env(FORWARD_EMAIL_ALIAS_USERNAME)%'
            $password: '%env(FORWARD_EMAIL_ALIAS_PASSWORD)%'
```

Le premier s'injecte par son type, `Noneo\Sdk\ForwardEmail\ForwardEmail` ; le
second par son identifiant de service.

## Authentification

La spec dit, opération par opération, quelle authentification elle accepte ;
le docblock de chaque méthode le reprend (« Authentification : clé
d'API. »). En résumé :

| Authentification          | Ressources                                                                 |
|---------------------------|----------------------------------------------------------------------------|
| clé d'API                 | `domains()`, `aliases()`, `invites()`, `members()`, `sieveScripts()`, `logs()`, `encrypt()`, `emails()` (sauf l'envoi), `accounts()->disableApiToken()` |
| identifiants d'alias      | `messages()`, `folders()`, `contacts()`, `calendars()`, `calendarEvents()`, `aliasSieveScripts()` |
| l'une ou l'autre          | `accounts()->getAccount()`, `accounts()->updateAccount()`, `emails()->createEmail()`, `pushTokens()` |

Le client vérifie l'authentification **avant tout envoi** : appeler une
opération qui n'accepte pas la sienne lève une
`AuthenticationMismatchException`, sans requête réseau.

```php
use Noneo\Sdk\ForwardEmail\Exception\AuthenticationMismatchException;

try {
    $forwardEmail->contacts()->listContacts();
} catch (AuthenticationMismatchException $exception) {
    // « contacts()->listContacts() exige des identifiants d'alias, or ce
    // client est authentifié par clé d'API : créez-le avec
    // ForwardEmail::alias($username, $password). Rien n'a été envoyé. »
    $exception->operation();                // 'contacts()->listContacts()'
    $exception->authentication();           // Authentication::ApiKey
    $exception->acceptedAuthentications();  // [Authentication::Alias]
}
```

`$forwardEmail->authentication()` dit laquelle porte un client
(`Noneo\Sdk\ForwardEmail\Authentication::ApiKey` ou `::Alias`).

Trois opérations ne déclarent aucune authentification dans la spec —
`aliases()->generateAliasPassword()`, `domains()->createCatchAllPassword()`
et `domains()->deleteCatchAllPassword()` — alors qu'elles relèvent du domaine :
leur docblock dit « Authentification : aucune. », le client ne les arrête
pas et envoie ses identifiants ; utilisez-les avec une clé d'API.

## Écrire des données

Un argument laissé à `null` n'est **pas envoyé** : Forward Email conserve la
valeur en place.

```php
$forwardEmail->aliases()->updateAlias(
    domainId: 'example.com',
    aliasId: $aliasId,
    recipients: ['nouveau@example.org'], // remplace la liste des destinataires
    description: null,                   // absent du corps — la description est conservée
);
```

- **Listes ou chaînes.** Là où la spec admet les deux (`recipients`,
  `labels`, `to`), passez un tableau ou une chaîne séparée par des virgules.
- **Horodatages.** Un `DateTimeInterface` est converti en UTC au format
  `Y-m-d\TH:i:s\Z` (`since:`, `before:` des messages, `startDate:` des
  événements) ; une chaîne est envoyée telle quelle.
- **Objets imbriqués** (`settings` du compte, `args` d'une commande IMAP) : ce
  sont des tableaux, aux clés d'API. Un `null` y est envoyé tel quel.
- **Booléens de requête** : envoyés en toutes lettres (`is_unread=true`).

## Migrer depuis la 1.x

La 2.0 est une réécriture : le code est généré depuis la spec OpenAPI, les
méthodes rendent des DTO au lieu de la `Response` Saloon, et un échec lève une
exception au lieu de rendre une réponse à inspecter.

### Ce qui change partout

| 1.x                                                       | 2.0                                                                 |
|-----------------------------------------------------------|---------------------------------------------------------------------|
| `new ForwardEmail($apiKey)`                               | inchangé                                                            |
| `new ForwardEmailAlias($username, $password)`             | `ForwardEmail::alias($username, $password)`                         |
| `ForwardEmailAlias::accounts()`                           | `ForwardEmail::alias(…)->accounts()`                                |
| `ForwardEmailAlias::sieveScripts()`                       | `ForwardEmail::alias(…)->aliasSieveScripts()`                       |
| `ForwardEmail::encrypt($input)`                           | `$forwardEmail->encrypt()->encryptRecord(input: $input)`             |
| `ForwardEmail::paginate($request)` (plugin Saloon)        | `Paginator::pages()` (voir [Pagination](#pagination))               |
| une méthode rend `Saloon\Http\Response`                   | elle rend un DTO, une liste de DTO, un tableau ou une chaîne        |
| `$response->failed()`, `$response->status()`              | une `ForwardEmailException` est levée ; `$exception->status()`      |
| `$response->json('message')`                              | `$exception->getMessage()`                                          |
| `Dto\Alias\AliasDto::fromArray($response->json())`        | rendu directement, en `Dto\AliasDto`                                |
| DTO aux propriétés `snake_case` (`$dto->is_enabled`), `id` non nullable | propriétés `camelCase` (`$alias->isEnabled`), toutes nullables, dates en `DateTimeImmutable` |
| arguments `snake_case` (`has_imap:`, `new_password:`)     | arguments `camelCase` (`hasImap:`, `newPassword:`)                  |
| `invites()->acceptInvite($domainId)`                      | `invites()->acceptInvite($domainId, $token)`                        |
| `calendarEvents()->createCalendarEvent(…)`                | `calendarId:` et `ical:` obligatoires, comme dans la spec           |
| `ForwardEmail` étend `Saloon\Http\Connector`, mockable par `withMockClient()` | classe `final` sans type Saloon ; `Testing\MockForwardEmail` |

Les DTO ont perdu leurs sous-espaces de noms : `Dto\Domain\DomainDto` devient
`Dto\DomainDto`, `Dto\Message\MessageDto` devient `Dto\MessageDto`, etc.

### Les appels de `MonServiceAlias` (mon-application)

| Appel 1.x                                                                 | Équivalent 2.0                                                    |
|---------------------------------------------------------------------------|-------------------------------------------------------------------|
| `aliases()->createAlias(domainId:, name:, recipients:)` puis `$response->failed()` et `AliasDto::fromArray($response->json())->id` | même appel ; il rend l'`AliasDto` (`$alias->id`) ou lève une `ForwardEmailException` |
| `aliases()->updateAlias(domainId:, aliasId:, recipients:)` puis `$response->failed()` | même appel ; il rend l'`AliasDto` ou lève                          |
| `aliases()->deleteAlias(domainId:, aliasId:)` puis `$response->status() === 404` | même appel dans un `try` ; `catch (NotFoundException)` pour « déjà absent » |
| `aliases()->listAliases(domainId:, name:)` puis `array_map(AliasDto::fromArray(...), $response->json())` | même appel ; il rend `list<AliasDto>`                             |
| `ForwardEmailException::fromResponse($response, …)` lit `$response->status()` et `$response->json('message')` | lire `$exception->status()` et `$exception->getMessage()` de l'exception du SDK |
| tests : `new MockClient([MockResponse::make(…)])` et `$forwardEmail->withMockClient()` | `MockForwardEmail::create([…])`, puis `$mock->forwardEmail()`     |
| tests : `$mockClient->assertSentCount(3)`                                 | `self::assertCount(3, $mock->requests())`                         |

```php
use Noneo\Sdk\ForwardEmail\Exception\ForwardEmailException;
use Noneo\Sdk\ForwardEmail\Exception\NotFoundException;
use Noneo\Sdk\ForwardEmail\ForwardEmail;

$forwardEmail = new ForwardEmail($apiKey); // inchangé

// creerAlias()
try {
    $alias = $forwardEmail->aliases()->createAlias(
        domainId: $domain,
        name: 'dupont',
        recipients: [$destinataire],
    );
    $aliasId = $alias->id;
} catch (ForwardEmailException $exception) {
    $exception->status();     // était $response->status()
    $exception->getMessage(); // était $response->json('message')
}

// mettreAJourAlias()
$forwardEmail->aliases()->updateAlias(
    domainId: $domain,
    aliasId: $aliasId,
    recipients: [$destinataire],
);

// supprimerAlias() : un 404 veut dire « déjà absent »
try {
    $forwardEmail->aliases()->deleteAlias(domainId: $domain, aliasId: $aliasId);
} catch (NotFoundException) {
}

// retrouverAlias() : name filtre par expression régulière, d'où le test exact
$found = null;

foreach ($forwardEmail->aliases()->listAliases(domainId: $domain, name: 'dupont') as $alias) {
    if ('dupont' === $alias->name) {
        $found = $alias->id;
        break;
    }
}
```

L'exception du SDK porte le même nom court que celle de mon-application
(`ForwardEmailException`) : importez-la sous un alias
(`use Noneo\Sdk\ForwardEmail\Exception\ForwardEmailException as ErreurSdk;`).

## Ce que rendent les méthodes

| La spec décrit la réponse…                                     | La méthode rend                              |
|----------------------------------------------------------------|----------------------------------------------|
| par un schéma nommé (`Alias`, `Domain`, `Message`…)             | un DTO : `AliasDto`                          |
| par un tableau d'un schéma nommé                               | une liste de DTO : `list<AliasDto>`          |
| de façon anonyme (`{"message": …}`, compte, état du tunnel…)    | le tableau décodé                            |
| en texte (`verifyRecords()`, `verifySmtp()`, `acceptInvite()`)  | une `string`                                 |
| en JSON ou en `message/rfc822` selon un paramètre (`getMessage(eml: true)`) | `mixed` : le tableau décodé, ou le texte brut |
| sans décrire de corps (`deleteSieveScript()`)                   | `mixed` : la valeur JSON, ou le texte brut   |
| par un `204 No Content` (`deletePushToken()`)                   | rien (`void`)                                |

Les DTO portent des propriétés en `camelCase` (`$alias->hasRecipientVerification`),
les horodatages en `DateTimeImmutable`. Ils sont **tolérants** : toutes leurs
propriétés sont nullables, et une valeur absente ou d'un type inattendu devient
`null` au lieu de lever. Le corps d'origine reste disponible dans `raw`, champs
non documentés compris :

```php
$domain = $forwardEmail->domains()->getDomain('example.com');

$domain->hasMxRecord;              // ?bool
$domain->raw['champ_inconnu'] ?? null;
```

`accounts()->getAccount()` rend le tableau décodé : la spec le décrit comme
un compte utilisateur (clé d'API) **ou** un compte d'alias (identifiants
d'alias), selon le client.

## Pagination

Les listes se paginent par `page` (à partir de 1) et `limit`. Forward Email
rend la page sous forme de tableau JSON nu, et dit où l'on en est dans des
en-têtes : `X-Page-Count`, `X-Page-Current`, `X-Page-Size`, `X-Item-Count`
et `Link`. Une méthode de liste ne rend que les éléments ; `Paginator` relit
les en-têtes sur le client qui a fait l'appel :

```php
use Noneo\Sdk\ForwardEmail\Pagination\Paginator;

// Une page, avec ce que disent les en-têtes
$page = Paginator::page(
    $forwardEmail,
    fn () => $forwardEmail->aliases()->listAliases('example.com', page: 1, limit: 50),
);

$page->items;       // list<AliasDto>
$page->itemCount;   // nombre total d'alias du domaine (X-Item-Count)
$page->pageCount;   // nombre de pages (X-Page-Count)
$page->hasMorePages();

// Toute une liste, page après page, au fil de l'itération
$aliases = Paginator::pages(
    $forwardEmail,
    fn (int $page, int $limit) => $forwardEmail->aliases()->listAliases(
        'example.com',
        page: $page,
        limit: $limit,
    ),
);

foreach ($aliases as $alias) {
    // …
}
```

`Paginator::pages()` s'arrête à la dernière page annoncée par les en-têtes ;
sans eux (une réponse simulée, un proxy qui les retire), à la première page
vide ou incomplète. La taille de page par défaut est de 50, le maximum que
garantit la documentation publique (la spec admet 100). Passez à `Paginator`
le client qui exécute la closure : c'est lui qui retient les en-têtes.

La spec type `page` et `limit` en **chaînes** pour `domains()->listDomains()`
et `emails()->listEmails()` :

```php
$domains = Paginator::pages(
    $forwardEmail,
    fn (int $page, int $limit) => $forwardEmail->domains()->listDomains(
        page: (string) $page,
        limit: (string) $limit,
    ),
);
```

## Erreurs

Tout échec lève une `Noneo\Sdk\ForwardEmail\Exception\ForwardEmailException` :

| Exception                         | Cas                                                        |
|-----------------------------------|------------------------------------------------------------|
| `AuthenticationMismatchException` | l'opération n'accepte pas l'authentification du client — rien n'est envoyé |
| `BadRequestException`             | 400 — paramètre invalide, alias déjà existant…              |
| `UnauthorizedException`           | 401 — clé d'API ou mot de passe d'alias refusé              |
| `ForbiddenException`              | 403 — l'offre ou le rôle ne permet pas l'action             |
| `NotFoundException`               | 404                                                        |
| `ConflictException`               | 409                                                        |
| `RateLimitException`              | 429, une fois les nouvelles tentatives épuisées            |
| `ClientException`                 | autre 4xx (410, 412, 413…)                                 |
| `ServerException`                 | 5xx                                                        |
| `RedirectException`               | 3xx — jamais suivi                                         |
| `ConnectionException`             | aucune réponse : DNS, TLS, délai dépassé                   |
| `UnexpectedResponseException`     | succès HTTP, mais corps inexploitable                      |

Forward Email répond
`{"statusCode": 404, "error": "Not Found", "message": "…"}` : `message`
devient le message de l'exception, le reste ses `details()`.

```php
use Noneo\Sdk\ForwardEmail\Exception\ForwardEmailException;
use Noneo\Sdk\ForwardEmail\Exception\NotFoundException;
use Noneo\Sdk\ForwardEmail\Exception\RateLimitException;

try {
    $forwardEmail->aliases()->getAlias(domainId: 'example.com', aliasId: $aliasId);
} catch (NotFoundException $exception) {
    // alias inexistant (ou hors de portée de la clé)
} catch (RateLimitException $exception) {
    $exception->retryAfter();      // secondes avant de réessayer, si annoncées
} catch (ForwardEmailException $exception) {
    $exception->status();          // statut HTTP, 0 si aucune réponse
    $exception->getMessage();      // message de Forward Email
    $exception->details();         // ['statusCode' => 400, 'error' => 'Bad Request']
    $exception->responseBody();    // corps brut, tronqué à 2 000 octets
    $exception->responseHeaders(); // Retry-After, X-RateLimit-*, X-Request-Id…
}
```

Une exception ne retient jamais la requête, et sa trace ne traverse pas
Saloon : ni la clé d'API ni le mot de passe d'un alias ne peuvent fuir dans
un log ou un événement Sentry par ce biais. Les paramètres qui portent un
secret (`$apiKey`, `$password`, `$newPassword`, le `$token` d'une
invitation…) sont marqués `#[\SensitiveParameter]`.

## Débit, nouvelles tentatives et délais

Forward Email ne documente pas de quota général, mais ses réponses portent
`X-RateLimit-Limit`, `X-RateLimit-Remaining` et `X-RateLimit-Reset` (fin de
la fenêtre, en horodatage Unix) ; certains endpoints ont leur propre plafond,
documenté (`logs()->downloadLogs()` : 10 appels par jour). Le SDK ne bride
pas son débit a priori. Il :

- rejoue un `429` après le délai annoncé — `Retry-After`, sinon la fin de la
  fenêtre `X-RateLimit-Reset` —, quelle que soit la méthode ;
- ne rejoue **pas** un `429` dont le délai annoncé dépasse une minute : la
  `RateLimitException` remonte aussitôt, `retryAfter()` dit combien attendre ;
- rejoue un `5xx` avec un backoff exponentiel, **uniquement** pour `GET`,
  `PUT` et `DELETE` — rejouer `emails()->createEmail()` enverrait l'e-mail
  deux fois ;
- abandonne après 3 nouvelles tentatives (`maxRetries`, `0` pour désactiver) ;
- coupe une requête au bout de 60 s, 10 s pour la connexion ;
- ne suit jamais une redirection, qui rejouerait les identifiants vers un
  autre hôte.

```php
$forwardEmail = new ForwardEmail(
    $apiKey,
    maxRetries: 5,
    requestTimeout: 120.0,
    connectTimeout: 5.0,
);

$mailbox = ForwardEmail::alias('contact@example.com', $aliasPassword, maxRetries: 0);
```

## Tester votre intégration

`MockForwardEmail` simule l'API sans réseau ni symbole Saloon. Il requiert
PHPUnit pour ses assertions.

```php
use Noneo\Sdk\ForwardEmail\Testing\MockForwardEmail;

$mock = MockForwardEmail::create([
    'POST /v1/domains/example.com/aliases' => MockForwardEmail::json(['id' => 'a1', 'name' => 'dupont']),
    'GET /v1/domains/example.com/aliases' => MockForwardEmail::json(
        [['id' => 'a1', 'name' => 'dupont']],
        headers: ['X-Page-Count' => '1', 'X-Item-Count' => '1'],
    ),
    'DELETE /v1/domains/*/aliases/inconnu' => MockForwardEmail::error(404, ['message' => 'Alias does not exist.']),
]);

$service = new MonService($mock->forwardEmail());  // client par clé d'API
$boite = new MaBoite($mock->forwardEmailAlias());  // client par identifiants d'alias

$service->creerAlias('dupont', 'dupont@example.org');

$mock->assertSent('POST', '/v1/domains/example.com/aliases');
$mock->assertNotSent('DELETE', '/v1/domains/*/aliases/*');

// Ce qui est réellement parti :
$request = $mock->requests()[0];
$request->query; // []
$request->body;  // ['name' => 'dupont', 'recipients' => ['dupont@example.org']]
```

Les chemins s'écrivent comme dans la documentation Forward Email, `*` servant
de joker. Sans clés, les réponses sont servies dans l'ordre. Une requête à
laquelle rien ne correspond lève `UnexpectedRequestException` ;
`assertNothingElseSent()` signale les appels qu'aucun `assertSent()` n'a
couverts. La garde d'authentification s'applique comme en production : une
opération appelée avec le mauvais client lève une
`AuthenticationMismatchException`, et rien n'est enregistré.

Les DTO et les pages se construisent aussi directement, pour vos propres
doubles : `new AliasDto(name: 'Fixture')`, `new Page([$alias])`.

## Suivre l'évolution de l'API

Requêtes (`src/Requests`), ressources (`src/Resource`) et DTO (`src/Dto`) sont
**générés** depuis `forward-email-api.json` ; ne les modifiez pas à la main. Le
reste — transport, authentification, erreurs, façade, pagination — est écrit
à la main.

Le générateur est celui, partagé, des SDK Noneo :
[`noneo/sdk-generator`](https://gitlab.noneo.fr/noneo/php-packages/php-sdk-generator),
en dépendance de dev. Ses réglages pour Forward Email sont dans
`generator/config.json` ; le README du générateur décrit chacun d'eux.

```bash
# remplacer forward-email-api.json par la nouvelle version de la spec, puis :
composer generate                  # régénère le code (vendor/bin/sdk-generator)
vendor/bin/sdk-generator --check   # le code versionné est-il à jour ?
composer check                     # tests + PHPStan + format
```

`generator/operations.json` associe chaque opération au nom de sa ressource et
de sa méthode. Un nom attribué ne change plus, même si Forward Email reformule
la spec ; pour renommer une méthode, modifiez ce fichier puis régénérez. Une
opération nouvelle y est ajoutée à la génération suivante, sous un nom tiré de
son tag et de son `operationId` ou de son résumé : **renommez-la aussitôt**,
car la spec est traduite en français (tag `Domaines`, résumé « Créer un
domaine ») et beaucoup d'opérations n'ont pas d'`operationId`.

Lectures propres à la spec Forward Email, et réglage de
`generator/config.json` qui les traduit :

- toutes les opérations sont **nommées à la main**, en anglais, en reprenant
  les ressources et méthodes de la 1.x : les tags traduits donneraient des
  ressources `Buches` (« bûches », pour les journaux) ou `ScriptsDeTamis`
  (« scripts de tamis », pour Sieve), et 38 opérations n'ont pas
  d'`operationId` ;
- `GET /v1/ws` est écarté (`excludeOperations`) : c'est la poignée de main
  d'une connexion **WebSocket** (réponse `101 Switching Protocols`), qu'un
  client HTTP requête/réponse ne sait pas tenir ;
- les deux authentifications sont portées (`security`) : chaque requête
  expose dans sa constante `SECURITY` celles que la spec accepte, chaque
  méthode le documente, et le connecteur refuse avant l'envoi une
  opération que son client ne peut pas authentifier ;
- trois opérations de domaine n'ont pas de `security` dans la spec
  (`generateAliasPassword`, `createCatchAllPassword`,
  `deleteCatchAllPassword`) : elles sont documentées « Authentification :
  aucune. » et ne sont pas gardées ;
- les horodatages y portent `format: date-time` : un argument accepte un
  `DateTimeInterface`, une propriété de DTO devient un `DateTimeImmutable` ;
- un booléen de requête y est parfois une chaîne `enum: ["true", "false"]`
  (`lightweight`) : le SDK prend un vrai `bool` (`booleanStringEnums`) ;
- arguments et propriétés passent en camelCase (`propertyNaming`).

Les opérations marquées `deprecated` dans la spec ne sont pas générées.

## Développement

```bash
composer install
composer check   # test + stan + cs
```

- `composer test` — suite unitaire : ni réseau, ni clé d'API. Elle confronte
  notamment chaque opération de la spec au code généré (méthode, chemin,
  paramètres, corps, authentifications acceptées, type de retour), vérifie
  que la garde refuse chaque opération au client qu'elle n'accepte pas, fait
  passer pour chaque réponse documentée un corps où tout champ est renseigné
  (chacun doit se retrouver dans le DTO), et confronte les exemples de ce
  README aux signatures réelles.
- `composer stan` — PHPStan niveau `max`.
- `composer cs` — PHP-CS-Fixer (`@Symfony`), en lecture seule.
- `composer generate` — régénère le code depuis la spec, avec
  `noneo/sdk-generator` et les réglages de `generator/config.json`.
  `vendor/bin/sdk-generator --check` vérifie, sans rien écrire, que le code
  versionné est bien celui que produit la spec ; les règles du générateur
  sont testées dans son propre dépôt.

## Dépendances

Le SDK repose sur [Saloon](https://docs.saloon.dev/) v4, mais en fait un
**détail d'implémentation** : aucune classe publique n'expose de type
`Saloon\*`, et un test par réflexion (`PublicApiSurfaceTest`) le vérifie. Une
montée de version de Saloon ne peut donc pas casser un projet consommateur.

Saloon requiert `guzzlehttp/guzzle`. Un projet Symfony aura donc Guzzle
installé en plus de `symfony/http-client` — les deux coexistent sans conflit.

## Licence

MIT
