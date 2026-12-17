# Changelog

Toutes les évolutions notables de ce paquet sont consignées ici.

Le format suit [Keep a Changelog](https://keepachangelog.com/fr/1.1.0/) et le
versionnement suit [Semantic Versioning](https://semver.org/lang/fr/).

Chaque version publiée porte un tag Git `vX.Y.Z` correspondant à sa section.

## [Non publié]

## [2.0.0] - 2026-12-17

Version majeure : le SDK est réécrit, généré depuis la spec OpenAPI
de Forward Email. Le README contient un guide de migration depuis la 1.x.

### Ajouté

- 77 opérations en 16 ressources, générées depuis `forward-email-api.json`
  par `noneo/sdk-generator` (`composer generate`, contrôle par
  `vendor/bin/sdk-generator --check`). Nouvelles opérations par rapport à la
  1.x : `accounts()->disableApiToken()`, `domains()->getTunnelStatus()`,
  `domains()->runTunnelImapCommand()` et la ressource `pushTokens()`.
- `ForwardEmail::alias($username, $password)` : client authentifié par les
  identifiants d'un alias, sur la même façade que le client par clé d'API.
- Garde d'authentification : une opération qui n'accepte pas
  l'authentification du client lève une `AuthenticationMismatchException`
  avant tout envoi. Énumération `Authentication` et
  `ForwardEmail::authentication()`.
- DTO tolérants en `camelCase`, horodatages en `DateTimeImmutable`, corps
  d'origine dans `raw`.
- Hiérarchie `ForwardEmailException`, sans référence à la requête signée et
  dont la trace ne traverse pas Saloon : ni la clé d'API ni le mot de passe
  d'un alias ne fuient par une exception.
- Rejeu des `429` (selon `Retry-After`, sinon `X-RateLimit-Reset`, pas
  au-delà d'une minute d'attente) et des `5xx` idempotents ; délais
  d'expiration ; redirections jamais suivies.
- `Pagination\Paginator` et `Pagination\Page`, qui lisent les en-têtes
  `X-Page-Count`, `X-Page-Current`, `X-Page-Size`, `X-Item-Count` et `Link`.
- `Testing\MockForwardEmail`, double de test sans réseau ni symbole Saloon.

### Modifié

- **Rupture** : les méthodes rendent un DTO, une liste de DTO, le tableau
  décodé ou une chaîne, au lieu de la `Saloon\Http\Response`, et lèvent une
  `ForwardEmailException` en cas d'échec.
- **Rupture** : arguments et propriétés de DTO passent en `camelCase`
  (`has_imap:` devient `hasImap:`, `$dto->is_enabled` devient
  `$alias->isEnabled`) ; toutes les propriétés de DTO sont nullables.
- **Rupture** : les DTO quittent leurs sous-espaces de noms
  (`Dto\Alias\AliasDto` devient `Dto\AliasDto`).
- **Rupture** : `ForwardEmail` devient une classe `final` qui n'étend plus
  `Saloon\Http\Connector` ; Saloon n'apparaît plus dans l'API publique.
- **Rupture** : les scripts Sieve d'un alias authentifié par ses identifiants
  passent dans `aliasSieveScripts()` ; `ForwardEmail::encrypt($input)`
  devient `encrypt()->encryptRecord(input: $input)`.
- **Rupture** : `invites()->acceptInvite()` exige le jeton de l'invitation,
  `calendarEvents()->createCalendarEvent()` l'identifiant du calendrier,
  comme la spec.
- PHP `>=8.3` (au lieu de `>=8.4`).

### Supprimé

- **Rupture** : la façade `ForwardEmailAlias`, remplacée par
  `ForwardEmail::alias()`.
- **Rupture** : `ForwardEmail::paginate()` et la dépendance
  `saloonphp/pagination-plugin`, remplacés par `Pagination\Paginator`.
- L'exception `extra.audit.ignore` du `composer.json` : `composer audit` ne
  signale plus aucun avis.

## [1.0.0] - 2026-04-02

### Ajouté

- Façades `ForwardEmail` (clé d'API) et `ForwardEmailAlias` (identifiants
  d'alias), connecteurs Saloon écrits à la main.
- Ressources du compte, des domaines, alias, invitations, membres, e-mails
  sortants, journaux, scripts Sieve et chiffrement (clé d'API) ; des
  contacts, calendriers, événements, dossiers, messages et scripts Sieve
  d'un alias (identifiants d'alias). Les méthodes rendent la
  `Saloon\Http\Response`.
- DTO avec `fromArray()`, et pagination par page (`PagedPaginatorForwardEmail`).
