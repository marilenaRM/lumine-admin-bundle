# LumineAdminBundle Backlog

Derniere mise a jour : 2026-10-02, clôture de **cinq tickets ✅ livrés et mergés** — BKL-398 (PR #154, `9d31d77`), BKL-399 (PR #155, `73a2ca1`), BKL-397 (PR #156, `407b262`), BKL-400 (PR #157, `aabd3de`) et BKL-401 (PR #158, `4a162f8`) : `docs/configuration.md` dit que `ar` est la seule locale livrée de droite à gauche (la choisir dans le sélecteur rend `dir="rtl"`, `he`, `fa` et `ur` demandant un catalogue fourni), son tableau des locales livrées liste les 20 catalogues au lieu de 8, et `AdminLocaleListener` n'y est plus présenté, pas plus que dans `docs/rtl.md`, comme un moyen d'activer une locale hors de `lumine_admin.locales` ; `docs/actions.md` documente le mapping de colonnes par en-tête CSV et `docs/filters.md` la disposition des filtres, `docs/public-api.md` classant `getFilterLayout()`, `FilterLayout` et le mapping de colonnes comme stables, par décision de l'orchestrateur (précédent de BKL-364 et BKL-342) ; le `README.md`, `docs/configuration.md` et le site annoncent Symfony 6.4 | 7.x | 8.x, marquent Doctrine ORM optionnel et créditent Stimulus au lieu d'Alpine.js ; `RELEASE_CHECKLIST.md` renvoie à `CONTRIBUTING.md#requirements`, par décision de l'utilisateur du 2026-10-01, et deux autres références pendantes sont corrigées ; et les exemples de fragment `LIKE` de `docs/fields.md`, du site et de `docs/filters.md` montrent le SQL réellement généré. **Cinq tickets ouverts à ces livraisons et à leurs revues, BKL-402 à BKL-406** : **BKL-402** [bug/P3] `ImportService` ne retire pas le BOM UTF-8 que l'export CSV du bundle écrit, si bien qu'avec `withColumnMapping()` la première colonne mappée ne correspond jamais, **BKL-403** [review-debt/P4] **arbitrage requis** : la docblock de `ImportAction::withColumnMapping()` promet un « auto mapping » que `ImportService` refuse, **BKL-404** [doc/P4] `ImportAction::withSeparator()`, `withDryRun()` et `getChunkSize()` ne sont documentés nulle part, **BKL-405** [doc/P4] `docs/public-api.md` ne classe pas `TernaryFilter`, et **BKL-406** [doc/P4] les arborescences `ARCHITECTURE*.md` décrivent encore `FilterInterface` par `applyTo(QueryBuilder, …)` et `ImportAction` sans le mapping. **BKL-270 et BKL-381 restent ouverts, inchangés.** Mise à jour précédente : 2026-10-01, clôture de **cinq tickets ✅ livrés et mergés** — BKL-395 (PR #148, `67d364d`, DEC-049), BKL-393 (PR #149, `60eb3cf`, DEC-050), BKL-394 (PR #150, `f36ab71`, DEC-051), BKL-392 (PR #151, `3f877ae`) et BKL-396 (PR #152, `8468b31`) : l'arbitrage de BKL-395, tranché par l'utilisateur le 2026-10-01, retire l'étape plutôt que de l'ajouter à la page de création — `InlineCreateAccess::denialReason()` n'évalue plus `canCreate()` lui-même, ses deux branches (`false` et chaîne de rôle) étant retirées, la seconde à la demande de l'utilisateur, la première par l'architecte pour la même divergence ; le votant (`ResourcePermissionVoter` par défaut, ou un votant d'application) est le seul juge, comme sur la page de création, et avec le votant par défaut ni le statut ni le message ne changent, les branches retirées étant inatteignables ; changement de comportement : un votant d'application qui accorde `LUMINE_ADMIN_CREATE` ouvre désormais aussi le dialogue inline et affiche le « + », les deux tests unitaires de BKL-391 qui épinglaient la branche étant remplacés et de nouvelles fixtures `VoterGrantedCreateTagResource`/`VoterGrantedCreateTagVoter` ajoutées ; l'arbitrage de BKL-393, tranché par l'utilisateur, convertit : `getEntityIdentifier()` renvoie `(string) $id` pour un identifiant `\Stringable` (`Uuid`, `Ulid`), `int` et `string` restant inchangés, signature inchangée, sans dépendance à `symfony/uid`, avec `docs/resources.md`, `docs/public-api.md`, `docs/configuration.md` et la copie du site mis à jour ; `LikePattern` échappe désormais par `!` (`%`, `_` et `!`, l'antislash devenant littéral) et expose `LikePattern::ESCAPE_CLAUSE` (`ESCAPE '!'`), ajouté aux cinq fragments `LIKE` — recherche de liste, autocomplétion, recherche globale, `Contains`/`NotContains` et `StartsWith`/`EndsWith` de `DoctrineDataQuery` —, prouvé sur SQLite en mémoire (`DoctrineDataQuerySqliteLikeTest`) et sur la cellule ORM 2, la classe `[...]` de SQL Server restant non échappée, limite documentée ; `softDelete()` et `restore()` passent par un helper privé qui réfléchit `getEntityClass()` et charge aussi un proxy Doctrine non initialisé avant l'écriture — sur la cellule ORM 2, l'écriture sur un proxy non initialisé était perdue, l'UnitOfWork ignorant les objets non initialisés —, changement de comportement : un `SELECT` de plus dans ce cas, et un proxy dont la ligne n'existe plus lève `EntityNotFoundException` ; les tests fonctionnels sont prouvés sur les cellules ORM 2 (Symfony 6.4/PHP 8.3/ORM ^2.17) et ORM 3 lazy-ghost (Symfony 6.4/PHP 8.3/ORM ^3.0), sans test ignoré, et s'ignorent sur Compose, dont les objets paresseux sont natifs ; `docs/internal/maintainer-audit.md` est re-mesuré phrase par phrase au commit `ce6ac4e`, environ trente affirmations périmées étant corrigées au-delà des cinq du ticket (`bin/agent-check`, matrice CI renvoyée à `.dagger/src/matrix-versions.json`, PHPStan, démo, 20 locales, Alpine, slugs en double, champs de recherche globale, fabriques, 276 fichiers PHPUnit et 36 Vitest avec la commande), les phrases sur l'échappement du `LIKE`, la réflexion du soft delete et l'identifiant `Stringable` décrivant l'état corrigé par BKL-394, BKL-392 et BKL-393. Le compteur du tableau, qui annonçait 258 items dont 251 ✅ pour 260 lignes dont 253 ✅, est recalé sur les lignes. **Cinq tickets ouverts à ces livraisons et à leurs revues, BKL-397 à BKL-401** : **BKL-397** [doc/P3] `README.md`, `website/src/content/docs/index.mdx` et `website/src/content/docs/fields.md` annoncent une pile et une compatibilité périmées (« Symfony 6.4 | 7.x » alors que `composer.json` exige aussi Symfony 8, « EN + FR translations bundled » pour 20 catalogues livrés, Alpine.js retiré), **BKL-398** [doc/P4] `docs/configuration.md` affirme qu'aucune locale livrée n'est de droite à gauche alors que `ar` l'est, **BKL-399** [doc/P4] `ImportAction::withColumnMapping()` et `AbstractResource::getFilterLayout()` ne figurent dans aucune page de référence, **BKL-400** [doc/P4] `RELEASE_CHECKLIST.md` renvoie à un `AGENTS.md` absent du dépôt, et **BKL-401** [doc/P4] les exemples de fragment `LIKE` de la documentation ne correspondent pas au SQL généré. **BKL-270 et BKL-381 restent ouverts, inchangés.** Mise à jour précédente : troisième clôture du jour : **trois tickets ✅ livrés et mergés** — BKL-390 (PR #144, `42ccfe5`), BKL-391 (PR #145, `7922636`) et BKL-389 (PR #146, `c3b3f35`) : `docs/internal/maintainer-audit.md` n'affirme plus que l'alias `e` est requis, l'alias racine étant détecté par `AbstractResource::resolveRootAlias()`, et quatre affirmations voisines re-mesurées sont corrigées — l'identifiant composite n'est pris en charge ni par la liste, ni par l'export, ni par les pages d'enregistrement, et non « partiellement traité par `findDataItem()` » ; le comptage est `COUNT(<alias racine>)`, résolu par Doctrine sur le premier champ d'identifiant ; les routes `{id}` sont `[^/]+` et non `\d+` (la puce `\d+` de la priorité moyenne disparaît), mais un objet identifiant tel qu'un `Uuid` est refusé par `getEntityIdentifier()` ; l'échappement du `LIKE` dépend de la plateforme, sans clause `ESCAPE` ; `softDelete()` et `restore()` réfléchissent la classe d'exécution, contrairement à `isEntityDeleted()` ; deux tests unitaires de `tests/Unit/Security/InlineCreateAccessTest.php` épinglent la branche de rôle de `canCreate()` (raison exacte, attributs d'`isGranted()` enregistrés, jumeau positif), prouvés rouges en supprimant la branche puis en retirant son `!`, et la ligne fonctionnelle trompeuse est renommée ; la page de liste d'un relation manager et les panneaux de relation des pages show et edit du parent ne rendent un contrôle que si la garde de sa route le laisserait passer, via un seul `AdminController::buildRelationActionStates()` privé qui réutilise `isConditionalActionAvailable()` et une nouvelle variable de gabarit `actionStates` (`relationManagers[].actionStates` sur show et edit), `actions` étant conservée — la portée dépasse celle du ticket : `requireRole()` et `LUMINE_ADMIN_EDIT` sur le parent sont aussi appliqués, car ils causaient le même 403 au clic ; une création désactivée par `disabledWhen()` est grisée (`aria-disabled`, sans `href`), une édition ou une suppression désactivée n'est pas rendue, comme dans la liste de la resource, et sur la page d'édition les états ne sont calculés que sur les chemins de rendu, non sur une sauvegarde qui redirige ; changement de comportement consigné au `CHANGELOG`, `docs/relations.md` et `docs/security.md` mis à jour, 34 nouveaux tests fonctionnels. **Cinq tickets ouverts à ces livraisons et à leurs revues, BKL-392 à BKL-396** : **BKL-392** [bug/P4] `softDelete()` et `restore()` réfléchissent la classe d'exécution et lèvent une `ReflectionException` sur un proxy Doctrine avec un `deletedAt` privé, **BKL-393** [bug/P4] `getEntityIdentifier()` renvoie `getId()` sans conversion et un identifiant `Uuid`/`Ulid` lève une `TypeError`, **BKL-394** [bug/P4] la recherche de liste n'a aucune clause `ESCAPE`, **BKL-395** [review-debt/P4] **arbitrage requis** : la création inline vérifie le rôle de `canCreate()`, pas la page de création, et **BKL-396** [doc/P4] d'autres affirmations périmées de `docs/internal/maintainer-audit.md`. Les six identifiants que `grep -oE '^### BKL-[0-9]+' | uniq -d` rapporte (BKL-027, 057, 078, 087, 103 et 114) ne sont pas des doublons : chacun ne partage que son préfixe numérique avec des sous-tickets suffixés (`BKL-027-1-debt`, `BKL-103-debt-01`, …), les intitulés complets sont uniques et `tests/js/backlog_anchors.test.js` (« no ticket heading reuses an already-allocated BKL id ») compare les identifiants complets et reste vert ; aucun ticket. **BKL-270 et BKL-381 restent ouverts, inchangés.** Mise à jour précédente : seconde clôture du jour : **six tickets ✅ livrés et mergés** — BKL-383 (PR #137, `d5d3ba8`, DEC-047), BKL-387 (PR #138, `7024a97`), BKL-388 (PR #139, `2066fc2`), BKL-384 (PR #140, `d51d99b`), BKL-385 (PR #141, `0cbd33c`) et BKL-386 (PR #142, `e5483df`, DEC-048) : la réplication applique désormais les vérifications de création (rôle, conditions et `canCreate()` de la `CreateAction`), le contrôle est strict et une resource qui déclare `ReplicateAction` sans `CreateAction` ne peut plus répliquer, changement de comportement consigné au `CHANGELOG` ; `DataProviderRegistry` vide son ensemble `$dirty` entre deux requêtes d'un runtime worker, le tag `kernel.reset` étant posé dans `DataProviderRegistryPass` et non dans `services.yaml` comme le ticket le prévoyait ; les exemples de documentation ne typent plus un argument que le bundle ne passe pas, le ticket sous-comptant (callable de badge, handler d'`ImportAction`, `ARCHITECTURE.md` et `ARCHITECTURE.en.md`, `docs/filters.md`), et `DocumentedCallableSignaturesTest` garde ces signatures ; l'édition et la suppression d'un relation manager, ainsi que le miroir de `ReactiveFormController`, appliquent `visibleWhen()`/`disabledWhen()` aux requêtes directes, l'interface n'étant pas corrigée (BKL-389) ; le bloc d'en-tête de la liste honore ces conditions pour un export ou un import ; le bouton « + » de création inline n'est posé qu'à l'utilisateur autorisé à créer la resource cible, via un service `InlineCreateAccess` (DEC-048) appliqué aux trois sites de construction de formulaire. **Trois tickets ouverts à ces livraisons et à leurs revues** : **BKL-389** [ux/P4] les relation managers ne masquent aucune action refusée par `visibleWhen()`/`disabledWhen()`, **BKL-390** [doc/P4] `docs/internal/maintainer-audit.md` affirme encore que `findDataCollection()` exige l'alias `e`, et **BKL-391** [test/P4 review-debt] une branche de `InlineCreateAccess::denialReason()` n'est atteinte par aucun test. **BKL-270 et BKL-381 restent ouverts, inchangés.** Mise à jour précédente : clôture de **cinq tickets ✅ livrés et mergés** — BKL-380 (PR #131, `ac218ea`), BKL-379 (PR #132, `1165bb2`, DEC-045), BKL-371 (PR #133, `095a8fd`, DEC-046), BKL-377 (PR #134, `07fda42`) et BKL-378 (PR #135, `377f080`) : un `CreateAction` en `ActionPlacement::Header` garde son bouton « New » inline, ce que `docs/actions.md` documente désormais, et `getPageActionStates()` ne saute plus `create`, si bien que `visibleWhen()` et `disabledWhen()` sont honorés — changement de comportement : un `create` en Header avec `visibleWhen(false)` est maintenant masqué ; le clone d'une réplication reçoit sa propre collection pour une `ManyToMany` owning, avec les mêmes enregistrements liés, y compris pour les enfants copiés et les cibles `OneToOne` copiées, et le test est prouvé aussi sur la cellule Symfony 6.4/ORM ^2.17 ; le handler d'un `BulkAction` reçoit `AbstractResource` en troisième argument positionnel, toujours passé, sans réflexion, un handler à deux paramètres continuant de fonctionner, les cas limites résiduels étant listés dans `docs/public-api.md` et DEC-046, dont un troisième paramètre optionnel non typé, `mixed` ou `object` qui reçoit désormais la resource sans le signaler ; le handler `publish` de la démo résout par slug et non par clé primaire, et la prémisse du ticket était fausse : la signature à deux arguments était mal documentée dans `docs/actions.md`, avec un type `EntityManagerInterface` erroné, et non dans `docs/public-api.md` ; `InlineCreateController::denyInlineCreateAccess()` applique `CreateAction::requireRole()` et `visibleWhen()`/`disabledWhen()` en GET comme en POST, un test de parité couvrant `/new`, `/inline-modal/create` et `/admin/inline-create/{slug}`, et l'écart accepté est retiré de `docs/fields.md` ; `NavigationResolver` implémente `ResetInterface` et porte un tag `kernel.reset` explicite, `src/Navigation/` étant exclu du glob autoconfiguré où l'interface seule ne fait rien, avec un test fonctionnel à deux utilisateurs sans reboot du noyau, vert aussi sur la cellule 6.4/ORM 2. La clôture de BKL-382 avait été mergée par la PR #130 (`0545afb`). **Six tickets ouverts à ces livraisons et à leurs revues, BKL-383 à BKL-388** : **BKL-383** [security/P3] la réplication ne vérifie ni `CreateAction::requireRole()` ni `canCreate()`, par conception ou faille, à arbitrer, **BKL-384** [security/P4] la création dans un relation manager ignore `visibleWhen()`/`disabledWhen()`, **BKL-385** [bug/P4] le bloc d'en-tête de la liste ignore ces conditions pour un export ou un import, **BKL-386** [ux/P4] le bouton « + » de création inline s'affiche sans test de permission, **BKL-387** [bug/P4] `DataProviderRegistry::$dirty` survit à une requête qui lève avant le flush sous un runtime worker, et **BKL-388** [doc/P4 review-debt] des exemples de documentation typent encore un argument `EntityManagerInterface` que le bundle ne passe pas. **BKL-381 reste ouvert** : son volet app n'a pas été livré, le run étant épinglé sur le dépôt bundle ; le plan vérifié est consigné dans le ticket. Mise à jour précédente : 2026-09-27, clôture de **BKL-382 ✅** (PR #129, `5f95f83`) : `InfolistRenderer` exclut désormais aussi un enfant soft-deleted d'un `RepeatableEntry`, et chaque ligne est résolue individuellement (mémoïsée par classe) au lieu de laisser la première ligne décider pour toute la liste — ce qui corrige aussi le `TableEntry` de BKL-370, non encore publié ; une entrée dont toutes les lignes sont soft-deleted affiche son placeholder, et une ligne non-objet après une entité ne lève plus de `TypeError`. Mise à jour antérieure : 2026-09-25, clôture (seconde clôture du jour ; **neuf tickets ✅ livrés et mergés** — côté bundle, BKL-367 (PR #119, `58acb31`), BKL-368 (PR #120, `25b3cfd`), BKL-369 (PR #121, `4c00632`), BKL-372 (PR #122, `fe61ee5`), BKL-374 (PR #123, `0c664e4`), BKL-375 (PR #124, `907b0eb`), BKL-370 (PR #125, `ebad7fa`), BKL-376 (PR #126, `7baef79`, DEC-044, livraison partielle côté bundle), BKL-373 (PR #127, `7b1c07b`, DEC-043) : le test de réordonnancement précédent/suivant lisait des identifiants figés qu'un `TRUNCATE … RESTART IDENTITY` ne reconstitue pas sous ORM 2/PostgreSQL, désormais lus sur les entités persistées — la cellule Dagger Symfony 6.4/PHP 8.3/ORM 2.17 est de nouveau verte (2944 tests, 0 échec) ; `RelationField` ne transmet plus `'__toString'` comme chemin de propriété à `choice_label`, laissant `DoctrineType` retomber sur son cast natif ; `POST /admin/reactive/compute` vérifie désormais la permission de création/édition de la resource ou de la relation ciblée, en plus de `guard_role` (DEC-042 amende DEC-041) ; un lien `NavigationDashboard` vérifie désormais le `requiredRole` du tableau de bord ciblé ; le repli mort sur le Referer de `LocaleController` est retiré ; `docs/actions.md`, `docs/configuration.md`, le site et les deux `ARCHITECTURE.md` comblent les trois lacunes de documentation relevées aux revues du run précédent ; `InfolistRenderer` filtre désormais un enfant soft-deleted d'un `TableEntry` d'infolist, via un nouveau `ResourceRegistry::findByEntityClass()` ; les libellés des actions groupées intégrées sont traduits dans le domaine `LumineAdminBundle` (DEC-044, livraison partielle : le volet app devient BKL-381) ; et répliquer un enregistrement porteur d'une `OneToOne` owning applique désormais une règle unique selon l'unicité de la jointure (DEC-043)). BKL-371, resté ouvert à ce moment faute d'arbitrage, a été clos depuis, voir ci-dessus. **Six tickets ouverts à ces livraisons et à leurs revues, BKL-377 à BKL-382** : **BKL-377** [security/P3] la création inline ne vérifie ni `CreateAction::requireRole()` ni la création conditionnelle, **BKL-378** [security/P3] le cache de `NavigationResolver` n'est jamais réinitialisé entre requêtes sous un runtime worker, **BKL-379** [bug/P4] le clone et l'original d'une réplication partagent la même `PersistentCollection` `ManyToMany` owning avant flush, **BKL-380** [bug/P4] un `CreateAction` en `ActionPlacement::Header` reste rendu inline, **BKL-381** [demo/P4] aucune spec Playwright ne lit le libellé rendu des actions groupées intégrées — volet restant de BKL-376, et **BKL-382** [bug/P4] `RepeatableEntry` ne filtre pas un enfant soft-deleted, contrairement à `TableEntry`.

Ce fichier est la source de suivi operationnelle courante. Il liste les travaux actionnables issus de l'audit mainteneur et de l'etat reel du code.

Les fichiers archives/historiques (`docs/internal/archive/BACKLOG-BUNDLE.md`, `docs/internal/archive/BACKLOG-DEMO.md`, `docs/internal/archive/Backlog.html`) sont conserves pour comprendre l'origine des fonctionnalites, mais ils ne doivent plus etre utilises comme source de verite de l'etat courant.

## À faire — 2026-06-30

271 items — 263 ✅ · **8 ouverts** — **BKL-270** [release/P1] (étapes publiques irréversibles, confirmation humaine requise, et six prérequis rouverts le 2026-09-23 : CI suspendue, dépôt privé, numéro de version à trancher contre le `[0.9.0]` du `CHANGELOG`, `CHANGELOG` à assainir, README et site restés en « Symfony 6.4 | 7.x » (résolu par BKL-397), `recipe/` sans test — le septième prérequis, la cellule Dagger Symfony 6.4/PHP 8.3/ORM 2.17 rouge (BKL-367), rouvert le 2026-09-25, est résolu le jour même par la seconde clôture). S'y ajoutent **sept autres ouverts** : **BKL-381** [demo/P4] aucune spec Playwright ne lit le libellé rendu des actions groupées intégrées — volet app de BKL-376, plan vérifié le 2026-09-30 mais non livré —, **BKL-402** [bug/P3] `ImportService` ne retire pas le BOM UTF-8 que l'export CSV du bundle écrit : avec `withColumnMapping()`, la première colonne mappée ne correspond jamais, **BKL-403** [review-debt/P4] **arbitrage requis** : la docblock de `ImportAction::withColumnMapping()` promet un « auto mapping » que `ImportService` refuse, **BKL-404** [doc/P4] `ImportAction::withSeparator()`, `withDryRun()` et `getChunkSize()` ne sont documentés nulle part, **BKL-405** [doc/P4] `docs/public-api.md` ne classe pas `TernaryFilter`,, **BKL-406** [doc/P4] les arborescences `ARCHITECTURE*.md` décrivent encore `FilterInterface` par `applyTo(QueryBuilder, …)` et `ImportAction` sans le mapping, et **BKL-407** [bug/P3] un filtre sur un chemin pointé est ignoré quand son premier segment n'est pas une association, et un chemin à deux relations produit un DQL invalide. Les cinq tickets clos par la clôture du 2026-10-02 (BKL-397 à BKL-401), Les cinq tickets clos par la clôture du 2026-10-01 (BKL-392 à BKL-396), les trois tickets clos par la troisième clôture du 2026-09-30 (BKL-389, BKL-390 et BKL-391), les six tickets clos par la seconde clôture du 2026-09-30 (BKL-383 à BKL-388), les cinq tickets clos par la première clôture du 2026-09-30 (BKL-371, BKL-377, BKL-378, BKL-379 et BKL-380), ceux qui s'ouvrent à leurs revues et les neuf clos par la seconde clôture du 2026-09-25 sont détaillés dans les entrées « clôture » ci-dessus. **Neuf ouverts le 2026-09-24, tous clos depuis (voir ci-dessus)** : **BKL-358** [bug/P3] la navigation ignore le tableau de bord courant — absorbe le dernier point de BKL-340 (clos) —, **BKL-359** [security/P1] `getLocalRedirectPath()` laisse passer une redirection ouverte en backslash, **BKL-360** [bug/P2] `BulkDeleteAction::execute()` supprime par clé primaire au lieu de `findDataItem()`, **BKL-361** [bug/P2] `relationDelete()` ignore le soft delete de l'enfant, **BKL-362** [review-debt/P3] le tri de relation échappe aux permissions et `tab`/`groupBy`/`groupDir` se perdent entre en-tête de tri et pagination, **BKL-363** [bug/P3] la réplication ne duplique aucun enregistrement listé et pose une `ArrayCollection` sur une relation `OneToOne` inverse, **BKL-364** [doc/P4] les actions restantes non classées dans `docs/public-api.md`, **BKL-365** [demo/P4] aucune preuve Playwright du rafraîchissement de la barre d'actions groupées, et **BKL-366** [bug/P4] les conditions réactives absentes des formulaires de relation et de création inline. **BKL-357, BKL-346, BKL-355, BKL-339, BKL-356, BKL-354, BKL-342, BKL-350, BKL-351 et BKL-325 sont clos** le 2026-09-24 — PR #100, #101, #102, #103, #104, #105, #106, #107 et #108 côté bundle, PR app #46, #47, #48 et #51 côté app : `withHelp()` est rendu sur un switch, `lumine-reactive-form` retire son marqueur d'hydratation sous garde de visite Turbo, la suppression définitive groupée ne touche plus que la corbeille, l'infolist traduit un état `TranslatableInterface`, la notification d'annulation de commande atteint la cloche — cause réelle différente du constat —, la navigation précédent/suivant porte l'état complet de la liste, la documentation classe les événements et la réplication et corrige `MoneyField`, le `Quote` de la démo calcule en décimal, et le service `php` tourne sous l'UID de l'hôte. **BKL-338 et BKL-340 sont clos** le 2026-09-24, leur volet bundle ou majoritaire l'étant déjà — app PR #47 pour BKL-338 (traduction du builder côté démo), PR app #45 puis #49 pour BKL-340 (dernier point reporté en BKL-358). **BKL-336, BKL-337, BKL-341, BKL-343, BKL-344, BKL-345, BKL-347 et BKL-349 sont clos** le 2026-09-24 — PR #92, #93, #94, #95, #97 et #98 côté bundle, PR app #43 et #44 côté app : une enum pure passée aux options d'un filtre de tableau de bord lève une exception explicite, l'en-tête de groupe d'une enum pure affiche `label()`, la création inline désactive les champs en lecture seule et exécute la garde de permission, l'export et le précédent/suivant d'une resource réordonnable suivent son champ de réordonnancement, et son glisser-déposer n'est actif que lorsque la liste montre l'ordre enregistré, une entrée `TableGroup` sans `withLabel()` garde le libellé du champ ; côté démo, le test de validation de `tag.spec.ts` attend le 422 et lit l'erreur du champ, et chaque cas de `ShowcaseFeature` a sa ligne dans `docs/demo-coverage.md`, gardée par un test. **BKL-329, BKL-335 et BKL-348 sont clos** le 2026-09-23 par absorption, à la revue des tickets ouverts : le « Text block » du builder passe dans BKL-338, le badge de statut de l'infolist article dans BKL-339, et la documentation fausse des summaries dans BKL-350, dont les correctifs attendus les nommaient déjà ; aucun n'avait de reliquat propre, leur partie app ayant été mergée par la PR app #37 pour les deux premiers et leur volet démo corrigé par la PR app #41 pour le troisième. **BKL-352 et BKL-353 sont clos** le 2026-09-21 — PR #88 et PR #87 : une valeur `withComputedFrom()` est recalculée à l'envoi et enregistrée, et la création inline ne répond plus 500 pour une entité sans `__toString()`. **BKL-310, BKL-313, BKL-321, BKL-324, BKL-326, BKL-327, BKL-328, BKL-330, BKL-331, BKL-332, BKL-333 et BKL-334 sont clos**, BKL-326 et la partie 2 de BKL-321 le 2026-09-18, les autres le 2026-09-21 — PR #79, #80, #81, #82, #83 et #84 côté bundle, PR app #32, #33, #34, #35, #36, #39, #41 et #42 côté app : la modale de confirmation renomme le bon bouton, la création inline applique les options de formulaire de la resource, le sélecteur de regroupement traduit ses libellés et lit `withLabel()`, une liste réordonnable suit son champ de réordonnancement, un changement d'étape d'assistant garde les vetos de formulaire, la règle de libellé d'enum n'existe plus qu'une fois ; côté démo, un listener consomme `AfterCreate`, `docs/demo-coverage.md` est adossée à un test et à un workflow CI, et la suite E2E n'a plus de garde `isVisible()`, de course création-puis-navigation connue ni d'assertion déjà vraie avant son action. **BKL-319 est clos** le 2026-09-18 — PR #75 puis PR app #28 : un cas d'enum `TranslatableInterface` est traduit à chaque point de rendu du bundle, et les quatre enums de la démo le sont. **BKL-315 et BKL-318 sont clos**, tous deux le 2026-09-18 — PR app #26 et PR app #27 : les specs d'onglets d'`Employee` détectent une portée cassée quelle que soit la taille de la liste, et la page show d'`Employee` montre la description de chacun de ses onglets. **BKL-314 et BKL-317 sont clos**, tous deux le 2026-09-17 — PR bundle #72 puis PR app #25, et PR app #22 : un libellé d'export ou d'import personnalisé est désormais traduit dans le domaine par défaut de l'application, les 24 littéraux anglais sont passés en clés de catalogue, et le salaire n'est validé que pour qui voit le champ, si bien que `/admin/employee/new` répond 200 au compte de démo. **BKL-320, BKL-322 et BKL-323, les trois autres, sont clos** — PR #70 et PR #68 mergées le 2026-09-17, PR #69 et PR app #23 le 2026-09-17 : la sidebar suit le `switch_user.parameter` du pare-feu courant (DEC-025), `docs/fields.md` documente `Section` avec ses `with*`, et la démo ne compte plus les locales du bundle. Le septième défaut de ce run, « Nouvel employé » en 500 pour l'admin de démo, est BKL-317, ouvert par la PR #61 et clos depuis. **BKL-236, BKL-308, BKL-309 et BKL-312 sont clos**, BKL-309 le 2026-09-16 et les trois autres le 2026-09-17 — PR app #19 ; PR bundle #63 puis PR app #21 ; PR app #18 ; PR bundle #64 puis PR app #20. **BKL-316 est clos** — PR #62 mergée le 2026-09-17 : la matrice Dagger passe au vert sur ses 11 cellules, dont la nouvelle cellule Symfony 8.1 ; le ⏳ « jusqu'à la fusion » a été levé après coup, comme pour BKL-307. **BKL-311 est clos** — PR app #15 mergée le 2026-09-15 : `TimeField` traverse désormais un formulaire réel, les 41 champs concrets du bundle sont tous démontrés. **BKL-307 est clos** — PR #56 mergée le 2026-09-14, `tests/Unit/Infra/DocumentedRoutesTest.php` est sur `main` ; le ⏳ « jusqu'à la fusion » avait survécu à la fusion. **Trois des arbitrages annoncés ont été tranchés le 2026-09-14** : BKL-308 ouvre `switch_user` à `ROLE_ADMIN` (décision du mainteneur, prise contre la recommandation `ROLE_SUPER_ADMIN` — réserve consignée dans le ticket), BKL-312 ajoute des paramètres optionnels `$description`/`$columns` à `Tabs::tab()` plutôt que de rompre le chaînage, et BKL-313 retient la sortie 1, adosser la matrice à un garde-fou réel — ce qui implique de créer CI et suite de test dans le dépôt app. Reste à arbitrer : BKL-310 (requalification éventuelle en `[bug]`). BKL-309 a été tranché le 2026-09-16 : le RTL n'est pas exposé dans la démo et reste classé « not UI-representable ». **Répartition des trente-quatre ouverts par dépôt** : BKL-270, BKL-326, BKL-328, BKL-332, BKL-333, BKL-334, BKL-336, BKL-337, BKL-341, BKL-342, BKL-343, BKL-344, BKL-345, BKL-346, BKL-350, BKL-352 et BKL-353 sont bundle-only ; BKL-331, BKL-338 et BKL-339 touchent le bundle puis l'app ; BKL-325, BKL-348 et BKL-351 touchent les deux dépôts, BKL-351 par la copie du `Quote` dans `tests/Application/` ; BKL-310 et BKL-329 pourraient toucher le bundle ; BKL-313, BKL-321, BKL-324, BKL-327, BKL-330, BKL-335, BKL-340, BKL-347 et BKL-349 s'implémentent dans `lumine-admin-app`, le badge de BKL-335 attendant BKL-339. Les sept ouverts du 2026-09-09 ont été livrés le 2026-09-11 : **BKL-289** ✅ PR #47 (+ #49), **BKL-291** ✅ PR app #11, **BKL-293** ✅ PR #46, **BKL-302** ✅ PR app #10, **BKL-303** ✅ PR #43, **BKL-304** ✅ PR #45, **BKL-305** ✅ PR #44. ⚠️ **La CI GitHub Actions est suspendue pour cause de facturation** depuis au moins le 2026-09-07 — tous les jobs échouent en 4 s sans exécuter d'étape, sur `main` comme sur les branches ; ces sept livraisons ont donc été validées sur la seule foi des suites locales. À débloquer avant le tag de BKL-270. (**BKL-297** [debt/P3] ✅ livré et mergé — PR #34 le 2026-09-07 (`8c6f963`), `lumine-notifications` passé eager ; course vérifiée disparue en navigateur (0/15 écrasements contre 6/10 avant), ce qui en fait le correctif durable de BKL-294 dont la barrière côté app a pu être retirée ; **BKL-302** [debt/P3] ✅ **PR app #10 mergée** — 23 `waitForTimeout` recensés dans la suite E2E, dont **9 rapportent vert sans rien vérifier** — assertion négative après attente fixe, garde vacante, `count()` sans réessai, `test.skip()` sur absence ; les 12 autres sont seulement redondantes (15,1 s par exécution) ; **BKL-294** [debt/P4] ✅ livré 2026-09-04 — l'instabilité de `notifications.spec.ts` n'était ni une dépendance à l'ordre inter-fichiers ni un polling, mais une course **intra-test** contre le `connect()` du contrôleur alors `lazy` ; spec rendue déterministe côté app (PR marilenaRM/lumine-admin-app#8), cause racine traitée depuis par BKL-297 ; **BKL-296** [debt/P3] ✅ marqueurs lazy retirés des trois contrôleurs modaux, entrées déplacées dans le test et garde-fou ajouté (2026-09-02, branche `fix/bkl-296-modal-toast-controllers-eager`, mergé le 2026-09-02 ; **BKL-297** [debt/P3] **✅ PR #34 mergée le 2026-09-07** — `lumine-notifications` portait le même défaut) ; **BKL-286** [demo/P3] ✅ **PR #4 mergée**, constaté le 2026-09-02 ; **BKL-295** [infra/P3] **✅ livré et mergé — PR #41 le 2026-09-09** — port hôte du service `db` rendu éphémère dans `docker-compose.yml` **et** `.env` (ce dernier rendant le premier inopérant seul), préflight `docker`/`docker compose`/service `php` ajouté à `bin/agent-check`, et ligne `safe.directory` déplacée vers un répertoire neutre pour qu'elle cesse d'échouer en `fatal: not a git repository` depuis une worktree ; **BKL-305** [infra/P2] ✅ **PR #44 mergée le 2026-09-11** — `lint:twig` n'était jamais enregistrée — `symfony/console` en `require-dev` fait renvoyer faux à `TwigExtension::willBeAvailable()`, `console.php` n'est jamais chargé et `./bin/agent-check` **n'a jamais pu se terminer**, sur stack saine comme dans le checkout principal ; les templates ne sont donc lintés nulle part, la CI passant par Dagger sans exécuter ce script ; même classe que BKL-278, ouvert à la livraison de BKL-295 ; **BKL-294** [debt/P4] `notifications.spec.ts:173` verte en isolation, rouge en suite complète — dépendance à l'ordre non diagnostiquée ; **BKL-293** [bug/P2] ✅ **PR #46 mergée le 2026-09-11** — saisie précoce absorbée par l'instantané de `lumine-dirty-form` — défaut utilisateur réel, ces trois ouverts à la clôture de BKL-287 ; **BKL-304** [review-debt/P4] ✅ **PR #45 mergée le 2026-09-11** — reliquat hors périmètre de BKL-292 ouvert à sa revue finale — la branche tabs de show.html.twig ne rend ni description ni colonnes d'un Tab ; **BKL-292** [design/P4] **✅ livré et mergé — PR #40 le 2026-09-09** (branche feat/bkl-292-tab-description-columns) — `Tab` n'expose ni `withDescription()` ni `withColumns()` — toute migration `Section` → `Tabs` est une régression cosmétique silencieuse ; **BKL-291** [bug/P2] ✅ **PR app #11 mergée le 2026-09-11** — un `ROLE_ADMIN` simple ne pouvait pas créer d'employé — champ masqué par permission mais requis par la validation, ouvert à la livraison de BKL-286 ; **BKL-290** [debt/P4] ✅ **PR #37 mergée le 2026-09-07** — 55 des 167 ancres du sommaire de ce fichier étaient mortes, mesuré et corrigé avec `github-slugger`, garde-fou Vitest ajouté (`tests/js/backlog_anchors.test.js`) ; **BKL-289** [demo/P2] ✅ **PR #47 mergée le 2026-09-11** — CRUD complet non-Doctrine — prouver la capacité annoncée par `docs/public-api.md:235`, ouvert à la clôture de BKL-288 ; **lot « triage suite E2E »** : **BKL-285** [bug/P1] inline create ✅ PR #24 mergée, e2e vérifiée (378 passés / 3 échecs / 4 skipped) → **BKL-296** [debt/P3] ✅ livré (BKL-297 ✅ PR #34 mergée le 2026-09-07) → BKL-286 [demo/P3] ✅ PR #4 mergée (`774919b`, 2026-09-02 ; les 2 specs `employee` encore rouges relèvent de BKL-291) → **BKL-287** [debt/P3] ✅ livré (les 4 points traités sur les deux dépôts ; BKL-293/294/295 ouverts à sa clôture) — **lot entièrement clos** ; **lot « release 0.1.0 »** : BKL-269 [release/P1] ✅ LICENSE + branding — **PR #27 mergée le 2026-09-03** → BKL-270 [release/P1] tag + Packagist + recipe · ⚠️ étapes publiques = confirmation humaine ; **BKL-298** [doc/P2] `INTEGRATION.md` documente le namespace pré-rename `Maruf\AdminBundle\` — filé au traitement de BKL-269, hors périmètre par décision mainteneur, **gate de release** arbitrée le 2026-09-03 et ordonnancée après BKL-299 (BKL-299 mergée — débloqué) — **✅ PR #30 mergée le 2026-09-04** (`ed5833c`) ; **BKL-301** [doc/P3] ✅ livré et mergé — PR #39 le 2026-09-09 (branche `docs/bkl-301-integration-md-limitations`) ; **BKL-303** [doc/P2] ✅ **PR #43 mergée le 2026-09-11**, ouvert le 2026-09-07 — `login_route` fantôme et `events`/`audit_log` non documentés dans `README.md`/`docs/configuration.md`, dérive trouvée en relisant `INTEGRATION.md` pour BKL-301 ; **BKL-299** [infra/P1] ✅ renommage du vendor et du namespace (`marilenarm/lumine-admin-bundle`, racine `LumineAdmin`) arbitré le 2026-09-03 — gratuit tant qu'aucun tag n'existe, cassant après, donc **débloque BKL-270** — **PR #28 mergée le 2026-09-03** ; **BKL-300** [infra/P1] ✅ répercuter le renommage dans `lumine-admin-app` — **PR #7 mergée (merge commit `9648a29`, 2026-09-04)**. À noter, l'ordre réel s'est inversé par rapport à l'énoncé : BKL-299 a été mergée **avant** BKL-300, ce qui a cassé l'app immédiatement plutôt qu'à terme — le `vendor/` symlinké résout vers le checkout du bundle, donc l'autoloader de l'app pointait déjà sur des sources ne portant plus `Sensiolabs\LumineAdminBundle` ; **lot « conformité Symfony UX » CLÔTURÉ** : BKL-278 [infra/P1] ✅ → BKL-279 [design/P2] ✅ → BKL-280 [infra/P3] ✅ → BKL-281 [chore/P4] ✅ → BKL-282 [ux/P4] ✅ → BKL-283 [design/P3] ✅ (volet 1 : les 4 modales) → **BKL-284** [design/P4] ✅ (volets 2+3 : macros de layout, sidebar/notifications)) · **DEC-017 « ORM-agnostique » CLÔTURÉ** : BKL-264 (#312 boot sans `doctrine/orm`) + BKL-265 (#313 critères de filtre neutres) + **BKL-266 livré 2026-07-13** (Export/Import/GlobalSearch/Autocomplete + liste réellement fonctionnels hors Doctrine, branche `feat/bkl-266-agnostic-list-export-search`) · lot « finition vitrine démo » COMPLET : **BKL-259→263 livrés 2026-07-09** · lot « alignement EasyAdmin 5 » BKL-252→258 livré (PR #293–#299)

| Priorité | ID | Sujet |
|---|---|---|
| bug P1 ✅ | [BKL-285](#bkl-285---bugp1-inline-create--le-bouton----est-hors-du-scope-stimulus-du-contrôleur-lumine-inline-create-fonctionnalité-morte-en-ui) | Inline create mort en UI — le bouton « + » est hors du scope Stimulus de `lumine-inline-create` : clic sans effet, aucune requête émise — **PR marilenaRM/lumine-admin-bundle#24 mergée** (contrôleur sur `<body>`, routage opener-based, contrôleur passé eager ; e2e validée dans `lumine-admin-app` : 4/4 specs vertes, suite complète 378 passés / 3 échecs / 4 skipped) |
| demo P3 ✅ | [BKL-286](#bkl-286---demop3-employeeresource-annonce-showcasefeatureformtabs-mais-rend-des-section-badge-vitrine-mensonger) | `EmployeeResource` annonce `ShowcaseFeature::FormTabs` mais rend des `Section` — badge vitrine mensonger — **PR marilenaRM/lumine-admin-app#4 mergée** (`774919b`), constaté le 2026-09-02 en récupérant `origin/main` de l'app pour la vérification e2e de BKL-285 ; arbitrage : option 1, enveloppe `Tabs` restaurée ; les 2 specs `employee` encore rouges relèvent de BKL-291, pas de ce ticket |
| debt P3 ✅ | [BKL-287](#bkl-287---debtp3-fragilités-de-la-suite-e2e--ids-en-dur-dépendants-des-séquences-et-course-au-lazy-loading-stimulus-sur-dirty-form-) | Fragilités E2E — ids en dur cassés par les séquences PostgreSQL + course au lazy-loading Stimulus sur `dirty-form` (3 specs intermittentes) — livré 2026-09-01 (4 points traités sur les deux dépôts ; le correctif prescrit pour la course était insuffisant, vetos `data-lumine-block-*` à la place ; BKL-293/294/295 ouverts à sa clôture) |
| bug P2 ✅ | [BKL-288](#bkl-288---bugp2-weatherresource-expose-un-crud-impossible-sur-un-dto-immuable-) | `WeatherResource` expose un CRUD impossible sur un DTO immuable (500 à la soumission, delete non persisté) — livré 2026-08-31 (jeu d'actions réduit à `ShowAction`, 3 tests d'écriture réels) |
| demo P2 ✅ | [BKL-289](#bkl-289---demop2-crud-complet-sur-une-ressource-non-doctrine--prouver-la-capacité-déjà-annoncée-par-la-doc-) | CRUD complet sur une ressource non-Doctrine — prouver la capacité déjà annoncée par `docs/public-api.md:235` (aucune couverture HTTP du chemin d'écriture hors Doctrine) |
| debt P4 ✅ | [BKL-290](#bkl-290---debtp4-ancres-cassées-dans-le-sommaire-de-backlogmd-) | Ancres cassées dans le sommaire de ce fichier — 55 liens sur 155 ne pointent nulle part (`✅` final, ` : ` aplati, titres reformulés) + garde-fou CI — **✅ PR #37 mergée le 2026-09-07** (`2b4c30e` ; liens régénérés via `github-slugger`, garde-fou Vitest `tests/js/backlog_anchors.test.js`) |
| bug P2 ✅ | [BKL-291](#bkl-291---bugp2-un-role_admin-simple-ne-peut-pas-créer-demployé--le-champ-salary-est-masqué-par-permission-mais-requis-par-la-validation-) | Un `ROLE_ADMIN` simple ne peut pas créer d'employé — `salary` masqué par `setPermission('ROLE_HR')` mais exigé par `Assert\GreaterThan(0)` : impasse sans champ visible pour corriger l'erreur (2 specs e2e rouges, préexistant, démasqué par BKL-286) |
| doc P2 ✅ | [BKL-298](#bkl-298---docp2-integrationmd-documente-encore-le-namespace-pré-rename-marufadminbundle-le-chemin-de-ressource-adminbundle-et-la-classe-marufadminbundleadminbundleclass) | `INTEGRATION.md` documente encore le namespace pré-rename `Maruf\AdminBundle\`, le chemin de ressource `@AdminBundle` et la classe `Maruf\AdminBundle\AdminBundle::class` — filé au traitement de BKL-269, hors périmètre par décision mainteneur (2026-09-02) ; **gate de release**, à livrer après BKL-299 — **PR #30 mergée le 2026-09-04** (`ed5833c`) ; BKL-301 ouvert à sa livraison, débloqué par la fusion |
| doc P3 ✅ | [BKL-301](#bkl-301---docp3-la-section--limitations-phase-1--dintegrationmd-est-périmée-au-delà-du-nommage-) | La section « Limitations Phase 1 » d'INTEGRATION.md affirme trois capacités manquantes qui existent (route_prefix configurable, `RelationField`, Live/TwigComponent) + commentaire inline `route_prefix` mensonger — ouvert à la livraison de BKL-298, dépendait de sa fusion — débloqué (PR #30 mergée le 2026-09-04) — **✅ PR #39 mergée le 2026-09-09** (section réécrite en « Limites connues », commentaire inline retiré, 4ᵉ affirmation fausse — CDN — trouvée au passage, `hideInForm()` inexistant corrigé en `hideOnForm()`) |
| doc P2 ✅ | [BKL-303](#bkl-303---docp2-readmemd-et-docsconfigurationmd-documentent-la-clé-fantôme-securitylogin_route-et-nont-aucune-trace-devents-ni-daudit_log-) | `README.md` et `docs/configuration.md` documentent une clé fantôme `security.login_route` (l'arbre de configuration ne connaît pas de `login_route`, mais `logout_route` aux côtés de `guard_role`) et ne documentent ni `events` ni `audit_log`, pourtant réels — trouvé en relisant `INTEGRATION.md` pour BKL-301 |
| design P4 ✅ | [BKL-292](#bkl-292---designp4-tab-nexpose-ni-withdescription-ni-withcolumns--la-conversion-section-vers-tabs-perd-le-sous-titre-et-la-grille-à-deux-colonnes-) | `Tab` n'expose ni `withDescription()` ni `withColumns()` — toute migration `Section` vers `Tabs` perd sous-titre et grille à deux colonnes, sans aucun signal — **✅ PR #40 mergée le 2026-09-09** |
| bug P2 ✅ | [BKL-293](#bkl-293---bugp2-saisie-précoce-dans-un-formulaire-dédition--lumine-dirty-form-absorbe-dans-son-instantané-ce-qui-est-saisi-avant-sa-connexion-) | Saisie précoce absorbée par l'instantané de `lumine-dirty-form` — le formulaire se croit vierge et Save reste désactivé jusqu'à une modification ultérieure (défaut utilisateur réel, ouvert à la livraison de BKL-287 ; reproduit sur `category`/`department`/`note`, cause unique de leurs 3 échecs E2E d'édition) |
| debt P4 ✅ | [BKL-294](#bkl-294---debtp4-e2etestsnotificationsspects173-passe-en-isolation-mais-échoue-dans-la-suite-complète) | `e2e/tests/notifications.spec.ts:173` instable — livré 2026-09-04 : ni ordre inter-fichiers ni polling, mais une course **intra-test** contre `connect()` du contrôleur `lazy` (cause racine = BKL-297, toujours ouverte) ; 19 passages verts consécutifs |
| debt P3 ✅ | [BKL-296](#bkl-296---debtp3-trois-contrôleurs-modaux-restent-lazy-tout-en-étant-déclarés-sur-body--même-course-que-bkl-285-et-la-doc-les-décrit-eager-) | `lumine-modal-action`, `lumine-modal-crud` et `lumine-toast` portaient `lazy` tout en étant déclarés sur `<body>` : marqueur retiré, entrées déplacées de `LAZY_CONTROLLERS` vers `EAGER_CONTROLLERS`, garde-fou ajouté et doc réconciliée (2026-09-02, branche `fix/bkl-296-modal-toast-controllers-eager`) |
| debt P3 ✅ | [BKL-297](#bkl-297---debtp3-lumine-notifications-est-lazy-alors-quil-est-déclaré-sur-un-point-de-montage-global--même-défaut-que-bkl-296-) | `lumine-notifications` porte `lazy` alors qu'il est déclaré sur un élément global (`templates/components/NotificationsPanel.html.twig`, rendu inconditionnellement par le layout) : même défaut que BKL-296, à corriger en parallèle — ouvert à la livraison de BKL-296, dépend de BKL-296 — **✅ livré et mergé, PR #34 le 2026-09-07** (`8c6f963`) ; course vérifiée disparue en navigateur : 0/15 écrasements contre 6/10 avant |
| debt P3 ✅ | [BKL-302](#bkl-302---debtp3-23-waitfortimeout-subsistent-dans-la-suite-e2e-dont-9-peuvent-produire-un-vert-imméritant-) | 23 `waitForTimeout` dans 8 fichiers de specs (15,1 s d'attente fixe par exécution) — **9 rapportent vert sans rien vérifier** (assertion négative après attente, garde vacante, `count()` sans réessai, `test.skip()` sur absence) ; les 12 autres ne coûtent que du temps |
| review-debt P4 ✅ | [BKL-304](#bkl-304---review-debtp4-la-branche-tabs-de-showhtmltwig-ne-rend-ni-la-description-ni-les-colonnes-dun-tab-alors-que-le-rendu-show-des-section-affiche-leur-description-) | Rendu show : la branche tabs de `show.html.twig` ne rend ni `tab.getDescription()` ni les colonnes d'un `Tab` — reliquat de la revue de BKL-292 laissé hors périmètre |
| infra P2 ✅ | [BKL-305](#bkl-305---infrap2-linttwig-nest-jamais-enregistrée--symfonyconsole-en-require-dev-empêche-twigbundle-de-charger-ses-commandes-donc-binagent-check-ne-peut-pas-aller-au-bout-) | `lint:twig` n'est pas enregistrée — `symfony/console` en `require-dev` empêche TwigBundle de charger `console.php`, donc `./bin/agent-check` n'a jamais pu se terminer et les templates ne sont lintés nulle part |
| bug P2 ✅ | [BKL-306](#bkl-306---bugp2-un-champ-masqué-par-setpermission-mais-requis-par-la-validation-rend-lentité-incréable-et-rien-ne-le-signale) | Un champ masqué par `setPermission()` mais requis par la validation rend l'entité incréable : l'erreur s'affiche sans champ visible pour la corriger. Filtre de permission implémenté **deux fois** (`FieldCollection::getFormFields()` et `FormSectionBuilder::buildFormSections()`), aucun ne réconcilie le champ retiré avec la validation, et `FieldPermissionsFunctionalTest` ne soumet aucun formulaire — ouvert à la livraison de BKL-291 — **✅ PR #53 mergée le 2026-09-14** : garde de détection en dev (`FieldPermissionValidationGuard`), filtre de permission dédupliqué, et 8 tests de soumission ajoutés |
| debt P4 ✅ | [BKL-307](#bkl-307---debtp4-le-tableau-des-29-routes-de-docsconfigurationmd-et-de-sa-copie-website-nest-adossé-à-aucun-test--une-route-renommée-les-rend-faux-en-silence) | Le tableau des 29 routes existe en deux copies manuelles (`docs/configuration.md:481-509` et son miroir website) sans aucun test les adossant à `AdminRouteLoader` : renommer une route ou restreindre sa méthode les rend faux en silence. Préventif — comparaison nom/chemin/méthode faite le 2026-09-11 : **0 écart aujourd'hui** ; la copie website portait la dérive jusqu'à la PR #48 (« Eight routes » sur 8 lignes, colonne `Method` démentie par le loader) — ouvert à la livraison de la PR #48 — **✅ PR #56 mergée le 2026-09-14** |
| infra P1 ✅ | [BKL-316](#bkl-316---infrap1-la-matrice-dagger-échoue-sur-ses-10-cellules--un-test-exige-symfony-81-un-autre-lit-website-que-dagger-nenvoie-pas) | Les 10 cellules de la matrice Dagger et le job coverage sont rouges sur `main` : un test appelle une méthode du validator apparue en Symfony 8.1, que la matrice n'atteint pas, et `DocumentedRoutesTest` lit `website/`, que le module exclut de son envoi — `DocumentedConfigKeysTest` y passe à vide. Masqué par la suspension de GitHub Actions et par une stack locale qui résout Symfony 8.1 — ouvert le 2026-09-16 à l'exécution locale de la CI — **✅ PR #62 mergée le 2026-09-17** |
| bug P3 ✅ | [BKL-319](#bkl-319---bugp3-orderstatuslabel-renvoie-des-libellés-français-codés-en-dur--linterface-anglaise-de-la-démo-affiche--en-attente---confirmée-) | `src/Entity/OrderStatus.php` renvoie « En attente », « Confirmée »… sans traducteur ; le bundle affiche `label()` dans les badges, le filtre et les groupes de la liste et dans le filtre du tableau de bord, et `AppDashboard` s'en sert pour son graphique en barres |
| bug P3 ✅ | [BKL-320](#bkl-320---bugp3-la-sidebar-code-en-dur-le-paramètre-_switch_user--une-application-qui-configure-switch_userparameter-obtient-un-widget-dimpersonation-inopérant) | `templates/components/Sidebar.html.twig` écrit `_switch_user` dans le lien de sortie et dans le champ du formulaire, alors que Symfony rend le paramètre configurable ; `impersonation_exit_path()` existe |
| debt P3 ✅ | [BKL-321](#bkl-321---debtp3-32-gardes-isvisible-subsistent-dans-la-suite-e2e-dont-26-avec-un-timeout-que-playwright-ignore--des-assertions-peuvent-être-sautées-sans-échec) | 32 lectures `isVisible()` servent de garde dans 11 specs : 26 avec `{ timeout }`, option que Playwright 1.61 ignore, dont 25 avec `.catch(() => false)`, et 6 sans délai. Blocs sautés, branches « état vide » et `test.skip()` sur absence dans `leaveRequest.spec.ts` |
| doc P4 ✅ | [BKL-322](#bkl-322---docp4-la-démo-annonce--8-locales--fournies-par-le-bundle-qui-en-livre-20) | Le bundle livre 20 catalogues `LumineAdminBundle.*.yaml` ; `docs/demo-coverage.md` et la page de comparaison (catalogues de l'app et copie dans `tests/Application/`) disent 8 |
| doc P4 ✅ | [BKL-323](#bkl-323---docp4-docsfieldsmd-documente-section-avec-ses-méthodes-dépréciées-au-lieu-des-with) | L'exemple et le tableau d'API de « Section — Form Layout Component » montrent `description()`, `collapsible()`, `columns()` et `fields()`, marquées `@deprecated` dans `src/Field/Section.php` |
| debt P4 ✅ | [BKL-324](#bkl-324---debtp4-deux-specs-e2e-ont-échoué-une-fois-sous-forte-charge-puis-sont-passées-seules--settingsspects192-et-wizardspects38) | Échecs uniques sous une charge moyenne d'environ 67 sur 8 cœurs, verts en relance seule et dans les suites complètes suivantes ; cause non établie |
| bug P2 ✅ | [BKL-326](#bkl-326---bugp2-la-cible-confirmlabel-de-confirmdeletemodal-est-posée-sur-le-bouton-annuler--une-action-groupée-avec-confirmation-renomme-le-mauvais-bouton) | `templates/components/ConfirmDeleteModal.html.twig:31` pose `data-lumine-confirm-modal-target="confirmLabel"` sur le bouton Annuler, que le contrôleur renomme alors avec le libellé d'une action groupée à confirmation |
| review-debt P4 ✅ | [BKL-327](#bkl-327---review-debtp4-six-faiblesses-relevées-à-la-revue-de-bkl-321-et-laissées-hors-périmètre) | Six faiblesses de la suite E2E relevées aux revues de BKL-321 et laissées hors périmètre : course au contrôleur `lumine-row-link` chargé à la demande, helper `switchTableTab()` dupliqué, deux tests qui modifient une ligne de fixture qu'ils ne créent pas, une suppression groupée qui ne vérifie pas où la page atterrit, et un `test.skip()` sur absence |
| bug P3 ✅ | [BKL-328](#bkl-328---bugp3-inlinecreatecontroller-construit-son-formulaire-sans-configureformoptions--les-groupes-de-validation-dune-resource-y-sont-ignorés) | `InlineCreateController` n'appelle pas `configureFormOptions()` et valide donc `Default` seul : les `validation_groups` conditionnels d'une resource y sont ignorés. Non atteignable par l'interface de la démo, dont les seuls `withAllowCreate()` visent `category` et `tag`. `ReactiveFormController` est à vérifier pour la même raison |
| debt P4 ✅ | [BKL-329](#bkl-329---debtp4-reliquats-i18n-de-bkl-314--employeefieldis_active-désaligné-et-des-littéraux-anglais-hors-des-24-recensés) | `employee.field.is_active` (« Is active ») reste désaligné de `user.field.is_active` (« Active »), et des littéraux anglais subsistent hors des 24 recensés par BKL-314 : les `label:` de trois `#[AsAdminResource]` et d'un `#[AsDashboard]`, les choix `Salary`/`Hourly` de `QuoteResource` et le bloc « Text block » du builder |
| review-debt P4 ✅ | [BKL-330](#bkl-330---review-debtp4-sept-assertions-e2e-déjà-vraies-avant-laction-quelles-suivent--onglets-de-leaverequest-filtre-prix-de-product-recherches-auditlog-et-globalsearch-restauration-de-note) | Sept assertions E2E sont déjà vraies avant l'onglet, le filtre ou la recherche qu'elles suivent : les trois onglets de `leaveRequest.spec.ts` n'assertent que la visibilité de `table`, le filtre prix de `product.spec.ts` la visibilité de la première ligne, la recherche d'`auditLog.spec.ts` un terme que toutes les lignes portent déjà, `globalSearch.spec.ts` un nom que le tableau de bord affiche déjà, et la restauration de `note.spec.ts` une ligne encore visible dans la vue des supprimés — relevé au recensement de BKL-315 |
| bug P2 ✅ | [BKL-331](#bkl-331---bugp2-une-resource-reorderable-sans-champ-position-déclaré-saffiche-en-id-desc--lordre-enregistré-par-glisser-déposer-nest-jamais-relu) | `reorderable()` fait trier la liste sur `position` par défaut, mais `AbstractResource` ne trie que sur un champ déclaré triable dans `configureFields()` et retombe sinon sur `id DESC`, sur le chemin Doctrine comme sur le chemin générique. Les deux `TagResource`, démo et `tests/Application/`, ont cette forme : la liste affiche l'inverse des positions, un glisser-déposer est persisté puis disparaît au rechargement. Non documenté, non testé — relevé à la lecture du code |
| bug P3 ✅ | [BKL-332](#bkl-332---bugp3-le-sélecteur-de-regroupement-de-la-liste-affiche-les-clés-brutes-des-libellés-de-champ-et-tablegroupwithlabel-na-aucun-effet) | Le sélecteur de regroupement de la liste imprime les libellés de champ sans les traduire — « order.field.status » sur la démo — et `TableGroup::withLabel()` n'a aucun effet, aucun template ne lisant `getTableGroups()` ; l'exemple de `docs/resources.md` appelle un `TableGroup::setLabel()` qui n'existe pas |
| bug P3 ✅ | [BKL-333](#bkl-333---bugp3-changer-détape-dans-un-wizard-lève-les-gardes-de-lumine-dirty-form-et-lumine-form-guard--le-bouton-save-redevient-actif-sur-un-formulaire-intact) | Un changement d'étape de `Wizard` écrit `location.hash`, Turbo émet `turbo:before-cache`, et `lumine-dirty-form` comme `lumine-form-guard` retirent leur veto : Save redevient actif sur un formulaire intact |
| review-debt P4 ✅ | [BKL-334](#bkl-334---review-debtp4-la-règle-qui-choisit-le-libellé-dun-cas-denum-est-copiée-à-quatre-endroits) | La règle qui choisit le libellé d'un cas d'enum (`TranslatableInterface`, `label()`, repli) est copiée dans `EnumField`, `ResourceListComponent`, `NavigationResolver` et `GroupableFieldTrait` |
| debt P4 ✅ | [BKL-335](#bkl-335---debtp4-reliquats-i18n-de-bkl-319--linfolist-article-affiche-la-valeur-brute-du-statut-et-deux-camemberts-du-tableau-de-bord-gardent-des-libellés-codés-en-dur) | L'infolist article affiche `draft` ou `published` dans les deux langues ; les camemberts `products_in_stock` et `user_roles` d'`AppDashboard` gardent des libellés codés en dur |
| infra P2 ✅ | [BKL-325](#bkl-325---infrap2-le-service-php-des-deux-dépôts-tourne-en-root--les-worktrees-se-remplissent-de-fichiers-que-seul-sudo-peut-supprimer) | Le service `php` tourne en root dans les deux dépôts — aucun `USER` dans les Dockerfiles, aucun `user:` dans Compose, des `exec` sans `-u` — et ses workers php-fpm en UID 82 : les worktrees se remplissent de fichiers qui n'appartiennent pas à l'utilisateur de l'hôte, `git worktree remove` échoue en `EACCES` ou s'interrompt à mi-chemin, et chaque nettoyage exige `sudo`. Direction recommandée : `user:` à l'UID de l'hôte dans les deux fichiers Compose |
| review-debt P4 ✅ | [BKL-336](#bkl-336---review-debtp4-navigationresolverresolvefilteroptions-accepte-une-enum-pure-puis-lit-case-value--un-avertissement-par-cas-et-une-seule-option-sous-la-clé-vide) | `NavigationResolver::resolveFilterOptions()` laisse passer une enum pure par `enum_exists()` puis indexe ses options par `$case->value` : un avertissement par cas, une seule option sous la clé vide, et une `\ErrorException` en `debug` |
| review-debt P4 ✅ | [BKL-337](#bkl-337---review-debtp4-len-tête-de-groupe-dune-enum-pure-affiche-le-nom-du-cas-même-quand-lenum-définit-label) | `GroupableFieldTrait::getGroupLabelFor()` affiche une enum pure par le nom du cas même quand elle définit `label()`, là où une enum adossée passe par `label()` ; aligner change le rendu, à arbitrer |
| bug P3 ✅ | [BKL-338](#bkl-338---bugp3-le-bundle-ne-traduit-ni-les-libellés-de-blocs-de-builderfield-ni-le-texte-daide-des-champs--la-démo-ne-peut-pas-les-localiser) | Les libellés de `BuilderBlockDefinition` et le texte de `withHelp()` sont imprimés sans filtre `trans` par `FieldRow.html.twig`, le contrôleur `lumine-builder` et `BuilderField::renderValue()` : une clé de catalogue s'afficherait telle quelle, ce qui bloque le « Text block » de BKL-329 ; partie bundle mergée par la PR #96, reste le volet démo |
| bug P3 ✅ | [BKL-339](#bkl-339---bugp3-linfolist-affiche-létat-dune-entrée-sans-le-traduire-et-badgeentry-comme-iconentry-tirent-couleur-et-icône-de-cet-état-affiché) | `InfolistRenderer::normalizeState()` aplatit une enum en sa valeur et `_entry.html.twig` imprime l'état sans filtre `trans` ; `BadgeEntry` et `IconEntry` tirent couleur et icône de ce même état, ce qui bloque le badge de statut de BKL-335 |
| debt P4 ✅ | [BKL-340](#bkl-340---debtp4-littéraux-anglais-restants-dans-la-démo-après-bkl-329-et-bkl-335) | « Cities monitored », quatre textes `withHelp()` et « Featured »/« Standard » d'`ArticleResource`, la valeur française de `resource.locked_product.label` et le message d'`OrderCancellationNotifier` restent en anglais dans la démo ; deux de ces points sont passés à BKL-338 et BKL-339, deux autres livrés par la PR app #45 ; reste le message d'annulation, sans preuve e2e tant que BKL-356 n'est pas corrigé, et le groupe de navigation « Forecasts » |
| review-debt P3 ✅ | [BKL-341](#bkl-341---review-debtp3-la-création-inline-nexécute-ni-fieldpermissionvalidationguard-ni-la-désactivation-des-champs-readonlywhen--un-champ-en-lecture-seule-y-est-modifiable) | `InlineCreateController` n'exécute pas `FieldPermissionValidationGuard` et ne désactive pas les champs `readOnlyWhen()` : un champ désactivé sur la page de création est modifiable, et enregistré, dans le dialogue de création inline |
| doc P4 ✅ | [BKL-342](#bkl-342---docp4-trois-écarts-de-la-documentation-du-bundle--table-des-routes-des-architecture-écritures-sans-événement-crud-statut-des-classes-dévénement) | La table des routes des deux `ARCHITECTURE` n'est exacte que sur 14 lignes sur 28, `docs/configuration.md` omet six chemins d'écriture qui n'émettent aucun événement CRUD, et `docs/public-api.md` ne classe pas `LumineAdmin\Event\*` |
| bug P3 ✅ | [BKL-343](#bkl-343---bugp3-le-glisser-déposer-dune-liste-réordonnable-reste-actif-quand-lordre-affiché-nest-pas-lordre-enregistré-et-réécrit-alors-les-positions) | Sous `dir=DESC`, triée sur une autre colonne, groupée ou restreinte par un onglet, une liste réordonnable reste déplaçable, et un dépôt enregistre les rangs affichés : l'ordre revient inversé ou réécrit au rechargement |
| bug P3 ✅ | [BKL-344](#bkl-344---bugp3-resource-réordonnable--lexport-et-la-navigation-précédentsuivant-restent-en-id-desc-quand-lurl-ne-porte-pas-de-tri) | Sans `sort` dans l'URL, `AdminController::export()` et `findAdjacentRecords()` retombent sur `id DESC`, alors que la liste d'une resource réordonnable suit son champ de réordonnancement |
| review-debt P4 ✅ | [BKL-345](#bkl-345---review-debtp4-une-entrée-tablegroupmake-sans-withlabel-affiche-le-nom-humanisé-du-champ-dans-le-sélecteur-de-regroupement-pas-son-libellé-configuré) | Faute de `withLabel()`, `TableGroup::getLabel()` renvoie le nom humanisé du champ, et `TableGroup` ne dit pas si un libellé a été fixé : une entrée nue remplace le libellé configuré du champ par « Created At » ; un `hasLabelOverride()` lèverait la réserve |
| review-debt P4 ✅ | [BKL-346](#bkl-346---review-debtp4-lumine-reactive-form-retire-encore-son-marqueur-dhydratation-à-chaque-turbobefore-cache-et-une-visite-promue-depuis-un-frame-fait-encore-retomber-les-gardes-de-formulaire) | `lumine-reactive-form` retire son marqueur d'hydratation à chaque `turbo:before-cache`, sans la garde de visite que BKL-333 a donnée à `lumine-dirty-form` et `lumine-form-guard`, et une visite promue depuis un `<turbo-frame>` fait toujours retomber le veto de ces deux gardes |
| review-debt P4 ✅ | [BKL-347](#bkl-347---review-debtp4-tagspects--le-test-derreur-de-validation-se-rabat-sur-body-toujours-visible-et-heurte-par-intermittence-le-mode-strict-de-playwright) | `e2e/tests/tag.spec.ts:61-64` asserte la visibilité d'un locator complété par `.or(page.locator('body'))`, vrai sans erreur et en échec de mode strict avec une erreur, et `:66` une URL déjà vraie avant le clic |
| debt P4 ✅ | [BKL-348](#bkl-348---debtp4-des-summaries-par-groupe-sont-promises-par-docsfieldsmd-et-par-la-démo-mais-la-dette-que-bkl-094-disait-créer-na-jamais-été-ouverte) | `docs/fields.md:125` et la ligne « Table grouping » de `docs/demo-coverage.md` annoncent des summaries par groupe, en renvoyant à un `BKL-094-debt-summaries` qui n'existe pas ; implémenter ou retirer la promesse, à arbitrer |
| demo P4 ✅ | [BKL-349](#bkl-349---demop4-21-des-65-capacités-de-showcasefeature-nont-aucune-ligne-dans-docsdemo-coveragemd-dont-le-polling-dorderresource) | 21 des 65 cas de `ShowcaseFeature`, tous déclarés par une classe de `src/Admin/`, n'ont aucune ligne dans `docs/demo-coverage.md` ; 21 restent absents de la page régénérée par BKL-313, dont `poll()` sur `OrderResource`, `RepeaterField` et `setPermission()` ; le garde de BKL-313 ne vérifie que des noms de classe |
| doc P4 ✅ | [BKL-350](#bkl-350---docp4-la-documentation-du-bundle-ne-décrit-ni-replicateaction-ni-lapi-des-champs-réactifs-et-prête-à-moneyfield-un-inputstring-quil-napplique-pas) | Aucune page de `docs/` ni du site ne décrit `ReplicateAction`, `configureReplicateFields()`, ni `withVisibleWhen()`, `withRequiredWhen()`, `withDisabledWhen()` et `withComputedFrom()`, et les deux copies de `fields.md` prêtent à `MoneyField` un `input=string` qu'il ne passe pas |
| debt P4 ✅ | [BKL-351](#bkl-351---debtp4-le-quote-de-la-démo-vitrine-des-champs-réactifs-calcule-et-stocke-ses-montants-en-float) | Le `Quote` de la démo, vitrine des champs réactifs, calcule et stocke ses montants en `float`, sans arrondi, là où `Product` et `Employee` tiennent les leurs en `decimal` d'échelle 2 ; même entité dans `tests/Application/` du bundle |
| bug P3 ✅ | [BKL-354](#bkl-354---bugp3-la-navigation-précédentsuivant-ignore-le-tri-choisi-sur-la-liste--les-liens-de-ligne-ne-portent-aucun-état) | Les liens de ligne d'une liste ne portent aucun état de tri : arrivé sur une page de détail depuis une liste triée, le précédent/suivant navigue dans l'ordre par défaut de la resource, pour toute resource ; scindé de BKL-344 |
| bug P2 ✅ | [BKL-355](#bkl-355---bugp2-la-suppression-définitive-en-masse-efface-aussi-des-enregistrements-qui-ne-sont-pas-dans-la-corbeille) | `bulkAction()` ne filtre les ids de `BulkForceDeleteAction` que par la permission `ForceDelete`, et l'action supprime tout ce que `findOne()` renvoie, alors que `forceDelete()` refuse en 404 un enregistrement non soft-deleted ; le menu d'actions de masse est proposé hors corbeille |
| bug P3 ✅ | [BKL-356](#bkl-356---bugp3-la-notification-poussée-par-ordercancellationnotifier-natteint-jamais-la-cloche) | L'annulation d'une commande écrit bien `cancelled` et `NotificationService::push()` s'exécute sans exception depuis le `preUpdate` de l'écouteur Doctrine, mais la session ne garde aucune notification et la cloche reste vide ; cause non établie ; bloque BKL-340 |
| bug P4 ✅ | [BKL-357](#bkl-357---bugp4-withhelp-nest-jamais-rendu-sur-un-booleanfieldwithswitch) | La branche « switch » de `FieldRow.html.twig` n'imprime pas `_help`, que le template imprime à neuf autres points : le texte d'aide d'un `BooleanField::withSwitch()` disparaît |
| bug P2 ✅ | [BKL-352](#bkl-352---bugp2-les-valeurs-dun-champ-withcomputedfrom-ne-sont-jamais-enregistrées--le-formulaire-affiche-le-résultat-lentité-garde-lancienne-valeur) | Un champ `withComputedFrom()` est désactivé dans le formulaire et `computeValue()` n'est appelé que par l'aperçu : la valeur calculée n'est jamais écrite, dans aucune application, alors que BKL-105 annonçait un recalcul côté serveur |
| bug P2 ✅ | [BKL-353](#bkl-353---bugp2-la-création-inline-répond-500-pour-une-entité-sans-__tostring-alors-que-lenregistrement-est-déjà-en-base) | `InlineCreateController::inlineCreateSubmit()` persiste et flushe, puis libelle l'option par `(string) $entity` : sans `__toString()`, une `Error` donne une 500 alors que l'enregistrement est en base, le select ne reçoit pas l'option et un nouvel envoi crée un doublon |
| review-debt P4 ✅ | [BKL-318](#bkl-318---review-debtp4-aucune-page-show-de-la-démo-ne-montre-la-description-dun-onglet--articleresource-la-porte-sur-son-formulaire-mais-sa-page-show-rend-une-infolist-dédiée) | La description d'onglet livrée par BKL-312 n'est démontrée que sur le formulaire d'`ArticleResource`, dont la page show rend une infolist dédiée ; `EmployeeResource`, à onglets et sans infolist, peut la montrer sur les deux pages |
| debt P2 ✅ | [BKL-313](#bkl-313---debtp2-demo-coveragemd-prescrit-un-garde-fou-de-revue-qui-nexiste-nulle-part-et-la-matrice-quil-protège-a-dérivé-au-point-dinduire-en-erreur) | `app/docs/demo-coverage.md:5` prescrit « Review should fail » alors que le dépôt app n'a **ni `.github/`, ni CI, ni suite de test** — rien n'applique la règle et rien ne le pourrait. La matrice, figée au 2026-08-31, ignore 10 classes de `app/src/Admin/` et 6 capacités ; sa section « Follow-up Gaps » est fausse sur ses quatre entrées — BKL-054/055/057/058 donnés ouverts, les quatre `Statut : fait` — et se contredit deux fois. A effectivement induit en erreur l'audit du 2026-09-14 — ouvert à cet audit |
| demo P2 ✅ | [BKL-308](#bkl-308---demop2-limpersonation-na-aucune-vitrine--les-trois-conditions-de-rendu-du-widget-sont-absentes-de-lapp-de-démo) | Le widget switch-user exige `impersonation.enabled` + `ROLE_ALLOWED_TO_SWITCH` + `switch_user` sur le firewall : les trois sont absentes de la démo. Seule capacité du bundle à disposer d'un rendu UI complet — bandeau, lien de sortie, 5 clés i18n — sans aucune démonstration. Mention mensongère retirée de `README.md:5` le 2026-09-14 ; reste à arbitrer le rôle autorisé, `ROLE_ADMIN` étant une escalade de privilèges — ouvert à l'audit de représentativité — **✅ PR bundle #63 puis PR app #21, mergées le 2026-09-17** : le bandeau du bundle testait `ROLE_PREVIOUS_ADMIN` et ne s'affichait jamais, il teste `IS_IMPERSONATOR` ; la démo active le widget et ouvre `switch_user` à `ROLE_ADMIN`, raccourci de vitrine arbitré, prouvé par 3 specs Playwright |
| demo P3 ✅ | [BKL-309](#bkl-309---demop3-le-rtl-nest-atteignable-dans-aucun-environnement-de-la-démo-et-la-config-qui-devait-le-rendre-atteignable-est-morte) | `locales: [en, fr, ar]` n'est déclaré que sous `when@test`, or **aucun processus du dépôt app ne tourne en `APP_ENV=test`** — son `tests/` ne contient que `bootstrap.php` — et Playwright attaque `dev`. Le RTL n'est donc atteignable nulle part, et la ligne morte donne l'apparence d'une couverture — ouvert à l'audit de représentativité — **✅ PR app #18 mergée le 2026-09-16** : ligne morte retirée, RTL classé « not UI-representable » par décision du mainteneur |
| demo P3 ✅ | [BKL-310](#bkl-310---demop3-les-huit-événements-crud-du-bundle-nont-aucun-consommateur-dans-la-démo-qui-démontre-à-leur-place-un-contournement-doctrine) | `grep -rn 'LumineAdmin.Event' app/src/` → vide : les 8 événements CRUD n'ont aucun consommateur. À leur place, `OrderCancellationNotifier` écoute `Doctrine preUpdate` et documente pourquoi. **À vérifier avant d'écrire** : si les événements ne répondent pas non plus au besoin, requalifier `[bug]` — c'est alors le point d'extension qui est en défaut — ouvert à l'audit de représentativité |
| demo P4 ✅ | [BKL-311](#bkl-311---demop4-timefield-est-le-seul-champ-concret-du-bundle-sans-aucune-preuve-fonctionnelle-ni-dans-la-démo-ni-dans-testsapplication) | 40 des 41 champs concrets sont démontrés ; `TimeField` est le seul absent — et absent aussi de `tests/Application/`. Documenté deux fois dans `docs/fields.md`, couvert par un seul test unitaire : aucun test ne le traverse jamais dans un formulaire réel — ouvert à l'audit de représentativité — **✅ PR app #15 mergée le 2026-09-15** : `Employee::$workdayStartTime` en `time_immutable`, exposée par `TimeField`, avec rendu liste et allers-retours création/édition couverts par 3 specs Playwright |
| demo P4 ✅ | [BKL-312](#bkl-312---demop4-tabwithdescription-et-tabwithcolumns-livrés-par-bkl-303-sont-inatteignables-par-lapi-que-la-démo-emploie) | `Tabs::tab` construit le `Tab` en interne et retourne `$this` : les options livrées par BKL-303 sont hors d'atteinte par cette voie, et les 3 ressources à onglets l'empruntent toutes — `addTab` → 0 occurrence. Le vrai sujet est l'aspérité d'API, pas la vitrine — ouvert à l'audit de représentativité — **✅ PR bundle #64 puis PR app #20, mergées le 2026-09-17** : `tab()` accepte `description` et `columns` (DEC-024), démontrés sur l'onglet Metadata d'`ArticleResource` ; les options viennent en fait de BKL-292 |
| bug P3 ✅ | [BKL-314](#bkl-314---bugp3-24-libellés-anglais-en-dur-dans-la-démo--22-setlabel-et-2-withlabel--plus-une-clé-de-navigation-absente-des-deux-catalogues) | 24 libellés partent en anglais en dur vers le traducteur — 22 `setLabel('Texte')` (`WeatherResource` 10, `QuoteResource` 7, `ArticleResource` 3, `ArticleBuilderResource` 2) et 2 `withLabel('Texte')` sur des actions (`TagResource`, `UserResource`) — donc rendus identiques en `fr` et en `en`. Même défaut visible que celui corrigé par la PR app #17, autre mécanisme. S'y ajoute `nav.link.ecommerce_dashboard`, référencée par `HrDashboard.php:127` et `WeatherDashboard.php:71`, absente des deux catalogues — ouvert au reliquat de la PR app #17 |
| review-debt P4 ✅ | [BKL-315](#bkl-315---review-debtp4-clicking-active-tab-filters-to-active-employees-only-cesse-silencieusement-de-détecter-la-régression-quelle-teste-au-delà-de-25-employés) | `clicking Active tab filters to active employees only` n'échoue jamais à tort, mais perd sa capacité de détection : si le filtre Actif régressait, l'onglet retomberait sur la page une du tri `id DESC`, où la ligne de fixture attendue ne figure que sur une base propre. Au-delà de ~25 employés la spec cesse en silence d'attraper la régression pour laquelle elle a été écrite — ouvert au reliquat de la PR app #16 — ✅ PR app #26, mergée le 2026-09-18 : seuil réel mesuré à 21 employés |
| bug P2 ✅ | [BKL-317](#bkl-317---bugp2-la-démo-répond-500-sur-adminemployeenew-au-compte-admin--la-garde-de-bkl-306-y-bute-sur-employeesalary) | `/admin/employee/new` rend une `FieldPermissionValidationConflictException` au compte de démo `admin@example.com` : `salary` est masqué par `setPermission('ROLE_HR')` mais son défaut `0.00` viole `GreaterThan(0)`. BKL-291 avait contourné le défaut côté specs, BKL-306 le rend bruyant ; `employee.spec.ts:165` et `:171` échouent. Arbitré : contraintes dans un groupe de validation activé pour qui voit le champ — ouvert à l'exécution locale de la CI |
| infra P3 ✅ | [BKL-295](#bkl-295---infrap3-binagent-check-est-inutilisable-dès-quune-autre-stack-du-projet-détient-le-port-5432-) | `./bin/agent-check` inexécutable dès qu'une autre stack détient le port 5432 — **✅ PR #41 mergée le 2026-09-09** : port hôte éphémère (`docker-compose.yml` **et** `.env`, ce dernier rendant le premier inopérant seul) + préflight qui échoue en nommant la commande à lancer |
| design P4 ✅ | [BKL-284](#bkl-284---designp4-migrer-vers-twigcomponent--macros-de-layout-et-sidebarnotifications-reprise-du-volet-23-de-bkl-283-) | Migrer vers TwigComponent : macros de layout et sidebar/notifications (reprise du volet 2+3 de BKL-283) — livré 2026-07-30 |
| design P3 ✅ | [BKL-283](#bkl-283---designp3-migrer-vers-twigcomponent--modales-macros-et-sidebarnotifications-reprise-du-périmètre-différé-de-bkl-279-) | Migrer vers TwigComponent : modales, macros et sidebar/notifications (reprise du périmètre différé de BKL-279) — livré 2026-07-30 (volet 1 : les 4 modales ; volets 2+3 → BKL-284) |
| ux P4 ✅ | [BKL-282](#bkl-282---uxp4-globalsearchcomponent--lazydefer--icônes-homogénéisées-vers-ux_icon-) | GlobalSearchComponent — LiveComponent sans `defer`/`lazy` + icônes SVG en dur au lieu d'`ux_icon()` — livré 2026-07-30 |
| chore P4 ✅ | [BKL-281](#bkl-281---chorep4-cohérence-lazy-loading-stimulus--toast-et-contrôleurs-modaux-) | Cohérence lazy-loading Stimulus — `lumine_toast_controller` et les contrôleurs de modales chargés eager — livré 2026-07-30 |
| infra P3 ✅ | [BKL-280](#bkl-280---infrap3-déclarer-la-dépendance-turbo-ux-turbo--asset-hotwiredturbo-) | Déclarer la dépendance Turbo (`symfony/ux-turbo` + asset `@hotwired/turbo`) utilisée sans être requise — livré 2026-07-30 (`suggest`, doc `assets.md`/`README.md`, DEC-019) |
| design P2 ✅ | [BKL-279](#bkl-279---designp2-migrer-templatescomponents-vers-twigcomponent-props-typées-slots-attributes-) | Migrer `templates/components/` vers de vrais TwigComponent (props typées, slots, `{{ attributes }}`) — livré 2026-07-27 (8 templates, périmètre restant → BKL-283) |
| infra P1 ✅ | [BKL-278](#bkl-278---infrap1-dépendance-ux-icons--passer-de-require-dev-à-require-usage-non-gardé-en-prod-) | `symfony/ux-icons` en `require-dev`/`suggest` alors qu'utilisé sans garde en prod (sidebar, listes) — casse toute install réelle |
| infra P3 ✅ | [BKL-277](#bkl-277---infrap3-dataprovider--registry-per-resource-routage-multi-provider-par-resource-class-) | Registry per-resource pour `DataProviderInterface` : attribut `#[AsDataProvider(Foo::class)]` + tag `lumine_admin.data_provider` → `DataProviderRegistry` routeur (aliasé, ~8 consommateurs inchangés) + compiler pass (fallback = alias existant/Doctrine, échec compile-time sur ambiguïté) ; migre `WeatherDataProvider` hors du composite manuel + supprime l'override d'alias global de l'app de test. BC : mono-provider (sans tag) = comportement actuel inchangé |
| i18n P4 ✅ | [BKL-276](#bkl-276---i18np4-dashboard--gettitlegetsubtitle-traduisibles-côté-app-domaine-messages) | Dashboard — `getTitle()`/`getSubtitle()` traduisibles côté app (domaine `messages`) : préfixes `nav.`/`dashboard.` inchangés, littéraux verbatim, 3 dashboards démo localisés en/fr (livré 2026-07-16) |
| release P1 ✅ | [BKL-269](#bkl-269---releasep1-préparation-open-source--license-mit--branding-readme--métadonnées-composer) | **Lot « release 0.1.0 »** — fichier `LICENSE` MIT manquant (badge README = lien mort) + branding README (titre « AdminBundle » pré-rename) + métadonnées composer.json pour la fiche Packagist — **PR #27 mergée le 2026-09-03** (`055ab32`) : LICENSE MIT (copyright personnel, DEC-022), README retitré, métadonnées Packagist, 6 URLs mortes corrigées ; clôture de suivi enregistrée le 2026-09-04 |
| infra P1 ✅ | [BKL-299](#bkl-299---infrap1-renommer-le-vendor-et-le-namespace-avant-le-tag-010--marilenarmlumine-admin-bundle-racine-lumineadmin) | **Lot « release 0.1.0 »** — renommer le vendor et le namespace (`marilenarm/lumine-admin-bundle`, racine `LumineAdmin`) : 626 fichiers, gratuit tant qu'aucun tag n'existe, cassant pour tout consommateur après. Arbitré le 2026-09-03, bloque le tag. **PR #28 mergée le 2026-09-03** ; répercussion côté app sous BKL-300 |
| infra P1 ✅ | [BKL-300](#bkl-300---infrap1-répercuter-le-renommage-du-vendor-et-du-namespace-dans-lumine-admin-app) | **Lot « release 0.1.0 »** — répercuter le renommage dans `lumine-admin-app` (repository `path`, 426 occurrences dans 48 fichiers, `config/bundles.php`, chemins `@source` Tailwind) — **PR #7 mergée le 2026-09-04** (merge commit `9648a29`) ; suite Playwright revenue à sa ligne de base (378/3/4) |
| release P1 | [BKL-270](#bkl-270---releasep1-release-v010--tag-semver--release-github--publication-packagist--recipe-flex) | **Lot « release 0.1.0 »** — premier tag `v0.1.0` + release GitHub + section CHANGELOG + publication Packagist + soumission recipe Flex à recipes-contrib |
| infra P2 ✅ | [BKL-271](#bkl-271---infrap2-compatibilité-symfony-8) | Contraintes SF8-ready (`^6.4\|^7.0\|^8.0`, min PHP maintenu >=8.3) + 6 fixes de dépréciation + job CI PHP-8.4/SF-8.0 ; ⚠️ SF8 exige PHP 8.4 → support conditionnel, non validable sur le conteneur 8.3 (#323, livré 2026-07-17) |
| i18n P3 ✅ | [BKL-272](#bkl-272---i18np3-locales-du-bundle--parité-easyadmin-20-locales) | 12 locales ajoutées (`ar` RTL + cs/da/el/fi/hu/ja/ko/ru/tr/uk/zh_CN), 212 clés chacune, parité garantie par `LocaleParityTest` ; origine machine documentée dans CONTRIBUTING (#322, livré 2026-07-17) |
| feature P4 ✅ | [BKL-273](#bkl-273---featurep4-modalaction--implémenter-tooltipactioninterface-withtooltip-no-op-silencieux) | `ModalAction` implémente `TooltipActionInterface` via `TooltipActionTrait` + démo OrderResource + fix bug `|trans` tooltip modal préexistant (#321, livré 2026-07-17) |
| infra P3 ✅ | [BKL-275](#bkl-275---infrap3-couture-genericdataquery-pour-resources-non-doctrine-dans-une-app-doctrine--migrer-weather-hors-du-side-channel) | Couture `GenericDataQuery` pour resources non-Doctrine dans une app Doctrine — routage per-resource via `isTransient()`, promotion d'`InMemoryCriteriaEvaluator` en API publique, migration Weather hors du side-channel `setWeatherCriteria`/QB vide (livré 2026-07-16) |
| demo P3 ✅ | [BKL-274](#bkl-274---demop3-weather--brancher-le-weatherdataprovider-sur-une-vraie-api-météo-open-meteo) | Weather — brancher le `WeatherDataProvider` sur une vraie API météo (Open-Meteo, sans clé) : 2ᵉ `DataProviderInterface` réel (HTTP), cache + fallback déterministe, tests sans réseau (dépend de BKL-275 ✅ — débloqué) (livré 2026-07-16) |
| infra P2 ✅ | [BKL-264](#bkl-264---infrap2-dec-017-suite--le-conteneur-doit-démarrer-sans-doctrineorm) | **DEC-017 (suite)** — le conteneur démarre sans `doctrine/orm` : 8 services découplés d'`EntityManagerInterface` (4 cœur → EM optionnel + `DataProviderInterface`, 4 extras Doctrine conditionnels) + Maker gated + test de boot sans Doctrine (PR #312) |
| infra P3 ✅ | [BKL-265](#bkl-265---infrap3-abstraire-les-8-filtres-hors-de-doctrinedataquery--critères-neutres) | Abstraire les 8 filtres hors de `DoctrineDataQuery` — modèle de critères neutre (`Criteria\Expression`) sur `DataQueryInterface::where()`, traduction DQL centralisée, provider in-memory (PR #313) |
| infra P3 ✅ | [BKL-266](#bkl-266---infrap3-dec-017-suite--exportimportglobalsearchautocomplete--liste-réellement-agnostiques) | **DEC-017 (suite) — clôt l'arc** — Export/Import/GlobalSearch/Autocomplete **+ la liste** réellement fonctionnels hors Doctrine via `DataProviderInterface`/`GenericDataQuery` (livré 2026-07-13) |
| infra P4 ✅ | [BKL-267](#bkl-267---infrap4-review-debt-autocomplete-agnostique--restreindre-lallowlist-aux-champs-texte) | [review-debt BKL-266] Autocomplete agnostique : allowlist restreinte aux champs texte via `ResourceMetadataInterface::isTextSearchable()` (parité chemin Doctrine) (PR #315) |
| infra P4 ✅ | [BKL-268](#bkl-268---infrap4-review-debt-extraire-buildgenericdataquery-dans-abstractresource-dry-listeexport) | [review-debt BKL-266] Extraire `buildGenericDataQuery` dans `AbstractResource` (DRY liste/export) — test de caractérisation d'abord (PR #316) |
| demo P2 ✅ | [BKL-259](#bkl-259---demop2-démontrer-les-permissions-au-niveau-champ-setpermission-dans-la-démo) | Démontrer les permissions au niveau champ (`setPermission`) dans la démo + fixtures de rôles (PR #301) |
| demo P3 ✅ | [BKL-260](#bkl-260---demop3-hooks-de-cycle-de-vie-des-actions-before-after--badge-coloré--notifications) | Hooks de cycle de vie des actions (`before`/`after`) + badge coloré + notifications depuis la démo (PR #303) |
| design P3 ✅ | [BKL-261](#bkl-261---designp3-passe-de-design-de-ladmin-via-frontend-design) | Passe de design de l'admin via `/frontend-design` — palette neutre « ink » (PR #308) |
| chore P3 ✅ | [BKL-262](#bkl-262---chorep3-passer-twig-declass-sur-le-bundle-et-lapp-de-démo) | Passer `/twig-declass` sur le bundle et l'app de démo (PR #300) |
| demo P2 ✅ | [BKL-263](#bkl-263---demop2-weather--fixtures-enrichies--graphiques-du-dashboard) | Weather — fixtures enrichies + graphiques du dashboard (PR #302) |
| feature P2 ✅ | [BKL-252](#bkl-252---featurep2-alignement-ea5--fields-triviaux-manquants-url-telephone-percent-hidden-id) | Alignement EA5 — fields triviaux manquants (Url, Telephone, Percent, Hidden, Id) |
| feature P2 ✅ | [BKL-253](#bkl-253---featurep2-alignement-ea5--fields-intl-country-currency-language-locale-timezone) | Alignement EA5 — fields Intl (Country, Currency, Language, Locale, Timezone) |
| feature P3 ✅ | [BKL-254](#bkl-254---featurep3-alignement-ea5--fields-riches-codeeditor-avatar-array) | Alignement EA5 — fields riches (CodeEditor, Avatar, Array) |
| i18n P2 ✅ | [BKL-255](#bkl-255---i18np2-alignement-ea5--locales-du-bundle-au-delà-de-enfr) | Alignement EA5 — locales du bundle au-delà de EN/FR |
| feature P3 ✅ | [BKL-256](#bkl-256---featurep3-alignement-ea5--form-theme-admin-pour-formulaires-symfony-arbitraires) | Alignement EA5 — form theme admin pour formulaires Symfony arbitraires |
| ux P3 ✅ | [BKL-257](#bkl-257---uxp3-alignement-ea5--split-buttons-sur-actiongroup) | Alignement EA5 — split buttons sur `ActionGroup` |
| ux P3 ✅ | [BKL-258](#bkl-258---uxp3-alignement-ea5--support-rtl) | Alignement EA5 — support RTL |
| demo P2 ✅ | [BKL-251](#bkl-251---demop2-page-de-comparaison-lumineadminbundle-vs-easyadminbundle-5-) | Page de comparaison LumineAdminBundle vs EasyAdminBundle 5 |
| demo P3 ✅ | [BKL-250](#bkl-250---demop3-fixtures-démo-évolutives--dates-relatives--catalogue-produits-étoffé-) | Fixtures démo évolutives : dates relatives + catalogue produits étoffé |
| demo P3 ✅ | [BKL-244](#bkl-244---demop3-démontrer-les-filterlayout-non-défaut-collapsiblepanel--abovecontent) | Démontrer les `FilterLayout` non-défaut (`CollapsiblePanel` / `AboveContent`) |
| feature P2 ✅ | [BKL-242](#bkl-242---featurep2-peupler-getshowcasedfeatures-sur-les-resources-de-la-démo) | Peupler `getShowcasedFeatures()` sur les resources de la démo |
| feature P2 ✅ | [BKL-241](#bkl-241---featurep2-mécanisme-dencart--fonctionnalités-démontrées--par-page) | Mécanisme d'encart « Fonctionnalités démontrées » par page |
| review-debt P3 ✅ | [BKL-240](#bkl-240---review-debtp3-employeetablesummarytest--pagetotal-aggregation-paths-non-distingués) | `EmployeeTableSummaryTest` — page/total aggregation paths non distingués |
| feature P3 ✅ | [BKL-239](#bkl-239---featurep3-abstractfield--badges-avec-icône-par-valeur-iconsarray-map-en-complément-de-colors) | `AbstractField` — badges avec icône par valeur (`icons(array $map)`), en complément de `colors()` |
| demo P3 ✅ | [BKL-238](#bkl-238----demop3-hrdashboard--configurefilters-manquant-capability-dashboardfilter-démontrée-sur-un-seul-dashboard) | `HrDashboard` — `configureFilters()` manquant, capability `DashboardFilter` démontrée sur un seul dashboard |
| demo P3 ✅ | [BKL-237](#bkl-237---demop3-employeeresource--démonstration-de-tablesummary-ligne-de-total-sur-salary-) | `EmployeeResource` — démonstration de `TableSummary` (ligne de total) sur `salary` |
| demo P2 ✅ | [BKL-236](#bkl-236---demop2-orderresource--configuretabletabs-par-statut-aligné-avec-le-tablegroup-existant) | `OrderResource` — `configureTableTabs()` par statut, aligné avec le `TableGroup` existant — **✅ point 4 livré par la PR app #19, mergée le 2026-09-17** : spec Playwright sur `?tab=pending` et sur le badge |
| demo P2 ✅ | [BKL-235](#bkl-235---demop2-orderresource--configurelistwidgets-stats-cards-manquantes-sur-la-resource-phare-du-domaine-shop) | `OrderResource` — `configureListWidgets()` (stats cards) manquantes sur la resource phare du domaine Shop |
| demo P3 ✅ | [BKL-232](#bkl-232---demop3-fixtures-produits--appliquer-une-remise-via-applydiscount-sur-au-moins-deux-produits) | Fixtures produits — appliquer une remise via `applyDiscount()` sur au moins deux produits |
| demo P2 ✅ | [BKL-234](#bkl-234---demop2-fixtures-articles--published_at-réparti-sur-12-mois-glissants-pour-le-linechart) | Fixtures articles — `published_at` réparti sur 12 mois glissants pour le LineChart |
| demo P2 ✅ | [BKL-233](#bkl-233---demop2-appdashboard--serviceawarewidget-métier--palette-couleurs-cohérente-des-charts) | `AppDashboard` — `ServiceAwareWidget` métier + palette couleurs cohérente |
| demo P2 ✅ | [BKL-231](#bkl-231---demop2-hrdashboard--enrichissement-des-widgets-demandes-de-congés--embauches-récentes) | `HrDashboard` — enrichissement des widgets (demandes de congés + embauches récentes) |
| feature P2 ✅ | [BKL-230](#bkl-230---featurep2-abstractdashboard--titre-et-sous-titre-personnalisables-par-dashboard) | `AbstractDashboard` — titre et sous-titre personnalisables par dashboard |
| bug P2 ✅ | [BKL-228](#bkl-228---bugp2-dashboard-e-commerce--lignes-de-la-liste-dernières-commandes-non-cliquables) | Dashboard e-commerce — lignes "Dernières commandes" non cliquables |
| demo P2 ✅ | [BKL-229](#bkl-229---demop2-demo-dto--domaine-météo-avec-dataproviderinterface-custom-sans-doctrine) | Demo DTO — domaine "Météo" avec `DataProviderInterface` custom (sans Doctrine) |
| feature P3 ✅ | [BKL-226](#bkl-226---featurep3-navigationdashboard--lien-type-safe-vers-un-dashboard-dans-configurenavigation) | `NavigationDashboard` — lien type-safe vers un dashboard dans `configureNavigation()` |
| feature P3 ✅ | [BKL-227](#bkl-227---featurep3-navigationgroup-collapsible--groupes-sidebar-ouvrablesfermables-au-clic) | `NavigationGroup` collapsible — groupes sidebar ouvrables/fermables au clic |
| feature P2 ✅ | [BKL-221](#bkl-221---featurep2-widgets-extensibles--gettemplate--resolvablewidgetinterface) | Widgets extensibles — `getTemplate()` + `ResolvableWidgetInterface` |
| feature P3 ✅ | [BKL-222](#bkl-222---featurep3-widgets-extensibles--injection-de-services-dans-configurewidgets) | Widgets extensibles — injection de services dans `configureWidgets()` |
| arch P1 ✅ | [BKL-213](#bkl-213---archp1-agnosticisme-orm--adr--définition-des-trois-interfaces) | Agnosticisme ORM — ADR + définition des trois interfaces |
| arch P1 ✅ | [BKL-214](#bkl-214---archp1-agnosticisme-orm--migrer-filterinterface-vers-dataqueryinterface) | Agnosticisme ORM — migrer `FilterInterface` vers `DataQueryInterface` |
| arch P1 ✅ | [BKL-215](#bkl-215---archp1-agnosticisme-orm--migrer-abstractresource--resourcelistcomponent--admincontroller) | Agnosticisme ORM — migrer `AbstractResource` + `ResourceListComponent` + `AdminController` |
| arch P2 ✅ | [BKL-216](#bkl-216---archp2-agnosticisme-orm--migrer-widgets-bulkaction-modalaction-relationmanager) | Agnosticisme ORM — migrer widgets, `BulkAction`, `ModalAction`, `RelationManager` |
| arch P2 ✅ | [BKL-217](#bkl-217---archp2-agnosticisme-orm--rendre-doctrineorm-optionnel-dans-composerjson) | Agnosticisme ORM — rendre `doctrine/orm` optionnel dans `composer.json` |
| arch P2 ✅ | [BKL-218](#bkl-218---archp2-agnosticisme-orm--tests--documentation) | Agnosticisme ORM — tests + documentation |
| perf P2 ✅ | [BKL-220](#bkl-220---perfp2-lazy-loading-des-stimulus-controllers) | Lazy-loading des Stimulus controllers (`stimulusFetch: 'lazy'`) |
| bug P2  ✅ | [BKL-212](#bkl-212---bugp2-dirty-form--boutons-submit-non-disabled-dans-le-html-initial) | dirty-form — boutons submit non `disabled` dans le HTML initial (test fonctionnel échoue) |
| debt P2 ✅ | [BKL-211](#bkl-211---debtp2-e2e--privateproduct--lockedproduct--contrôle-daccès-et-rôles) | E2E : PrivateProduct / LockedProduct — contrôle d'accès et rôles |
| debt P2 ✅ | [BKL-210](#bkl-210---debtp2-e2e--inline-create--autocomplete-avec-création-à-la-volée) | E2E : Inline create — autocomplete avec création à la volée |
| debt P2 ✅ | [BKL-209](#bkl-209---debtp2-e2e--global-search--résultats-cross-resource-et-navigation) | E2E : Global search — résultats cross-resource et navigation |
| debt P2 ✅ | [BKL-208](#bkl-208---debtp2-e2e--notifications--polling-compteur-non-lu-mark-as-read) | E2E : Notifications — polling, compteur non-lu, mark-as-read |
| debt P2 ✅ | [BKL-207](#bkl-207---debtp2-e2e--locale-switcher--toggle-enfr-et-persistance) | E2E : Locale switcher — toggle EN/FR et persistance |
| debt P2 ✅ | [BKL-206](#bkl-206---debtp2-e2e--dirty-form--submit-désactivé-sans-modification) | E2E : Dirty form — submit désactivé sans modification |
| debt P2 ✅ | [BKL-205](#bkl-205---debtp2-e2e--row-link--clic-sur-la-ligne-navigue-vers-show) | E2E : Row link — clic sur la ligne navigue vers Show |
| debt P2 ✅ | [BKL-204](#bkl-204---debtp2-e2e--dashboards--appdashboard--hrdashboard-widgets-rôles) | E2E : Dashboards — AppDashboard + HrDashboard, widgets, rôles |
| debt P2 ✅ | [BKL-203](#bkl-203---debtp2-e2e--article-resource--show-edit-delete-relation-manager-comments) | E2E : Article resource — show, edit, delete, relation manager Comments |
| debt P2 ✅ | [BKL-202](#bkl-202---debtp2-e2e--order-resource--show-edit-filters-relation-manager-orderitems) | E2E : Order resource — show, edit, filters, relation manager OrderItems |
| debt P2 ✅ | [BKL-201](#bkl-201---debtp2-e2e--user-resource--show-edit-delete-role_super_admin-import-csv) | E2E : User resource — show, edit, delete (ROLE_SUPER_ADMIN), import CSV |
| debt P2 ✅ | [BKL-200](#bkl-200---debtp2-e2e--articlebuilder-resource--list-edit-avec-builderfield) | E2E : ArticleBuilder resource — list, edit avec BuilderField |
| debt P3 ✅ | [BKL-199](#bkl-199---debtp3-e2e--comment-resource--list-show-read-only) | E2E : Comment resource — list, show (read-only) |
| debt P3 ✅ | [BKL-198](#bkl-198---debtp3-e2e--auditlog-resource--list-show-read-only) | E2E : AuditLog resource — list, show (read-only) |
| debt P2 ✅ | [BKL-197](#bkl-197---debtp2-e2e--settings-resource--showedit-singleton-colorfield-rangefield-keyvaluefield) | E2E : Settings resource — show/edit singleton (ColorField, RangeField, KeyValueField) |
| debt P2 ✅ | [BKL-196](#bkl-196---debtp2-e2e--quote-resource--reactive-form-billingtype-champs-calculés) | E2E : Quote resource — reactive form (billingType, champs calculés) |
| debt P2 ✅ | [BKL-195](#bkl-195---debtp2-e2e--leaverequest-resource--list-tabs-crud-modal-actions-filters) | E2E : LeaveRequest resource — list, tabs, CRUD, modal actions, filters |
| debt P2 ✅ | [BKL-194](#bkl-194---debtp2-e2e--employee-resource--list-tabs-crud-complet-filters) | E2E : Employee resource — list, tabs, CRUD complet, filters |
| debt P2 ✅ | [BKL-193](#bkl-193---debtp2-e2e--department-resource--list-crud-textfilter) | E2E : Department resource — list, CRUD, TextFilter |
| debt P2 ✅ | [BKL-192](#bkl-192---debtp2-e2e--media-resource--list-crud-upload-image-bulk-actions) | E2E : Media resource — list, CRUD, upload image, bulk actions |
| debt P2 ✅ | [BKL-191](#bkl-191---debtp2-e2e--note-resource--list-crud-soft-delete-duck-typing) | E2E : Note resource — list, CRUD, soft-delete duck-typing |
| debt P2 ✅ | [BKL-190](#bkl-190---debtp2-e2e--tag-resource--list-crud-reorder-drag-and-drop-export) | E2E : Tag resource — list, CRUD, reorder drag-and-drop, export |
| debt P2 ✅ | [BKL-189](#bkl-189---debtp2-e2e--category-resource--list-crud-onetomany-display) | E2E : Category resource — list, CRUD, OneToMany display |
| bug P1 ✅ | [BKL-188](#bkl-188---bugp1-colonnes-button--le-clic-ne-fonctionne-pas-sur-la-liste-produits) | Bouton « Colonnes » inopérant sur la liste produits |
| bug P2 ✅ | [BKL-187](#bkl-187---bugp2-traductions-manquantes-et-tri-par-défaut-incorrect-sur-les-champs-date) | Traductions manquantes et tri par défaut incorrect sur les champs date |
| feature P1 ✅ | [BKL-186](#bkl-186---featurep1-dashboards-multiples--un-dashboard-par-domaine-métier) | Dashboards multiples — un dashboard par domaine métier |
| feature P2 ✅ | [BKL-185](#bkl-185---featurep2-edit-form--bouton-submit-désactivé-si-aucun-champ-modifié) | Edit form — bouton Submit désactivé si aucun champ modifié |
| feature P2 ✅ | [BKL-184](#bkl-184---featurep2-row-link--clic-sur-une-ligne-de-liste-redirige-vers-la-page-show) | Row link — clic sur une ligne de liste redirige vers la page Show |
| bug P3 ✅ | [BKL-183](#bkl-183---bugp3-repeaterfield--assertion-table-cassée-par-les-classes-tailwind-) | `RepeaterField` — assertion `<table>` cassée par les classes Tailwind |
| feature P2 ✅ | [BKL-182](#bkl-182---featurep2-mercure-comme-alternative-au-polling-dans-resourcelistcomponent) | Mercure comme alternative au polling dans `ResourceListComponent` |
| debt P1 ✅ | [BKL-179](#bkl-179---debtp1-admincontroller--extraction-infolistrenderer) | `AdminController` — extraction `InfolistRenderer` |
| debt P2 ✅ | [BKL-180](#bkl-180---debtp2-admincontroller--extraction-formsectionbuilder) | `AdminController` — extraction `FormSectionBuilder` |
| debt P2 ✅ | [BKL-181](#bkl-181----debtp2-admincontroller--extraction-navigationresolver) | `AdminController` — extraction `NavigationResolver` |
| feature P1 ✅ | [BKL-094](#bkl-094---featurep1-ajouter-le-groupement-de-table) | Groupement de table (`groupable()`) |
| bug P1 ✅ | [BKL-175](#bkl-175---bugp1-admindatacollectortest--resourceregistry-final-ne-peut-pas-être-mockée) | `AdminDataCollectorTest` — `ResourceRegistry` final, ne peut pas être mockée |
| bug P2 ✅ | [BKL-176](#bkl-176---bugp2-demo-app--traductions-manquantes-pour-la-section-rh) | Demo app — traductions manquantes pour la section RH |
| bug P2 ✅ | [BKL-178](#bkl-178---bugp2-productresource-demo--sections-et-autocomplete-absents) | `ProductResource` demo — sections et autocomplete absents (régression test) |
| debt P2 ✅ | [BKL-177](#bkl-177---debtp2-test-fonctionnel-pour-switchtab-et-setgroup-dans-resourcelistcomponent) | Test fonctionnel `switchTab` / `setGroup` — régression `#[LiveArg]` |
| debt P1 ✅ | [BKL-165](#bkl-165---debtp1-tests-unitaires-infolist-entries-1216-sans-couverture) | Tests unitaires Infolist entries (12/16 sans couverture) |
| debt P1 ✅ | [BKL-166](#bkl-166---debtp1-tests-unitaires-actions-crud-sans-test-unitaire-dédié) | Tests unitaires Actions CRUD (sans test unitaire dédié) |
| debt P1 ✅ | [BKL-167](#bkl-167---debtp1-vitest-stimulus-controllers-p0--wizard-tabs-modal_action-reactive_form-autocomplete) | Vitest Stimulus P0 — wizard, tabs, modal_action, reactive_form, autocomplete |
| debt P2 ✅ | [BKL-168](#bkl-168---debtp2-vitest-stimulus-controllers-p1--builder-bulk-collection-repeater-slug-dropdown) | Vitest Stimulus P1 — builder, bulk, collection, repeater, slug, dropdown |
| debt P2 ✅ | [BKL-169](#bkl-169---debtp2-vitest-stimulus-controllers-p2--inline_create-modal_crud-notifications-shortcuts-toast-chart) | Vitest Stimulus P2 — inline_create, modal_crud, notifications, shortcuts, toast, chart |
| debt P2 ✅ | [BKL-170](#bkl-170---debtp2-tests-unitaires-form-types-manquants) | Tests unitaires Form types manquants (6/11 sans couverture) |
| debt P2 ✅ | [BKL-171](#bkl-171---debtp2-tests-playwright-edge-cases-et-flows-complexes) | Tests Playwright edge cases et flows complexes |
| debt P3 ✅ | [BKL-172](#bkl-172---debtp3-tests-unitaires-dashboard-widgets-manquants) | Tests unitaires Dashboard widgets manquants (BarChart, LineChart, PieChart) |
| debt P3 ✅ | [BKL-173](#bkl-173---debtp3-tests-unitaires-fields-manquants--keyvaluefield-rangefield-stackedcolumn) | Tests unitaires Fields manquants (KeyValueField, RangeField, StackedColumn) |
| debt P3 ✅ | [BKL-174](#bkl-174---debtp3-tests-unitaires-localecontroller) | Tests unitaires LocaleController |
| feature P3 ✅ | [BKL-125](#bkl-125---featurep3-ajouter-des-layouts-de-colonnes-de-table) | Layouts de colonnes (multi-row, stack, split) |
 ~~review-debt~~ | ~~[BKL-103-debt-02](#bkl-103-debt-02---review-debt-relationmanager--n1-query-sur-edit-et-show)~~ | ~~N+1 query RelationManager sur edit/show~~ ✅ |
| ~~review-debt~~ ✅ | [BKL-103-debt-01](#bkl-103-debt-01---review-debt-edithtmltwig--entityid-vs-entityid-sur-le-bouton-delete-principal) | `entity.id` vs `entityId` sur bouton delete dans `edit.html.twig` |
| ~~review-debt~~ ✅ | [BKL-119-debt-01](#bkl-119---featurep2-permettre-le-placement-headerpage-des-actions-importexport) | Double appel `configureActions()` sur page liste |
| ~~review-debt~~ ✅ | [BKL-129](#bkl-129---review-debt-builderfield-evaluer-passage-a-un-pattern-clone-based-pour-withblockwithallowreorder) | BuilderField — `withBlock` → `addBlock`, `withAllowReorder` → `allowReorder` |
| ~~debt P1~~ ✅ | [BKL-132](#bkl-132---debtp1-admincontroller--extraction-exportservice--importservice-) | AdminController god class — extraction ExportService/ImportService |
| bug P1 ✅ | [BKL-136](#bkl-136---bugp1-denyunauthorizedaction--match-sans-branche-default--unhandledmatcherror-500) | `denyUnauthorizedAction()` — match sans default → 500 |
| bug P1 ✅ | [BKL-152](#bkl-152---bugp2-boutons-modalbulkrow-actions--requiredrole-non-vérifiée-côté-template) | Boutons actions — `requiredRole` non vérifiée côté template |
| ~~feature P1~~ ✅ | [BKL-157](#bkl-157---featurep1-recherche-et-tri-sur-les-relations-jointures-dql) | Recherche et tri sur les relations |
| ~~bug P2~~ ✅ | [BKL-133](#bkl-133---bugp2-sanitizeexportcellvalue--tabulation-et-cr-non-échappés) | `sanitizeExportCellValue` — `\t`/`\r` non échappés |
| bug P2 ✅ | [BKL-134](#bkl-134---bugp2-import--validation-du-type-mime-réel-absente-fgetcsv-sans-longueur-max) | `import()` — MIME non validé, `fgetcsv()` sans longueur |
| ~~bug P2~~ ✅ | [BKL-135](#bkl-135---bugp2-relationnew--addchild-exécuté-sur-get) | `relationNew()` — `add($child)` sur GET |
| bug P2 ✅ | [BKL-137](#bkl-137---bugp2-soft-delete-par-duck-typing--toute-propriété-deletedat-active-la-feature) | Soft-delete duck-typing — toute prop `deletedAt` active la feature |
| bug P2 ✅ | [BKL-138](#bkl-138---bugp2-getlabel--pluralisation-naïve-produit--categorys---companys-) | `getLabel()` — pluralisation naïve |
| bug P2 ✅ | [BKL-139](#bkl-139---bugp2-resolvebadge--avale-tout-throwable-silencieusement) | `resolveBadge()` — avale `\Throwable` silencieusement |
| bug P2 ✅ | [BKL-142](#bkl-142---bugp2-filefieldrendervalue--nom-de-fichier-non-encodé-pour-lurl) | `FileField::renderValue()` — `rawurlencode` manquant |
| bug P2 ✅ | [BKL-143](#bkl-143---bugp2-abstractfilterisempty--tout-array-non-vide-considéré-non-vide-à-tort) | `AbstractFilter::isEmpty()` — arrays mal traités |
| bug P2 ✅ | [BKL-144](#bkl-144---bugp2-booleanfilter--ne-reconnaît-pas-true--on-comme-vraies-valeurs-booléennes) | `BooleanFilter` — `'true'`/`'on'` non reconnus |
| bug P2 ✅ | [BKL-145](#bkl-145---bugp2-tagstypereversetransform--trimnull-deprecated-php-81) | `TagsType::reverseTransform` — `trim(null)` deprecated |
| bug P2 ✅ | [BKL-146](#bkl-146---bugp2-bulkactionexecute--paramètre-resource-ignoré) | `BulkAction::execute()` — `$resource` ignoré |
| bug P2 ✅ | [BKL-147](#bkl-147---bugp2-abstracttablewidgetresolverows--resource-non-enregistrée--retour-silencieux) | `AbstractTableWidget::resolveRows()` — resource absente silencieuse |
| bug P2 ✅ | [BKL-148](#bkl-148---bugp2-navigationlink--interdit-les-urls-relatives-liens-internes-reports) | `NavigationLink` — URLs relatives interdites |
| feature P2 ✅ | [BKL-158](#bkl-158---featurep2-validation-groups-et-formtype-custom-par-resource) | Validation groups / FormType custom |
| bug P3 ✅ | [BKL-140](#bkl-140---bugp3-colorfield--rejette-les-couleurs-4-et-8-chiffres-rgba-rrggbbaa) | `ColorField` — formats 4/8 chiffres rejetés |
| bug P3 ✅ | [BKL-141](#bkl-141---bugp3-generatelabel--acronymes-mal-découpés-apikey---api-key--userid---user-i-d-) | `generateLabel()` — acronymes mal découpés |
| debt P3 ✅ | [BKL-149](#bkl-149---debtp3-slugs-réservés-non-protégés--collision-de-routes-silencieuse) | Slugs réservés — collision de routes silencieuse |
| debt P3 ✅ | [BKL-150](#bkl-150---debtp3-lumine_xlsx_available-figé-à-la-compilation-du-conteneur) | `lumine_xlsx_available` figé à la compilation |
| debt P3 ✅ | [BKL-151](#bkl-151---debtp3-tablehtmltwig--condition-colonne-actions-dupliquée) | `table.html.twig` — condition Actions dupliquée |
| debt P3 ✅ | [BKL-153](#bkl-153---debtp3-conventions-de-factory-hétérogènes--new--make--forenum--forentity) | Conventions factory hétérogènes |
| debt P3 ✅ | [BKL-154](#bkl-154---debtp3-setters-hétérogènes--minmax-vs-setminsetmax--section-sans-with) | Setters hétérogènes |
| debt P3 ✅ | [BKL-155](#bkl-155---debtp3-moneyfieldnumber_format--format-fr-figé-non-locale-aware) | `MoneyField` — format FR figé |
| debt P3 ✅ | [BKL-156](#bkl-156---debtp3-filtercollection--actioncollection--interfaces-countableitérable-incohérentes) | Collections — interfaces `Countable`/itérable incohérentes |
| feature P3 ✅ | [BKL-159](#bkl-159---featurep3-import-csv--mapping-de-colonnes-séparateur-configurable-dry-run) | Import CSV — mapping, séparateur, dry-run |
| feature P3 ✅ | [BKL-160](#bkl-160---featurep3-navigation-précédentsuivant-entre-records-sur-la-page-showedit) | Navigation prev/next entre records |
| feature P3 ✅ | [BKL-161](#bkl-161---featurep3-impersonation-switch_user-dans-le-menu-utilisateur) | Impersonation `switch_user` |
| feature P3 ✅ | [BKL-162](#bkl-162---featurep3-breadcrumb-généralisé--pages-import-relation-form-wizard) | Breadcrumb généralisé |
| feature P2 ✅ | [BKL-163](#bkl-163---featurep2-audit-log--historique-des-modifications-admin) | Audit log / historique des modifications |
| feature P3 ✅ | [BKL-164](#bkl-164---featurep3-datacollector-symfony--panneau-debug-adminbundle) | DataCollector Symfony — panneau debug |
| bug P3 ✅ | [BKL-358](#bkl-358---bugp3-navigationresolvercomputenavigation-ignore-le-tableau-de-bord-courant--la-navigation-dun-dashboard-non-par-défaut-ne-saffiche-jamais) | `computeNavigation()` ne lit que `DashboardRegistry::get()`, le tableau de bord par défaut : le `configureNavigation()` d'un tableau de bord non par défaut ne s'affiche jamais dans la sidebar |
| security P1 ✅ | [BKL-359](#bkl-359---securityp1-admincontrollergetlocalredirectpath-laisse-passer-une-redirection-ouverte-via-un-chemin-en-backslash-ou-à-espace-de-contrôle) | `getLocalRedirectPath()` n'interdit que le préfixe `//` et les retours à la ligne : un `_redirect=/\evil.com` traverse le filtre et devient une URL protocole-relative après édition ou navigation précédent/suivant |
| bug P2 ✅ | [BKL-360](#bkl-360---bugp2-bulkdeleteactionexecute-supprime-par-clé-primaire-alors-que-le-contrôleur-autorise-par-finddataitem--une-resource-à-identifiant-personnalisé-peut-supprimer-un-autre-enregistrement) | `BulkDeleteAction::execute()` supprime par `findOne()` sur la clé primaire, alors que le contrôleur filtre et autorise par `findDataItem()` ; BKL-355 a corrigé cette même faille dans `BulkForceDeleteAction`, pas ici |
| bug P2 ✅ | [BKL-361](#bkl-361---bugp2-admincontrollerrelationdelete-supprime-toujours-définitivement-même-quand-lenfant-est-soft-deletable) | `relationDelete()` appelle toujours `dataProvider->remove()`, même quand la classe enfant supporte le soft delete |
| review-debt P3 ✅ | [BKL-362](#bkl-362---review-debtp3-le-tri-sur-un-sous-champ-de-relation-échappe-à-la-liste-blanche-des-permissions-et-tabgroupbygroupdir-se-perdent-entre-len-tête-de-tri-et-la-pagination) | `buildFilteredQueryBuilder()` ordonne par un sous-champ de relation sans le valider ni vérifier ses permissions ; le lien d'en-tête de tri perd `tab`, la pagination perd `groupBy`/`groupDir` |
| bug P3 ✅ | [BKL-363](#bkl-363---bugp3-la-réplication-ne-duplique-aucun-enregistrement-dune-collection-listée-et-une-relation-onetoone-inverse-non-listée-reçoit-une-arraycollection) | `configureReplicateFields()` ne duplique aucun enregistrement de la collection qu'elle nomme, et une association `OneToOne` inverse non listée reçoit une `ArrayCollection`, une `TypeError` en attente sur une propriété typée |
| doc P4 ✅ | [BKL-364](#bkl-364---docp4-docspublic-apimd-ne-classe-pas-les-actions-restantes-ni-configureactiongroups) | `ForceDeleteAction`, `BulkForceDeleteAction`, `LinkAction`, `ModalSecondaryAction` et `configureActionGroups()` n'ont aucune ligne dans `docs/public-api.md` |
| demo P4 ✅ | [BKL-365](#bkl-365---demop4-aucun-test-playwright-ne-prouve-que-la-barre-dactions-groupées-se-rafraîchit-quand-show-deleted-bascule) | Le correctif de BKL-355 repose sur un morph LiveComponent d'un id changé, prouvé seulement côté serveur ; aucune spec Playwright ne lit le rafraîchissement de la barre d'actions groupées au bascule de `Show deleted` |
| bug P4 ✅ | [BKL-366](#bkl-366---bugp4-les-conditions-réactives-withvisiblewhen--ne-sont-pas-honorées-sur-les-formulaires-de-relation-manager-ni-de-création-inline) | `lumine-reactive-form` n'est monté ni dans `templates/relation/form.html.twig` ni dans `templates/resource/inline_create_form.html.twig` : `withVisibleWhen()`, `withDisabledWhen()`, `withRequiredWhen()` et `withComputedFrom()` n'y ont aucun effet |
| bug P2 ✅ | [BKL-367](#bkl-367---bugp2-la-cellule-dagger-symfony-64--php-83--orm-217-est-rouge-sur-main) | La cellule Dagger Symfony 6.4 / PHP 8.3 / ORM ^2.17 répond 404 sur `AdminControllerReorderTest::testEditPrevNextWithoutSortFollowsReorderField` ; verte sur la stack Compose (Symfony 8.1) — écart masqué par la CI suspendue, bloque BKL-270 |
| bug P2 ✅ | [BKL-368](#bkl-368---bugp2-le-formulaire-dédition-dune-relation-répond-500-dès-quun-relationfield-cible-une-entité-sans-choice_label-explicite) | `RelationField::forEntity()` transmet `'__toString'` comme chemin de propriété à `choice_label`, que `PropertyAccessor` ne sait pas lire même sur une classe qui implémente `__toString()` : `NoSuchPropertyException` (500) |
| security P3 ✅ | [BKL-369](#bkl-369---securityp3-reactiveformcontrollercompute-ne-vérifie-que-guard_role-pas-la-permission-de-la-resource-ou-de-la-relation-ciblée) | `ReactiveFormController::compute()` ne vérifie que `guard_role`, jamais la permission de création/édition de la resource ou de la relation ciblée (le filtrage par champ, lui, est déjà correct) |
| bug P3 ✅ | [BKL-370](#bkl-370---bugp3-un-tableentry-dinfolist-lit-la-collection-brute-et-montre-un-enfant-soft-deleted) | `TableEntry` rend la collection brute sans filtrer un enfant soft-deleted : l'infolist « Comments » d'`Article` montre un commentaire déjà masqué par BKL-361 dans les tableaux de relation |
| design P3 ✅ | [BKL-371](#bkl-371---designp3-le-handler-dun-bulkaction-personnalisé-ne-reçoit-pas-la-resource-et-ne-peut-pas-résoudre-ses-ids-par-finddataitem) | Le handler d'un `BulkAction` personnalisé ne reçoit que `$ids` et `$dataProvider`, jamais la resource : il ne peut pas résoudre par `findDataItem()`, la faille que BKL-355/BKL-360 ont corrigée dans les actions intégrées |
| bug P4 ✅ | [BKL-372](#bkl-372---bugp4-un-lien-navigationdashboard-nest-filtré-que-par-sa-propre-permission-jamais-par-le-requiredrole-du-tableau-de-bord-ciblé) | Un lien `NavigationDashboard` n'est filtré que par sa propre permission, jamais par `getRequiredRole()` du tableau de bord ciblé : un utilisateur sans le rôle voit un lien qui répond 403 |
| bug P4 ✅ | [BKL-373](#bkl-373---bugp4-répliquer-un-enregistrement-avec-une-onetoone-owning-garde-la-référence-et-viole-la-contrainte-dunicité) | `createReplicateCopy()` ne traite que les associations inverses : une `OneToOne` owning garde sa référence et viole sa contrainte d'unicité à la persistance du clone |
| bug P4 ✅ | [BKL-374](#bkl-374---bugp4-le-repli-sur-le-referer-de-localecontroller-naccepte-jamais-un-vrai-referer-de-navigateur) | Le repli sur le Referer de `LocaleController` ne peut jamais accepter un vrai Referer de navigateur, toujours une URL absolue que `LocalRedirectPath::sanitize()` rejette : code mort en pratique |
| doc P4 ✅ | [BKL-375](#bkl-375---docp4-trois-lacunes-de-documentation-relevées-aux-revues-du-run--actions-non-classées--three-item-types--et-reactiveformcontroller-décrit-comme-un-rechargement-turbo-frame) | `docs/actions.md` omet quatre classes/méthodes d'action, `docs/configuration.md`/le site omettent `NavigationDashboard`, `ARCHITECTURE.md` décrit `ReactiveFormController` comme un rechargement Turbo Frame alors que c'est un endpoint JSON |
| bug P4 ✅ | [BKL-376](#bkl-376---bugp4-les-libellés-des-actions-groupées-intégrées-saffichent-bruts-hors-du-domaine-de-traduction-du-bundle) | `bulkAction.label\|trans` sans domaine affiche la clé brute d'une action groupée intégrée sur la barre et dans la modale de confirmation, alors que la clé vit dans le domaine `LumineAdminBundle` |
| security P3 ✅ | [BKL-377](#bkl-377---securityp3-inlinecreatecontrollerdenyinlinecreateaccess-ne-vérifie-ni-createactionrequirerole-ni-la-création-conditionnelle) | `InlineCreateController::denyInlineCreateAccess()` vérifie `LUMINE_ADMIN_CREATE`, `canCreate()` et qu'une action `create` est configurée, mais ni `CreateAction::requireRole()` ni la création conditionnelle (`ConditionalActionInterface`) qu'`AdminController::denyUnauthorizedAction()` applique |
| security P3 ✅ | [BKL-378](#bkl-378---securityp3-navigationresolvercache-nest-jamais-réinitialisé-entre-requêtes-sous-un-runtime-worker) | `NavigationResolver::$cache` vit sur le service partagé sans `ResetInterface` ni tag `kernel.reset` : sous un runtime worker, la sidebar déjà filtrée du premier utilisateur est servie aux requêtes suivantes du même worker |
| bug P4 ✅ | [BKL-379](#bkl-379---bugp4-avant-flush-le-clone-et-loriginal-dune-réplication-partagent-la-même-persistentcollection-owning-manytomany) | Jusqu'au flush, le clone et l'original d'une réplication partagent la même instance `PersistentCollection` d'une association `ManyToMany` owning (clone superficiel PHP) : un écouteur `BeforeReplicate` qui mute la collection du clone mute aussi celle de l'original |
| bug P4 ✅ | [BKL-380](#bkl-380---bugp4-un-createaction-en-actionplacementheader-reste-rendu-inline-visiblewhendisabledwhen-ignorés) | Un `CreateAction` placé en `ActionPlacement::Header` est exclu de `ResourceListComponent::getPageActionStates()`, mais `ResourceList.html.twig` retombe alors sur `{visible: true, disabled: false}` et le bouton « New » reste rendu inline, `visibleWhen()`/`disabledWhen()` ignorés |
| demo P4 | [BKL-381](#bkl-381---demop4-aucune-spec-playwright-ne-lit-le-libellé-rendu-des-actions-groupées-intégrées) | Aucune spec Playwright ne lit le libellé rendu des actions groupées intégrées ; volet restant de BKL-376, livré côté bundle mais pas côté app |
| bug P4 ✅ | [BKL-382](#bkl-382---bugp4-repeatableentry-ne-filtre-pas-un-enfant-soft-deleted-contrairement-à-tableentry) | `RepeatableEntry` passe par le même chemin `InfolistRenderer::buildRows()` que `TableEntry`, mais BKL-370 ne filtre un enfant soft-deleted que pour le type `table` : un `RepeatableEntry` mappé sur une collection d'entités montrerait un enfant soft-deleted |
| security P3 ✅ | [BKL-383](#bkl-383---securityp3-la-réplication-crée-un-enregistrement-sans-jamais-évaluer-createactionrequirerole-ses-conditions-ni-cancreate) | `AdminController::replicate()` est gardé par le rôle et la condition de l'action `replicate` et par la permission `Replicate`, que `ResourcePermissionVoter` rattache à `canEdit()` : la réplication ne vérifie ni `CreateAction::requireRole()`, ni ses conditions, ni `canCreate()` — par conception ou faille, à arbitrer |
| security P4 ✅ | [BKL-384](#bkl-384---securityp4-la-création-dans-un-relation-manager-névalue-pas-visiblewhendisabledwhen-de-son-createaction) | `denyUnauthorizedRelationAction()` ne vérifie que la permission d'édition du parent, l'action et son rôle : `visibleWhen()`/`disabledWhen()` du `CreateAction` d'un relation manager sont ignorés à la création |
| bug P4 ✅ | [BKL-385](#bkl-385---bugp4-le-bloc-den-tête-de-la-liste-ne-teste-que-requiredrole-avant-dafficher-un-export-ou-un-import--visiblewhendisabledwhen-sont-ignorés) | Le bloc d'en-tête de `templates/resource/list.html.twig` ne teste que `requiredRole` avant d'afficher un export ou un import placé en Header : `visibleWhen()`/`disabledWhen()` sont ignorés côté interface, le contrôleur refusant en 403 |
| ux P4 ✅ | [BKL-386](#bkl-386---uxp4-le-bouton----de-création-inline-saffiche-sans-test-de-permission-et-mène-à-un-403-dans-la-modale) | Le bouton « + » de création inline de `FieldRow.html.twig` s'affiche dès que `withAllowCreate()` est posé, sans test de permission : depuis BKL-377, un utilisateur refusé l'ouvre et reçoit un 403 dans la modale |
| bug P4 ✅ | [BKL-387](#bkl-387---bugp4-dataproviderregistrydirty-nest-vidé-que-par-flush--une-requête-qui-lève-avant-le-flush-le-laisse-à-la-requête-suivante-dun-runtime-worker) | `DataProviderRegistry::$dirty` n'est vidé que par `flush()` et le service n'a ni `ResetInterface` ni tag `kernel.reset` : une requête qui lève avant le flush laisse son état à la requête suivante d'un runtime worker |
| doc P4 review-debt ✅ | [BKL-388](#bkl-388---docp4-review-debt-des-exemples-de-la-documentation-typent-encore-un-argument-entitymanagerinterface-que-le-bundle-ne-passe-pas) | Des exemples de `extending.md`, `resources.md`, `security.md`, `actions.md`, `relations.md` et des deux `ARCHITECTURE.md` typent encore un `EntityManagerInterface` que le bundle ne passe pas : `findDataCollection()`, `findDataItem()`, handlers de modale et d'import, `getRelatedEntityClass()` |
| ux P4 ✅ | [BKL-389](#bkl-389---uxp4-les-relation-managers-ne-masquent-aucune-action-dont-visiblewhendisabledwhen-refuse--les-boutons-restent-rendus) | Les gabarits des relation managers ne testent que `actions.has(...)` : les requêtes directes répondent 403 depuis BKL-384, mais les boutons restent rendus |
| doc P4 ✅ | [BKL-390](#bkl-390---docp4-docsinternalmaintainer-auditmd-affirme-encore-que-finddatacollection-exige-lalias-e) | `docs/internal/maintainer-audit.md:106` affirme que `findDataCollection()` exige l'alias `e` et que la liste, la recherche, le tri et les filtres le supposent ; c'est faux depuis la détection de l'alias racine |
| test P4 review-debt ✅ | [BKL-391](#bkl-391---testp4-review-debt-la-branche-de-inlinecreateaccessdenialreason-qui-refuse-sur-un-rôle-de-cancreate-que-lutilisateur-na-pas-nest-jamais-atteinte-par-la-matrice-fonctionnelle) | La branche de `InlineCreateAccess::denialReason()` qui refuse sur un rôle renvoyé par `canCreate()` n'est jamais atteinte : le votant refuse avant, et la supprimer laisse la suite verte |
| bug P4 ✅ | [BKL-392](#bkl-392---bugp4-abstractresourcesoftdelete-et-restore-réfléchissent-la-classe-dexécution--un-proxy-doctrine-ne-voit-pas-un-deletedat-privé-du-parent) | `softDelete()` et `restore()` réfléchissent la classe d'exécution, `isEntityDeleted()` celle de `getEntityClass()` : avec un `deletedAt` privé, un proxy Doctrine lève une `ReflectionException` |
| bug P4 ✅ | [BKL-393](#bkl-393---bugp4-abstractresourcegetentityidentifier-renvoie-getid-sans-conversion--un-identifiant-uuidulid-lève-une-typeerror) | `getEntityIdentifier()` est typé `string|int` et renvoie `getId()` sans conversion : un identifiant `Uuid`/`Ulid` lève une `TypeError` sur show, edit, autocomplétion, journal d'audit et précédent/suivant |
| bug P4 ✅ | [BKL-394](#bkl-394---bugp4-la-recherche-de-liste-ne-pose-aucune-clause-escape--léchappement-de-likepattern-ne-tient-que-là-où-le-défaut-est-lantislash) | La recherche de liste construit un `LIKE` sans clause `ESCAPE` : l'échappement de `LikePattern::contains()` ne tient que sur PostgreSQL et MySQL, une recherche contenant `%`, `_` ou `\` ne trouve rien sur SQLite et SQL Server |
| review-debt P4 ✅ | [BKL-395](#bkl-395---review-debtp4-inlinecreateaccessdenialreason-contrôle-le-rôle-de-cancreate-la-page-de-création-ne-le-fait-pas) | **Arbitrage requis.** `InlineCreateAccess::denialReason()` contrôle le rôle renvoyé par `canCreate()`, la page de création ne s'appuie que sur le votant : un utilisateur sans ce rôle peut créer par `/new` alors que le « + » inline est masqué |
| doc P4 ✅ | [BKL-396](#bkl-396---docp4-dautres-affirmations-périmées-de-docsinternalmaintainer-auditmd-laissées-hors-du-périmètre-de-bkl-390) | Autres affirmations périmées de `docs/internal/maintainer-audit.md` : `bin/agent-check` décrit comme vide, matrice CI, validation de `GlobalSearchComponent`, doublons de slug de `ResourceRegistry`, nombre de fichiers de test |
| doc P3 ✅ | [BKL-397](#bkl-397---docp3-les-pages-publiques-annoncent-une-pile-et-une-compatibilité-périmées) | Les pages publiques annoncent une pile et une compatibilité périmées : « Symfony 6.4 \| 7.x » et « EN + FR translations bundled » dans `README.md`, Alpine.js encore cité par `index.mdx` et `fields.md` du site |
| doc P4 ✅ | [BKL-398](#bkl-398---docp4-docsconfigurationmd-affirme-quaucune-locale-livrée-nest-de-droite-à-gauche-or-ar-est-livrée) | `docs/configuration.md:195` affirme qu'aucune locale livrée n'est de droite à gauche, or `ar` est livrée et figure dans la valeur par défaut de `rtl_locales` |
| doc P4 ✅ | [BKL-399](#bkl-399---docp4-importactionwithcolumnmapping-et-abstractresourcegetfilterlayout-ne-figurent-dans-aucune-page-de-référence) | `ImportAction::withColumnMapping()` et `AbstractResource::getFilterLayout()` / `FilterLayout` ne figurent dans aucune page de référence de la documentation |
| doc P4 ✅ | [BKL-400](#bkl-400---docp4-release_checklistmd-renvoie-à-un-agentsmd-absent-du-dépôt) | `RELEASE_CHECKLIST.md:5` renvoie à un `AGENTS.md` absent du dépôt |
| doc P4 ✅ | [BKL-401](#bkl-401---docp4-les-exemples-de-fragment-like-de-la-documentation-ne-correspondent-pas-au-sql-généré) | Les exemples de fragment `LIKE` de `docs/fields.md`, du site et de `docs/filters.md` ne correspondent pas au SQL généré par `DoctrineDataQuery` depuis BKL-394 |
| bug P3 | [BKL-402](#bkl-402---bugp3-importservice-ne-retire-pas-le-bom-utf-8-que-lexport-csv-du-bundle-écrit--avec-withcolumnmapping-la-première-colonne-mappée-ne-correspond-jamais) | `ImportService` ne retire pas le BOM UTF-8 que l'export CSV du bundle écrit : avec `withColumnMapping()`, l'en-tête de la première colonne vaut `"\u{FEFF}Nom"` et sa clé mappée est absente de chaque ligne, sans erreur |
| review-debt P4 | [BKL-403](#bkl-403---review-debtp4-la-docblock-de-importactionwithcolumnmapping-promet-un--auto-mapping--que-importservice-refuse--la-branche-auto-de-buildrowresolver-est-morte) | **Arbitrage requis.** La docblock de `ImportAction::withColumnMapping()` promet un « auto mapping » que `ImportService` refuse : la branche Auto de `buildRowResolver()` est inatteignable et le message d'erreur ne dit pas qu'un mapping seul suffit |
| doc P4 | [BKL-404](#bkl-404---docp4-importactionwithseparator-withdryrun-et-getchunksize-ne-sont-documentés-nulle-part-et-le-site-na-aucune-page-dimport) | `ImportAction::withSeparator()`, `withDryRun()` et `getChunkSize()` ne sont documentés nulle part, et le site n'a aucune page d'import |
| doc P4 | [BKL-405](#bkl-405---docp4-docspublic-apimd-ne-classe-pas-ternaryfilter-pourtant-documenté-dans-docsfiltersmd) | `docs/public-api.md` ne classe pas `TernaryFilter`, pourtant documenté et recommandé par `docs/filters.md:96-109` |
| doc P4 | [BKL-406](#bkl-406---docp4-les-arborescences-architecturemd-et-architectureenmd-décrivent-encore-filterinterface-par-applytoquerybuilder--et-importaction-sans-le-mapping) | Les arborescences `ARCHITECTURE.md` et `ARCHITECTURE.en.md` décrivent encore `FilterInterface` par `applyTo(QueryBuilder, …)`, alors que la méthode est `apply(DataQueryInterface, …)`, et `ImportAction` sans `withColumnMapping()` |
| bug P3 | [BKL-407](#bkl-407---bugp3-un-filtre-sur-un-chemin-pointé-est-ignoré-sans-erreur-quand-son-premier-segment-nest-pas-une-association-et-un-chemin-à-deux-relations-produit-un-dql-invalide) | Un filtre dont le champ est un chemin pointé est ignoré sans erreur quand le premier segment n'est pas une association (embeddable, faute de frappe), et `author.company.name` devient `rel_author.company.name`, un DQL invalide |

## Statut actuel

Le bundle expose deja une surface fonctionnelle large :

- ressources admin auto-decouvertes via `AbstractResource`;
- CRUD genere, detail, restauration soft delete, export CSV/XLSX, import CSV;
- liste reactive LiveComponent avec recherche, tri, pagination, filtres, suppression douce;
- recherche globale LiveComponent;
- actions CRUD, row actions, bulk actions, modal actions;
- champs riches, champs relationnels, layout Section/Tabs/Wizard;
- relation managers;
- dashboards et widgets dynamiques;
- navigation configurable avec groupes, liens et badges;
- demo app Symfony utilisant les principales fonctionnalites;
- tests unitaires, composants LiveComponent et fonctionnels.

Le risque principal est la discipline de release : documentation incomplete, backlog historique incoherent, absence de gate statique visible et politique d'API publique a clarifier.

## P0 - Bloquants release

### BKL-001 - Implementer `bin/agent-check`

Statut : fait

Livre :

- executable shell non interactif;
- utilise Docker pour Composer, Symfony Console et PHPUnit;
- valide le `composer.json` racine et celui de l'app de demo;
- lance les tests via l'app de demo;
- lint le container, les templates bundle/demo et les YAML bundle/demo;
- retourne un code non-zero au premier echec.

Prerequis : les conteneurs Docker doivent etre demarres (`docker compose up -d` ou `make up`).

### BKL-002 - Reconciler README, docs et `composer.json`

Statut : fait

Livre :

- requirements coherents entre README, docs et Composer;
- separation claire entre dependances du bundle, dependances de l'app consommatrice et dependances optionnelles;
- `phpoffice/phpspreadsheet` declare comme suggestion Composer pour l'export XLSX;
- route table a jour avec import, restore, relation managers et modal actions;
- exemples et skeleton maker synchronises avec le namespace public actuel.

Reste suivi par BKL-010 a BKL-017 : pages de reference dediees pour les APIs publiques avancees.

### BKL-003 - Declarer la politique d'API publique

Statut : fait

Livre :

- `docs/public-api.md` documente les points d'extension stables : `AbstractResource`, fields, filters, actions, dashboards, navigation, relation managers et soft delete;
- les classes internes non promises en BC sont explicitees;
- la stabilite des noms de routes, templates et blocs Twig est clarifiee;
- la politique de BC pour les methodes publiques/protegees est definie;
- la convention Doctrine alias `e` et la limite actuelle aux IDs numeriques generes sont documentees.

### BKL-004 - Ajouter un gate de qualite statique

Statut : fait

Livre :

- PHPStan choisi comme gate statique, avec niveau cible progressif `level: 0`;
- configuration racine `phpstan.neon` couvrant le bundle, les tests et l'app de demo;
- integration dans `bin/agent-check`, CI et script Composer `analyze` de l'app;
- exclusions limitees aux integrations optionnelles non installees dans l'app de demo : PhpSpreadsheet et VichUploaderBundle.

### BKL-005 - Supprimer Alpine.js (DEC-006 accepted 2026-06-08)

Statut : decide — migration vers Stimulus (voir DEC-006 dans DECISIONS.md)

Sous-taches :

- [x] BKL-005-1 — lumine-toast controller (flash_messages) — DONE feat/b5-01
  - Implemented: lumine_toast_controller.js (Stimulus), flash_messages.html.twig rewritten, flash include moved before </body>
- [x] BKL-005-2 — lumine-confirm-modal controller (confirm_delete_modal + dispatchers edit/show/table) — DONE feat/bkl-005-2
  - Implemented: lumine_confirm_modal_controller.js (Stimulus, native <dialog>, enterFrom/enterTo classes, prefers-reduced-motion guard), confirm_delete_modal.html.twig rewritten (ARIA), 4 Alpine @click dispatchers migrated to data-action params
- [x] BKL-005-2-debt — lumine-confirm-modal: add leave/exit CSS transition on dialog close [review-debt]
  - Implemented: #leaveTransition() / #finishLeave() with prefers-reduced-motion guard, e.target guard on transitionend, re-entrancy flag; Escape key intercepted via native cancel event
- [x] BKL-005-3 — lumine-layout controller (dark mode + sidebar mobile, layout.html.twig + sidebar.html.twig) — DONE feat/bkl-005-3-lumine-layout-controller
- [x] BKL-005-4 — lumine-collapsible controller (_section.html.twig collapsible)
  - Implemented: lumine_collapsible_controller.js (Stimulus), _section.html.twig collapsible branch rewritten (no Alpine.js)
- [x] BKL-005-4-debt — lumine-collapsible: add functional test asserting data-controller="lumine-collapsible" rendered when section.isCollapsible() = true [review-debt]
  - Implemented: functional tests testCollapsibleSectionRendersDataController and testNonCollapsibleSectionOmitsDataController added; Classification section marked collapsible in demo ProductResource
- [x] BKL-005-6-debt — lumine-collapsible: fix transition value default mismatch (JS default 300 vs template 200) and add e.target guard on transitionend handler [review-debt]
  - Implemented: Stimulus default aligned to 200ms and transitionend cleanup guarded to the icon target.
- [x] BKL-005-5 — Retirer la balise `<script>` Alpine de layout.html.twig
  - Implemented: removed `alpinejs` entry from app/importmap.php — zero Alpine usage remaining

## P1 - Documentation publique manquante

### BKL-010 - Creer `docs/resources.md`

Statut : fait

Livre :

- `docs/resources.md` documente le cycle de vie d'une resource;
- les methodes obligatoires `getEntityClass()`, `configureFields()` et `configureActions()` sont couvertes;
- les hooks optionnels sont documentes : filters, bulk actions, row actions, modal actions, relation managers et global search;
- les permissions resource-level et record-level sont explicitees;
- `findDataCollection()` documente la limitation actuelle autour de l'alias Doctrine `e`, sans en faire un objectif d'API durable;
- `findDataItem()` documente la limite actuelle des routes generees aux IDs numeriques;
- README reference la nouvelle page de documentation.

### BKL-011 - Creer `docs/actions.md`

Statut : fait

Livre :

- `CreateAction`, `ShowAction`, `EditAction`, `DeleteAction`;
- `ExportAction` CSV/XLSX et dependance optionnelle PhpSpreadsheet;
- `ImportAction` CSV, colonnes, handler, erreurs;
- `BulkAction` et `BulkDeleteAction`;
- `RowAction`;
- `ModalAction`, formulaire, roles, erreurs.
- README reference la nouvelle page de documentation.

### BKL-012 - Creer `docs/filters.md`

Statut : fait

Livre :

- `TextFilter`, `BooleanFilter`, `DateRangeFilter`, `NumberRangeFilter`, `EntityFilter`, `SelectFilter`;
- etat URL LiveComponent;
- filtres multiples;
- enum/select;
- limites des champs relationnels et champs non-string.
- README reference la nouvelle page de documentation.

### BKL-013 - Creer `docs/layouts.md`

Statut : fait

Livre :

- `Section`, `Tabs`, `Wizard`;
- comportement formulaire/detail;
- persistance par hash;
- affichage des erreurs de validation;
- limites UX connues.

### BKL-014 - Creer `docs/relations.md`

Statut : fait

Livre :

- `RelationField` many-to-one/many-to-many/read-only;
- `OneToManyField`;
- relation managers;
- routes relationnelles;
- contraintes d'association et ownership check.
- README reference la nouvelle page de documentation.

### BKL-015 - Creer `docs/dashboard.md`

Statut : fait

Livre :

- `AbstractDashboard`;
- widgets stats, pie, line, bar, table;
- callbacks dynamiques resolus avec Doctrine;
- navigation groups, links, separators;
- badges de navigation.
- README reference la nouvelle page de documentation.

### BKL-016 - Creer `docs/security.md`

Statut : fait

Livre :

- `lumine_admin.security.guard_role`;
- roles par action;
- hooks `canCreate/Edit/Delete/Show`;
- hooks record-level;
- comportement export/import/modal actions;
- champs hidden/read-only : UX vs securite.
- README reference la nouvelle page de documentation.

### BKL-017 - Creer `docs/assets.md`

Statut : fait

Livre :

- `docs/assets.md` documente Tailwind v4 `@source`;
- integration AssetMapper/importmap et entrypoint `{{ importmap('app') }}`;
- controllers Stimulus fournis et responsabilites;
- requirements Symfony UX LiveComponent et auto-import CSS;
- Chart.js via importmap pour les widgets dashboard;
- absence d'Alpine.js comme dependance publique selon DEC-006/BKL-005;
- references Alpine.js residuelles retirees de `docs/fields.md`.

## P1 - Tests et robustesse

### BKL-020 - Tester la configuration du bundle

Statut : fait

Livre :

- defaults de `lumine_admin`;
- valeurs personnalisees;
- injection des parametres;
- prepend translator/assets/twig/stimulus.

### BKL-021 - Tester le route loader

Statut : fait

Livre :

- noms de routes;
- chemins avec prefix custom;
- methodes HTTP;
- contraintes ID;
- coherence avec la documentation `docs/configuration.md`.

### BKL-022 - Faire echouer les slugs dupliques

Statut : fait

Constat : `ResourceRegistry` ecrase silencieusement une resource si deux resources ont le meme slug.

Livre :

- exception explicite;
- test unitaire;
- message indiquant les classes en conflit.

### BKL-023 - Couvrir import/export

Statut : fait

Livre :

- permissions export : action configuree, `canShow()` et `ExportAction::requireRole()`;
- formats autorises par `ExportAction::withFormats()`;
- comportement sans PhpSpreadsheet;
- protection injection CSV/XLSX pour `=`, `+`, `-`, `@`;
- import success, erreurs ligne, erreurs batch, erreurs final flush et colonnes/handler manquants;
- fixtures de resources import/export chargees uniquement en environnement `test`.

### BKL-024 - Couvrir modal actions

Statut : fait

Livre :

- action inconnue;
- role requis;
- validation invalide;
- exception domaine;
- succes et flush;
- interaction avec permissions record-level selon decision documentee.

### BKL-025 - Couvrir relation managers

Statut : fait

Livre :

- create/edit/delete relationnel;
- ownership check;
- CSRF delete;
- mapped-by non expose;
- erreurs de configuration.

### BKL-026 - Couvrir global search

Statut : fait

Livre :

- resources non searchable ignorees (deja couvert) ;
- permissions `canShow` : test `testCanShowFalseExcludesResource` ;
- soft delete exclu : test `testSoftDeletedArticleExcludedFromGlobalSearch` ;
- champs invalides : validation eager via `ClassMetadata` dans `GlobalSearchComponent::getResults()`, levee d'`InvalidArgumentException` avec liste des champs invalides ; test `testInvalidFieldThrowsInvalidArgumentException`.
- bugfix : `$qb->where($orX)` → `$qb->andWhere($orX)` pour ne pas ecraser le filtre soft-delete.

### BKL-027 - Ne plus imposer l'alias Doctrine `e`

Statut : fait

Constat : `AbstractResource::findDataCollection()` documente actuellement l'obligation de retourner un `QueryBuilder` dont l'alias racine est `e`. C'est pratique pour le bundle, mais ce n'est pas une convention Doctrine officielle et cela surprend les applications qui utilisent des alias metier (`product`, `user`, etc.).

Attendu :

- detecter l'alias racine via `QueryBuilder::getRootAliases()` apres appel a `findDataCollection()`;
- utiliser l'alias detecte pour search, sort, soft delete, count et export au lieu de coder `e` en dur;
- adapter les filtres integres pour utiliser l'alias racine detecte par defaut;
- supprimer l'obligation publique d'utiliser l'alias `e` et documenter que tout alias racine Doctrine valide est accepte;
- lever une exception explicite si aucun alias racine exploitable n'est disponible;
- ajouter des tests avec une resource custom retournant un alias autre que `e`;
- mettre a jour `docs/public-api.md` et `docs/resources.md` quand cette derniere existe.

Livre : detection de l'alias racine via `getRootAliases()` dans `buildFilteredQueryBuilder()` et `getTotal()` ; exception `\\LogicException` si aucun alias disponible ; propagation aux filtres avec garde `getAlias() === 'e'` ; resource `CustomAliasProductResource` + 4 tests composant + 1 test unitaire \\LogicException ; docs `public-api.md` et `resources.md` mises a jour.

### BKL-028 - Ajouter une suite de tests JS Stimulus

Statut : fait

Constat : `BKL-005-6-debt` corrige un comportement interne de `lumine-collapsible` (`transitionend` et valeur Stimulus par defaut), mais la suite actuelle couvre seulement le rendu fonctionnel PHP/Twig du controller. Aucun outil de test JS leger n'est encore configure pour verifier les controllers Stimulus isoles.

Attendu :

- ajouter un setup minimal Vitest + JSDOM pour les controllers Stimulus fournis par le bundle;
- exposer un script non interactif pour lancer ces tests depuis Docker;
- integrer ce script dans `bin/agent-check` uniquement si le cout CI reste faible et stable;
- ajouter un test `lumine_collapsible_controller` qui verifie le default `transition` a 200ms;
- ajouter un test qui verifie que le cleanup `transitionend` ignore les evenements dont `event.target` n'est pas l'icone cible;
- documenter brievement dans le workflow mainteneur comment lancer les tests JS;
- ne pas introduire Playwright pour ce besoin : le test attendu porte sur une logique Stimulus isolee, pas sur un workflow navigateur complet.

Livre :

- `package.json` racine avec devDependencies vitest, jsdom, @hotwired/stimulus;
- `vitest.config.js` a la racine avec environment jsdom et include `tests/js/**/*.test.js`;
- `bin/test-js` non interactif, skip gracieux si npm absent;
- `bin/agent-check` appelle `bin/test-js` apres les lints PHP;
- `tests/js/lumine_collapsible_controller.test.js` avec deux tests : default transition=200 et guard e.target sur transitionend;
- section "Running JS tests" ajoutee dans CONTRIBUTING.md.

### BKL-027-1-debt - Filter alias mutation immutable [review-debt]

Statut : fait

Constat : `buildFilteredQueryBuilder()` appelle `$filter->setAlias($alias)` directement sur l'instance retournee par `configureFilters()`. Aujourd'hui sans risque car toutes les implementations connues de `configureFilters()` retournent une `FilterCollection` fraiche a chaque appel. Mais rien dans le contrat de `FilterInterface`/`AbstractFilter` n'empeche une resource de mettre en cache sa `FilterCollection` comme propriete, ce qui causerait une mutation permanente de l'alias.

Attendu :
- introduire un mecanisme d'application de l'alias sans mutation (ex. cloner le filtre, passer l'alias en parametre a `apply()`, ou ajouter un contrat explicite interdisant le cache de `FilterCollection` dans la doc publique).

Implémentation : ajout de `AbstractFilter::withAlias(): static` (clone-based) + usage dans `buildFilteredQueryBuilder()` ; `setAlias()` conservé.

### BKL-027-2-debt - withField() mutating vs with* naming convention [review-debt]

Statut : [x] livré feat/BKL-027-2-debt-withfield-immutable

Constat : `withField()` dans `AbstractFilter` utilise le préfixe `with*` (convention immutable) mais mute `$this` et retourne `$this`. Depuis l'ajout de `withAlias()` (clone-based), l'incohérence est visible : un appelant peut supposer que `withField()` retourne aussi un clone.

Attendu :
- Soit renommer `withField()` en `setField()` pour aligner sur la convention mutable.
- Soit rendre `withField()` immutable par clone, comme `withAlias()`.

Implémentation : `withField()` rendu immutable via clone (même pattern que `withAlias()`). Deux tests d'immutabilité ajoutés dans `AbstractFilterTest`.

## P2 - Clarifications produit et DX

### BKL-030 - Support IDs string/UUID ou documentation de non-support

Statut : fait

Constat : `findDataItem()` accepte `int|string`, mais plusieurs routes imposent `\d+`.

Implémenté : remplacement de tous les requirements `\d+` par `[^/]+` dans `AdminRouteLoader`; signatures `int|string $id` uniformisées dans `AdminController`; documentation mise à jour.

### BKL-031 - Clarifier l'autorisation d'export

Statut : fait

Constat : export reutilise `canShow()`.

Decision : `canShow()` est la permission de lecture resource-level reutilisee par l'export. Un hook dedie `canExport()` reste une evolution future possible si un besoin concret apparait.

Livre :

- DEC-013 acceptee;
- documentation existante synchronisee dans `docs/security.md`, `docs/actions.md` et `docs/resources.md`;
- tests existants couvrant `canShow()` et `ExportAction::requireRole()` conserves.

### BKL-032 - Clarifier l'autorisation des modal actions

Statut : fait

Constat : les modal actions verifient le guard global et le role de la modal action, mais pas les hooks record-level edit/show/delete.

Decision : les modal actions sont des permissions autonomes tant qu'une API d'intention (`read`, `write`, `delete`) n'existe pas.

Livre :

- DEC-014 acceptee;
- documentation existante synchronisee dans `docs/security.md`, `docs/actions.md` et `docs/resources.md`;
- test existant `testModalActionSuccessFlushesWithoutRecordLevelPermissionCheck()` conserve pour figer le comportement actuel.
- Resolu dans BKL-062 : canEditRecord() par defaut + skipRecordPermissionCheck() opt-out.

### BKL-033 - Declarer les dependances optionnelles Composer

Statut : fait

Attendu :

- fait : `phpoffice/phpspreadsheet` est declare en `suggest` pour l'export XLSX;
- documenter Chart.js/importmap cote app;
- documenter Tailwind/AssetMapper/Stimulus/LiveComponent dans `docs/assets.md`.

### BKL-034 - Nettoyer la navigation de demo

Statut : [x] livré feat/BKL-034-clean-demo-navigation

Constat : `OrderResource` est ajoute dans deux groupes de navigation (`Commandes` et `Commerce`). Le code deduplique, mais l'exemple est ambigu.

Attendu :

- un seul groupe responsable;
- demo plus lisible comme reference.

Implémentation : suppression du groupe `Commerce` dupliqué dans `AppDashboard::configureNavigation()` — `OrderResource` reste uniquement dans `Commandes`.

## P2 - Demo app comme contrat d'integration complet

### BKL-050 - Ajouter une matrice de couverture demo

Statut : fait

Constat : la demo est riche mais il n'existe pas de source de verite qui relie chaque capacite publique du bundle a une ressource, un widget, une configuration ou un test de l'app de demo. Sans matrice, on peut facilement croire qu'une famille est couverte alors que certaines options publiques ne le sont pas.

Attendu :

- creer une matrice maintenue listant les capacites publiques du bundle et leur preuve dans l'app de demo;
- distinguer `represente visuellement`, `represente par workflow`, `represente par configuration` et `non representable dans l'UI`;
- pointer vers les classes demo concernees et les tests de smoke quand ils existent;
- echouer la revue d'une nouvelle capacite publique si elle n'est pas ajoutee a la matrice ou explicitement justifiee comme non-demo.

Livre :

- `docs/demo-coverage.md` cree comme source maintenue de couverture demo;
- capacites classees entre representation visuelle, workflow, configuration et non-representable UI;
- preuves reliees aux resources, widgets, configuration et tests demo existants;
- gaps BKL-051 a BKL-060 references comme suivi explicite.

### BKL-051 - Completer la couverture demo des champs et options de champs

Statut : fait

Constat : la demo couvre la plupart des types de champs, mais plusieurs capacites publiques ne sont pas exercees :

- `CollectionField`;
- `onlyOnDetail()`;
- `hideWhen()`;
- `badge()` generique sur champ non enum;
- `color(Closure)` pour couleur dynamique;
- `ChoiceField::expanded()` et `ChoiceField::multiple()`;
- `RelationField::expanded()` et `RelationField::setChoiceLabel()`;
- `DateTimeField::setFormat()`;
- `FileField::setDeleteOrphans()`;
- `KeyValueField::setRows()`;
- `Section::description()`.

Attendu :

- ajouter ou adapter des entites/resources demo pour exercer ces options dans un vrai formulaire et/ou detail;
- conserver des exemples sobres, lisibles et non artificiels;
- ajouter des fixtures coherentes permettant de voir les valeurs rendues;
- ajouter au moins un test fonctionnel ou composant qui prouve le rendu des cas les plus fragiles (`CollectionField`, `hideWhen`, badges/couleurs dynamiques).

Livre :

- `ArticleResource` couvre `CollectionField`, `onlyOnDetail()`, `hideWhen()`, badge generique, couleur dynamique, choix expanded/multiple et format datetime;
- `ProductResource`, `MediaResource` et `SettingsResource` couvrent les sections decrites, relations expanded/custom label, suppression d'orphelins et rows key-value;
- fixtures demo coherentes ajoutees pour les nouveaux champs visibles;
- tests fonctionnels ajoutes pour `CollectionField`, choix expanded, relation expanded, descriptions de sections, badges/couleurs dynamiques et `hideWhen()`;
- `docs/demo-coverage.md` mis a jour.

### BKL-052 - Completer la couverture demo des dashboards

Statut : fait

Constat : `StatsCard`, `LineChart`, `PieChart` et `AbstractTableWidget` sont visibles dans la demo, mais `BarChart` n'est pas utilise. Les options `StatsCard::withTrend()` et `StatsCard::withDescription()` ne sont pas non plus representees.

Attendu :

- ajouter un `BarChart` avec des donnees issues de Doctrine, par exemple chiffre d'affaires ou commandes par statut;
- ajouter au moins une `StatsCard` avec trend et description;
- verifier que Chart.js rend bien les widgets existants et le nouveau bar chart dans la demo;
- mettre a jour la matrice de couverture demo.

Livre :

- `AppDashboard` expose une `StatsCard` avec description, une `StatsCard` avec tendance et un `BarChart` des commandes par statut alimente par Doctrine;
- un test fonctionnel verifie le rendu des descriptions/tendances et les attributs Chart.js des line, pie et bar charts;
- `docs/demo-coverage.md` reference la nouvelle preuve de couverture demo.

### BKL-053 - Completer la couverture demo des permissions et roles d'actions

Statut : fait

Constat : la demo montre `canDelete()` et `canEditRecord()`, mais ne montre pas les roles portes directement par les actions via `requireRole()`. Elle ne represente pas non plus `canShowRecord()` ni `canDeleteRecord()`.

Attendu :

- ajouter des exemples demo pour `requireRole()` sur action CRUD, export, import, bulk action et modal action;
- documenter explicitement le cas `RowAction::requireRole()` dans la demo si on le montre, car le bundle ne l'applique pas comme une securite serveur;
- ajouter `canShowRecord()` et `canDeleteRecord()` sur une ressource demo avec fixtures qui rendent le comportement visible;
- tester les controles UI et au moins un endpoint serveur pour eviter une demo purement cosmetique.

Livre :

- `ProductResource`, `UserResource`, `ArticleResource`, `OrderResource` et `MediaResource` portent des exemples demo de `requireRole()` sur CRUD, export, import, bulk et modal actions;
- `UserResource` expose `ShowAction`, `canShowRecord()` et `canDeleteRecord()` avec des cas visibles sur utilisateurs inactifs et utilisateur courant;
- tests fonctionnels ajoutes pour les controles UI record-level et les endpoints serveur role-gated de la demo;
- `docs/demo-coverage.md` mis a jour.

### BKL-054 - Rendre l'export XLSX reellement demonstrable dans l'app de demo

Statut : fait

Constat : `ProductResource` declare `ExportAction::make()->withFormats(['csv', 'xlsx'])`, mais l'app de demo n'installe pas `phpoffice/phpspreadsheet`. La capacite XLSX est donc annoncee dans la demo sans etre executable.

Attendu :

- installer `phpoffice/phpspreadsheet` dans `app/composer.json` si la demo doit couvrir XLSX;
- verifier que le bouton/lien XLSX apparait quand la dependance est installee;
- ajouter un smoke test export XLSX avec filtres actifs;
- si l'installation est jugee trop lourde pour la demo, retirer `xlsx` de la resource demo et creer une US explicite pour une fixture d'integration dediee.

Livre :

- `phpoffice/phpspreadsheet` est installe dans l'app de demo;
- l'image PHP de developpement installe `ext-gd`, requis par PhpSpreadsheet;
- les tests fonctionnels verifient le rendu du lien XLSX et un export XLSX demo avec recherche et filtre actif;
- `docs/demo-coverage.md` declare la couverture XLSX comme executable.

### BKL-055 - Representer le maker `make:admin:resource` dans le workflow demo

Statut : fait

Livré : testGeneratedFileCompilesAndExtendsAbstractResource() vérifie syntaxe PHP (php -l), héritage AbstractResource et attribut #[AsAdminResource] via assertions sur contenu fichier généré.

Constat : le maker est une capacite publique du bundle, mais l'app de demo ne fournit pas de preuve exploitable que le squelette genere s'integre correctement dans cette app.

Attendu :

- ajouter un test ou une commande non interactive dans le contexte de l'app demo qui execute le maker sur une entite de fixture;
- verifier que la resource generee compile, respecte le namespace public courant et peut etre enregistree comme service;
- documenter le workflow dans la matrice de couverture demo;
- eviter de committer une resource generee inutile si un test de generation suffit a representer la capacite.

### BKL-056 - Representer i18n, dark mode et integration assets dans la demo

Statut : fait [x]

Note: 4 smoke tests added (EN/FR i18n, dark_mode config→HTML, Stimulus data-controller); enabled_locales: [en, fr] in when@test:; 6 BKL-056 gaps closed in docs/demo-coverage.md.

Constat : le bundle fournit translations EN/FR, dark mode, Tailwind/AssetMapper/Stimulus/LiveComponent/Chart.js integration. La demo charge ces briques, mais ne prouve pas clairement les variantes i18n et dark-mode comme capacites de bundle.

Attendu :

- ajouter un scenario demo ou smoke test qui rend une page admin en EN et en FR, en verifiant des libelles traduits du bundle;
- couvrir le toggle dark mode ou une configuration `dark_mode: true` dans un scenario dedie sans rendre la demo ambigue;
- verifier que les controllers Stimulus fournis sont effectivement disponibles dans l'app demo pour les composants visibles;
- mettre a jour la matrice de couverture demo avec les preuves assets/runtime.

### BKL-057 - Rendre le soft delete visible dans les fixtures demo

Statut : fait

Note: one pre-deleted Article added to AppFixtures (slug: article-supprime-demo, deletedAt set); testDemoSoftDeleteWorkflowListShowDeletedRestore() smoke test added; SoftDeletableInterface is the recommended demo path (deletedAt property fallback covered by BKL-060).

Constat : `Article` implemente `SoftDeletableInterface`, mais les fixtures ne creent pas de record deja supprime. Le workflow existe apres action utilisateur, mais la demo initiale ne montre pas immediatement le toggle "show deleted" ni le restore.

Attendu :

- ajouter au moins un article soft-deleted dans les fixtures;
- verifier que la liste l'exclut par defaut, que "show deleted" le fait apparaitre et que restore fonctionne;
- ajouter un test de smoke demo pour le workflow liste -> show deleted -> restore;
- documenter dans la matrice que l'interface `SoftDeletableInterface` est la voie demo privilegiee.

### BKL-058 - Representer les slugs/IDs string dans une resource demo

Statut : fait

Constat : le bundle supporte maintenant des segments d'identifiant non numeriques (`int|string`), mais les entites demo restent essentiellement sur des IDs auto-incrementes. `findDataItem()` custom existe, mais ne prouve pas un vrai identifiant string/slug dans les URLs.

Attendu :

- ajouter ou adapter une ressource demo resolue par slug ou UUID;
- surcharger `findDataItem()` pour charger par cet identifiant string;
- verifier show/edit/delete/restore quand applicable avec un segment non numerique;
- ajouter un test fonctionnel route/controller pour cette ressource.

Livre : ArticleResource overrides findDataItem() (slug lookup with PK fallback) and getEntityIdentifier() (returns slug); AbstractResource adds getEntityIdentifier() hook; ResourceListComponent uses it; all 6 article fixtures have non-null slugs; 4 functional tests (show/edit/delete/restore by slug).

### BKL-059 - Representer les metadonnees par defaut des resources

Statut : fait

Livre : CommentResource avec #[AsAdminResource] sans argument (label='Comments', slug='comment', icon='squares-2x2', order=0) ; testDefaultResourceMetadataFallbacks() valide les 4 fallbacks et la route /admin/comment ; docs/demo-coverage.md mis a jour.

Constat : toutes les resources demo utilisent `#[AsAdminResource]` avec label explicite et souvent icon/order/slug. La capacite de fallback documentee (label derive, slug derive, icon par defaut, order par defaut) n'est donc pas visible dans l'app demo.

Attendu :

- ajouter une petite resource demo volontairement sans attribut ou avec attribut partiel;
- verifier le label, le slug, l'icone et l'ordre resolus par defaut;
- eviter de polluer la navigation principale si cette resource est uniquement pedagogique;
- ajouter la preuve dans la matrice de couverture demo.

### BKL-060 - Representer la convention soft-delete par propriete `deletedAt`

Statut : fait

Constat : la demo couvre `SoftDeletableInterface`, mais pas la convention fallback supportee par le bundle lorsqu'une entite expose une propriete nullable `deletedAt` sans implementer l'interface.

Attendu :

- ajouter une entite/resource demo minimale avec une propriete `deletedAt` sans `SoftDeletableInterface`, ou creer une fixture d'integration demo dediee;
- verifier delete, exclusion par defaut, show deleted et restore;
- documenter clairement que `SoftDeletableInterface` reste le contrat recommande.

Note : entite `Note` (sans `SoftDeletableInterface`) ajoutee dans `app/src/Entity/Note.php` et `app/src/Admin/NoteResource.php`. AppFixtures seede deux notes actives et une note pre-supprimee. Tests fonctionnels dans `AdminControllerTest` (section BKL-060) : soft-delete, exclusion par defaut, toggle showDeleted, restore, et showDeleted=true revele la note supprimee. `SoftDeletableInterface` reste le contrat recommande ; la propriete `deletedAt` seule est le fallback supporte.

### BKL-057-1-debt - [review-debt] Remplacer assertStringNotContainsString par assertion DOM-aware dans les tests soft-delete

Statut : fait

Constat : `testSoftDeletedArticleNotShownByDefault` et `testDemoSoftDeleteWorkflowListShowDeletedRestore` utilisent `assertStringNotContainsString($title, $html)` pour verifier l'absence d'un enregistrement. Ce pattern est fragile (le titre pourrait apparaitre dans une balise meta, un attribut data, ou un cache Turbo). Pattern recommande : `assertSelectorCount(0, 'td:contains("...")')` ou equivalent DOM-aware.

Attendu :
- remplacer les `assertStringNotContainsString` sur le HTML brut par des assertions DOM-aware dans tous les tests soft-delete;
- verifier que les assertions restent coherentes avec le comportement du LiveComponent ResourceList.

Livraison : XPath `//td[contains(., "...")]` via `RenderedComponent::crawler()` (LiveComponent) et `KernelBrowser::getCrawler()` (WebTestCase). 3 tests verts.

## P3 - Backlog historique a archiver

### BKL-040 - Marquer les anciens backlogs comme historiques

Statut : fait

Attendu :

- ajouter un en-tete d'avertissement a `docs/internal/archive/BACKLOG-BUNDLE.md`, `docs/internal/archive/BACKLOG-DEMO.md` et `docs/internal/archive/Backlog.html` si conserve;
- pointer vers `BACKLOG.md`, `ROADMAP.md`, `DECISIONS.md`, `RELEASE_CHECKLIST.md`.

### BKL-041 - Mettre a jour `.codex/roadmap.md` ou references AGENTS

Statut : fait

Constat : `AGENTS.md` demande de lire `.codex/roadmap.md`, mais ce fichier n'existe pas.

Options :

- creer `.codex/roadmap.md` comme pointeur vers `ROADMAP.md`;
- modifier les instructions projet si elles doivent pointer vers le fichier racine.

### BKL-043 - Uniformiser `restore()` avec `findEntityOrThrow()` [review-debt]

Statut : fait

Constat : `AdminController::restore()` appelle `$resource->findDataItem()` directement avec `?? throw`, au lieu de `findEntityOrThrow()` comme tous les autres endpoints — divergence de cohérence interne.

Action : remplacer l'appel inline dans `restore()` par `findEntityOrThrow($resource, $id)`.

Livre : `AdminController::restore()` utilise maintenant `findEntityOrThrow()` comme les autres endpoints manipulant un record existant.

### BKL-042 - Securiser le pipeline d'upload (COR-01)

Statut : fait

Attendu :

- SVG retire des defauts ImageUploadType et ImageField;
- deplacement fichier differe apres validation complete du formulaire et rollback sur echec validation;
- option delete_orphans configuree;
- tests : MIME refuse → aucun fichier sur disque; remplacement → ancien fichier supprime.

Livre : SVG retire des defauts ImageUploadType/ImageField ; deplacement fichier differe apres validation complete du formulaire avec rollback sur echec validation ; option delete_orphans ; tests : MIME refuse → aucun fichier sur disque ; remplacement → ancien fichier supprime.

## Audit Fable 5 — 2026-06-11 (HEAD 28c954b)

Analyse exhaustive realisee par Claude Fable 5 sur l'integralite de `src/`, `templates/`, `assets/`, `config/`.
Fichiers sources : `test-fable/01-architecture.md` a `06-fonctionnalites-manquantes.md`.
Note : BKL-042 (COR-01, upload pipeline) etait deja livre avant l'audit ; les items ci-dessous couvrent le reste.

---

### BKL-061 - [P0-securite] Corriger la sanitation RichText (BUG-04)

Statut : fait

`src/Field/RichTextField.php:53` — regex `/<([a-z][a-z0-9]*)\s[^>]*>/i` n'accepte pas `/` apres le nom de tag ; `<p/onclick=alert(1)>` passe au travers si le tag `p` est dans `$allowed` de `strip_tags`. XSS sur la page detail.

Correction court terme : `\s` → `[\s\/]`. Moyen terme : remplacer le couple `strip_tags` + regex par `symfony/html-sanitizer` (dependance optionnelle, fallback durci si absent).

### BKL-062 - [P0-securite] Boucher les trous de permissions bulk/modal/relation (BUG-05, BUG-06, BUG-07)

Statut : fait
Livre : canDelete()+canDeleteRecord() sur bulkAction, canEdit()+has(action)+requireRole()+canEditRecord(parent) sur relation routes, canEditRecord() par defaut sur modal actions + ModalAction::skipRecordPermissionCheck() opt-out (BKL-032 resolu).

Trois sous-cas :

1. `bulkAction()` (`AdminController:468`) : ne verifie ni `resource->canDelete()` resource-level pour `BulkDeleteAction`, ni `canDeleteRecord()` sur chaque entite. Le delete unitaire applique les deux.
2. Routes relation (`relationNew/Edit/Delete`) : verifient uniquement `guard_role`. Ne verifient ni `rm->configureActions()->has(...)`, ni `requireRole()` de l'action, ni `canEditRecord($parent)`.
3. `modalActionSubmit` : verifie `guard_role` + `requiredRole` mais aucun `can*()` ni `can*Record()`.

Action attendue :
- `bulkAction()` : appeler `$resource->canDelete()` pour `BulkDeleteAction` + ignorer les entites refusees par `canDeleteRecord()`.
- Routes relation : verifier `rm->configureActions()->has(...)` + `requireRole()` + `canEditRecord($parent)`.
- Modal actions : appliquer `canEditRecord($entity)` par defaut (opt-out explicite `ModalAction::skipRecordPermissionCheck()`). Trancher BKL-032.
- Tests fonctionnels pour chaque combinaison (action absente, role manquant, record refuse).

### BKL-063 - [P1] Propager `filters` et `showDeleted` dans pagination et tri (BUG-01)

Statut : fait

`templates/components/pagination.html.twig` et en-tetes de tri dans `table.html.twig` regenerent l'URL sans `filters` ni `showDeleted`. Changer de page ou trier reinitialise silencieusement les filtres actifs et sort du mode "corbeille".

Livre :

- pagination conserve `filters` et `showDeleted` dans les liens generes ;
- tri conserve `filters` et `showDeleted` dans les liens generes ;
- tests fonctionnels couvrant filtre actif + page 2, `showDeleted=true` + page 2, et filtre actif + tri.

### BKL-064 - [P1] Page show — resoudre l'identifiant dynamiquement (BUG-08)

Statut : fait

`templates/resource/show.html.twig` accede a `entity.id` directement (breadcrumb, titre, formulaires delete, liens relation). Tout le reste du bundle utilise `getSingleIdentifierFieldName()`. Toute entite dont la PK ne s'appelle pas `id` (ex. `uuid`, `code`) leve une `RuntimeError` Twig.

Passer `idField`/`entityId` depuis `AdminController::show()` et remplacer tous les `entity.id`.

Livre : `AdminController::show()` passe `entityId` depuis `AbstractResource::getEntityIdentifier()` au template detail ; `show.html.twig` utilise cet identifiant pour edit/delete, CSRF et liens relation ; fixture test `CodeNamedRecord` avec PK `code` sans propriete `id` ; test fonctionnel couvrant la page show et les liens d'action ; documentation de `getEntityIdentifier()` synchronisee.

### BKL-065 - [P1] ColorField → `ColorType` natif Symfony (BUG-09)

Statut : fait

Livre : `ColorField::getFormType()` retourne `ColorType::class` ; l'attribut `type` superflu retire des `getFormOptions()`.

`src/Field/ColorField.php:19` — `TextType` + `attr: ['type' => 'color']` produisait `<input type="text" type="color">` ; le premier attribut gagnait → l'utilisateur obtenait un champ texte. Symfony fournit `ColorType` nativement.

### BKL-066 - [P1] Clamper `page` dans ResourceListComponent (BUG-10)

Statut : fait

`page` est un `LiveProp` writable lie a l'URL, jamais valide : `?page=0` ou `?page=-1` produit `setFirstResult(-15)` → exception Doctrine 500. `?page=9999` affiche une page vide sans message.

Ajouter `max(1, $this->page)` dans `getRows()` (ou hook `PostHydrate`), et clamper a `lastPage` apres calcul du total.

Livre : `ResourceListComponent` normalise `page` avant `setFirstResult()` et borne les valeurs au dernier resultat disponible ; le template affiche la page courante normalisee ; tests LiveComponent et fonctionnels couvrent `page=0` et `page=9999` ; `docs/filters.md` documente la normalisation de l'etat URL.

### BKL-067 - [P1] Fiabiliser le rapport d'import (BUG-11)

Statut : fait

`AdminController::import()` : `$results['success']` est incremente a l'acceptation de la ligne, avant le flush. Si le flush du batch echoue, les lignes sont comptees "succes" alors que rien n'est persiste. Apres un flush en echec l'EM est ferme, les batches suivants echouent aussi mais continuent d'etre comptabilises.

- N'incrementer `success` qu'apres flush reussi du batch.
- Apres echec de flush, arreter l'import avec un message explicite.
- Plafonner `errors` (ex. 100 premieres) + compteur "+N autres erreurs".

Livre : `success` n'est incremente qu'apres flush reussi (batch ou final) ; l'import s'arrete immediatement (`$aborted`) sur le premier flush en echec avec message explicite "Import stopped" ; `errors` plafonne a 100 entrees avec un recapitulatif "+N more errors not shown." ; tests fonctionnels couvrant l'arret apres echec batch, l'absence de succes sur echec flush final, et le plafonnement des erreurs.

### BKL-068 - [P1] Dashboard count coherent avec le soft-delete (BUG-12)

Statut : fait

`AdminController::dashboard()` utilise `count([])` sans filtrer `deletedAt`. Le compteur diverge de la liste (qui exclut les soft-deleted par defaut). Idem pour les badges de navigation si le callback utilisateur ne filtre pas.

Utiliser `count(['deletedAt' => null])` quand `isSoftDeletable()`, ou reutiliser `buildFilteredQueryBuilder()->select('COUNT(e)')`.

Implementation : AbstractResource::countDataCollection() reutilise findDataCollection()/resolveRootAlias() et filtre deletedAt IS NULL quand isSoftDeletable(); AdminController::dashboard() l'utilise desormais.

### BKL-069 - [P1] Verifier `guard_role` dans les LiveComponents (BUG-13) [x]

Statut : fait

`ResourceListComponent` et `GlobalSearchComponent` ne reverifient pas `guard_role` a chaque re-rendu. Un utilisateur dont le role a ete retire peut continuer a interroger la liste tant que sa session vit.

`#[IsGranted]` n'est pas applicable (role dynamique). Verifier dans un hook `PostMount`/`PreReRender` : `if (!$security->isGranted($guardRole)) throw new AccessDeniedException()`. Injecter le parametre `lumine_admin.security`.

Implémentation : hook `#[PreReRender] checkGuardRole()` ajouté aux deux composants, injectant `lumine_admin.security` via une nouvelle propriété readonly `$securityConfig` (sans toucher à la propriété `Security $security` existante).

### BKL-070 - [P2] `ModalActionCollection::get()` sans garde (BUG-14)

Statut : résolu

`return $this->actions[$name];` sans `?? throw` : un nom inconnu declenche un warning PHP + `TypeError`. Toutes les autres collections levent une `InvalidArgumentException` explicite.

Ajouter `?? throw new \InvalidArgumentException(sprintf('Modal action "%s" not found.', $name))`.

### BKL-071 - [P2] Scoper les tokens CSRF par resource (BUG-15)

Statut : fait (PR #94)

`delete_{id}`, `restore_{id}`, `relation_delete_{relId}` ne sont pas suffisamment scopes : un token emis pour le record #5 de la resource A est valide pour le record #5 de la resource B.

Renommer en `delete_{slug}_{id}`, `restore_{slug}_{id}`, `relation_delete_{slug}_{relationship}_{relId}` (contrôleur + templates simultanement — breaking interne sans impact API publique).

### BKL-072 - [P2] Route de logout configurable (BUG-16)

Statut : résolu

Implémentation : `security.logout_route` configurable (defaut `app_logout`), bouton logout masqué si route absente, `login_route` mort supprimé.

`templates/components/sidebar.html.twig:81` : `path('app_logout')` en dur. Si l'app hote n'a pas cette route, chaque page admin leve une exception de routing. `security.login_route` est configure dans la config du bundle mais n'est lu nulle part.

Ajouter `security.logout_route` (defaut `app_logout`), n'afficher le bouton que si la route existe via `getGenerator()->isRouteDefinied()` ou `try/catch`, et soit utiliser `login_route` pour la redirection 403, soit supprimer la config morte.

### BKL-073 - [P2] Echapper `%` et `_` dans les recherches LIKE (BUG-17)

Statut : fait

`AbstractResource::buildFilteredQueryBuilder()`, `TextFilter`, `GlobalSearchComponent` : les caracteres `%` et `_` saisis par l'utilisateur sont interpretes comme jokers SQL (resultats faux, scans complets sur `%%%`).

Extraire un helper `addcslashes($q, '%_\\')` utilise par les trois endroits.

Livre : helper interne commun pour les motifs `LIKE`, utilise par la recherche resource, le `TextFilter` et la recherche globale, avec tests couvrant `%` et `_` comme caracteres litteraux.

### BKL-074 - [P2] `DashboardRegistry` : exception si plusieurs dashboards (BUG-18)

Statut : fait (PR #97)

Si deux classes etendent `AbstractDashboard`, la premiere du tagged iterator est prise silencieusement. `ResourceRegistry` leve une exception sur slug duplique — meme comportement attendu ici.

### BKL-075 - [P2] Transmettre `showDeleted` a l'export (BUG-19)

Statut : fait

`AdminController::export()` ne transmet pas `showDeleted` au query builder, et le lien d'export ne le passe pas non plus. Impossible d'exporter ce que l'on voit en mode "corbeille".

Implementation : les liens CSV/XLSX propagent `showDeleted`, l'endpoint d'export transmet le critere au query builder filtre, et les tests fonctionnels couvrent le lien ainsi que l'inclusion des lignes soft-deleted avec `showDeleted=1`.

### BKL-076 - [P2] Borner les choix de `EntityFilter` (BUG-20)

Statut : terminé
Livré : setMaxResults(int, défaut 100) sur EntityFilter + getEntityFilterChoicesMap() utilise createQueryBuilder avec ORDER BY e.id ASC + guard InvalidArgumentException si max < 1.

Résolu partiellement via BKL-100 (autocomplete endpoint remplace findAll() dans EntityFilter pour les selects relationnels).

`EntityFilter` charge la table cible entiere (`findAll()`) a chaque rendu du composant. Sur une table volumineuse, la page liste devient inutilisable.

Ajouter un `setMaxResults` configurable (defaut 100) + documentation ; a terme, autocomplete AJAX (cf. B6-02 dans docs/internal/archive/BACKLOG-BUNDLE.md).

---

### BKL-077 - [dette] Dedupliquer BarChart / LineChart / PieChart

Statut : fait

`src/Dashboard/Widget/BarChart.php`, `LineChart.php`, `PieChart.php` : trois classes strictement identiques hors `getType()`. Extraire `AbstractChartWidget` (~140 lignes dupliquees).

Implementation : `AbstractChartWidget` porte maintenant l'etat commun, la resolution des callbacks et les accesseurs de donnees ; les trois widgets publics conservent leurs factories et fluent methods. Un test unitaire couvre les donnees statiques et dynamiques des trois variantes.

### BKL-078 - [dette] Supprimer les chaines i18n en dur

Statut : fait (residuel ouvert pour le JS, voir BKL-078-debt)

Plusieurs chaines utilisateur contournaient les catalogues `en`/`fr` — resolu par BKL-087 (`ShowAction`, `BooleanField`, `RepeatedPasswordType`, `TagsType`/placeholder tag) sauf le point JS ci-dessous. `templates/layout.html.twig` (`lang`, `theme.toggle`) etait deja correct avant BKL-087.

### BKL-078-debt - [i18n-debt] aria-label en dur dans lumine_tags_controller.js

Statut : fait

`assets/controllers/lumine_tags_controller.js:68` : `btn.setAttribute('aria-label', \`Supprimer ${tag}\`)` — texte fige en francais, le controller Stimulus n'a pas acces au translator Symfony cote client. Necessiterait de passer le libelle traduit via une `data-*-value` depuis Twig (pattern deja utilise pour `data-chart-dataset-label-value` etc.).

Implementation : les libelles dynamiques des controllers Stimulus tags, password et rich text sont maintenant passes depuis Twig via des `data-*-value` traduites dans le domaine `LumineAdminBundle`; les tests fonctionnels couvrent EN/FR et les tests Vitest couvrent l'utilisation cote controller.

### BKL-079 - [dette] Exclure les value objects de `services.yaml`

Statut : ✅ livré

`config/services.yaml` enregistre tout `src/` comme services, y compris les value objects (Fields, Filters, Actions, Section...) a constructeur `final` exigeant des arguments. Ils sont silencieusement droppes, mais fragiles.

Exclure `Field/`, `Filter/`, `Action/`, `Navigation/`, `Dashboard/Widget/` de l'autoconfiguration.

Implémentation : 5 entrées `exclude:` ajoutées dans `config/services.yaml`. 709 tests verts.

### BKL-080 - [dette] `primary_color` config — implementer ou supprimer

Statut : fait

Le parametre `primary_color` est declare, documente dans README et expose comme global Twig `admin.primary_color`, mais aucun template ni asset ne l'utilise : les classes `primary-*` sont des classes Tailwind que l'app hote doit definir elle-meme. Config trompeuse.

Soit implémenter le mecanisme (CSS variable injectable), soit supprimer la config et le documenter.

Implementation : le layout mappe desormais les variables CSS `--color-primary-*`
vers la palette Tailwind configuree, la valeur est validee pour produire des noms
de variables surs, et l'integration Tailwind/documentation emet les palettes requises.

---

### BKL-081 - [feature] Lifecycle hooks / events Symfony sur les operations CRUD

Statut : fait

Aucun point d'extension autour de la persistance cote bundle. Il est impossible d'intercepter une creation/modification admin sans listener Doctrine global.

Dispatcher des events Symfony (`LumineAdmin\Event\BeforeCreate`, `AfterUpdate`, etc.) depuis `AdminController` avant/apres flush. Permet aux apps hotes de brancher leurs propres listeners sans toucher au bundle. Point le plus structurant avant stabilisation M3.

Implémentation : 6 classes d'événements dans src/Event/ (BeforeCreate/AfterCreate/BeforeUpdate/AfterUpdate/BeforeDelete/AfterDelete) + EventDispatcherInterface injecté dans AdminController. Before* implémentent StoppableEventInterface. 6 tests fonctionnels verts. 715 tests passants.

### BKL-082 - [feature] Pagination configurable par resource

Statut : fait

`PER_PAGE = 15` est une constante dans `ResourceListComponent`. Manquent : taille par resource (`#[AsAdminResource(perPage: 25)]` ou methode `getPerPage()`), et optionnellement un selecteur "15/50/100" dans l'UI.

Implémentation : `AsAdminResource` expose `perPage` avec un defaut a 15, `AbstractResource::getPerPage()` peut etre surchargee, et `ResourceListComponent` applique cette taille pour les limites, offsets et le calcul de derniere page. Le selecteur UI reste hors scope de cette US.

### BKL-083 - [feature] Autorisation unifiee des resources et records

Statut : fait

La navigation affiche toutes les resources meme si `canShow()` renvoie `false` → clic → 403. Filtrer la navigation dans `resolveNavigation()` en excluant les resources ou `$resource->canShow() === false`.

Implémentation : ajout d'un sujet d'autorisation resource/record, d'attributs `LUMINE_ADMIN_*` et d'un voter Symfony par défaut à faible priorité. La navigation, les routes, les LiveComponents, la recherche globale, les relations, les modales et le bulk delete utilisent tous le même contrôle. La démo active la stratégie `priority` et fournit des voters applicatifs Product/User qui remplacent les hooks par défaut.

### BKL-084 - [feature] Redirections post-submit configurables

Statut : fait

Apres create/edit, redirection toujours vers la liste. Manquent : "Enregistrer et continuer l'edition", "Enregistrer et creer un autre", retour a la page show. Implémenter via un champ hidden `_redirect` dans les formulaires.

_redirect POST token (list/edit/new/show) in AdminController::new() + edit(); three submit buttons in new.html.twig, four in edit.html.twig when ShowAction configured; 6 new functional tests.

### BKL-085 - [feature] DateRangeFilter — inverser les bornes + fin de journee

Statut : [x] livré feat/BKL-085-date-range-filter-swap-and-end-of-day

`DateRangeFilter` n'inverse pas les bornes from/to si saisies dans le mauvais ordre (contrairement a `NumberRangeFilter` qui swappe correctement). De plus, une borne `to` a `2026-01-01` exclut toute la journee du 01/01 (manque `23:59:59`).

Implémentation : apply() swap bounds when from > to, extend date-only to with 23:59:59 end-of-day after swap, 3 new unit tests added.

### BKL-086 - [fix] Harmoniser la sensibilite a la casse des recherches LIKE

Statut : fait

La recherche locale (`AbstractResource.php`), le `TextFilter` et la recherche globale (`GlobalSearchComponent.php`) utilisent tous `LIKE` mais leur sensibilite a la casse depend de la collation de la base, ce qui cree une incoherence entre Postgres et MySQL et entre les 3 points d'entree.

Rendre les 3 recherches explicitement insensibles a la casse via `LOWER(field) LIKE LOWER(:param)`, plutot que de laisser la collation decider. Ajouter des tests dedies (fixture avec casse mixte) sur les 3 points d'entree.

Livre : LOWER(field) LIKE LOWER(:param) applique sur les 3 points d'entree (AbstractResource::buildFilteredQueryBuilder, TextFilter::apply, GlobalSearchComponent::getResults), avec tests dedies a fixture casse mixte sur les 3 points.

### BKL-087 - [feature] i18n complete bundle + demo app — eliminer les labels en dur

Statut : fait

Audit (Fable 5, 2026-06-16) : la quasi-totalite des `Field`/`Action`/`Filter`/`Resource` du bundle stockent des labels en texte brut (`setLabel('Nom')`), et les templates Twig du bundle affichent ces labels sans filtre `trans` (`{{ field.label }}`, `{{ rowAction.label }}`, `{{ modalAction.label }}`, `{{ resource.label }}`, `{{ relationManager.label }}` notamment dans `templates/components/table.html.twig`, `templates/components/widgets/table_widget.html.twig`, `templates/resource/show.html.twig`). Resultat : la demo app n'est pas traduite (app/translations/ est vide) et plusieurs strings du bundle lui-meme restent en dur (RepeatedPasswordType, BooleanField oui/non, labels par defaut des Actions, placeholder tag, toggle mot de passe).

A faire :
1. Bundle — ajouter le filtre `|trans({}, 'LumineAdminBundle')` partout ou un label est rendu dans les templates listes ci-dessus (le translator retombe sur la cle brute si non trouvee, donc retro-compatible).
2. Bundle — ajouter les cles manquantes a `translations/LumineAdminBundle.{fr,en}.yaml` : `table.actions_header`, `tags.add_placeholder`, `password.show_toggle`, `form.password_label`, `form.password_confirm_label`, `form.password_mismatch_error`, `boolean.yes`, `boolean.no`, `bulk.delete_selection` (verifier doublons avec `action.*` existants avant ajout).
3. Bundle — remplacer les strings en dur dans `src/Form/Type/RepeatedPasswordType.php`, `src/Field/BooleanField.php`, `src/Action/*.php` par des appels `trans()` vers ces cles.
4. Demo app — creer `app/translations/messages.fr.yaml` et `messages.en.yaml`, domaine `messages` (defaut Symfony).
5. Demo app — remplacer tous les `setLabel('...')` / labels en dur dans `app/src/Admin/**` (Resources, RelationManagers, Dashboard, Widgets) par des cles `trans` au format `<entite>.field.<nom>` / `<entite>.tab.<nom>` / `<entite>.filter.<nom>` / `resource.<entite>.label` / `nav.group.<nom>` / `dashboard.widget.<nom>` (convention domaine = nom d'entite, voir liste exhaustive dans l'audit ci-dessous).
6. Verifier que les templates demo app (`app/templates/security/login.html.twig`) et les messages d'erreur utilisateur (`UserResource::import` — "Columns ... required", "Invalid email address") passent aussi par `trans()`.

Liste exhaustive des occurrences et cles suggerees : voir audit Fable 5 du 2026-06-16 dans la memoire de session (non recopiee ici pour eviter la duplication — repasser un audit equivalent si la memoire n'est plus disponible).

Hors perimetre : contenu des DataFixtures (donnees de demo, pas des labels UI), `app/assets/controllers/hello_controller.js` (boilerplate Maker a supprimer plutot qu'a traduire).

Livre : domaine `messages` force (sans `'LumineAdminBundle'` explicite) sur tous les labels dynamiques (`resource.label`, `field.label`, `rowAction.label`, `modalAction.label`, `relationManager.label`, `item.label`, `widget.label`/`widget.description`, `filter.label`, `bulkAction.label`, `section.getDescription()`, `tab.getLabel()`, `step.getLabel()`) pour permettre la resolution correcte des cles bundle (`LumineAdminBundle`) et app (`messages`) sans collision de domaine. `BooleanField`/`ChoiceField` recoivent un `withTranslator()` optionnel (wiring dans `AdminController::wireFieldTranslator()`, `ResourceListComponent`, `AbstractTableWidget`) car leur `renderValue()` est du PHP pur sans contexte Twig. Flash messages et en-tetes CSV/XLSX d'`AdminController` traduisent explicitement via `$this->translator->trans()` car ils ne passent pas par un filtre Twig. Tests fonctionnels mis a jour pour refleter le texte anglais correctement localise (`default_locale: en` de la demo app).

### BKL-087-debt - [i18n-debt] Messages d'erreur d'import CSV non traduits

Statut : fait

`UserResource::import` retourne des messages d'erreur en dur ('Columns "name" and "email" are required.', 'Invalid email address: "%s".'). Non traduits car `AdminController::processCsvImport()` compose `sprintf('Line %d: %s', ...)` avant stockage, et `templates/resource/import.html.twig` affiche `{{ error }}` sans filtre `trans`. Necessiterait de separer le numero de ligne du message traduit dans le controller et le template du bundle (refonte hors perimetre BKL-087, jugee non YAGNI pour ce sprint).

Livre : `ImportAction` accepte toujours les erreurs `string` et supporte en plus `TranslatableMessage` pour les cles parametrees applicatives. `AdminController` conserve le numero de ligne separement du message ; le template traduit d'abord le message puis le prefixe localise. Les erreurs internes d'import et les deux validations CSV de la demo sont disponibles en anglais et en francais, avec tests fonctionnels sur le numero de ligne et les parametres.

## Parite Filament demo - backlog produit deduplique

Source : `docs/internal/research/filament-hr-gap-analysis.md` et `docs/internal/research/filament-welcome-shop-gap-analysis.md`.

Les US ci-dessous sont ajoutees apres les corrections ouvertes existantes (`BKL-063` a `BKL-087-debt`). Elles evitent les doublons avec les items deja presents :

- `BKL-074` couvre deja l'erreur a lever quand plusieurs dashboards existent silencieusement ;
- `BKL-076` couvre deja le bornage immediat de `EntityFilter`, mais pas l'autocomplete relationnel complet ;
- `BKL-081` couvre les events CRUD, mais pas les hooks d'actions metier ;
- `BKL-082` couvre deja la pagination configurable par resource ;
- `BKL-084` couvre deja les redirections post-submit, dont "creer un autre".

### BKL-088 - [feature/P1] Ajouter des pages admin custom

Statut : livré (`feat/bkl-088-custom-admin-pages`)

Objectif : pouvoir reproduire la page Welcome Filament et toute page admin non-CRUD.

Attendu :

- declarer une page admin avec route, titre, label, icon, ordre, groupe de navigation et role requis ;
- rendre un template Twig controle par l'application ;
- integrer la page dans la sidebar et les breadcrumbs ;
- ajouter une page demo "Features" ou "Welcome" qui reference les capacites LumineAdminBundle ;
- documenter l'API publique et la securite.

Livré : API publique `AsAdminPage` + `AbstractAdminPage`, registre et routes GET statiques, rendu Twig applicatif, navigation groupée/ordonnée, contrôle optionnel de rôle en sidebar et accès direct, page demo `Features`, tests unitaires/fonctionnels et documentation dédiée.

### BKL-089 - [feature/P1] Ajouter des filtres de dashboard partages par les widgets

Statut : terminé

Note : DashboardFilter value object + DashboardFilters DTO (IteratorAggregate) ; configureFilters() sur AbstractDashboard ; filtres transmis aux callbacks widgets via ?df[] ; bar de filtres GET form dans dashboard.html.twig.

Objectif : reproduire le dashboard Shop Filament avec filtres `Start date`, `End date`, `Order status`, `Product category`.

Attendu :

- ajouter une API `configureFilters()` ou equivalent sur `AbstractDashboard` ;
- passer l'etat des filtres aux callbacks `StatsCard`, charts et table widgets ;
- persister l'etat en URL ;
- tester que plusieurs widgets consomment le meme filtre ;
- documenter les limites de performance et les conventions Doctrine.

### BKL-090 - [feature/P1] Ajouter des widgets de resource au-dessus des listes

Statut : terminé

Note : `configureListWidgets()` sur `AbstractResource` réutilise `StatsCard` ; `ResourceListState` transmet recherche, filtres et soft-delete aux callbacks lors des rerendus LiveComponent ; la resource Product de démonstration expose total filtré, stock et prix moyen.

Objectif : afficher des indicateurs de liste comme `Total Products`, `Product Inventory`, `Average price`, `Orders`, `Open orders`.

Attendu :

- ajouter une API `configureListWidgets()` ou equivalent sur `AbstractResource` ;
- reutiliser `StatsCard` quand possible ;
- permettre aux widgets de recevoir l'etat courant de recherche/filtres/tabs quand pertinent ;
- ajouter une preuve demo sur une resource existante ;
- documenter la difference avec les widgets de dashboard.

### BKL-091 - [feature/P1] Ajouter des tabs/scopes de table

Statut : fait
Livre : TableTab/TableTabCollection value objects, configureTableTabs() sur AbstractResource (defaut vide), LiveProp url-persiste tab sur ResourceListComponent, tab bar ARIA (role=tablist/tab/aria-selected), propagation export+pagination, demo ArticleResource (all/draft/published/archived). 36 nouveaux tests. 813 tests total.

### BKL-092 - [feature/P1] Ajouter des colonnes toggleables

Statut : terminé

Note : `AbstractField::toggleable()` alimente un menu de colonnes accessible sur les listes ; les préférences de colonnes masquées sont conservées par resource dans `localStorage`, avec rendu serveur complet en fallback. Recherche et exports restent indépendants de cette préférence de présentation.

Objectif : afficher un menu `Columns` permettant a l'utilisateur d'afficher/masquer des colonnes.

Attendu :

- ajouter une option `toggleable()` sur les fields visibles en index ;
- rendre un menu de selection de colonnes accessible ;
- persister l'etat par resource en session ou storage client, avec fallback serveur ;
- definir le comportement export/search quand une colonne est masquee ;
- ajouter tests fonctionnels et documentation.

### BKL-093 - [feature/P1] Ajouter des summaries de colonnes

Statut : terminé

Note : `NumberField::summarize()` et `MoneyField::summarize()` exposent `sum`, `avg`, `min`, `max` et `count` via `TableSummary`. Le footer distingue la page courante de toute la requête filtrée, regroupe les agrégats globaux dans une requête SQL et réutilise le formatage du field source. La démo Article expose la somme des vues ; les exports restent composés uniquement des lignes de données.

Objectif : afficher des agregats de table comme sommes page/globale sur `Days requested`, `Total price`, `Shipping cost`.

Attendu :

- ajouter une API `summarize()` ou `TableSummary` pour `NumberField` et `MoneyField` en priorite ;
- supporter au minimum `sum`, puis preparer `avg`, `min`, `max`, `count` ;
- calculer separement la page courante et toute la requete filtree ;
- formater les resultats via le field source ;
- ajouter tests de performance raisonnables et couverture export si applicable.

### BKL-094 - [feature/P1] Ajouter le groupement de table

Statut : terminé

Objectif : reproduire le groupement Orders par `Order date` avec direction ascendante/descendante.

Livré : GroupableFieldInterface + GroupableFieldTrait (groupable() sur AbstractField), configureTableGroups() sur AbstractResource, ResourceListComponent groupBy/groupDir LiveProps (url:true), rendu group-header rows par détection de frontière PHP, validation ClassMetadata anti-injection, demo OrderResource, 32 nouveaux tests.

Attendu :

- ajouter `groupable()` sur fields ou `configureTableGroups()` ;
- supporter au minimum date, enum/status et relation simple ;
- definir interaction avec tri, pagination, tabs, summaries et export ;
- persister le groupement actif dans l'URL ;
- ajouter une demo et des tests.

Note : les summaries par groupe sont hors périmètre. **Corrigé le 2026-09-24** — cette note renvoyait à `BKL-094-debt-summaries`, un identifiant qui ne correspond à aucun titre ; aucune dette de ce type n'a jamais été ouverte, ce que BKL-348 (clos par absorption) et BKL-350 ont constaté et corrigé dans `docs/fields.md`. Des summaries par groupe restent une demande de fonctionnalité à ouvrir à part, non ticketée.

### BKL-095 - [feature/P1] Ajouter un filtre Query Builder

Statut : terminé

Note : `QueryBuilderFilter` fournit une liste plate de règles `AND`/`OR` sur des champs explicitement autorisés (texte, booléen, nombre, date et relation simple). Les champs/opérateurs issus du navigateur sont validés et toutes les valeurs sont paramétrées dans Doctrine ; la resource Product démontre l'API et les limites sont documentées.

Objectif : permettre des filtres avances type Filament Products : ajout de regles, champs configurables et conditions AND/OR.

Attendu :

- fournir un filtre query builder opt-in ;
- supporter champs scalaires, boolean, dates, nombres et relations simples ;
- generer des expressions Doctrine parametrees, sans DQL arbitraire ;
- encadrer l'API publique pour eviter une surface trop large ;
- documenter les limites et ajouter tests de securite.

### BKL-096 - [feature/P1] Unifier et enrichir les actions record/page/bulk

Statut : terminé

Objectif : couvrir les workflows Filament `Ship`, `Cancel`, `Deliver`, `Process`, `Show/Hide`, `Approve/Reject`, actions detail/header et actions conditionnelles.

Attendu :

- definir une API commune pour header actions, page/detail actions, row/record actions, modal actions et bulk actions ;
- ajouter `visibleWhen()`, `disabledWhen()`, `requiresConfirmation()`, `form()` et `handle()` quand applicable ;
- server-enforcer conditions et permissions, pas seulement masquer l'UI ;
- rendre `RowAction::requireRole()` effectif ou deprecier clairement son usage actuel ;
- ajouter tests fonctionnels sur transitions invalides.

Livré : contrat `ConditionalActionInterface` sans rupture des interfaces historiques, conditions et confirmation communes aux actions CRUD/row/modal/bulk, alias `handle()` pour modal/bulk, enforcement serveur, rôle `RowAction` effectif au rendu, actions record sur liste et détail, et workflow conditionnel d'annulation de commande dans la démo.

### BKL-097 - [feature/P1] Ajouter les groupes d'actions

Statut : done

Objectif : reproduire les menus `...` de Products regroupant `Hide`, `Adjust price`, `Adjust stock`, `Delete`.

Attendu :

- ajouter un conteneur `ActionGroup` ;
- supporter label, icon, couleur, ordre et role requis ;
- rendre le dropdown accessible clavier/screen reader ;
- le rendre utilisable pour record actions, bulk actions et page actions si possible ;
- ajouter une preuve demo.

Implémenté : ActionGroup/ActionGroupCollection (src/Action/), configureActionGroups() sur AbstractResource, lumine-dropdown Stimulus controller (keyboard/ARIA), rendu dans table.html.twig, demo ArticleResource (group "more" avec Duplicate+Preview). 37 nouveaux tests (850 total).

### BKL-098 - [feature/P1] Enrichir les modales d'action et ajouter le mode slide-over

Statut : ✅ livré 2026-06-19

Note : ModalAction enrichi avec slideOver(), setModalIcon/Color/Heading/Description(), addSecondaryAction(ModalSecondaryAction). Stimulus lumine-modal-action: transitions enter/leave + guard reduced-motion + re-entrancy. 8 tests. 858 total.

### BKL-099 - [feature/P1] Ajouter des hooks de cycle de vie sur les actions metier

Statut : terminé

Objectif : permettre a une action de valider ou interrompre son execution avant traitement, comme une depense dont le total doit etre positif.

Attendu :

- ajouter hooks `before()`, `after()`, `validateUsing()` ou equivalent sur actions ;
- permettre d'interrompre avec un message utilisateur ;
- clarifier la transaction Doctrine et le rollback ;
- ne pas dupliquer les events CRUD de `BKL-081` ;
- ajouter tests sur success, interruption et exception.

Livré : contrat opt-in `LifecycleActionInterface` sur `ModalAction` et `BulkAction`, hooks `validateUsing()`, `before()` et `after()`, interruption sûre via `ActionInterruptedException`, transaction Doctrine avec rollback des flush internes, preuve démo et tests unitaires/fonctionnels de succès, interruption et exception. Les actions CRUD et `BulkDeleteAction` restent hors de ce contrat pour ne pas dupliquer les événements BKL-081.

### BKL-100 - [feature/P1] Ajouter l'autocomplete AJAX pour relations

Statut : [x] done

Implémenté : RelationField::searchable(string $resourceSlug, string $searchField = 'name', int $limit = 10) · endpoint GET /autocomplete/{resourceSlug}/{field} sécurisé (guard_role + AdminPermission::List, field validé contre métadonnées Doctrine) · Stimulus controller lumine-autocomplete (debounce, pills DOM-safe, ARIA live) · résout BKL-076.

Objectif : remplacer les selects relationnels volumineux par un mode searchable/autocomplete.

Attendu :

- ajouter `RelationField::searchable()` ou `autocomplete()` ;
- fournir un endpoint securise, pagine et filtre par resource/action ;
- supporter relation simple et choix multiple ;
- rendre correctement la valeur courante ;
- relier la solution au probleme de volumetrie de `EntityFilter` suivi par `BKL-076`.

### BKL-101 - [feature/P1] Ajouter la creation inline pour relations

Statut : [x] done

Objectif : creer une entite liee depuis un select relationnel, comme le `Customer` dans Order create.

Attendu :

- ajouter `RelationField::allowCreate()` ou equivalent ;
- ouvrir un formulaire modal minimal pour la resource cible ;
- selectionner automatiquement l'entite creee ;
- appliquer `canCreate()` et les roles de la resource cible ;
- ajouter tests fonctionnels.

> Impl: RelationField::withAllowCreate(slug), InlineCreateController GET/POST 201 JSON, lumine_inline_create_controller.js Stimulus + dialog ARIA, 6 functional + 4 unit tests.

### BKL-102 - [feature/P1] Ajouter une API detail/infolist dediee

Statut : [x] done

Livré : API `configureInfolist(): ?Infolist` distincte des champs de formulaire, sections descriptives multi-colonnes, entries texte, badge, icône, image, média, rich text, key-value, repeatable et table, résolution de valeurs par PropertyAccess ou callbacks, placeholders, preuve démo, tests et documentation. Les resources existantes conservent sans modification leur détail basé sur `configureFields()` lorsque le hook retourne `null`.

Objectif : separer les pages `View` des formulaires et permettre des infolists avec sections, badges, placeholders, rich text, media et repeatable entries.

Attendu :

- ajouter `configureInfolist()` ou `configureDetail()` distinct de `configureFields()` ;
- fournir entries text, badge, icon, image/media, rich text, key-value, repeatable/table ;
- permettre sections detail avec colonnes, descriptions et placeholders ;
- conserver une compatibilite avec le detail actuel base sur fields ;
- ajouter demo et documentation.

### BKL-103 - [feature/P1] Afficher les relation managers sur edit avec tabs

Statut : fermé ✅

Objectif : reproduire les tabs relationnels `Timesheets` et `Leave Requests` sous l'edition d'un record.

Attendu :

- permettre l'affichage des relation managers sur edit en plus de show ;
- ajouter une sous-navigation/tabs des managers ;
- conserver ownership check, mappedBy protection, pagination et actions ;
- documenter le comportement par defaut.

Implémenté : $relationManagers construit dans AdminController::edit() (même logique que show()), section HTML dans edit.html.twig avec sous-navigation multi-managers, paramètre GET returnPage=edit sur les actions relation new/edit/delete pour rediriger vers admin_resource_edit, backUrl conditionnel avec fragment dans relation/form.html.twig. 5 tests fonctionnels. Review-debt : BKL-103-debt-01 (entity.id vs entityId), BKL-103-debt-02 (N+1 queries).

### BKL-103-debt-01 - [review-debt] edit.html.twig — entity.id vs entityId sur le bouton delete principal

Statut : fermé ✅

Dans `templates/resource/edit.html.twig`, le formulaire de suppression utilise encore `entity.id` au lieu de `entityId` (l'identifiant résolu par `AbstractResource::getEntityIdentifier()`). Pour les resources qui utilisent un slug comme identifiant, l'URL et le token CSRF du formulaire delete seraient incorrects. Pattern pré-existant identique dans show.html.twig avant BKL-103. À corriger en même temps que les autres références `entity.id` hardcodées.

Implémenté : remplacé `entity.id` par `entityId` sur les 4 occurrences dans edit.html.twig — formulaire delete (action + token CSRF) et formulaire replicate (action + token CSRF).

### BKL-103-debt-02 - [review-debt] RelationManager — N+1 query sur edit (et show)

Statut : [x] livré 2026-06-23 — PR pending

Implémenté : validation des associations en premier (throw LogicException si inconnue), puis `eagerLoadRelationships()` — une seule requête DQL avec N LEFT JOINs pour initialiser toutes les collections dans l'identity map Doctrine avant la boucle `getRelatedEntities()`. Plus de lazy-load par manager.

### BKL-104 - [feature/P1] Ajouter un Repeater/TableRepeater pour relations editees

Statut : [x] livré 2026-06-22 — PR #127

Objectif : reproduire les order items et expense lines edites sous forme de lignes structurees.

Attendu :

- ajouter `RepeaterField` ou enrichir `CollectionField` avec rendu table ;
- supporter lignes existantes, ajout, suppression, validation par ligne et reorder ;
- supporter calculs par ligne et total global ;
- couvrir `OneToMany` editable proprement ;
- ajouter demo sur une ressource commande ou article.

Implémentation : `RepeaterField` + `RepeaterType` (extends CollectionType) + `lumine-repeater` Stimulus controller. OrderResource.php step 3 + OrderItemType demo. by_reference=false, orphanRemoval, #[Assert\Valid] sur Order::$items. 20 tests (15 unit + 5 functional).

### BKL-105 - [feature/P1] Ajouter des formulaires reactifs

Statut : livre

Objectif : recalculer ou adapter des champs selon l'etat du formulaire : `Days requested`, `Amount`, `Total amount`, salaire vs taux horaire.

Attendu :

- ajouter une API de champs dependants d'autres champs ;
- supporter champs calcules/read-only recalcules cote serveur ;
- gerer conditions `visibleWhen`, `disabledWhen`, `requiredWhen` ;
- evaluer Symfony UX LiveComponent pour garder une implementation idiomatique ;
- ajouter tests sur validation et rerender.

Livre :

- `ReactiveFieldTrait` sur `AbstractField` avec `withVisibleWhen()`, `withDisabledWhen()`, `withRequiredWhen()`, `withComputedFrom()` (setters fluents prefixe `with*`) ;
- `FieldInterface` etendue avec les 5 getters reactifs + `computeValue()` ;
- `ReactiveFormController` (POST `/admin/reactive/compute`) retourne les valeurs calculees en JSON (guarde par `guard_role`) ;
- contrôleur Stimulus `lumine-reactive-form` : evaluation cote client (zero re-render), debounce AJAX pour les champs calcules, `input.value` (jamais innerHTML) ;
- `data-reactive-wrapper` ajoute aux wrappers de champs dans `_section.html.twig` ;
- `QuoteResource` (demo) avec `billingType` hourly/salary, `amount` et `totalAmount` calcules cote serveur ;
- LiveComponent evalue et rejete (LiveProp par champ + re-render complet incompatible avec Symfony Form) ;
- 23 nouveaux tests (19 unit ReactiveFieldTrait + 4 functional ReactiveFormController).

### BKL-106 - [feature/P1] Ajouter le multi-upload media avec reordering

Statut : fait (PR #133)

Objectif : couvrir les uploads produits multiples avec drag/drop, previews, fichiers existants et reordering.

Attendu :

- ajouter support multi-upload a `FileField`/`ImageField` ou un champ dedie `MediaField` ;
- supporter plusieurs fichiers, previews, ordre, suppression et limites MIME/taille ;
- decider si l'integration reste stockage simple ou supporte une bibliotheque externe ;
- documenter le modele de donnees attendu ;
- ajouter tests upload/remplacement/suppression.

### BKL-107 - [feature/P2] Ajouter DateField et TimeField publics

Statut : fait (PR #130)

Objectif : exposer des champs date et heure separes, plus naturels que `DateTimeField` pour plusieurs workflows HR/Shop.

Attendu :

- ajouter `DateField` et `TimeField` ;
- utiliser les types Symfony natifs ;
- documenter formats, rendu index/detail et options ;
- ajouter tests unitaires et usage demo.

### BKL-108 - [feature/P2] Ajouter un ToggleField ou rendu switch pour BooleanField

Statut : fait (feat/bkl-108)

Objectif : fournir une UX switch pour `Active`, `Visibility` et statuts boolean.

Attendu :

- ajouter un rendu switch opt-in pour `BooleanField` ou un `ToggleField` dedie ;
- supporter form, index, detail et futur inline edit ;
- garantir accessibilite et i18n ;
- ajouter tests et documentation.

### BKL-109 - [feature/P2] Ajouter des descriptions/aides de champs

Statut : fait (PR #132)

Objectif : afficher des aides comme `Customers won't see this price` ou l'explication du security stock.

Attendu :

- ajouter `help()`, `hint()` ou `description()` sur fields ;
- rendre l'aide en formulaire sans impacter index/detail ;
- documenter la difference avec `Section::description()` ;
- ajouter couverture demo.

### BKL-110 - [feature/P2] Ajouter un composant Callout/Notice

Statut : [x] fait

Objectif : afficher des notices de formulaire/detail comme `Policy notice`.

Attendu :

- ajouter un composant layout `Callout` ou `Notice` ;
- supporter variantes info, warning, danger, success ;
- l'utiliser en formulaire et detail ;
- documenter l'API.

`Callout::make(message)->withVariant('info'|'warning'|'danger'|'success')->withTitle()->withIcon()` — FieldOrSectionInterface layout, renders styled notice in form+detail views. `FieldCollection.add()` uses `elseif ($item instanceof FieldInterface)` to handle all non-field layout types implicitly. 18 tests.

### BKL-111 - [feature/P2] Ajouter une action Replicate

Statut : livré

Note : ReplicateAction (clone PHP, reset ID, associations inverses vidées par défaut), BeforeReplicate/AfterReplicate events, configureReplicateFields(), route admin_resource_replicate POST, bouton Duplicate dans show/edit templates.

Objectif : dupliquer un record depuis une page edit/detail, comme `Replicate` sur Order.

Attendu :

- ajouter `ReplicateAction` ;
- permettre de choisir champs et relations copiables ;
- fournir hooks avant/apres duplication ;
- gerer redirection vers edit du clone ou liste ;
- ajouter tests sur relations exclues/incluses.

### BKL-112 - [feature/P2] Ajouter ForceDeleteAction et BulkForceDeleteAction

Statut : ✅ livré — ForceDeleteAction + BulkForceDeleteAction avec guard isSoftDeletable, canForceDelete()/canForceDeleteRecord(), route POST force-delete, CSRF (separator `.`), 13 tests (7 fonctionnels + 5 unitaires + 1 route doc).

Objectif : completer le workflow soft delete avec suppression definitive.

Attendu :

- ajouter `ForceDeleteAction` et `BulkForceDeleteAction` ;
- ajouter hooks `canForceDelete()` et roles dedies ;
- harmoniser filtre trashed, restore et force delete ;
- documenter le risque destructif et les garanties CSRF ;
- ajouter tests fonctionnels.

### BKL-113 - [feature/P2] Ajouter le drag-and-drop reordering de records

Statut : ✅ livré — `reorderable(field)` sur AbstractResource, endpoint POST `/{slug}/reorder` CSRF+canEditRecord, auto-sort position, désactivation pagination/filtres, Stimulus `lumine-reorder` avec DragEvent natif + prefers-reduced-motion, 9 tests PHP + 3 JS.

Objectif : reproduire le reordering Brands.

Attendu :

- ajouter une API `reorderable(field: 'position')` ;
- fournir endpoint CSRF pour persister l'ordre ;
- definir l'interaction avec pagination, filtres, tri et permissions ;
- ajouter un controller Stimulus teste.

### BKL-114 - [feature/P2] Ajouter des colonnes copyable

Statut : [x] fait

Implémenté via `CopyableFieldTrait` + `CopyableFieldInterface` sur `AbstractField`, `lumine_clipboard_controller.js` (Stimulus outlets → lumine-toast), wrapper Twig inline avec SVG, EN+FR translations.

Objectif : permettre de copier une valeur de cellule, par exemple un email.

Attendu :

- ajouter `copyable()` sur fields de table ;
- integrer Stimulus clipboard avec feedback toast ;
- supporter valeur affichee vs valeur copiee ;
- ajouter tests JS et rendu Twig.

### BKL-115 - [feature/P2] Ajouter tooltips et URL externes sur actions

Statut : done

Objectif : couvrir les actions Brands : `Visit website` et tooltips sur icones.

Attendu :

- ajouter `tooltip()` sur actions ;
- permettre URL absolue externe avec target configurable ;
- valider/sanitizer les URLs ;
- assurer rendu accessible via `aria-label`/`title` ;
- documenter route Symfony vs URL absolue.

Livré : TooltipActionInterface + TooltipActionTrait sur AbstractAction et RowAction, LinkAction (http/https), instanceof Twig test, ExternalUrlActionInterface, title+aria-label dans les templates.

### BKL-116 - [feature/P2] Ajouter badges dynamiques et raccourcis clavier sur actions

Statut : [x] livré — BadgeCapableInterface/Trait + ShortcutCapableInterface/Trait sur AbstractAction/RowAction/ModalAction ; lumine_shortcuts_controller.js Stimulus ; rendu badges server-side sur show/edit ; table conflits clavier dans docs/actions.md.

Objectif : couvrir les badges d'action et shortcuts type `Cmd+Shift+P`.

Attendu :

- ajouter `badge()` / `badgeColor()` sur actions ;
- accepter valeur statique ou callback Doctrine/record avec garde N+1 ;
- ajouter `shortcut()` sur actions de page/detail ;
- implementer les raccourcis via Stimulus avec nettoyage dans `disconnect()` ;
- documenter les conflits navigateur possibles.

### BKL-117 - [feature/P2] Ajouter modes d'affichage des filtres

Statut : terminé

Objectif : supporter filtres inline, panneau collapsible et filtres au-dessus du contenu.

Attendu :

- ajouter une option de layout des filtres par resource ;
- conserver etat URL et badge de nombre actif ;
- verifier responsive et accessibilite ;
- couvrir le cas Products "filters above content".

Implémenté : FilterLayout enum (Inline/CollapsiblePanel/AboveContent), withFilterLayout() sur AbstractResource, template conditionnel dans ResourceList.html.twig, lumine-collapsible réutilisé pour le panneau collapsible.

### BKL-118 - [feature/P2] Ajouter un TernaryFilter explicite

Statut : [x] done

Objectif : fournir un filtre boolean trois etats avec libelles configurables.

Attendu :

- verifier si `BooleanFilter` actuel couvre deja tout le besoin ;
- sinon ajouter `TernaryFilter` ;
- documenter difference entre `BooleanFilter` et `TernaryFilter` ;
- ajouter tests composant.

Implémenté : `TernaryFilter` extends `AbstractFilter`, type `'ternary'`, fluent `withTrueLabel/withFalseLabel/withNullLabel` (immutable clones), apply() identique à `BooleanFilter`. Twig branch `filter.type == 'ternary'` dans `ResourceList.html.twig`. Demo : `ArticleResource.featured` remplacé. 19 tests unitaires.

### BKL-119 - [feature/P2] Permettre le placement header/page des actions import/export

Statut : terminé

Objectif : reproduire `Import product categories` et `Export brands` en header actions.

Attendu :

- customiser label, icon, couleur et emplacement des actions import/export ;
- garder les endpoints actuels pour BC ;
- verifier roles, CSRF et formats ;
- ajouter demo.

Implémentation : ActionPlacement enum + PlaceableActionInterface/ColorableActionInterface/LabelableActionInterface · withLabel/withIcon/withColor/withPlacement sur ImportAction/ExportAction · header_actions block dans layout.html.twig · list.html.twig override · ux_icon() pour les SVGs.

- ~~BKL-119-debt-01~~ ✅ [review-debt] : `configureActions()` appelé deux fois par requête sur la page liste — une fois dans `header_actions` (list.html.twig), une fois dans ResourceListComponent. Risque N+1 si configureActions() devient non-trivial. Passer `headerActions` précalculé depuis le contrôleur. **Résolu** : `actions` précalculé dans `AdminController::list()`, `list.html.twig` utilise `actions.all()` au lieu de `resource.configureActions().all()`.

### BKL-120 - [feature/P2] Ajouter une sous-navigation de resource

Statut : fait (PR #144)

Objectif : relier `View`, `Edit`, relation managers et pages enfants avec des tabs de resource.

Attendu :

- ajouter sous-navigation par resource ;
- supporter pages show/edit/custom/relation managers ;
- gerer breadcrumbs et etat actif ;
- eviter les doublons avec les tabs de table (`BKL-091`).

### BKL-121 - [feature/P2] Ajouter des pages relationnelles dediees

Statut : fait (PR #146)

Objectif : gerer des pages enfants dediees type `Posts > Comments`, en plus des relation managers embeds.

Attendu :

- ajouter nested routes relationnelles dediees ;
- gerer breadcrumbs, ownership, security et actions ;
- reutiliser autant que possible les relation managers existants ;
- documenter les differences avec l'embed actuel.

### BKL-122 - [feature/P2] Ajouter un mode CRUD modal sur la liste

Statut : fait (PR #150)

Objectif : creer, editer et supprimer des records sans quitter la liste, comme le mode "Manage records" Filament.

Attendu :

- ajouter un mode resource opt-in ;
- reutiliser le formulaire resource existant dans des modales ;
- gerer validation, flash, rafraichissement de liste et permissions ;
- tester create/edit/delete en modal.

### BKL-123 - [feature/P3] Ajouter un centre de notifications

Statut : [x] done

Objectif : distinguer flash/toasts ephemeres et panneau de notifications persistant.

Attendu :

- definir si le stockage appartient au bundle ou a l'application ;
- fournir une abstraction minimale compatible Symfony ;
- rendre le panneau et l'etat vide ;
- documenter l'integration.

Implémenté : NotificationInterface + SessionNotificationStorage (session key: lumine_admin.notifications) + NotificationService facade + 2 routes POST CSRF-protégées + panneau dropdown Stimulus header + état vide + traductions EN/FR.

### BKL-124 - [feature/P3] Ajouter un BuilderField

Statut : livré ✅

Objectif : supporter des blocs de contenu heterogenes comme les builder blocks Projects.

Attendu :

- etudier un `BuilderField` distinct de `CollectionField` ;
- supporter plusieurs types de blocs avec schemas differents ;
- definir stockage et validation ;
- ne pas prioriser avant `BKL-104`.

Livré : `BuilderBlockDefinition` (VO immutable clone-based), `BuilderField` (extends `AbstractField`, `withBlock()`/`withAllowReorder()`), `BuilderType` (PRE_SET_DATA + PRE_SUBMIT + CallbackTransformer JSON), `lumine_builder_controller.js` (Stimulus: add/remove/reorder + dropdown picker), branche `lumine_builder` dans `_section.html.twig`, clés i18n EN+FR. Tests unitaires (14) et fonctionnels (3) couvrant render, existing blocks, submit JSON. Fixes collatéraux : `canDelete` manquant dans `edit()` (BKL-120) et icônes heroicons `arrow-up-tray`/`arrow-down-tray` manquantes (BKL-119).

### BKL-125 - [feature/P3] Ajouter des layouts de colonnes de table

Statut : ✅ livré — PR #162 / #164 (`StackedColumn` + `FieldCollection::getColumnLayout()`, wiring `ResourceListComponent`)

Objectif : permettre des colonnes multi-row, split et stack.

Attendu :

- ajouter des layouts de colonnes dans les tables ;
- supporter stack de champs dans une cellule ;
- definir tri/search/export pour les champs imbriques ;
- ajouter demo.

### BKL-126 - [feature/P3] Ajouter le live polling des listes

Statut : ✅ livré — fix inclus (commit 83a17bf)

Objectif : rafraichir automatiquement une table, comme Expenses toutes les 30 secondes.

Attendu :

- ajouter `poll(interval)` sur les listes LiveComponent ;
- preserver selection bulk, pagination, filtres et modales ouvertes ;
- ajouter garde-fous de performance ;
- documenter les usages recommandes.

Fix : syntaxe `data-poll` inversee dans `ResourceList.html.twig` — `$render|delay(N)` → `delay(N)|$render` (le modificateur doit preceder l'action). Provoquait un 500 en boucle sur toute resource utilisant `poll()`.

### BKL-127 - [feature/P3] Enrichir le maker par introspection Doctrine

Statut : done

Objectif : generer automatiquement champs, filtres et relations de base depuis le modele.

Attendu :

- introspecter metadata Doctrine ;
- generer fields pertinents par type ;
- proposer filtres/relations de base ;
- garder le fichier genere sobre et reviewable ;
- tester la generation sur plusieurs entites fixtures.

Implémentation : MakeAdminResource enrichi (TextareaField, DateField, TimeField, EnumField, RelationField, configureFilters automatique).

### BKL-114-debt-01 - [review-debt] transitionend listener in lumine_toast_controller missing e.target guard

Statut : fait (PR #151)

Découvert lors de la review BKL-114. Pre-existing in `assets/controllers/lumine_toast_controller.js`: `{ once: true }` handler fires on the first child `transitionend` that bubbles — not the item's own. Now exposed by the `addItem()` method path used by the clipboard controller.

Attendu :
- nommer le handler transitionend
- ajouter un guard `e.target === item`
- appeler `removeEventListener` manuellement (pas `{ once: true }`)

### BKL-128 - [demo/P3] Ajouter une demo metier HR/Shop inspiree Filament

Statut : livré
Livré : `feat/bkl-128-hr-demo` — Department, Employee, LeaveRequest + 8 départements, 15 employés, 12 congés en fixtures ; DepartmentResource, EmployeeResource (Tabs+TableTabs), LeaveRequestResource (ModalActions approve/reject) ; 13 smoke tests ; demo-coverage.md mis à jour.

Objectif : disposer d'une demo de parite produit avec donnees metier realistes.

Attendu :

- ajouter progressivement entites/resources demo `Employee`, `Department`, `LeaveRequest`, `Expense`, `ExpenseLine`, `Timesheet`, `Project` ou equivalents Shop ;
- ne pas commencer avant les briques transverses prioritaires (`BKL-088` a `BKL-106`) ;
- ajouter fixtures realistes et smoke tests ;
- mettre a jour `docs/demo-coverage.md`.

### BKL-129 - [review-debt] BuilderField: evaluer passage a un pattern clone-based pour withBlock/withAllowReorder

Statut : fait

Source : revue BKL-124 — finding #1.

Decision : renommer les methodes mutantes plutot que clone-based. `withBlock()` → `addBlock()` (semantique collection), `withAllowReorder()` → `allowReorder()` (coherent avec `toggleable()`, `badge()` dans `AbstractField`). `BuilderField` reste mutable comme `AbstractField`. Tous les appelants mis a jour (src, tests, fixture, demo, docs).

### BKL-130 - [review-debt] BuilderType: ajouter des tests unitaires pour le transformer et PRE_SUBMIT

Statut : fait (PR #155)

Source : revue BKL-124 — finding #7.

Ajouter des tests unitaires couvrant : `reverseTransform` produit un JSON valide avec la cle `_type` ; `PRE_SUBMIT` ignore les blocs de type inconnu ; le transformer ignore les items malformes.

### BKL-131 - [debt] lumine_toggle_controller.test.js — 3 tests en echec

Statut : fait (PR #154)

`tests/js/lumine_toggle_controller.test.js` a 3 tests qui echouent depuis la branche main, non lies a une US recente :

- `toggle inverts checkbox checked and updates aria-checked`
- `onKeydown Enter triggers toggle`
- `onKeydown Space triggers toggle`

Tous echouent avec `expected false to be true` sur `checkbox.checked` apres dispatch d'un evenement `click`/`keydown`. Probable probleme de timing JSDOM (l'action Stimulus ne fire pas dans la meme microtask que le dispatch) — verifier si `await userEvent.click()` ou `await vi.runAllTimersAsync()` resout le probleme.

Attendu :
- diagnostiquer la cause exacte (timing JSDOM, wiring Stimulus, ou bug controller)
- corriger le test ou le controller selon la cause
- s'assurer que les 33 tests JS passent en entier

## Audit Fable 5 — findings non tracés (ajout 2026-06-23)

Findings issus des fichiers `test-fable/` identifiés lors de la revue croisée du 2026-06-23 comme n'ayant aucun ticket BKL existant. Organisés en trois sous-groupes : qualité/sécurité (`05-code-review.md`), incohérences de design (`04-incoherences.md`), fonctionnalités manquantes structurantes (`06-fonctionnalites-manquantes.md`).

---

### BKL-132 - [debt/P1] AdminController — extraction ExportService / ImportService ✅

Source : `test-fable/05-code-review.md` — REV AdminController (god class 1020 lignes).

`AdminController` cumule routing, CRUD, export CSV/XLSX, import CSV, navigation, relation managers et sécurité dans un seul fichier. Extraire au minimum `ExportService` et `ImportService` pour réduire la surface de test et permettre la réutilisation.

Attendu :
- Créer `ExportService` (méthode `streamCsv()` et `streamXlsx()`) + `ImportService` (méthode `import()`)
- Déléguer depuis les actions `export()` et `import()` du contrôleur
- Aucune régression fonctionnelle

✅ Livré : `ExportService` (`streamCsv`/`streamXlsx`, `sanitizeExportCellValue` privée) + `ImportService` (`processCsvImport`) dans `src/Service/`. `AdminController` délègue aux deux services ; méthodes privées supprimées du contrôleur. Auto-wiré via `config/services.yaml`.

---

### BKL-133 - [bug/P2] sanitizeExportCellValue — tabulation et CR non échappés

✅ **Livré** — PR#169 mergée

Source : `test-fable/05-code-review.md` — AdminController.

`sanitizeExportCellValue()` échappe les sauts de ligne (`\n`) mais pas la tabulation (`\t`) ni le retour chariot (`\r`). Un champ texte contenant `\t` casse les colonnes CSV ; `\r` peut causer des problèmes d'interopérabilité Excel/LibreOffice.

Livré : `\t` et `\r` ajoutés à `str_replace()` dans `sanitizeExportCellValue()` — CSV et XLSX. 1 nouveau test `testExportCsvSanitizesTabAndCarriageReturn`.

---

### BKL-134 - [bug/P2] import() — validation du type MIME réel absente, fgetcsv() sans longueur max

✅ **Livré** — PR #bkl-134

Source : `test-fable/05-code-review.md` — AdminController.

L'action `import()` se fie à l'extension déclarée par le client sans vérifier le type MIME réel du fichier (risque d'upload arbitraire). Par ailleurs, `fgetcsv()` est appelé sans argument `length`, ce qui peut bloquer sur des lignes très longues.

Corrigé :
- Whitelist MIME `['text/csv', 'text/plain', 'application/csv', 'application/vnd.ms-excel']` via `$file->getMimeType()` avant traitement
- `fgetcsv($handle, length: 65536)` sur les deux appels (header skip + boucle)
- Bonus : doublon `use GroupableFieldInterface` + `$groupBy`/`$groupDir` dans `ResourceListComponent` (bug BKL-125 non nettoyé)

---

### BKL-135 - [bug/P2] relationNew() — add($child) exécuté sur GET

Statut : ✅ Livré — PR #172

Source : `test-fable/05-code-review.md` — AdminController.

Dans `relationNew()`, `$parentCollection->add($child)` est appelé dès la requête GET afin de rattacher l'enfant au parent pour la validation. Cette mutation de l'entité parente sur GET peut déclencher une mise à jour Doctrine involontaire si l'UnitOfWork est flushé ailleurs dans la même requête.

Livré : `add($child)` déplacé dans la branche `isSubmitted && isValid` de `relationNew()`. Test `testRelationNewGetDoesNotMutateParentCollection` ajouté.

---

### BKL-136 - [bug/P1] denyUnauthorizedAction() — match sans branche default → UnhandledMatchError 500

Source : `test-fable/05-code-review.md` — AdminController.

L'expression `match` dans `denyUnauthorizedAction()` ne couvre pas tous les cas possibles. L'ajout d'un nouveau `AdminPermission` case sans mettre à jour ce match lève une `UnhandledMatchError` non attrapée → HTTP 500 opaque.

Attendu : ajouter une branche `default => null` (ou logguer + lever une exception métier explicite).

Livré : branche `default => throw new \LogicException(...)` dans `denyUnauthorizedAction()` — message explicite incluant le nom de l'action inconnue. Test unitaire via réflexion vérifie que `\LogicException` (catchable) remplace `UnhandledMatchError` (uncatchable). Correction annexe : doublons de `use`/propriétés/méthodes dans `ResourceListComponent` introduits par BKL-125 supprimés pour débloquer la suite de tests.

---

### BKL-137 - [bug/P2] Soft-delete par duck-typing — toute propriété deletedAt active la feature

Statut : ✅ Livré — PR #179

Source : `test-fable/05-code-review.md` — AbstractResource / `test-fable/01-architecture.md`.

La détection soft-delete se fait par réflexion sur la présence d'une propriété `deletedAt`, sans vérifier son type. Toute entité possédant un champ `deletedAt` de type quelconque (string, int, bool) active silencieusement la corbeille.

Livré : `isSoftDeletable()` vérifie via `ReflectionNamedType` que le type est `\DateTimeImmutable` ou `\DateTimeInterface` (nullable autorisé). 5 tests unitaires ajoutés.

---

### BKL-138 - [bug/P2] getLabel() — pluralisation naïve produit « Categorys », « Companys »

Statut : ✅ Livré — PR #173

Source : `test-fable/05-code-review.md` — AbstractResource.

`getLabel()` pluralise en ajoutant `'s'` au nom de classe. Les noms se terminant par `y` (Category, Company) produisent des labels incorrects. Idem pour les mots irréguliers (Person → Persons au lieu de People).

Livré : `doctrine/inflector ^2.0` ajouté en dépendance explicite. `getPluralLabel()` utilise `InflectorFactory` pour la pluralisation correcte. `pluralLabel` param ajouté à `AsAdminResource` pour override explicite. 6 tests unitaires ajoutés.

---

### BKL-139 - [bug/P2] resolveBadge() — avale tout \Throwable silencieusement

Statut : ✅ Livré — PR #174

Source : `test-fable/05-code-review.md` — AbstractResource.

Le catch sur `\Throwable` dans `resolveBadge()` retourne `0` sans logger, rendant les badges buggés invisibles en production.

Livré : `AbstractResource` implémente `LoggerAwareInterface` via `LoggerAwareTrait`. `catch (\Throwable $e)` log un `warning` avec classe, message et contexte exception. 2 tests unitaires ajoutés.

---

### BKL-140 - [bug/P3] ColorField — rejette les couleurs 4 et 8 chiffres (#rgba, #rrggbbaa)

Source : `test-fable/05-code-review.md` — Field.

La regex de validation CSS color accepte uniquement les formats 3 et 6 chiffres hexadécimaux. Les formats 4 (`#rgba`) et 8 (`#rrggbbaa`) chiffres (CSS Color Level 4) sont rejetés.

Livré : regex étendue `#[0-9a-fA-F]{3,4}|#[0-9a-fA-F]{6}|#[0-9a-fA-F]{8}`. 18 assertions. — PR #184 ✅

---

### BKL-141 - [bug/P3] generateLabel() — acronymes mal découpés (apiKey → « Api Key », userID → « User I D »)

Source : `test-fable/05-code-review.md` — Field.

La fonction `generateLabel()` utilise un split naïf sur les majuscules. Les acronymes (`ID`, `URL`, `API`) sont découpés lettre par lettre.

Livré : regex lookbehind/lookahead `(?<=[a-z])(?=[A-Z])|(?<=[A-Z])(?=[A-Z][a-z])`. 20 tests. — PR #185 ✅

---

### BKL-142 - [bug/P2] FileField::renderValue() — nom de fichier non encodé pour l'URL

Statut : ✅ Livré — PR #175

Source : `test-fable/05-code-review.md` — Field.

Le nom de fichier est injecté directement dans le `href` sans `rawurlencode()`. Un fichier dont le nom contient des espaces ou des caractères spéciaux produit un lien cassé.

Livré : `rawurlencode()` appliqué sur le segment filename dans le `href`. Texte du lien reste non-encodé. 2 tests ajoutés.

Attendu : appliquer `rawurlencode()` sur le segment nom de fichier dans l'URL générée.

---

### BKL-143 - [bug/P2] AbstractFilter::isEmpty() — tout array non-vide considéré non-vide à tort

Statut : ✅ Livré — PR #176

Source : `test-fable/05-code-review.md` — Filter.

`isEmpty()` retourne `false` pour tout `array` passé en valeur, même un tableau de chaînes vides `['', '']`. Les filtres multi-valeurs (EntityFilter multiple, QueryBuilderFilter) apparaissent actifs alors qu'ils ne filtrent rien.

Livré : `array_filter($value, fn($v) => $v !== null && $v !== '') === []` comme critère vide pour les arrays. 6 cas de test ajoutés.

---

### BKL-144 - [bug/P2] BooleanFilter — ne reconnaît pas 'true' / 'on' comme vraies valeurs booléennes

Statut : ✅ Livré — PR #177

Source : `test-fable/05-code-review.md` — Filter.

`BooleanFilter` compare strictement à `true`/`false` booléens. Les valeurs de query string `'true'`, `'on'`, `'1'` (issues de checkbox HTML) ne sont pas reconnues.

Livré : `AbstractFilter::parseBooleanValue()` helper via `filter_var(FILTER_VALIDATE_BOOLEAN)`. `BooleanFilter` et `TernaryFilter` utilisent ce helper. 10 tests ajoutés.

---

### BKL-145 - [bug/P2] TagsType::reverseTransform — trim(null) deprecated PHP 8.1+

Source : `test-fable/05-code-review.md` — Form.

`reverseTransform()` appelle `trim()` sur chaque valeur du tableau sans vérifier que la valeur est une string. Sur PHP 8.1+, `trim(null)` déclenche une `TypeError`.

Livré : closure explicite appelant `trim()` uniquement sur les strings. Non-strings filtrés en aval. 7 tests ajoutés. — PR #178 ✅

---

### BKL-146 - [bug/P2] BulkAction::execute() — paramètre $resource ignoré

Statut : ✅ Livré — PR #180

Source : `test-fable/05-code-review.md` — Action.

La méthode `BulkAction::execute()` reçoit `$resource` en paramètre mais ne l'utilise pas dans l'implémentation de base. Toute bulk action custom qui s'appuie sur ce paramètre se retrouve sans resource.

Livré : `$resource` transmis en 3e argument à `executeWithLifecycle()`. Hooks `validateUsing/before/after` reçoivent désormais `(array $ids, EM $em, AbstractResource $resource)`. 7 tests ajoutés.

---

### BKL-147 - [bug/P2] AbstractTableWidget::resolveRows() — resource non enregistrée = retour silencieux

Source : `test-fable/05-code-review.md` — Dashboard.

Si la resource référencée par un `AbstractTableWidget` n'est pas enregistrée dans le registry, `resolveRows()` retourne silencieusement un tableau vide sans log ni exception. Le widget s'affiche vide sans aucun indice.

Livré : `\RuntimeException` levée avec slug + classe widget. Tests unitaires ajoutés. — PR #181 ✅

---

### BKL-148 - [bug/P2] NavigationLink — interdit les URLs relatives (liens internes /reports)

Source : `test-fable/05-code-review.md` — Navigation / `test-fable/04-incoherences.md`.

La validation de `NavigationLink::url` impose un schéma `http(s)://`, rendant impossibles les liens internes relatifs comme `/reports` ou `{{ path('app_report') }}`.

Livré : URLs relatives (`/...`) et ancres (`#...`) autorisées. 5 tests ajoutés. — PR #182 ✅

---

### BKL-149 - [debt/P3] Slugs réservés non protégés — collision de routes silencieuse

Source : `test-fable/05-code-review.md` — Routing.

Les slugs `new`, `bulk`, `import`, `export` sont utilisés comme segments de route par le bundle. Une resource dont le slug correspond à l'un de ces mots écrase silencieusement la route du bundle sans erreur au boot.

Livré : `RESERVED_SLUGS` + guard `\InvalidArgumentException` dans `ResourceRegistry::initialize()`. 4 tests dataProvider. — PR #187 ✅

---

### BKL-150 - [debt/P3] lumine_xlsx_available figé à la compilation du conteneur

Source : `test-fable/05-code-review.md` — Bundle.

Le paramètre `lumine_xlsx_available` est résolu une seule fois à la compilation. Installer/désinstaller PhpSpreadsheet sans vider le cache ne reflète pas le changement en prod.

Livré : détection runtime `class_exists(Spreadsheet::class)` dans ExportService/Twig extension — paramètre compilé supprimé. — PR #186 ✅

---

### BKL-151 - [debt/P3] table.html.twig — condition colonne Actions dupliquée

Source : `test-fable/05-code-review.md` — templates.

La condition d'affichage de la colonne « Actions » dans `table.html.twig` est écrite deux fois (header et body). Toute modification doit être répercutée manuellement.

Livré : `{% set hasActionColumn = ... %}` extrait en ligne 3, 4 occurrences (thead/colspan/tbody/tfoot) unifiées. — PR #188 ✅

---

### BKL-152 - [bug/P2] Boutons modal/bulk/row actions — requiredRole non vérifiée côté template

Source : `test-fable/05-code-review.md` — templates / `test-fable/04-incoherences.md`.

Les boutons d'actions row, bulk et modal sont rendus dans certains templates sans vérifier `is_granted(action.requiredRole)`, contrairement aux actions header. Un utilisateur non autorisé voit les boutons (ils échouent côté serveur mais la UI est incorrecte).

Attendu : uniformiser le guard `is_granted` sur tous les types d'actions dans les templates de liste.

> ✅ Implémenté : guard `is_granted(action.requiredRole)` ajouté sur les boucles row/modal/bulk dans `table.html.twig` et `ResourceList.html.twig`.

---

### BKL-153 - [debt/P3] Conventions de factory hétérogènes — new() / make() / forEnum() / forEntity()

Source : `test-fable/04-incoherences.md`.

Les classes de configuration utilisent trois noms de factory différents pour le même geste : `new()`, `make()`, `forEnum()`, `forType()`, `forEntity()`. Aucune règle documentée ne guide le choix.

Livré : `new()` déprécié (E_USER_DEPRECATED) sur AbstractField/Filter/Entry + widgets ; `forFoo()` conservé pour valeur sémantique. Convention documentée dans CONTRIBUTING.md. — PR #189 ✅

---

### BKL-154 - [debt/P3] Setters hétérogènes — min()/max() vs setMin()/setMax() ; section sans with*

Source : `test-fable/04-incoherences.md`.

`RangeFilter` expose `min()`/`max()` sans préfixe, `NumberField` expose `setMin()`/`setMax()`. Par ailleurs, `Section::description()` n'a pas de préfixe `with*`, violant la règle de nommage des setters fluents (cf. mémoire projet `feedback_twig_setter_naming.md`).

Livré : `withMin/Max/Step/Description/Collapsible/Columns/Fields()` sur Filter/Field/Section. Anciens noms aliasés E_USER_DEPRECATED. — PR #190 ✅

---

### BKL-155 - [debt/P3] MoneyField::number_format — format FR figé, non locale-aware

Source : `test-fable/04-incoherences.md`.

`MoneyField` formate les montants avec `, ` (virgule + espace insécable) indépendamment de la locale de l'application. Les installations en anglais affichent un format inattendu.

Livré : `LOCALE_SEPARATORS` map + `\Locale::getDefault()` + `withLocale()/withDecimalSeparator()/withThousandsSeparator()`. 20+ locales couvertes. — PR #191 ✅

---

### BKL-156 - [debt/P3] FilterCollection / ActionCollection — interfaces Countable/itérable incohérentes

Source : `test-fable/04-incoherences.md`.

`FilterCollection` implémente `Countable` mais pas `\IteratorAggregate`. `ActionCollection` n'implémente ni l'un ni l'autre. L'usage en `foreach` ou `count()` direct est impossible sans passer par `.all()`.

Livré : `Countable + IteratorAggregate` sur FilterCollection, ActionCollection, BulkActionCollection, RowActionCollection, ModalActionCollection. — PR #192 ✅

---

### BKL-157 - [feature/P1] Recherche et tri sur les relations (jointures DQL)

✅ **Livré** — PR en cours (branche `feat/BKL-157-relation-join-sort-filter`)

Source : `test-fable/06-fonctionnalites-manquantes.md` — #2 (classé structurant par Fable).

Il est impossible de trier ou filtrer la liste sur un champ d'une entité liée (`author.name`, `category.title`). La fonctionnalité requiert la génération de jointures dans le QueryBuilder, dépend de BKL-027 (alias Doctrine `e`, livré).

Livré :
- Détection des champs `relation.field` dans `sort` et `configureFilters()` (chemin pointé)
- Génération automatique du `LEFT JOIN` correspondant dans `buildFilteredQueryBuilder()` via registre de jointures idempotent (`$ensureJoin`)
- Validation via `ClassMetadata::hasAssociation()` — anti-injection DQL
- Démo : `OrderResource::configureFilters()` avec `TextFilter` sur `customer.name`
- 5 tests dans `RelationJoinTest` : tri ASC/DESC, filtre texte, fallback relation inconnue, déduplication de jointure

---

### BKL-158 - [feature/P2] Validation groups et FormType custom par resource

Source : `test-fable/06-fonctionnalites-manquantes.md` — #6.

Il n'est pas possible de définir des groupes de validation différents selon l'opération (création vs édition), ni de passer des options de FormType custom (ex. `attr`, `required`, `constraints` dynamiques) par resource.

Livré : `configureFormOptions(string $operation): array` sur `AbstractResource` — mergé dans `buildEntityForm()`. Docs + 5 tests. — PR #183 ✅

---

### BKL-159 - [feature/P3] Import CSV — mapping de colonnes, séparateur configurable, dry-run

Source : `test-fable/06-fonctionnalites-manquantes.md` — #9.

L'import CSV suppose une correspondance exacte entête → propriété et un séparateur `,`. Aucun mode dry-run / prévisualisation n'est disponible avant le flush.

Livré : `withSeparator()`, `withColumnMapping()`, `withDryRun()` sur `ImportAction`. Badge dry-run en template. 13 tests. — PR #193 ✅

Attendu :
- Permettre de configurer le séparateur via `ImportAction::withSeparator()`
- Ajouter un mapping explicite colonne → propriété (optionnel, fallback auto)
- Ajouter un mode `dryRun` qui valide sans flush et retourne un rapport

---

### BKL-160 - [feature/P3] Navigation précédent/suivant entre records sur la page show/edit

Source : `test-fable/06-fonctionnalites-manquantes.md` — #13.

La page de détail n'offre pas de navigation vers le record précédent ou suivant dans la liste courante (avec les filtres et le tri actifs).

Livré : `findAdjacentRecords()` dans AdminController, liens prev/next dans show.html.twig et edit.html.twig. — PR #194 ✅

---

### BKL-161 - [feature/P3] Impersonation switch_user dans le menu utilisateur

Source : `test-fable/06-fonctionnalites-manquantes.md` — #14.

Aucune interface d'impersonation (`switch_user` Symfony) n'est exposée dans le menu utilisateur admin, alors que la feature est disponible dans le framework.

Livré : config `impersonation.enabled` + UI sidebar + exit banner + 4 tests fonctionnels. — PR #195 ✅

---

### BKL-162 - [feature/P3] Breadcrumb généralisé — pages import, relation form, wizard

Source : `test-fable/06-fonctionnalites-manquantes.md` — #17.

Le fil d'Ariane est présent sur les pages CRUD principales mais absent des pages secondaires (import, formulaire de relation, étapes wizard).

Attendu : étendre le block `breadcrumb` de chaque template secondaire avec le contexte resource + action.

Livré : entity label dans les breadcrumbs relation (form.html.twig + list.html.twig) + 3 tests fonctionnels. — PR #196 ✅

- `relation/form.html.twig` : breadcrumb affiche `resource.getEntityLabel(parent)` au lieu de `#id` pour cohérence avec show/edit
- `relation/list.html.twig` : idem — affiche le label de l'entité parente plutôt que l'identifiant brut
- import.html.twig, resource/new.html.twig, resource/edit.html.twig, resource/show.html.twig, resource/list.html.twig : breadcrumbs déjà présents et complets
- `modal_crud_form.html.twig`, `modal_action_form.html.twig`, `inline_create_form.html.twig` : partials turbo-frame, pas de breadcrumb (pas de contexte page complète)
- `_wizard.html.twig` : composant embarqué dans new/edit, breadcrumb hérité du template parent
- 3 tests fonctionnels ajoutés pour valider le label dans le breadcrumb relation (new, edit, list)

---

### BKL-163 - [feature/P2] Audit log — historique des modifications admin

Source : `test-fable/06-fonctionnalites-manquantes.md` — #20.

Aucun historique des actions admin (qui a créé/modifié/supprimé quoi et quand) n'est disponible.

Livré : `AuditLogSubscriber` bundle · entité `AdminAuditLog` (app) · `AuditLogResource` read-only · config `audit_log.enabled/entity_class` · 7 tests. — PR #197 ✅

---

### BKL-164 - [feature/P3] DataCollector Symfony — panneau debug AdminBundle

Source : `test-fable/06-fonctionnalites-manquantes.md` — #24.

Aucun DataCollector n'est enregistré pour le bundle. En mode debug, il est impossible de voir les resources chargées, les actions exécutées, ou les requêtes générées par les filtres.

Livré : `AdminDataCollector` + template WebProfiler · enregistrement conditionnel via `interface_exists` · 7 tests unitaires. — PR #198 ✅
- Implémenter `DataCollectorInterface` avec : resource active, nombre de résultats, requête DQL, filtres appliqués
- Enregistrer comme service `data_collector` avec template Profiler

---

### BKL-165 - [debt/P1] Tests unitaires Infolist entries (12/16 sans couverture)

Statut : ✅ Livré — PR #199

Source : `docs/internal/test-coverage-gaps.md` — audit couverture 2026-06-25.

Livré : 12 fichiers de test créés (TextEntry, BadgeEntry, IconEntry, ImageEntry, MediaEntry, RichTextEntry, KeyValueEntry, TableEntry, RepeatableEntry, Section, ColorPalette, SafeUrl). 166 tests, 245 assertions, couverture 100% lignes.

---

### BKL-166 - [debt/P1] Tests unitaires Actions CRUD (sans test unitaire dédié)

Statut : ✅ Livré — PR #201

Source : `docs/internal/test-coverage-gaps.md` — audit couverture 2026-06-25.

Livré : 8 fichiers de test (CreateAction, EditAction, DeleteAction, ShowAction, ForceDeleteAction, ReplicateAction, ModalAction, ModalSecondaryAction). 101 tests, 225 assertions, couverture 100% sur AbstractAction + ModalAction.

---

### BKL-167 - [debt/P1] Vitest Stimulus controllers P0 — wizard, tabs, modal_action, reactive_form, autocomplete

Statut : ✅ Livré — PR #203

Source : `docs/internal/test-coverage-gaps.md` — audit couverture 2026-06-25.

Livré : 5 fichiers Vitest (wizard 9 tests, tabs 6 tests, modal_action 9 tests, reactive_form 10 tests, autocomplete 16 tests). 85 tests, tous verts.

---

### BKL-168 - [debt/P2] Vitest Stimulus controllers P1 — builder, bulk, collection, repeater, slug, dropdown

Statut : ✅ Livré — PR #200

Source : `docs/internal/test-coverage-gaps.md` — audit couverture 2026-06-25.

Livré : 6 fichiers Vitest (builder, bulk, collection, repeater, slug, dropdown). 87 tests, tous verts.

---

### BKL-169 - [debt/P2] Vitest Stimulus controllers P2 — inline_create, modal_crud, notifications, shortcuts, toast, chart

Statut : ✅ Livré — PR #202

Source : `docs/internal/test-coverage-gaps.md` — audit couverture 2026-06-25.

Livré : 6 fichiers Vitest (inline_create, modal_crud, notifications, shortcuts, toast, chart). 85 tests, tous verts. chart.js ajouté en dépendance.

---

### BKL-170 - [debt/P2] Tests unitaires Form types manquants

Source : `docs/internal/test-coverage-gaps.md` — audit couverture 2026-06-25.

6 des 11 Form types n'ont aucun test : `RichTextType`, `RepeaterType`, `SlugType`, `PasswordType`, `RepeatedPasswordType`, `KeyValueType`. Les logiques de transformation (`transform()`/`reverseTransform()`) et les options Symfony Form ne sont pas validées. Risque : régressions silencieuses identiques à `TagsType::reverseTransform` (BKL-145).

Statut : ✅ Livré — PR #204

Livré : 6 tests TypeTestCase (RichTextType, RepeaterType, SlugType, PasswordType, RepeatedPasswordType, KeyValueType). 44 tests, tous verts.

---

### BKL-171 - [debt/P2] Tests Playwright edge cases et flows complexes

Source : `docs/internal/test-coverage-gaps.md` — audit couverture 2026-06-25.

Les 6 specs Playwright actuelles couvrent uniquement le happy path CRUD. Manquent : états d'erreur et validations de formulaire, flow Wizard complet (multi-step), actions bulk, page show / Infolist, export et import, filtres avancés (`DateRangeFilter`, `NumberRangeFilter`), impersonation, notifications.

Statut : ✅ Livré — PR #206

Livré : product.spec.ts + article.spec.ts + order.spec.ts étendus (validation, bulk, infolist, DateRange, NumberRange, export), wizard.spec.ts créé (flow complet multi-step).

---

### BKL-172 - [debt/P3] Tests unitaires Dashboard widgets manquants

Source : `docs/internal/test-coverage-gaps.md` — audit couverture 2026-06-25.

`BarChart`, `LineChart`, `PieChart` et `AbstractTableWidget` n'ont aucun test unitaire. La logique de requête (DQL, paramètres de période) et la structure de données retournée (labels/datasets) ne sont pas validées.

Statut : ✅ Livré — PR #205

Livré : 4 tests (BarChart, LineChart, PieChart, AbstractTableWidget). 45 tests, tous verts.

---

### BKL-173 - [debt/P3] Tests unitaires Fields manquants — KeyValueField, RangeField, StackedColumn

Source : `docs/internal/test-coverage-gaps.md` — audit couverture 2026-06-25.

`KeyValueField`, `RangeField` et `StackedColumn` n'ont aucun test unitaire. Couverture globale des Fields : 37/40 (92,5%).

Statut : ✅ Livré — PR #207

Livré : 3 tests (KeyValueField 11 tests, RangeField 17 tests, StackedColumn 13 tests). Couverture 100% lignes sur les 3 classes.

---

### BKL-174 - [debt/P3] Tests unitaires LocaleController

Source : `docs/internal/test-coverage-gaps.md` — audit couverture 2026-06-25.

`LocaleController` est le seul controller du bundle sans test fonctionnel. Il gère le changement de locale en session — un bug passerait inaperçu jusqu'à une remontée utilisateur.

Statut : ✅ Livré — PR #208

Livré : 9 tests fonctionnels (locale valide, target/referer redirect, URLs externes rejetées, locale invalide 400, CSRF 403, non-authentifié 302). Couverture 100% LocaleController.

---

## Done recemment verifie par audit

- Bundle moderne via `AbstractBundle`.
- Autoconfiguration des resources et dashboards.
- Route loader dynamique.
- CRUD complet incluant show, delete, restore, import, export.
- LiveComponent resource list.
- Global search.
- Rich fields et layouts avances.
- Relation managers.
- Dashboard widgets dynamiques.
- Demo app riche.
- Suite de tests existante avec 50 fichiers.

### BKL-175 - [bug/P1] `AdminDataCollectorTest` — `ResourceRegistry` final, ne peut pas être mockée

Source : régression détectée lors de l'audit de couverture BKL-165→174 (2026-06-25).

`AdminDataCollectorTest` génère 8 erreurs `ClassIsFinalException` : `ResourceRegistry` est déclarée `final`, PHPUnit ne peut donc pas créer de mock. Les 8 tests du DataCollector (BKL-164, PR #198) sont en échec depuis le merge.

Deux options :
- **A (recommandée)** : extraire une interface `ResourceRegistryInterface` et la typer dans `AdminDataCollector` — les tests mockent l'interface, pas la classe concrète.
- **B** : utiliser un vrai `ResourceRegistry` in-memory dans les tests (pas de mock).

Statut : ✅ Livré — PR #210

Livré : `ResourceRegistryInterface` créée (all, getBySlug, has, getByClass) · `ResourceRegistry implements ResourceRegistryInterface` · `AdminDataCollector` typé sur l'interface · tests mockent l'interface. Les 8 erreurs sont corrigées.

---

### BKL-176 - [bug/P2] Demo app — traductions manquantes pour la section RH

Source : signalement utilisateur — seules les clés s'affichent dans la section RH de l'app de démo (2026-06-25).

Les resources `DepartmentResource`, `EmployeeResource` et `LeaveRequestResource` utilisent des clés de traduction absentes de `app/translations/messages.en.yaml` (et `messages.fr.yaml`).

**Clés manquantes identifiées :**

Navigation :
- `nav.group.hr`

DepartmentResource :
- `resource.department.label`

EmployeeResource :
- `resource.employee.label`
- `employee.tab.profile`
- `employee.tab.employment`
- `employee.tab_scope.active`
- `employee.tab_scope.inactive`

LeaveRequestResource :
- `resource.leave_request.label`
- `leave_request.action.approve`
- `leave_request.action.reject`
- `leave_request.tab_scope.pending`
- `leave_request.tab_scope.approved`
- `leave_request.tab_scope.rejected`

Statut : ✅ Livré — PR #209

Livré : 15 clés ajoutées dans messages.en.yaml + messages.fr.yaml (nav.group.hr, resource.department/employee/leave_request.label, employee.tab.*/tab_scope.*, leave_request.action.*/tab_scope.*). LeaveStatus labels hardcodés, pas de clés à ajouter.

### BKL-178 - [bug/P2] `ProductResource` demo — sections et autocomplete absents

Source : `testProductFormRendersSectionDescriptionsAndRelationAutocomplete` échoue depuis un refactor de `ProductResource` (2026-06-25). Le test attendait deux `Section` avec description et un `RelationField` en mode autocomplete — la resource actuelle n'a ni l'un ni l'autre.

Attendu :
- ajouter `Section::make('product.section.pricing', [...])->withDescription('product.section.pricing_description')` et `Section::make('product.section.classification', [...])->withDescription('product.section.classification_description')` dans `ProductResource::configureFields()` ;
- passer `RelationField::forEntity('category', Category::class)->searchable('category')` pour activer l'autocomplete ;
- vérifier que le test passe.

Statut : ✅ livré feat/bkl-178-productresource-demo

Livré : ajout de `.searchable('category')` sur `RelationField::forEntity('category', ...)` dans `ProductResource::configureFields()` — active l'autocomplete et rend `testProductFormRendersSectionDescriptionsAndRelationAutocomplete` vert (35 tests Product OK).

### BKL-177 - [debt/P2] Test fonctionnel pour `switchTab` et `setGroup` dans `ResourceListComponent`

Statut : ✅ Livré (constaté dans le code le 2026-09-14, PR d'origine non retrouvée) — `tests/Component/ResourceListComponentTest.php` couvre les deux actions par 4 cas assertifs : `switchTab` filtrant réellement (présence/absence de titres) et remettant `page` à 1, `setGroup` fixant `groupBy`/`groupDir` puis inversant la direction sur le même champ. Le déclenchement passe par `$component->call('switchTab', ['tab' => …])`, qui exerce la liaison `#[LiveArg]` visée par la régression d'origine.

Source : bug régressif — `#[LiveArg]` sur `switchTab` et `setGroup` supprimé deux fois par des commits WIP (435a064 → réintroduit par dea7dca, corrigé en e93fce4). Sans test couvrant l'appel LiveComponent à ces actions, la régression passe inaperçue.

Attendu :
- test fonctionnel qui déclenche `switchTab` via POST `/_components/Admin:ResourceList/switchTab` avec `data-live-tab-param` et vérifie HTTP 200 ;
- idem pour `setGroup` ;
- ajouter ces cas dans la suite existante des tests LiveComponent de `ResourceListComponent`.

---

### BKL-179 - [debt/P1] `AdminController` — extraction `InfolistRenderer`

Statut : ✅ Livré (constaté dans le code le 2026-09-14, PR d'origine non retrouvée) — `src/Infolist/InfolistRenderer.php` existe, le pattern Visitor est en place (`buildRenderedData(object $record, PropertyAccessorInterface $accessor): array` déclaré sur `src/Infolist/EntryInterface.php:22`) et `tests/Unit/Infolist/InfolistRendererTest.php` couvre le service.

Source : `AdminController` (~2 042 lignes) concentre des responsabilités de rendu qui n'appartiennent pas à un contrôleur Symfony. Les méthodes `buildInfolistEntry()`, `buildInfolistSections()`, `buildInfolistRows()` et `normalizeInfolistState()` constituent un sous-système autonome avec une chaîne `elseif instanceof` croissante : chaque nouveau type d'`EntryInterface` oblige à modifier le contrôleur (violation OCP).

Attendu :
- créer `src/Infolist/InfolistRenderer.php` (service autowired, tag implicite via `autoconfigure: true`) ;
- y déplacer les quatre méthodes privées concernées, sans en changer le comportement ;
- `AdminController` reçoit `InfolistRenderer` par injection constructeur et délègue les appels ;
- appliquer le **pattern Visitor** sur `EntryInterface` : ajouter `buildRenderedData(object $record, PropertyAccessorInterface $accessor): array` à l'interface et implémenter dans chaque `*Entry` existant — `InfolistRenderer` appelle `$entry->buildRenderedData(...)` et supprime la chaîne `elseif instanceof` ;
- tests unitaires `InfolistRendererTest` : un cas par type d'entry (BadgeEntry, IconEntry, ImageEntry, MediaEntry, RichTextEntry, KeyValueEntry, RepeatableEntry, TableEntry) + `normalizeInfolistState` sur tous les types scalaires ;
- test fonctionnel vérifiant que la page `show` rend correctement une resource utilisant `configureInfolist()`.

Contraintes Symfony :
- le service doit être déclaré via autowiring uniquement (pas d'entrée manuelle dans `services.yaml`) ;
- ne pas injecter `AdminController` dans le service (dépendance circulaire) ;
- `PropertyAccessorInterface` injecté dans `InfolistRenderer`, pas récupéré via le conteneur.

### BKL-180 - [debt/P2] `AdminController` — extraction `FormSectionBuilder`

Statut : ✅ Livré (constaté dans le code le 2026-09-14, PR d'origine non retrouvée) — `src/Field/FormSectionBuilder.php` expose `buildFormSections()` et `buildDetailSections()`, couvert par `tests/Unit/Field/FormSectionBuilderTest.php`.

Source : `buildSections()`, `buildFormSections()` et `buildDetailSections()` dans `AdminController` gèrent la mise en page des champs de formulaire/détail. La chaîne `elseif instanceof` (Section, Tabs, Wizard, StackedColumnInterface, Callout, FieldInterface) grandira à chaque nouveau layout, et le contrôleur ne devrait pas connaître ces types.

Attendu :
- créer `src/Field/FormSectionBuilder.php` (service autowired) ;
- y déplacer `buildSections()`, `buildFormSections()` et `buildDetailSections()` ;
- `buildFormSections()` et `buildDetailSections()` restent des méthodes publiques, `buildSections()` devient privée dans le service ;
- `AdminController` injecte `FormSectionBuilder` et délègue les trois appels ;
- `Security` de Symfony doit être injectée dans `FormSectionBuilder` (nécessaire pour `isHidden($security)`) ;
- tests unitaires `FormSectionBuilderTest` : un cas par type de layout (section vide filtrée, section visible, tabs avec onglet vide droppé, wizard, stacked column, callout, field nu) ;
- s'assurer que les tests fonctionnels CRUD existants (new/edit/show) passent sans régression.

Contraintes Symfony :
- `FormSectionBuilder` ne doit pas étendre `AbstractController` ;
- pas d'accès au `Request` ou au `Container` dans le service.

#### Livré — 2026-06-25

- `src/Field/FormSectionBuilder.php` créé : service autowired, `Security` injectée, `buildFormSections()` et `buildDetailSections()` publics, `buildSections()` privé.
- `config/services.yaml` : entrée explicite `FormSectionBuilder` (namespace `Field/` exclu de l'autowiring global).
- `AdminController` : injection `FormSectionBuilder`, suppression des trois méthodes locales et des imports `Section`, `Tabs`, `Wizard`, `StackedColumnInterface`, `Callout` devenus inutiles.
- `tests/Unit/Field/FormSectionBuilderTest.php` : 15 cas couvrant section vide filtrée, section visible, tabs/callout/wizard/stacked column/field nu, `buildDetailSections`, `hideWhen` callback.
- `tests/Unit/Controller/AdminControllerBadgeCacheTest.php` et `AdminControllerDenyUnauthorizedActionTest.php` mis à jour (nouveau paramètre constructeur).
- Tests : 279 passants (0 échec, 0 erreur), `FormSectionBuilder` couverture 100 %.

### BKL-181 ✅ - [debt/P2] `AdminController` — extraction `NavigationResolver`

Source : `computeNavigation()`, `addPagesToNavigation()`, `resolveFilterOptions()`, `getNavigableResources()` et `isPageGranted()` représentent ~120 lignes de logique métier navigation/dashboard dans `AdminController`. Cette logique n'a rien à faire dans un contrôleur HTTP.

Attendu :
- créer `src/Navigation/NavigationResolver.php` (service autowired) ;
- y déplacer les cinq méthodes privées concernées ;
- remplacer le cache `$resolvedNavigation` (propriété nullable) par un mécanisme `private ?array $cache = null` dans le service — le service est `shared` (scope request), le cache reste valide sur la durée d'une requête ;
- `AdminController` garde `resolveNavigation()` comme proxy d'une ligne vers `$this->navigationResolver->resolve()` ;
- `resolveFilterOptions()` devient `NavigationResolver::resolveFilterOptions()` ou un service `DashboardFilterOptionsResolver` dédié si la logique grandit ;
- injecter `DashboardRegistry`, `ResourceRegistry`, `EntityManagerInterface`, `AdminPageRegistry` et `Security` dans `NavigationResolver` ;
- tests unitaires `NavigationResolverTest` : navigation sans dashboard (groupe catch-all), avec `NavigationGroup`/`NavigationLink`/`NavigationSeparator`, resources non-visibles filtrées, pages ajoutées au bon groupe, `resolveFilterOptions` sur enum/Closure/array ;
- test fonctionnel vérifiant que la sidebar affiche les groupes de navigation configurés.

Contraintes Symfony :
- le service doit être `lazy: true` (ou `#[Lazy]`) pour ne pas résoudre la navigation sur les routes qui ne rendent pas de layout (API JSON, export, import) ;
- ne pas injecter `AdminController` ou tout autre contrôleur.

---

### BKL-182 - [feature/P2] Mercure comme alternative au polling dans `ResourceListComponent`

Statut : ✅ Livré (constaté dans le code le 2026-09-14, PR d'origine non retrouvée) — `AbstractResource::mercure()` et `getMercureTopics()` existent, avec la mutuelle exclusion `poll()`/`mercure()` levée en `\LogicException` et la garde d'installation du hub ; `src/EventSubscriber/MercureResourceSubscriber.php` publie sur `postPersist`/`postUpdate`/`postRemove` ; `templates/components/ResourceList.html.twig:48` arbitre `data-mercure-topics` / `data-poll`. Voir aussi BKL-219, qui a ajouté ensuite l'option `mercureTopics` dans l'attribut `#[AsAdminResource]` (PR #254).

Source : `AbstractResource::poll()` déclenche un re-render LiveComponent toutes les N secondes via `data-poll`. Pour les cas métier temps-critique (gestion de commandes en temps réel, supervision live), le polling génère des requêtes inutiles. Mercure (SSE) permet au serveur de pousser un rafraîchissement uniquement quand la donnée change.

Attendu :
- ajouter `AbstractResource::mercure(string ...$topics): static` — mutexe avec `poll()` (lever `\LogicException` si les deux sont configurés) ;
- ajouter `AbstractResource::getMercureTopics(): array` ;
- dans `ResourceListComponent`, si `getMercureTopics()` est non-vide, injecter `data-mercure-topics="[...]"` sur le wrapper du composant au lieu de `data-poll` — utiliser le composant `<twig:ux:mercure-sync>` ou l'attribut natif Symfony UX Mercure ;
- créer `src/EventSubscriber/MercureResourceSubscriber.php` : écoute `postPersist`, `postUpdate`, `postRemove` Doctrine → publie un `Symfony\Component\Mercure\Update` sur tous les topics configurés pour la resource concernée — la recherche de la resource se fait via `ResourceRegistry` (matching `getEntityClass()`) ;
- la dépendance `symfony/mercure-bundle` (ou `symfony/ux-mercure`) est **optionnelle** : le subscriber et le composant sont chargés conditionnellement via `class_exists(\Symfony\Component\Mercure\HubInterface::class)` ; si `mercure()` est appelé sans le hub disponible, lever une `\LogicException` claire au boot ;
- mettre à jour `ResourceList.html.twig` : bloc `{% if mercureTopics %}...{% elseif pollInterval %}...{% endif %}` ;
- mettre à jour `OrderResource` de la démo : remplacer `$this->poll(30_000)` par `$this->mercure('order/updates')` (ou laisser le poll si Mercure non installé dans la démo) ;
- **tests unitaires** :
  - `AbstractResourceTest` : `mercure()` configure les topics, `poll()` + `mercure()` simultanés lèvent `\LogicException` ;
  - `MercureResourceSubscriberTest` : mock `HubInterface`, vérifier que `postPersist`/`postUpdate`/`postRemove` publient sur les bons topics, et que les entités sans resource Mercure configurée n'émettent rien ;
- **test fonctionnel** :
  - `ResourceListComponentMercureTest` (WebTestCase) : vérifier que le rendu HTML contient `data-mercure-topics` quand `mercure()` est configuré, et `data-poll` quand `poll()` est configuré, et aucun des deux sinon.

Contraintes :
- ne pas casser les resources existantes utilisant `poll()` ;
- `MercureResourceSubscriber` ne doit pas être enregistré si `HubInterface` n'est pas disponible dans le container (utiliser un `CompilerPass` ou un tag conditionnel) ;
- pas d'entrée manuelle dans `services.yaml` — autowiring + `autoconfigure: true`.

Implémenté : AbstractResource::mercure()/getMercureTopics() avec mutex poll(), MercureResourceSubscriber conditionnel (class_exists HubInterface), data-mercure-topics sur le wrapper ResourceList. Mercure reste une dépendance optionnelle.

---

### BKL-183 - [bug/P3] `RepeaterField` — assertion `<table>` cassée par les classes Tailwind ✅

Source : `tests/Unit/Field/RepeaterFieldTest.php:135` — `testRenderValueWithColumnsRendersTable` échoue :

```
Failed asserting that '<table class="min-w-full text-left">...' contains '<table>'.
```

Le template de `RepeaterField::renderValue()` a reçu des classes Tailwind (`min-w-full text-left`) lors d'un refactor CSS, mais le test unitaire cherche encore la balise nue `<table>`.

Attendu :
- remplacer `assertStringContainsString('<table>', $result)` par `assertStringContainsString('<table', $result)` (sans `>`) dans `testRenderValueWithColumnsRendersTable` ;
- vérifier les assertions `<th>` et `<td>` de la même façon si elles présentent le même problème.

---

### BKL-188 - [bug/P1] Colonnes button — le clic ne fonctionne pas sur la liste produits

Statut : ✅ Livré — PR #223

**Symptôme :** Sur `/admin/product`, cliquer sur le bouton « Colonnes » ne provoquait aucun effet visible. Le controller Stimulus `lumine-table-columns` était déclaré sur un div wrapper interne au LiveComponent, écrasé par morphdom lors de chaque re-render.

**Fix :** Déplacement du controller sur le div racine du LiveComponent via `attributes.defaults(rootDefaults)` — cette méthode fusionne correctement `data-controller` (résultat : `data-controller="lumine-table-columns live"`). Le div dropdown colonnes reçoit `data-live-ignore` pour préserver son état ouvert/fermé lors des morphs.

Livré : `ResourceList.html.twig` corrigé ; `ToggleableProductResource` fixture test ; 4 tests fonctionnels WebTestCase.

---

### BKL-187 - [bug/P2] Traductions manquantes et tri par défaut incorrect sur les champs date

Statut : ✅ Livré — PR #224

**Problème 1 — Tri par défaut :** `DateField` et `DateTimeField` imposaient `ASC` comme première direction de tri comme tous les autres champs. Pour des champs date, `DESC` (du plus récent au plus ancien) est plus naturel.

**Fix :** `getDefaultSortDirection(): string` ajouté sur `FieldInterface` et `AbstractField` (retourne `'ASC'`). `DateField` et `DateTimeField` surchargent pour retourner `'DESC'`. `table.html.twig` utilise `slot.defaultSortDirection ?? 'ASC'` comme direction initiale.

**Problème 2 — Traductions :** Clé `order.field.date` affichée brute dans certains contextes. Vérification et ajout des clés manquantes dans `app/translations/messages.en.yaml` et `messages.fr.yaml`.

Livré : `AbstractField`, `FieldInterface`, `DateField`, `DateTimeField`, `table.html.twig` modifiés ; 3 tests unitaires + 3 tests fonctionnels.

---

### BKL-186 - [feature/P1] Dashboards multiples — un dashboard par domaine métier

Statut : ✅ Livré — PR #222

Permet la déclaration de N dashboards indépendants, chacun accessible via `/admin/dashboard/{slug}` et soumis à un contrôle de rôle optionnel.

**API publique :** Attribut `#[AsDashboard(slug, label, icon, requiredRole, default)]` sur toute classe étendant `AbstractDashboard`. Collision de slug → exception au boot. Dashboard `default: true` (ou premier enregistré) servi sur `/admin/dashboard`.

**Navigation :** Section « Dashboards » dans la sidebar uniquement si >1 dashboard déclaré (comportement actuel préservé pour les app mono-dashboard). `is_granted(requiredRole)` filtré côté Twig.

Livré : `AsDashboard` attribut, `DashboardRegistry` N-dashboards, route `admin_dashboard_slug`, `NavigationResolver` étendu, sidebar template, `HrDashboard` démo, traductions EN/FR ; 3 tests unitaires + 4 tests fonctionnels.

---

### BKL-185 - [feature/P2] Edit form — bouton Submit désactivé si aucun champ modifié

Statut : ✅ Livré — PR #220

Controller Stimulus `lumine-dirty-form` attaché sur le `<form>` en mode édition. À `connect()`, snapshot `FormData` initial (hors `_token` CSRF et champs `file`). Sur `input`/`change`, compare le FormData courant au snapshot — active/désactive les boutons Submit (`disabled` + `aria-disabled` + classes `opacity-50 cursor-not-allowed`). Formulaire `new` non concerné.

Livré : `lumine_dirty_form_controller.js` (Stimulus) ; `edit.html.twig` câblé (4 boutons submit) ; 8 tests Vitest + 3 tests WebTestCase.

---

### BKL-184 - [feature/P2] Row link — clic sur une ligne de liste redirige vers la page Show

Statut : ✅ Livré — PR #221

Controller Stimulus `lumine-row-link` sur chaque `<tr>` portant l'URL Show en `data-lumine-row-link-url-value`. Guard `closest('a, button, [data-action]')` empêche la navigation lors de clics sur éléments interactifs. `tabindex="0"` + `role="link"` + `aria-label` pour accessibilité clavier (`Enter` déclenche la navigation). `isRowClickable` calculé côté Twig (action Show existante + `canShowRecord()` vrai).

Livré : `table.html.twig` modifié ; `lumine_row_link_controller.js` enrichi (handleKeydown) ; 7 tests Vitest + 5 tests WebTestCase.

---

## Couverture E2E démo app — ajout 2026-06-29

> Contexte : l'app de démo expose ~20 resources et plusieurs features transversales. Les specs Playwright existantes couvrent product, article, order, user, employee, navigation et wizard. Les 23 tickets ci-dessous complètent la couverture par resource puis par feature transversale.

---

### BKL-189 - [debt/P2] E2E : Category resource — list, CRUD, OneToMany display

Statut : ✅ Livré

**Périmètre :** `CategoryResource` — slug `/admin/category`.

- **List :** table avec colonne `name` + colonne `products` (OneToManyField) ; pas de filtres ; actions Show / Edit / Delete en ligne.
- **Créer :** formulaire avec champ `name` requis → submit → apparaît dans la liste.
- **Voir (Show) :** infolist affiche `name` et liste des produits liés (colonnes `name`, `price`).
- **Modifier (Edit) :** changer le nom → sauvegarder → liste mise à jour.
- **Supprimer :** bouton Delete → confirmation → entrée disparaît de la liste.
- **Validation :** submit sans `name` → message d'erreur inline.

Fichier cible : `e2e/tests/category.spec.ts` (nouveau).

---

### BKL-190 - [debt/P2] E2E : Tag resource — list, CRUD, reorder drag-and-drop, export

Statut : ✅ Livré

**Périmètre :** `TagResource` — slug `/admin/tag`.

- **List :** table avec colonne `name` ; bouton « Export tags » dans le header (ExportAction primaire).
- **Créer :** formulaire `name` requis → submit → visible en liste.
- **Modifier :** changer le nom → sauvegarder → reflet en liste. Pas de Show (action absente).
- **Supprimer :** bouton Delete → confirmation → entrée disparaît.
- **Reorder :** présence du handle de drag-and-drop sur chaque ligne ; déplacer une ligne (drag API Playwright) → persiste après rechargement.
- **Export :** clic « Export tags » → téléchargement déclenché (`.csv` ou `.xlsx`).

Fichier cible : `e2e/tests/tag.spec.ts` (nouveau).

---

### BKL-191 - [debt/P2] E2E : Note resource — list, CRUD, soft-delete duck-typing

Statut : ✅ Livré

**Périmètre :** `NoteResource` — slug `/admin/note`. Entity `Note` possède `deletedAt` sans implémenter `SoftDeletableInterface` (duck-typing).

- **List :** table `title` ; onglet « Trash » visible (soft-delete activé par duck-typing).
- **Créer :** champ `title` + `content` (hideOnIndex) → submit → apparaît dans la liste.
- **Voir :** infolist affiche `title` et `content`.
- **Modifier :** changer `title` → sauvegarder.
- **Supprimer (soft) :** Delete → note disparaît de la liste principale et apparaît dans l'onglet Trash.
- **Restaurer :** depuis Trash → clic Restore → note revient dans la liste principale.

Fichier cible : `e2e/tests/note.spec.ts` (nouveau).

---

### BKL-192 - [debt/P2] E2E : Media resource — list, CRUD, upload image, bulk actions

Statut : ✅ Livré

**Périmètre :** `MediaResource` — slug `/admin/media`.

- **List :** table `name`, `type` (enum coloré : image/document/video), `createdAt` ; thumbnail miniature pour les images.
- **Créer (image) :** uploader un fichier JPEG via `ImageField` → submit → vignette visible en list.
- **Voir :** infolist affiche `name`, type, image preview, `createdAt`.
- **Modifier :** changer `name` → sauvegarder.
- **Supprimer :** Delete → confirmation → entrée disparaît.
- **Bulk delete :** sélectionner N lignes → BulkDeleteAction → confirmation → entrées supprimées.
- **Bulk delete_files (ROLE_SUPER_ADMIN) :** action `delete_files` visible uniquement pour super admin ; efface les fichiers physiques et vide les colonnes.

Fichier cible : `e2e/tests/media.spec.ts` (nouveau).

---

### BKL-193 - [debt/P2] E2E : Department resource — list, CRUD, TextFilter

Statut : ✅ Livré

**Périmètre :** `DepartmentResource` — slug `/admin/department`.

- **List :** colonnes `code`, `name` ; `description` masquée sur index (hideOnIndex).
- **Filtres :** `TextFilter` sur `name` — saisir « Eng » → seules les lignes correspondantes s'affichent.
- **Créer :** `code` + `name` requis, `description` textaera → submit → visible en liste.
- **Voir :** infolist affiche `code`, `name`, `description`.
- **Modifier :** changer `name` → sauvegarder.
- **Supprimer :** Delete → confirmation → disparu.
- **Recherche globale :** `isGloballySearchable(): true` — taper le nom d'un département dans la recherche globale → résultat affiché.

Fichier cible : `e2e/tests/department.spec.ts` (nouveau).

---

### BKL-194 - [debt/P2] E2E : Employee resource — list, tabs, CRUD complet, filters

Statut : ✅ Livré

**Périmètre :** `EmployeeResource` — slug `/admin/employee`. Complète le spec existant (3 tests très superficiels).

- **List :** colonnes visibles ; onglets de table (Active / Inactive) avec compteurs.
- **Filtres :** vérifier les filtres configurés (SelectFilter ou TextFilter selon resource).
- **Créer :** formulaire tabulé ; renseigner tous les champs requis → submit → apparaît en liste.
- **Voir :** infolist complète avec champ département lié.
- **Modifier :** changer `lastName` → sauvegarder → reflet en liste.
- **Supprimer :** Delete → confirmation → entrée disparaît.
- **Onglet Inactive :** créer un employee inactif → vérifier qu'il apparaît uniquement dans l'onglet Inactive.

Fichier cible : `e2e/tests/employee.spec.ts` (compléter/réécrire).

---

### BKL-195 - [debt/P2] E2E : LeaveRequest resource — list, tabs, CRUD, modal actions, filters

Statut : ✅ Livré

**Périmètre :** `LeaveRequestResource` — slug `/admin/leave-request`.

- **List :** colonnes `employee`, `startDate`, `endDate`, `status` (enum coloré).
- **Onglets :** Pending / Approved / Rejected avec compteurs.
- **Filtres :** `SelectFilter` sur `status` → filtre les lignes.
- **Créer :** RelationField `employee` (autocomplete) + `startDate` + `endDate` + `reason` + `status`.
- **Voir :** infolist avec `reason` masqué sur index.
- **Modifier :** changer `endDate` → sauvegarder.
- **Supprimer :** Delete → confirmation.
- **Modal action Approve :** bouton « Approve » dans la ligne → modal → confirmer → statut passe à `approved` (ligne migre vers onglet Approved).
- **Modal action Reject :** idem → statut `rejected`.

Fichier cible : `e2e/tests/leaveRequest.spec.ts` (nouveau).

---

### BKL-196 - [debt/P2] E2E : Quote resource — reactive form (billingType, champs calculés)

Statut : ✅ Livré

**Périmètre :** `QuoteResource` — slug `/admin/quote`. Démontre `withVisibleWhen`, `withRequiredWhen`, `withDisabledWhen`, `withComputedFrom`.

- **List :** table Quote vide ou avec fixtures.
- **Créer (mode salary) :** sélectionner `billingType = Salary` → `monthlySalary` apparaît et `dailyRate` disparaît → `taxRate` désactivé → renseigner `monthlySalary` + `daysRequested` → `amount` calculé automatiquement → submit.
- **Créer (mode hourly) :** sélectionner `Hourly` → `dailyRate` apparaît → `taxRate` requis et actif → `totalAmount` calculé avec taxe → submit.
- **Validation réactive :** tenter de submit sans le champ requis selon le mode → erreur inline.
- **Voir :** infolist affiche `amount` et `totalAmount`.

Fichier cible : `e2e/tests/quote.spec.ts` (nouveau).

---

### BKL-197 - [debt/P2] E2E : Settings resource — show/edit singleton (ColorField, RangeField, KeyValueField)

Statut : ✅ Livré

**Périmètre :** `SettingsResource` — slug `/admin/settings`. Resource singleton (Show + Edit uniquement, pas de Create ni Delete).

- **List :** table avec une seule ligne (singleton) ; actions Show et Edit seulement (pas de New, pas de Delete).
- **Voir :** infolist affiche `id`, `brandColor` (ColorField), `itemsPerPage` (RangeField), `metadata` masqué sur index.
- **Modifier :** 
  - `ColorField` : saisir un code hex → sauvegarder → couleur reflétée.
  - `RangeField` : déplacer le slider ou saisir une valeur entre 5 et 100 → sauvegarder.
  - `KeyValueField` : ajouter une paire clé/valeur → sauvegarder → visible dans l'infolist.
- **Pas de bouton New dans le header :** vérifier l'absence de l'action Create.

Fichier cible : `e2e/tests/settings.spec.ts` (nouveau).

---

### BKL-198 - [debt/P3] E2E : AuditLog resource — list, show (read-only)

Statut : ✅ Livré

**Périmètre :** `AuditLogResource` — slug `/admin/auditlog`. Resource read-only (ShowAction uniquement).

- **List :** colonnes `action`, `resource`, `entityClass`, `entityId`, `user`, `createdAt` (triable DESC par défaut).
- **Tri par date :** tri par `createdAt` DESC vérifié (DateTimeField default direction).
- **Pas d'actions New / Edit / Delete :** vérifier l'absence de ces boutons.
- **Voir :** clic Show → infolist complète.
- **Recherche :** `resource` et `user` searchables → taper dans la recherche globale de liste.

Fichier cible : `e2e/tests/auditLog.spec.ts` (nouveau).

---

### BKL-199 - [debt/P3] E2E : Comment resource — list, show (read-only)

Statut : ✅ Livré

**Périmètre :** `CommentResource` — slug auto-dérivé (`/admin/comment`). ShowAction uniquement.

- **List :** colonnes `author`, `createdAt` (format `d M Y H:i`) ; `content` masqué sur index.
- **Tri :** `createdAt` triable (DESC par défaut DateTimeField).
- **Pas de New / Edit / Delete :** vérifier l'absence.
- **Voir :** infolist affiche `author`, `content`, `createdAt` formaté.

Fichier cible : `e2e/tests/comment.spec.ts` (nouveau).

---

### BKL-200 - [debt/P2] E2E : ArticleBuilder resource — list, edit avec BuilderField

Statut : ✅ Livré

**Périmètre :** `ArticleBuilderResource` — slug `/admin/article-builder`. EditAction uniquement (pas de Create).

- **List :** table des articles avec `title` ; pas de bouton New.
- **Modifier :** clic Edit → formulaire avec `title` + `BuilderField` (content) ; ajouter un bloc « Text block » → renseigner le texte → submit → retour liste.
- **Supprimer un bloc :** ajouter deux blocs → supprimer le second → soumettre → un seul bloc persisté.
- **Réordonner les blocs :** drag-and-drop dans le builder → ordre persisté.

Fichier cible : `e2e/tests/articleBuilder.spec.ts` (nouveau).

---

### BKL-201 - [debt/P2] E2E : User resource — show, edit, delete (ROLE_SUPER_ADMIN), import CSV

Statut : ✅ Livré

**Périmètre :** Compléter `e2e/tests/user.spec.ts` (spec existant trop superficiel).

- **Voir (Show) :** clic Show → infolist avec `name`, `email`, `isActive`, `createdAt` (readOnly) ; champ `password` absent de l'infolist (`hideOnDetail`).
- **Modifier (Edit) :** changer `name` → onglet Security → renseigner nouveau mot de passe + confirmation → sauvegarder.
- **Dirty form :** ouvrir Edit sans modifier → bouton Submit désactivé ; modifier un champ → Submit activé.
- **Supprimer (requiredRole) :** avec `ROLE_SUPER_ADMIN` → bouton Delete visible → confirmer → entrée disparaît. Sans ce rôle → bouton Delete absent.
- **Import CSV :** bouton « Import users (CSV) » → uploader un CSV valide → utilisateurs importés en liste.
- **StackedColumn :** vérifier que `name` et `email` s'affichent en colonne empilée sur la liste.

---

### BKL-202 - [debt/P2] E2E : Order resource — show, edit, filters, relation manager OrderItems

Statut : ✅ Livré

**Périmètre :** Compléter `e2e/tests/order.spec.ts` (spec existant centré sur le wizard).

- **List :** colonnes et filtres (vérifier les FilterCollection configurées).
- **Tri par date :** `DateTimeField` sur `orderDate` triable DESC par défaut.
- **Voir (Show) :** infolist avec les données de la commande + onglet relation manager `OrderItems` (colonnes du relation manager).
- **Modifier (Edit) :** wizard multi-step → modifier un champ → sauvegarder.
- **Row link :** clic sur une cellule non-interactive de la ligne → navigation vers Show.
- **Relation manager (OrderItems) :** depuis la page Show, ajouter un OrderItem (InlineCreate ou form) → visible dans la liste des items.

---

### BKL-203 - [debt/P2] E2E : Article resource — show, edit, delete, relation manager Comments

Statut : ✅ Livré

**Périmètre :** Compléter `e2e/tests/article.spec.ts` (happy-path déjà couvert, manquent edit, delete, relation, row link).

- **Modifier (Edit) :** ouvrir un article existant → onglet Content → modifier le titre → sauvegarder → reflet en liste.
- **Supprimer :** bouton Delete → confirmation → article disparaît.
- **Voir (Show) :** infolist avec `title`, `status`, dates ; onglet relation manager « Comments » avec les commentaires liés.
- **Row link :** clic sur une cellule non-interactive d'une ligne → navigation vers la page Show.
- **Relation manager Comments :** depuis Show, vérifier la liste des commentaires liés.

---

### BKL-204 - [debt/P2] E2E : Dashboards — AppDashboard + HrDashboard, widgets, rôles

Statut : ✅ Livré

**Périmètre :** Feature BKL-186 livrée — `AppDashboard` (défaut) et `HrDashboard` (requiredRole : `ROLE_HR`).

- **AppDashboard :** `/admin/dashboard` (ou `/admin`) → widgets stats visibles (StatsWidget, chart, RecentOrdersWidget).
- **HrDashboard :** lien « HR Dashboard » visible dans la sidebar (section Dashboards) → navigation vers `/admin/dashboard/hr` → contenu HR dashboard visible.
- **Sidebar section Dashboards :** present uniquement si >1 dashboard déclaré (vérifier).
- **Contrôle de rôle :** avec user sans `ROLE_HR` → lien HrDashboard absent ou accès refusé (403).
- **Navigation :** les dashboards ne perturbent pas la navigation sidebar (resources toujours visibles).

Fichier cible : `e2e/tests/dashboard.spec.ts` (nouveau).

---

### BKL-205 - [debt/P2] E2E : Row link — clic sur la ligne navigue vers Show

Statut : ✅ Livré

**Périmètre :** Feature BKL-184 livrée — `lumine-row-link` Stimulus controller.

- **Navigation via clic :** sur `/admin/product`, `/admin/article`, `/admin/order` → clic sur une cellule non-interactive → navigation vers la page Show correspondante.
- **Guard interactifs :** clic sur un bouton d'action inline → pas de navigation (guard `closest()`).
- **Guard checkbox :** clic sur la checkbox de sélection → pas de navigation.
- **Accessibilité clavier :** `Tab` sur la ligne puis `Enter` → navigation.
- **Resource sans Show :** sur `/admin/tag` (pas d'action Show) → pas de `lumine-row-link` sur les `<tr>`.

Fichier cible : `e2e/tests/rowLink.spec.ts` (nouveau).

---

### BKL-206 - [debt/P2] E2E : Dirty form — submit désactivé sans modification

Statut : ✅ Livré

**Périmètre :** Feature BKL-185 livrée — `lumine-dirty-form` Stimulus controller.

- **Submit désactivé au chargement (Edit) :** ouvrir `/admin/product/{id}/edit` → boutons Submit `disabled` + `aria-disabled="true"`.
- **Submit activé après modification :** modifier un champ texte → bouton Submit s'active immédiatement.
- **Reset → désactivé :** remettre la valeur initiale → Submit se désactive.
- **Submit non bloqué sur New :** `/admin/product/new` → bouton Submit actif dès le chargement.
- **Champ file exclu :** changer uniquement un champ fichier (ImageField) → comportement correct (file exclu du snapshot).

Fichier cible : `e2e/tests/dirtyForm.spec.ts` (nouveau).

---

### BKL-207 - [debt/P2] E2E : Locale switcher — toggle EN/FR et persistance

Statut : ✅ Livré

**Périmètre :** `LocaleController` — changement de langue via le sélecteur dans l'interface.

- **Sélecteur visible :** widget de langue présent dans l'interface (header ou menu utilisateur).
- **Switcher EN → FR :** cliquer sur FR → labels de l'interface en français (ex: « Créer », « Modifier »).
- **Persistance :** naviguer vers une autre page → locale FR maintenue.
- **Switcher FR → EN :** retour à l'anglais.

Fichier cible : `e2e/tests/locale.spec.ts` (nouveau).

---

### BKL-208 - [debt/P2] E2E : Notifications — polling, compteur non-lu, mark-as-read

Statut : ✅ Livré

**Périmètre :** `NotificationController` + composant de notification dans le layout.

- **Compteur non-lu :** badge/compteur visible dans le header si notifications présentes.
- **Ouvrir le panneau :** clic sur l'icône notification → liste des notifications affichée.
- **Mark-as-read :** cliquer sur une notification → marquée comme lue → compteur décrémenté.
- **Mark all as read :** bouton « Tout marquer lu » → compteur à 0.
- **Polling :** si Mercure indisponible, le polling SSE/LiveComponent actualise le compteur (attendre quelques secondes, compteur stable).

Fichier cible : `e2e/tests/notifications.spec.ts` (nouveau).

---

### BKL-209 - [debt/P2] E2E : Global search — résultats cross-resource et navigation

Statut : ✅ Livré

**Périmètre :** Recherche globale LiveComponent (barre de recherche dans le header).

- **Résultats multi-resources :** taper « hub » → résultats de type Product ET Article (si searchable) → regroupés par resource.
- **Navigation :** cliquer sur un résultat → navigation vers la page Show de l'entité.
- **Debounce :** pas de requête à chaque frappe (pas d'erreur réseau visible dans la console sur frappe rapide).
- **Résultat vide :** terme inexistant → message « No results » affiché.
- **Effacer la recherche :** vider le champ → résultats disparaissent.

Fichier cible : `e2e/tests/globalSearch.spec.ts` (nouveau).

---

### BKL-210 - [debt/P2] E2E : Inline create — autocomplete avec création à la volée

Statut : ✅ Livré

**Périmètre :** `InlineCreateController` + `AutocompleteController` — visible sur `ArticleResource` (champs `category`, `tags`).

- **Autocomplete :** sur `/admin/article/new`, taper dans le champ `category` → suggestions dynamiques chargées.
- **Sélection :** choisir un item → valeur sélectionnée visible.
- **Inline create :** clic sur « Créer » dans le dropdown autocomplete → modal/drawer d'inline create → renseigner le nom → sauvegarder → nouvelle valeur sélectionnée automatiquement dans le champ parent.
- **Persistance :** soumettre l'article → la catégorie créée à la volée est bien enregistrée.

Fichier cible : `e2e/tests/inlineCreate.spec.ts` (nouveau).

---

### BKL-211 - [debt/P2] E2E : PrivateProduct / LockedProduct — contrôle d'accès et rôles

Statut : ✅ Livré

**Périmètre :** `PrivateProductResource` (slug `private-product`, icon `lock-closed`) et `LockedProductResource` (slug `product-locked`).

- **PrivateProduct — accès restreint :** avec user sans rôle requis → accès `/admin/private-product` → 403 ou redirection login.
- **PrivateProduct — accès autorisé :** avec rôle → list et CRUD normaux.
- **LockedProduct — actions limitées :** vérifier les actions configurées (`configureActions()`) — s'assurer que les actions non configurées (ex: Delete) sont absentes des lignes.
- **Sidebar :** selon le rôle de l'utilisateur connecté, ces resources apparaissent ou non dans la navigation.

Fichier cible : `e2e/tests/accessControl.spec.ts` (nouveau).

---

### BKL-212 - [bug/P2] dirty-form — boutons submit non `disabled` dans le HTML initial

Statut : ✅ livré

**Symptôme :** `AdminControllerTest::testEditFormSubmitButtonsAreDisabledInitially` échoue car les boutons `[data-lumine-dirty-form-target="submit"]` ne portent pas l'attribut `disabled` dans le HTML rendu côté serveur.

**Cause :** Le contrôleur Stimulus `lumine-dirty-form` désactive les boutons au `connect()` (JavaScript), mais le template Twig `edit.html.twig` n'ajoute `disabled` que si le formulaire a été soumis avec des erreurs (`formInvalid`). Un test fonctionnel (WebTestCase, sans JS) ne voit donc pas l'état désactivé initial.

**Correction attendue :** Ajouter `disabled` par défaut sur les boutons `data-lumine-dirty-form-target="submit"` dans `templates/resource/edit.html.twig`. Le contrôleur Stimulus retire l'attribut dès que l'utilisateur modifie un champ — le comportement côté navigateur reste inchangé.

```twig
{# Avant #}
<button ... data-lumine-dirty-form-target="submit"
        {% if formInvalid %}disabled{% endif %}>

{# Après #}
<button ... data-lumine-dirty-form-target="submit"
        {% if not form.vars.submitted or formInvalid %}disabled{% endif %}>
```

**Tests à vérifier :**
- `testEditFormSubmitButtonsAreDisabledInitially` doit passer (voit `disabled` dans le HTML).
- `testNewFormDoesNotHaveDirtyFormController` doit rester vert.
- E2E `dirtyForm.spec.ts` doit rester vert (JS retire `disabled` au changement de champ).

---

## Widgets extensibles (DEC-018)

Voir `DECISIONS.md#DEC-018` pour le contexte et les conséquences.

**Séquence recommandée :** BKL-221 (contrat d'interface + dispatch template) → BKL-222 (injection de services, optionnel).

---

### BKL-221 - [feature/P2] Widgets extensibles — `getTemplate()` + `ResolvableWidgetInterface`

Statut : ✅ Livré — PR #260

**Contexte :** point d'entrée du chantier widgets extensibles (DEC-018). Actuellement, `dashboard.html.twig` résout le template d'un widget par convention hardcodée (`@LumineAdmin/components/widgets/{{ widget.type }}.html.twig`) et le contrôleur utilise `method_exists($widget, 'resolveCallable')` pour déclencher la résolution des données. Un widget applicatif custom ne peut pas déclarer son propre template sans surcharger un template bundle.

**Attendu :**

1. Ajouter `getTemplate(): string` à `WidgetInterface` :
   ```php
   interface WidgetInterface
   {
       public function getType(): string;
       public function getLabel(): string;
       public function getTemplate(): string;
   }
   ```

2. Implémenter `getTemplate()` sur tous les widgets built-in :
   - `StatsCard` → `@LumineAdmin/components/widgets/stats_card.html.twig`
   - `BarChart` → `@LumineAdmin/components/widgets/bar_chart.html.twig`
   - `LineChart` → `@LumineAdmin/components/widgets/line_chart.html.twig`
   - `PieChart` → `@LumineAdmin/components/widgets/pie_chart.html.twig`
   - `AbstractTableWidget` → `@LumineAdmin/components/widgets/table_widget.html.twig`

3. Modifier `dashboard.html.twig` ligne 59 :
   ```twig
   {# avant #}
   {% include '@LumineAdmin/components/widgets/' ~ widget.type ~ '.html.twig' with { widget: widget } %}
   {# après #}
   {{ include(widget.template, { widget: widget }) }}
   ```

4. Introduire `ResolvableWidgetInterface` :
   ```php
   interface ResolvableWidgetInterface extends WidgetInterface
   {
       public function resolve(EntityManagerInterface $em, ?DashboardFilters $filters): void;
   }
   ```
   Faire implémenter cette interface à `StatsCard`, `AbstractChartWidget` (remplace `resolveCallable()`), et conserver `AbstractTableWidget::resolveRows()` via `instanceof AbstractTableWidget` (inchangé pour l'instant).

5. Mettre à jour `AdminController::dashboard()` : remplacer `method_exists($widget, 'resolveCallable')` par `instanceof ResolvableWidgetInterface`.

6. Ajouter un test unitaire vérifiant qu'un `WidgetInterface` custom avec `getTemplate()` pointant vers un template applicatif est dispatché correctement (mock Twig ou assert sur `getTemplate()`).

**Breaking change :** toute implémentation externe de `WidgetInterface` doit ajouter `getTemplate()`. Le bundle n'étant pas encore releasé publiquement, aucune dépréciation n'est requise.

**Fichiers concernés :** `WidgetInterface.php`, `ResolvableWidgetInterface.php` (nouveau), `StatsCard.php`, `AbstractChartWidget.php`, `AbstractTableWidget.php`, `BarChart.php`, `LineChart.php`, `PieChart.php`, `AdminController.php`, `dashboard.html.twig`.

---

### BKL-222 - [feature/P3] Widgets extensibles — injection de services dans `configureWidgets()`

Statut : ✅ Livré — PR #261

**Contexte :** suite de BKL-221. Aujourd'hui `configureWidgets()` retourne des instances de widgets déjà construites. Un widget custom qui a besoin de services Symfony (un repository, une API externe, un client HTTP) ne peut pas bénéficier de l'autowiring — il doit recevoir les dépendances depuis le dashboard, ce qui fait fuir la logique dans `AbstractDashboard`.

**Dépend de :** BKL-221.

**Attendu :**

1. Permettre à `configureWidgets()` de retourner des `class-string<WidgetInterface>` en plus d'instances :
   ```php
   /** @return array<WidgetInterface|class-string<WidgetInterface>> */
   public function configureWidgets(): array;
   ```

2. Dans `AdminController::dashboard()`, résoudre les class-strings via le container Symfony (`$this->container->get($widgetClass)`) après avoir enregistré les widgets comme services publics via `registerForAutoconfiguration(WidgetInterface::class)`.

3. Ajouter `registerForAutoconfiguration(WidgetInterface::class)` dans `LumineAdminBundle::build()` avec tag `lumine_admin.widget` (sans tag automatique sur le registry — les widgets sont résolus à la demande par le dashboard, pas collectés globalement).

4. Documenter dans `docs/dashboard.md` les deux patterns : widget plain object (sans DI) et widget service (avec DI via class-string).

5. Ajouter un test fonctionnel vérifiant qu'un widget enregistré comme service Symfony avec une dépendance autowirée est correctement instancié depuis `configureWidgets()`.

**Note :** si BKL-213→218 (DEC-017) introduit `DataProviderInterface`, les widgets qui accèdent à des données devront à terme utiliser `DataProviderInterface` au lieu de `EntityManagerInterface` dans `resolve()`. Ce point est hors scope de BKL-222 mais devra être adressé lors de la migration DEC-017.

---

## Agnosticisme ORM (DEC-017)

Décision acceptée le 2026-06-29. Objectif : permettre aux applications utilisant Doctrine ODM, MongoDB natif, un event stream ou tout autre source de données d'utiliser le bundle sans dépendance à Doctrine ORM.

Voir `DECISIONS.md#DEC-017` pour le contexte et les conséquences.

**Séquence recommandée :** BKL-213 → BKL-214 → BKL-215 → BKL-216 → BKL-217 → BKL-218.

---

### BKL-213 - [arch/P1] Agnosticisme ORM — ADR + définition des trois interfaces

Statut : ✅ livré — PR #251 (2026-06-29)

**Contexte :** point d'entrée du chantier ORM-agnostique (DEC-017). Aucun code métier ne doit changer dans ce ticket — seules les interfaces et la décision de versioning sont produites.

**Attendu :**

1. Créer `src/DataProvider/DataProviderInterface.php` :
   - `findCollection(DataQueryInterface $query): iterable`
   - `countCollection(DataQueryInterface $query): int`
   - `findOne(string $resourceClass, mixed $id): ?object`
   - `persist(object $record): void`
   - `remove(object $record): void`
   - `flush(): void`

2. Créer `src/DataProvider/DataQueryInterface.php` :
   - `getResourceClass(): string`
   - `addCriteria(string $field, string $operator, mixed $value): static`
   - `addSort(string $field, string $direction): static`
   - `setPage(int $page, int $itemsPerPage): static`
   - `getPage(): int`
   - `getItemsPerPage(): int`

3. Créer `src/DataProvider/ResourceMetadataInterface.php` :
   - `getFieldNames(): array`
   - `getIdentifierFieldNames(): array`
   - `getAssociationTargetClass(string $field): string`
   - `isAssociation(string $field): bool`
   - `isNullable(string $field): bool`

4. Aucune contrainte de BC — le bundle n'est pas encore releasé. La nouvelle signature `FilterInterface::apply(DataQueryInterface $query)` est directement le contrat public stable.

5. Ajouter un test unitaire vide par interface (assure que l'interface compile et est autoloadée).

6. **Obligation de couverture `ResourceMetadataInterface`** : pour chaque méthode exposée par `ResourceMetadataInterface`, créer dans `tests/Unit/DataProvider/DoctrineResourceMetadataTest.php` un test unitaire qui instancie `DoctrineResourceMetadata` sur une entité de fixture réelle et vérifie que le résultat est identique à celui de `ClassMetadata` directement. Méthodes à couvrir obligatoirement : `getFieldNames()`, `getIdentifierFieldNames()`, `getAssociationTargetClass()`, `isAssociation()`, `isNullable()`. Aucune de ces méthodes ne doit être ajoutée à l'interface sans son test de correspondance.

**Hors périmètre :** toute implémentation Doctrine — traitée dans BKL-214 à BKL-217.

---

### BKL-214 - [arch/P1] Agnosticisme ORM — migrer `FilterInterface` vers `DataQueryInterface`

Statut : ✅ livré — PR #253

**Contexte :** les 8 filtres du bundle (TextFilter, BooleanFilter, DateRangeFilter, NumberRangeFilter, EntityFilter, SelectFilter, TernaryFilter, QueryBuilderFilter) reçoivent aujourd'hui un `Doctrine\ORM\QueryBuilder` directement dans leur méthode `apply()`. C'est le changement de contrat public le plus visible.

**Dépend de :** BKL-213 (interfaces définies).

**Attendu :**

1. Modifier `FilterInterface::apply(QueryBuilder $qb, mixed $value): void` → `apply(DataQueryInterface $query, mixed $value): void`.

2. Créer `src/DataProvider/Doctrine/DoctrineDataQuery.php` — implémente `DataQueryInterface`, wrap un vrai `QueryBuilder` Doctrine, expose `getQueryBuilder(): QueryBuilder` pour les filtres internes.

3. Migrer les 8 filtres : dans `apply()`, caster `$query` en `DoctrineDataQuery` via `assert($query instanceof DoctrineDataQuery)` et récupérer le `QueryBuilder`. Conserver 100 % du comportement existant.

4. Migrer `AbstractFilter::withAlias()` / `withField()` : l'alias et le champ restent portés par le filtre, pas par `DataQueryInterface` (pas de changement sur ce point).

5. Adapter tous les tests de filtres unitaires : remplacer le mock `QueryBuilder` par un `DoctrineDataQuery` instancié à partir d'un `QueryBuilder` réel.

6. Aucune régression sur la suite existante.

---

### BKL-215 - [arch/P1] Agnosticisme ORM — migrer `AbstractResource` + `ResourceListComponent` + `AdminController`

Statut : ✅ livré PR #255

**Implémentation :** `DoctrineOrmDataProvider` créé ; `findDataCollection/findDataItem/countDataCollection/resolveBadge` dans `AbstractResource` libérés du param `$em` ; `AdminController` et `AutocompleteController` utilisent `DataProviderInterface` pour persist/remove/flush/find ; `ResourceListComponent.getTotal/getPageEntities` délèguent au provider ; alias `DataProviderInterface` enregistré dans `services.yaml` ; ressources démo et tests mis à jour.

**Contexte :** c'est la pièce la plus dense du chantier. `AbstractResource` (6 appels Doctrine), `ResourceListComponent` (~10 appels) et `AdminController` (7 appels) centralisent la quasi-totalité de la logique de récupération et persistance.

**Dépend de :** BKL-213, BKL-214.

**Attendu :**

1. Créer `src/DataProvider/Doctrine/DoctrineOrmDataProvider.php` — implémente `DataProviderInterface` :
   - `findCollection()` : traduit `DataQueryInterface` en `QueryBuilder` Doctrine via l'alias racine détecté.
   - `countCollection()` : reutilise le `QueryBuilder` avec `COUNT`.
   - `findOne()` : `getRepository()->find($id)`.
   - `persist()`, `remove()`, `flush()` : délèguent à l'`EntityManagerInterface`.

2. Créer `src/DataProvider/Doctrine/DoctrineResourceMetadata.php` — implémente `ResourceMetadataInterface` en déléguant à `ClassMetadata`.

3. Modifier `AbstractResource` :
   - Injecter `DataProviderInterface` et `ResourceMetadataInterface` à la place de `EntityManagerInterface`.
   - `findDataCollection()` retourne un `DataQueryInterface` au lieu d'un `QueryBuilder`.
   - `findDataItem()` délègue à `DataProviderInterface::findOne()`.
   - Supprimer tous les appels directs à `getRepository()`, `getClassMetadata()`, `createQueryBuilder()`.

4. Modifier `ResourceListComponent` : mêmes substitutions — `DataProviderInterface` pour les requêtes, `ResourceMetadataInterface` pour les métadonnées.

5. Modifier `AdminController` : remplacer les 7 appels Doctrine directs.

6. Enregistrer `DoctrineOrmDataProvider` et `DoctrineResourceMetadata` dans `config/services.yaml` (ou via tag autoconfiguration dans `loadExtension()`).

7. Tous les tests existants doivent rester verts.

---

### BKL-216 - [arch/P2] Agnosticisme ORM — migrer widgets, `BulkAction`, `ModalAction`, `RelationManager`

Statut : ✅ livré — PR #257 · périmètre livré : `BulkAction`/`BulkDeleteAction`/`BulkForceDeleteAction`, `ModalAction`/`ModalSecondaryAction`, `BadgeCapableInterface`/`BadgeCapableTrait`, `AbstractRelationManager`. Non couvert : `AbstractChartWidget`, `AbstractTableWidget`, `StatsCard`, `ResolvableWidgetInterface`, `NavigationResolver` — ces classes injectent encore `EntityManagerInterface` directement (couplage Doctrine résiduel dans le sous-système widgets/navigation).

**Contexte :** 7 fichiers secondaires injectent encore `EntityManagerInterface` directement dans leur signature de méthode ou constructeur.

**Dépend de :** BKL-215.

**Attendu :**

1. `AbstractChartWidget`, `AbstractTableWidget`, `StatsCard` : remplacer le paramètre `EntityManagerInterface` par `DataProviderInterface`.

2. `BulkAction::execute()` / `BulkDeleteAction` / `BulkForceDeleteAction` : remplacer `EntityManagerInterface` par `DataProviderInterface`.

3. `ModalAction::execute()` / `ModalSecondaryAction` : idem.

4. `NavigationResolver` : remplacer l'injection `EntityManagerInterface` par `DataProviderInterface` si utilisée pour les badges.

5. `BadgeCapableTrait` : même substitution.

6. `AbstractRelationManager` : `getClassMetadata()->getAssociationTargetClass()` → `ResourceMetadataInterface::getAssociationTargetClass()`.

7. Tests : adapter les mocks dans les tests unitaires concernés.

---

### BKL-217 - [arch/P2] Agnosticisme ORM — rendre `doctrine/orm` optionnel dans `composer.json`

Statut : ✅ livré — PR #258

**Contexte :** une fois les interfaces en place et les implémentations Doctrine isolées dans `src/DataProvider/Doctrine/`, la dépendance `doctrine/orm` peut passer de `require` à `suggest`.

**Dépend de :** BKL-216.

**Attendu :**

1. Déplacer `doctrine/orm` et `doctrine/doctrine-bundle` de `require` vers `suggest` dans `composer.json` du bundle.

2. Dans `LumineAdminBundle::loadExtension()` : enregistrer `DoctrineOrmDataProvider` et `DoctrineResourceMetadata` sous condition `class_exists(EntityManagerInterface::class)`, sinon émettre une exception claire si aucune implémentation de `DataProviderInterface` n'est trouvée dans le container.

3. Vérifier que l'app de demo (qui conserve Doctrine ORM) continue de fonctionner sans changement de configuration.

4. Mettre à jour `composer.json` de l'app de demo pour déclarer `doctrine/orm` explicitement (il n'est plus transitif via le bundle).

5. Ajouter un test d'intégration minimal qui prouve qu'une implémentation `DataProviderInterface` personnalisée peut remplacer `DoctrineOrmDataProvider`.

Implémentation : DataProviderPass compiler pass + class_exists(EntityManager) guard dans loadExtension() + tests/Integration/CustomDataProviderTest.php.

---

### BKL-220 - [perf/P2] Lazy-loading des Stimulus controllers

Statut : ✅ livré — commit `1188689` (26 controllers Stimulus en `stimulusFetch: 'lazy'`)

**Contexte :** le bundle embarque plusieurs Stimulus controllers dont certains sont lourds (rich text, slug, etc.). Aujourd'hui tous sont chargés à chaque page. `stimulusFetch: 'lazy'` permet de ne charger un controller que si un `data-controller` correspondant est présent dans le DOM, réduisant le JS initial sur les pages simples.

**Attendu :**

1. Identifier les controllers candidats au lazy-loading : ceux qui importent des librairies tierces lourdes ou qui ne sont pas utilisés sur toutes les pages (ex. `lumine-rich-text`, `lumine-slug`, `lumine-file-upload`).

2. Ajouter `stimulusFetch: 'lazy'` dans les entrées `importmap` ou dans la déclaration `controllers.json` pour chaque controller ciblé.

3. Vérifier que les controllers universels (ex. `lumine-sidebar`, `lumine-modal`) restent en mode `eager` pour éviter un flash de contenu non initialisé.

4. Ajouter un test fonctionnel `WebTestCase` vérifiant que la réponse HTML d'une page List ne contient pas les assets JS lazy dans le `<head>` initial (ils doivent être chargés à la demande).

5. Documenter le choix eager/lazy dans `docs/stimulus-controllers.md` (créer le fichier s'il n'existe pas).

**Dépend de :** aucune.

---

### BKL-218 - [arch/P2] Agnosticisme ORM — tests + documentation

Statut : ✅ livré — `tests/Unit/DataProvider/InMemoryDataProviderTest.php` (10 tests), section Data Provider dans `docs/public-api.md`, mise à jour `docs/resources.md` et `RELEASE_CHECKLIST.md`. Chantier ORM-agnostique DEC-017 clos.

**Contexte :** clôture du chantier ORM-agnostique. Garantit que la surface publique est documentée et que le contrat est couvert par des tests non-Doctrine.

**Dépend de :** BKL-217.

**Attendu :**

1. Créer `tests/DataProvider/InMemoryDataProvider.php` — implémentation in-memory de `DataProviderInterface` et `ResourceMetadataInterface` pour les tests unitaires sans Doctrine.

2. Écrire des tests unitaires sur les trois interfaces avec `InMemoryDataProvider` : `findCollection`, `countCollection`, `findOne`, `persist`, `remove`.

3. Mettre à jour `docs/public-api.md` :
   - Décrire `DataProviderInterface`, `DataQueryInterface`, `ResourceMetadataInterface` comme points d'extension stables.
   - Documenter comment enregistrer une implémentation custom via l'autoconfiguration Symfony.
   - Documenter la nouvelle signature `FilterInterface::apply(DataQueryInterface $query)` comme contrat public stable.

4. Mettre à jour `docs/resources.md` : remplacer les mentions de `QueryBuilder` et `EntityManagerInterface` par les nouvelles interfaces.

5. Ajouter une entrée dans `RELEASE_CHECKLIST.md` : vérifier qu'aucun `EntityManagerInterface` ni `QueryBuilder` n'apparaît dans les signatures publiques (hors `src/DataProvider/Doctrine/`).

---

### BKL-219 - [feat/P2] `#[AsAdminResource]` — option `mercureTopics` dans l'attribut

Statut : ✅ livré — PR #254 (`mercureTopics` dans `AsAdminResource`, lu par `AbstractResource::getMercureTopics()` avec gardes `class_exists` + conflit `poll()`)

**Contexte :** Mercure est actuellement activable uniquement par chaînage de méthodes (`$this->mercure('topic1', ...)` dans la resource). L'objectif est de permettre la configuration directement dans le décorateur `#[AsAdminResource]`, à l'image de l'option `mercure:` dans API Platform.

**Attendu :**

1. Ajouter `public readonly array $mercureTopics = []` dans `AsAdminResource`.

2. Dans `AbstractResource::getMercureTopics()` : si `$this->mercureTopics` est vide (aucun appel à `mercure()`), lire `$attr->mercureTopics` avec les mêmes gardes (`class_exists`, conflit avec `poll()`).

3. Mettre à jour `AbstractResource::poll()` pour détecter le conflit avec les topics définis en attribut.

4. Ajouter un test unitaire couvrant la lecture depuis l'attribut, la garde `class_exists`, et le conflit `poll`/`mercure`.

---

## Parité EasyAdmin 5

Gaps identifiés lors du comparatif vs EasyAdmin 5.1.0 (2026-06-30). EA5 est fonctionnellement identique à 4.x mais ajoute trois fonctionnalités absentes de Lumine : permissions field-level, `#[AdminRoute]` sur tout controller, et expressions Symfony Security dans les permissions.

---

### BKL-223 - [security/P2] Permissions field-level — `setPermission()` sur les Field

Statut : ✅ Livré — PR #263

**Contexte :** EA5 permet `IntegerField::new('salary')->setPermission('ROLE_HR')` ou `->setPermission(new Expression("is_granted('ROLE_HR') and user.isDepartmentHead()"))` sur n'importe quel field. Dans Lumine, la seule approche est de cacher le champ via `hideOnForm()` / `hideOnIndex()` en dur dans `configureFields()`, ce qui oblige à dupliquer la logique sécurité dans chaque resource et ne tire pas parti du voter Symfony existant.

**Attendu :**

1. Créer `src/Field/Capability/SecuredFieldInterface.php` :
   ```php
   interface SecuredFieldInterface
   {
       public function setPermission(string|Expression $permission): static;
       public function getPermission(): string|Expression|null;
   }
   ```

2. Créer `src/Field/Capability/SecuredFieldTrait.php` implémentant `setPermission()` / `getPermission()`.

3. Faire implémenter `SecuredFieldInterface` + `SecuredFieldTrait` à `AbstractField` (tous les fields héritent donc du support sans modification individuelle).

4. Dans `AdminController` (et `RelationManager`), lors de la résolution de `configureFields()`, filtrer les fields dont `getPermission()` est non-null et pour lesquels `$this->isGranted($permission, $subject)` retourne `false` — avant la construction du formulaire / de la table.

5. Supporter `string` (rôle Symfony) et `Expression` (composant `symfony/expression-language`, déjà présent via `symfony/security-core`). Guard `class_exists(Expression::class)` dans le trait si le composant est optionnel.

6. Ajouter un test fonctionnel `WebTestCase` : resource avec un field `->setPermission('ROLE_SUPERADMIN')` — vérifier qu'un user `ROLE_ADMIN` ne voit pas le field en list ni en form, et qu'un user `ROLE_SUPERADMIN` le voit.

**Dépend de :** aucune.

---

### BKL-224 - [feature/P3] `#[AdminRoute]` — intégrer n'importe quelle action controller dans le layout admin

Statut : ✅ Livré — PR #264

**Contexte :** EA5 propose `#[AdminRoute]` sur n'importe quelle méthode de n'importe quel controller Symfony pour la rendre accessible dans le layout admin (sidebar, breadcrumb, dashboard courant) sans étendre `AbstractAdminPage`. Dans Lumine, `#[AsAdminPage]` + `AbstractAdminPage` exige d'étendre une classe de base dédiée et ne permet pas d'annoter une méthode d'un controller applicatif existant. Cas d'usage concret : un controller `ReportController::salesReport()` déjà écrit dans l'app, qu'on veut exposer dans l'admin sans réécrire la classe.

**Attendu :**

1. Créer l'attribut `#[AdminAction]` (nom distinct de `#[AsAdminPage]` pour signifier "action dans un controller existant") :
   ```php
   #[\Attribute(\Attribute::TARGET_METHOD)]
   final class AdminAction
   {
       public function __construct(
           public readonly string $routePath,
           public readonly string $routeName,
           public readonly string $routeMethod = 'GET',
           public readonly ?string $dashboard = null, // null = tous les dashboards
       ) {}
   }
   ```

2. Dans `AdminRouteLoader`, détecter les méthodes annotées `#[AdminAction]` via `AttributeReader` / reflection sur les services taggés `controller.service_arguments`, et générer les routes correspondantes préfixées par `route_prefix`.

3. Dans ces actions, rendre le layout admin disponible : injecter `AdminContext` (dashboard, resource courante = null, breadcrumb) dans `Request::attributes` de la même façon que `AdminController` le fait, pour que `layout.html.twig` s'affiche correctement.

4. Documenter un exemple dans `docs/custom-pages.md` : différence entre `#[AsAdminPage]` (page dédiée avec classe admin) et `#[AdminAction]` (action dans un controller existant).

5. Ajouter un test fonctionnel : controller applicatif avec `#[AdminAction]`, vérifier que la route est générée, que la réponse inclut le layout admin (sidebar, breadcrumb), et que la sécurité `guard_role` est respectée.

**Dépend de :** aucune.

---

### BKL-225 - [security/P3] Symfony Security Expressions dans `requireRole()` et permissions resource

Statut : ✅ Livré — PR #262

**Contexte :** EA5 accepte `new Expression("is_granted('ROLE_ADMIN') and user.getTeam() == subject.getTeam()")` partout où une permission est attendue (fields, actions, menu items). Dans Lumine, `requireRole(string $role)` sur les actions et `canCreate()` / `canEdit()` sur les resources retournent uniquement un `bool` ou un rôle string. Cela oblige à surcharger `canEdit()` avec du code PHP alors qu'une expression inline serait plus lisible et uniforme.

**Attendu :**

1. Modifier la signature de `requireRole()` sur `ActionInterface` pour accepter `string|Expression` :
   ```php
   public function requireRole(string|Expression $role): static;
   ```

2. Dans `ResourcePermissionVoter::voteOnAttribute()`, si le sujet de la permission est une `Expression`, l'évaluer via `ExpressionLanguage` avec les variables `user`, `subject` (l'entité), `object` (l'`AdminAuthorizationSubject`) — même pattern que `security.access_control` dans Symfony.

3. Étendre la même capacité aux items de navigation : `NavigationGroup::setPermission(string|Expression)` et `NavigationLink::setPermission(string|Expression)` (actuellement `requiredRole(string)`).

4. Guard : `symfony/expression-language` est optionnel. Si absent et qu'une `Expression` est passée, lever une `\LogicException` claire indiquant d'installer le composant.

5. Ajouter des tests unitaires sur `ResourcePermissionVoter` avec des expressions simples (`is_granted('ROLE_ADMIN')`) et composées (`is_granted('ROLE_EDITOR') and user.isActive()`).

**Dépend de :** BKL-223 (partage le type `Expression` comme paramètre de permission).

---

### BKL-226 - [feature/P3] `NavigationDashboard` — lien type-safe vers un dashboard dans `configureNavigation()`

Statut : ✅ Livré — PR #265

**Contexte :** Lorsqu'un utilisateur du bundle veut afficher un lien "retour au dashboard" dans la sidebar (pattern courant : lien en tête de groupe, avant les ressources), il doit hardcoder l'URL dans un `NavigationLink` :

```php
NavigationLink::make('Dashboard', '/admin/dashboard/hr')
```

Cela couple le code au `route_prefix` configuré et au slug du dashboard. Si l'un ou l'autre change, le lien est cassé silencieusement.

**Attendu :**

Créer une classe `NavigationDashboard` implémentant `NavigationItemInterface`, permettant de référencer un dashboard par sa classe FQCN :

```php
NavigationDashboard::make(HrDashboard::class)
// ou avec un label custom
NavigationDashboard::make(HrDashboard::class, label: 'nav.link.hr_dashboard')
```

L'URL est générée via le `UrlGeneratorInterface` à partir du slug extrait de `#[AsDashboard]`. Le label par défaut est le `label` de l'attribut `#[AsDashboard]`.

Le `NavigationResolver` doit marquer l'item comme actif (`aria-current="page"`) quand la requête courante correspond à la route du dashboard référencé.

**Détail d'implémentation :**

1. `NavigationDashboard` : classe `final`, constructeur privé, factory `make(string $dashboardClass, ?string $label = null)`.
2. `NavigationResolver` : résoudre le dashboard FQCN → slug via `DashboardRegistry`, générer l'URL via `UrlGeneratorInterface` (`admin_dashboard` si dashboard par défaut, `admin_dashboard_slug` sinon).
3. Twig : réutiliser le template existant des `NavigationLink` (même rendu).
4. `setPermission()` : supporter la même API que `NavigationLink`.
5. Tests : unitaire sur la résolution URL + test fonctionnel vérifiant que le lien généré pointe vers la bonne route.

**Dépend de :** aucune.

---

### BKL-227 - [feature/P3] `NavigationGroup` collapsible — groupes sidebar ouvrables/fermables au clic

Statut : ✅ Livré

**Contexte :** Actuellement, chaque `NavigationGroup` dans la sidebar est rendu comme un label statique (`<div>`) suivi d'une liste de liens toujours visible. Quand plusieurs groupes coexistent (Catalogue, Commandes, Contenu, RH…), la sidebar devient longue et peu lisible. La demande est de rendre chaque groupe ouvrable/fermable au clic, avec une animation slide.

**API PHP (opt-in) :**

```php
NavigationGroup::make('nav.group.catalog')
    ->setIcon('package')
    ->collapsible()               // opt-in ; ouvert par défaut
    ->collapsible(false)          // opt-in ; fermé par défaut
    ->add(ProductResource::class)
```

Sans `->collapsible()`, le groupe reste statique (rétrocompatibilité).

**Comportement attendu :**

1. Le header du groupe devient un `<button>` avec une icône chevron (rotate 90° quand ouvert).
2. La liste des ressources s'affiche/se masque avec une animation slide (Stimulus `lumine-nav-group` controller).
3. **Auto-expand :** si une ressource du groupe est la page active (`resourceSlug` courant), le groupe s'ouvre automatiquement, même s'il est `collapsible(false)` par défaut.
4. **Persistance :** l'état ouvert/fermé de chaque groupe est sauvegardé en `localStorage` (clé `lumine_nav_<dashboardSlug>_<groupLabel>`), restauré au rechargement. L'auto-expand prend la priorité sur la valeur stockée.
5. `prefers-reduced-motion` : pas d'animation, affichage/masquage immédiat.

**Détail d'implémentation :**

1. `NavigationGroup` : ajouter `collapsible(bool $openByDefault = true): self` + `isCollapsible(): bool` + `isOpenByDefault(): bool`.
2. `NavigationResolver` : propager `collapsible` et `openByDefault` dans le tableau résolu passé à Twig.
3. `sidebar.html.twig` : dans le bloc `{% elseif item.type == 'group' %}`, si `item.collapsible`, remplacer le `<div>` label par un `<button data-controller="lumine-nav-group" ...>` et wrapper la liste dans un `<div data-lumine-nav-group-target="content">`.
4. Stimulus controller `lumine-nav-group` :
   - Values : `open` (bool), `storageKey` (string).
   - Targets : `content`, `chevron`.
   - `connect()` : restaurer depuis localStorage, sauf si groupe actif → forcer ouvert.
   - `toggle()` : inverser `open`, animer, persister.
   - Respecter `prefers-reduced-motion`.
5. **Demo app** : ajouter `->collapsible()` sur tous les groupes de `AppDashboard` et `HrDashboard`.
6. Tests : test fonctionnel WebTestCase vérifiant que le HTML rendu contient `data-controller="lumine-nav-group"` quand collapsible, et l'attribut absent sinon. Test Vitest/JSDOM sur le controller Stimulus (toggle, localStorage, auto-expand).

**Dépend de :** aucune.

---

### BKL-228 - [bug/P2] Dashboard e-commerce — lignes de la liste "Dernières commandes" non cliquables

**Statut :** ✅ Livré — PR #269

**Constat :** Sur le widget "Dernières commandes" du dashboard e-commerce de la démo app, les lignes du tableau ne déclenchent pas la navigation vers la page Show de la commande. Le controller Stimulus `lumine-row-link` ne semble pas appliqué (ou le guard `closest()` échoue) sur ce widget, contrairement aux list views standard des resources.

**Comportement attendu :** Cliquer sur une ligne de la liste "Dernières commandes" navigue vers la page Show de la commande correspondante, comme n'importe quelle liste resource avec `row link` activé.

**Comportement observé :** Clic sans effet — pas de navigation, aucune erreur console visible.

**Pistes d'investigation :**

1. Vérifier que le template du widget "Dernières commandes" inclut bien `data-controller="lumine-row-link"` et `data-lumine-row-link-url-value` sur chaque `<tr>`.
2. Vérifier que `isRowClickable` est calculé avant le `<tr>` (voir mémoire `feedback_row_link_pattern.md`).
3. S'assurer que les permissions (`canShowRecord`) sont satisfaites pour la ressource Order dans le contexte dashboard.
4. Ajouter un test fonctionnel WebTestCase vérifiant la présence de `data-controller="lumine-row-link"` dans le HTML rendu du widget.

**Dépend de :** aucune.

---

### BKL-229 - [demo/P2] Demo DTO — domaine "Météo" avec `DataProviderInterface` custom (sans Doctrine)

**Statut :** ✅ Livré — PR #271

**Contexte :** le chantier ORM-agnostique (BKL-213→218) a livré `DataProviderInterface` et rendu `doctrine/orm` optionnel. Aucun exemple concret dans l'app de démo ne montre comment créer une resource admin dont les données ne proviennent pas de Doctrine ORM — DTO in-memory, API externe, fichier JSON, etc. Ce ticket ajoute un domaine "Météo" (weather forecast) entièrement piloté par un DTO PHP et un `DataProviderInterface` custom, sans aucune entité Doctrine.

**Objectif :** prouver visuellement et par tests que le bundle fonctionne sur des données purement PHP (POPO/DTO) et servir de référence aux utilisateurs qui intègrent une source de données custom.

**Attendu :**

1. **DTO** : créer `app/src/Weather/WeatherForecast.php` — classe PHP 8.3+ sans attributs Doctrine :
   - Propriétés readonly : `id: int`, `city: string`, `country: string`, `date: \DateTimeImmutable`, `minTemp: float`, `maxTemp: float`, `condition: WeatherCondition` (enum), `humidity: int`, `windSpeed: float`.
   - `WeatherCondition` enum PHP backed string : `Sunny`, `Cloudy`, `Rainy`, `Stormy`, `Snowy`.

2. **DataProvider** : créer `app/src/Weather/WeatherDataProvider.php` — implémente `DataProviderInterface` avec données in-memory (tableau de 20 prévisions sur 7 villes) :
   - `findCollection()` : applique recherche textuelle sur `city`/`country` (`DataQueryInterface::getSearchQuery()`), tri sur les champs DTO (`DataQueryInterface::getSortField()` / `getSortDirection()`), pagination (`getPage()` / `getPageSize()`).
   - `countCollection()` : compte sans pagination.
   - `findOne()` : retourne le DTO par `id`.
   - `persist()` / `remove()` / `flush()` : opèrent sur le tableau statique (`persist` upsert, `remove` supprime, `flush` no-op).

3. **Resource** : créer `app/src/Admin/WeatherResource.php` — `#[AsAdminResource(label: 'Weather Forecasts', icon: 'tabler:cloud-sun', order: 90)]` :
   - `getEntityClass()` → `WeatherForecast::class`.
   - `configureFields()` : `TextField` city/country, `NumberField` minTemp/maxTemp/humidity/windSpeed, `EnumField` condition, `DateField` date.
   - Activer `canCreate()`, `canEdit()`, `canDelete()` et `canShow()` (CRUD complet sur données in-memory).
   - `configureActions()` : garder les 5 actions CRUD standard.
   - `configureFilters()` : `SelectFilter` sur condition (valeurs de l'enum), `TextFilter` sur city.
   - `configureSearchFields()` → `['city', 'country']`.

4. **Dashboard** : créer `app/src/Admin/WeatherDashboard.php` — `#[AsDashboard(slug: 'weather', label: 'Weather', requiredRole: 'ROLE_ADMIN')]` :
   - Un `StatsCard` "Cities monitored" (count distinct cities depuis `WeatherDataProvider`).
   - Un `NavigationGroup` "Forecasts" contenant `WeatherResource`.
   - `NavigationDashboard` vers `AppDashboard` pour permettre le retour au dashboard principal.

5. **Enregistrement services** : dans `app/config/services.yaml`, déclarer `WeatherDataProvider` et l'aliaser sur `DataProviderInterface`. Vérifier si l'alias est global (mono-provider actuel) ; si oui, documenter la contrainte clairement et ouvrir un ticket de suivi pour le routing multi-provider par resource class.

6. **Formulaire** : `WeatherForecast` n'est pas une entité Doctrine — la SymfonyForm doit fonctionner via les setters/constructeur. Vérifier que `AdminController::handleCreate()` / `handleEdit()` appellent `persist()` + `flush()` sur le `DataProvider`, pas directement sur l'EntityManager.

7. **Fixtures** : pré-remplir `WeatherDataProvider::$forecasts` avec un jeu statique de 20 entrées couvrant les 5 conditions de l'enum, 7 villes et des dates futures sur 7 jours.

8. **Tests fonctionnels** : ajouter `tests/Functional/WeatherResourceTest.php` :
   - `testWeatherDashboardIsAccessible()` — GET `/admin/weather/` → 200.
   - `testWeatherForecastListIsAccessible()` — GET liste resource → 200, contient les noms de villes.
   - `testWeatherForecastShowIsAccessible()` — GET show id=1 → 200.
   - `testWeatherForecastCreateIsAccessible()` — GET new form → 200.
   - `testWeatherForecastEditIsAccessible()` — GET edit id=1 → 200.
   - `testWeatherForecastDeleteIsAccessible()` — DELETE id=1 → redirect.
   - `testWeatherForecastSelectFilterByCondition()` — GET liste avec `?filters[condition]=Sunny` → 200, résultats filtrés.

9. **Documentation bundle** (`docs/resources.md`) : ajouter une section "Custom Data Provider — DTO example" montrant le pattern complet (DTO → DataProvider → Resource) avec des extraits de code du domaine Weather.

10. **Documentation technique** (`docs/public-api.md`) : enrichir la section `DataProviderInterface` avec un renvoi vers l'exemple Weather et un paragraphe expliquant le pattern "DTO resource" (POPO sans attributs ORM).

11. **Demo coverage** (`docs/demo-coverage.md`) : ajouter une ligne "Custom DataProvider (DTO resource)" dans "Represented Visually".

**Contraintes :**
- Aucune dépendance Doctrine dans `app/src/Weather/`.
- `WeatherDataProvider` doit implémenter `ResourceMetadataInterface` (ou fournir une implémentation minimale) pour que le bundle résolve l'identifiant et les champs.
- Si l'alias `DataProviderInterface` est global (mono-provider actuel), documenter clairement la limitation et ouvrir un ticket de suivi pour le routing multi-provider par resource class.

**Dépend de :** BKL-213 ✅, BKL-215 ✅, BKL-217 ✅.

---

### BKL-230 - [feature/P2] `AbstractDashboard` — titre et sous-titre personnalisables par dashboard

**Statut :** ✅ Livré — PR #270

**Constat :** Le template `dashboard.html.twig` affiche systématiquement les clés de traduction du bundle `nav.dashboard` ("Tableau de bord") en `<h1>` et `dashboard.subtitle` ("Vue d'ensemble de vos ressources") en sous-titre, quels que soient le dashboard affiché et sa configuration. Il n'existe aucune API pour surcharger ces valeurs dans une sous-classe d'`AbstractDashboard`. Dans la démo, `AppDashboard` (e-commerce) et `HrDashboard` apparaissent donc avec le même titre générique.

**Comportement attendu :**
- `AbstractDashboard` expose `getTitle(): string` (défaut : `nav.dashboard` traduit) et `getSubtitle(): string` (défaut : `dashboard.subtitle` traduit).
- `dashboard.html.twig` utilise ces méthodes au lieu des clés hardcodées.
- `AppDashboard` retourne un titre contextuel (ex. "E-commerce") et un sous-titre adapté.
- `HrDashboard` retourne un titre contextuel (ex. "Ressources Humaines") et un sous-titre adapté.
- La balise `<title>` HTML (block `title`) reflète aussi le titre du dashboard courant.

**Détail d'implémentation :**

1. **`AbstractDashboard`** : ajouter deux méthodes surchargeables avec retour par défaut sur les clés de traduction du bundle :
   ```php
   public function getTitle(): string { return 'nav.dashboard'; }
   public function getSubtitle(): string { return 'dashboard.subtitle'; }
   ```
   Le template se charge de la traduction via `|trans({}, 'LumineAdminBundle')` si la valeur est une clé, ou affiche la chaîne brute si c'est un titre libre.

2. **`dashboard.html.twig`** : remplacer les appels `'nav.dashboard'|trans(…)` et `'dashboard.subtitle'|trans(…)` par les valeurs issues du dashboard résolu (passées via le contrôleur ou l'extension Twig `admin`). Gérer les deux cas : clé de traduction bundle (préfixe `nav.` / `dashboard.`) et chaîne libre.

3. **Contrôleur ou `AdminExtension`** : exposer `dashboard_title` et `dashboard_subtitle` dans les variables Twig à partir du dashboard courant résolu.

4. **Demo app** :
   - `AppDashboard::getTitle()` → `'E-commerce'`, `getSubtitle()` → `'Suivi des ventes, commandes et catalogue produit'`.
   - `HrDashboard::getTitle()` → `'Ressources Humaines'`, `getSubtitle()` → `'Gestion des collaborateurs, contrats et congés'`.

5. **Tests** : compléter `AdminControllerTest` — vérifier que la réponse GET `/admin/` contient `'E-commerce'` dans le `<h1>`, et que GET `/admin/hr/` contient `'Ressources Humaines'`.

**Dépend de :** aucune.

---

### BKL-231 - [demo/P2] `HrDashboard` — enrichissement des widgets (demandes de congés + embauches récentes)

**Statut :** ✅ Livré — PR #272

**Constat :** `HrDashboard::configureWidgets()` retourne uniquement 3 `StatsCard` génériques (total departments, total employees, total leave requests). Il n'y a aucun widget de type table ou chart, contrairement à `AppDashboard` qui expose un `RecentOrdersWidget`. Le dashboard RH est visuellement vide au-delà des compteurs.

**Comportement attendu :** Le dashboard RH affiche des widgets métier contextuels permettant une lecture rapide de l'activité RH : demandes de congés en attente et dernières embauches.

**Widgets à ajouter :**

1. **`PendingLeaveRequestsWidget`** (`AbstractTableWidget`) — demandes de congés avec `status = Pending`, triées par `startDate ASC` (les plus imminentes en premier), limite 5 lignes.
   - Colonnes : `employee` (nom), `startDate` (date début), `endDate` (date fin), `status` (enum `LeaveStatus`).
   - `configureResource()` → `LeaveRequestResource::class`.
   - Lien de ligne vers le Show de la `LeaveRequest` (row link via `lumine-row-link`).

2. **`RecentHiresWidget`** (`AbstractTableWidget`) — employés embauchés récemment, triés par `hireDate DESC`, limite 5 lignes.
   - Colonnes : `firstName` + `lastName` (ou `__toString`), `department` (nom), `hireDate` (date).
   - `configureResource()` → `EmployeeResource::class`.
   - Lien de ligne vers le Show de l'`Employee`.

3. **StatsCards affinées** : remplacer le compteur "leave requests total" par deux cartes distinctes :
   - Demandes en attente (`LeaveStatus::Pending`) — icône `clock`.
   - Demandes approuvées (`LeaveStatus::Approved`) — icône `check-circle`.

**Détail d'implémentation :**

1. Créer `app/src/Admin/PendingLeaveRequestsWidget.php` — étend `AbstractTableWidget`, surcharge `configureColumns()` et `configureLimit()`. La restriction `status = Pending` se fait via un `QueryBuilder` custom dans `configureQueryBuilder()` si l'API le permet, sinon via `DashboardFilter` au niveau du widget.
2. Créer `app/src/Admin/RecentHiresWidget.php` — étend `AbstractTableWidget`, `configureColumns()` + `configureLimit()` + tri `hireDate DESC`.
3. Mettre à jour `HrDashboard::configureWidgets()` :
   ```php
   return [
       StatsCard::new('dashboard.widget.departments')->withIcon('building-office')->withValue(fn ($em) => $em->getRepository(Department::class)->count([])),
       StatsCard::new('dashboard.widget.employees')->withIcon('users')->withValue(fn ($em) => $em->getRepository(Employee::class)->count([])),
       StatsCard::new('dashboard.widget.leave_pending')->withIcon('clock')->withValue(fn ($em) => $em->getRepository(LeaveRequest::class)->count(['status' => LeaveStatus::Pending])),
       StatsCard::new('dashboard.widget.leave_approved')->withIcon('check-circle')->withValue(fn ($em) => $em->getRepository(LeaveRequest::class)->count(['status' => LeaveStatus::Approved])),
       PendingLeaveRequestsWidget::class,
       RecentHiresWidget::class,
   ];
   ```
4. Ajouter les clés de traduction manquantes (`dashboard.widget.leave_pending`, `dashboard.widget.leave_approved`) dans `app/translations/messages.fr.yaml` et `messages.en.yaml`.
5. **Tests** : ajouter dans `AdminControllerTest` (ou un test dédié `HrDashboardTest`) :
   - GET `/admin/hr/` → 200, contient `data-controller="lumine-row-link"` (présence des table widgets avec row link).
   - Présence des libellés des colonnes des deux widgets.

**Dépend de :** BKL-228 (row link sur les table widgets de dashboard).

---

### BKL-232 - [demo/P3] Fixtures produits — appliquer une remise via `applyDiscount()` sur au moins deux produits

**Statut :** ✅ Livré — PR #273

**Constat :** `Product::applyDiscount(int $percent)` existe et renseigne `originalPrice`, `discountPercent` et recalcule `price`, mais aucun produit dans `AppFixtures.php` n'appelle cette méthode. La démo ne montre donc jamais de prix barré ni de badge de remise, alors que le rendu existe dans l'UI (via `getPriceListing()`).

**Comportement attendu :** Au moins deux produits de la démo affichent dès le chargement des fixtures un prix promotionnel avec l'original barré et le pourcentage de remise.

**Changements à apporter :**

Dans `app/src/DataFixtures/AppFixtures.php`, après `$manager->persist($product)` (ou juste avant) pour les produits ciblés, appeler `applyDiscount()` :

1. **"Webcam HD 1080p"** (déjà taggué "Promo") — remise de **20 %** (`applyDiscount(20)`) : prix original `79.99`, prix remisé `63.99`.
2. **"Casque audio"** — remise de **15 %** (`applyDiscount(15)`) : prix original `189.00`, prix remisé `160.65`.

La méthode doit être appelée **après** `setPrice()` (car `setPrice()` remet `discountPercent` et `originalPrice` à null) et **avant** `$manager->persist()`.

**Exemple :**

```php
$product->setName('Webcam HD 1080p');
$product->setPrice('79.99');
// …autres setters…
$product->applyDiscount(20);
$manager->persist($product);
```

**Tests :**

- Ajouter un test fonctionnel `WebTestCase` dans `tests/Functional/` (ou compléter le test existant sur `ProductResource`) qui vérifie qu'après chargement des fixtures, la liste produits contient au moins un produit avec `discountPercent` non null (ex. : `assertSelectorExists('[data-discount]')` ou vérification via le repository).

**Dépend de :** rien.

---

### BKL-233 - [demo/P2] `AppDashboard` — `ServiceAwareWidget` métier + palette couleurs cohérente des charts

**Statut :** ✅ Livré — PR #267

**Constat :**

1. **ServiceAwareWidget** : le widget injecte `LoggerInterface` et affiche uniquement la chaîne `"service-injected"` dans un petit bloc texte. C'est un proof-of-concept lisible dans le code mais invisible et sans valeur dans l'UI. Pour que la démo illustre concrètement l'intérêt d'un widget avec DI (BKL-222), le widget doit afficher des données métier calculées via un service injecté.

2. **Couleurs des charts** : la palette actuelle est hétérogène — gris (`#6b7280`) mélangé à des verts/rouges vifs, un seul indigo sur le LineChart, et le dernier `PieChart` (user roles) sans couleurs définies. L'ensemble manque de cohérence visuelle.

**Comportement attendu :**

- `ServiceAwareWidget` affiche le **chiffre d'affaires total des commandes livrées** (`OrderStatus::Delivered`), calculé via `OrderRepository` injecté en DI. L'affichage comprend un titre, la valeur formatée en EUR et un sous-texte contextuel (ex. "Commandes livrées").
- Tous les charts partagent une palette cohérente choisie dans le spectre Tailwind/indigo-violet-sky-emerald, évitant les gris neutres comme couleur primaire.

**Détail d'implémentation :**

1. **`ServiceAwareWidget`** — remplacer `LoggerInterface` par `OrderRepository` :
   ```php
   public function __construct(private readonly OrderRepository $orderRepository) {}

   public function getRevenue(): string
   {
       return $this->orderRepository->getTotalRevenue(); // nouvelle méthode DQL
   }
   ```
   Ajouter `OrderRepository::getTotalRevenue(): string` — DQL `SUM(oi.unitPrice * oi.quantity)` jointant `Order o` → `OrderItem oi` où `o.status = Delivered`, retourne une chaîne formatée `"1 234,56 €"`.

2. **Template `admin/widgets/service_aware.html.twig`** — le rendre visuellement comparable à une `StatsCard` : titre "Chiffre d'affaires livré", valeur en grand, sous-texte. Utiliser les classes Tailwind du bundle.

3. **Clé de traduction** `dashboard.widget.service_aware` → `"Chiffre d'affaires livré"` (fr) / `"Delivered Revenue"` (en).

4. **Palette charts** — harmoniser les couleurs dans `AppDashboard::configureWidgets()` :
   - `LineChart` articles/mois : `['#6366f1']` (indigo — conserver)
   - `PieChart` articles/statut (Draft/Published/Archived) : `['#94a3b8', '#6366f1', '#64748b']`
   - `PieChart` produits stock : `['#10b981', '#f43f5e']`
   - `BarChart` commandes/statut : `['#f59e0b', '#3b82f6', '#8b5cf6', '#10b981', '#f43f5e']`
   - `PieChart` user roles (Admin/Editor/Viewer) : `['#6366f1', '#06b6d4', '#a3e635']`

5. **Tests** : vérifier dans `AdminControllerTest` que GET `/admin/` retourne 200 et que la réponse contient le texte `"dashboard.widget.service_aware"` (ou la valeur traduite) — s'assurer que le widget ne provoque pas d'exception 500.

**Dépend de :** BKL-222 ✅ (widgets service-injectés résolus depuis le container).

---

### BKL-234 - [demo/P2] Fixtures articles — `published_at` réparti sur 12 mois glissants pour le LineChart

**Statut :** ✅ Livré — PR #268

**Constat :** `ArticleRepository::countByMonth(12)` filtre `published_at >= NOW() - 12 months`, soit >= 2025-06-30. Or toutes les dates de publication dans `AppFixtures` sont en 2025-01/04 — elles tombent hors de la fenêtre glissante. Le `LineChart` "Articles publiés par mois" est donc systématiquement vide à l'affichage.

**Comportement attendu :** Le LineChart affiche des données non nulles couvrant 8 à 12 mois, avec une distribution réaliste (2 à 5 publications par mois).

**Détail d'implémentation :**

1. Dans `AppFixtures`, remplacer les 4 articles `Published` existants par un jeu étendu d'au moins **15 articles `Published`**, avec `published_at` couvrant chaque mois de **juillet 2025 à juin 2026** (1 à 3 par mois). Les articles existants (slug, contenu, relations) doivent être conservés ou remplacés proprement.

2. Conserver au moins 2 articles `Draft` et 2 articles `Archived` pour que le `PieChart` "par statut" reste représentatif.

3. Les nouveaux articles peuvent utiliser des données minimalistes (titre, slug auto, statut, `published_at`) — pas besoin de contenu riche sur tous.

4. **Ne pas casser** les tests existants qui référencent des slugs ou IDs d'articles précis — vérifier `AdminControllerTest` avant de modifier les fixtures.

5. **Tests** : ajouter une assertion dans `AdminControllerTest::testDashboardIsAccessible()` (ou équivalent) vérifiant que la réponse du dashboard ne contient pas un canvas de LineChart vide — ou plus simplement, que `ArticleRepository::countByMonth(12)` retourne au moins 3 entrées (test unitaire repository).

**Dépend de :** aucune.

---

### BKL-235 - [demo/P2] `OrderResource` — `configureListWidgets()` (stats cards) manquantes sur la resource phare du domaine Shop

**Statut :** ✅ Livré — `configureListWidgets()` ajouté à `OrderResource` (3 `StatsCard` : total, open, average_total) + traductions fr/en + test fonctionnel `OrderListWidgetsTest`.

**Constat :** Une revue comparative avec la démo publique Filament (demo.filamentphp.com/shop/orders) montre que sa page Orders affiche 3 stats cards au-dessus du tableau (Orders, Open orders, Average price). Dans notre démo, `OrderResource` — pourtant la resource transactionnelle centrale du domaine Shop — est la seule à ne définir aucun `configureListWidgets()`, alors que `ProductResource` en définit trois (`product.widget.total`, `product.widget.in_stock`, `product.widget.average_price`) suivant exactement ce pattern (`StatsCard::new()->withValue(fn (EntityManagerInterface $em, ResourceListState $state) => ...)` filtré par `buildFilteredQueryBuilder()`).

**Comportement attendu :** La liste des commandes affiche 3 stats cards filtrées par l'état courant de la liste (recherche/filtres appliqués) :
- `order.widget.total` : nombre total de commandes (COUNT).
- `order.widget.open` : nombre de commandes non terminales (`status` ∉ [`Delivered`, `Cancelled`]).
- `order.widget.average_total` : panier moyen, calculé en agrégeant `SUM(oi.unitPrice * oi.quantity) / COUNT(DISTINCT o.id)` via une jointure `OrderItem`.

**Détail d'implémentation :**

1. Dans `OrderResource::configureListWidgets(): array`, suivre le pattern de `ProductResource` (voir `app/src/Admin/ProductResource.php:158-193`) : chaque `StatsCard` reçoit une closure `(EntityManagerInterface $em, ResourceListState $state)` qui appelle `$this->buildFilteredQueryBuilder($em, $this->configureFields(), $state->toCriteria())`.
2. Pour `order.widget.average_total`, la requête doit joindre `OrderItem` (`o.items oi`) et regrouper — attention à ne pas dupliquer les commandes ayant plusieurs items (`COUNT(DISTINCT o.id)` au dénominateur).
3. Ajouter les clés de traduction `order.widget.total`, `order.widget.open`, `order.widget.average_total` dans `translations/messages.fr.yaml` et `.en.yaml`.
4. **Tests** : ajouter un test fonctionnel dans `tests/Functional/` vérifiant que GET `/admin/order/` retourne 200 et contient les libellés des 3 stats cards.

**Dépend de :** aucune.

---

### BKL-236 - [demo/P2] `OrderResource` — `configureTableTabs()` par statut, aligné avec le `TableGroup` existant

**Statut : ✅ livré et mergé** — le point 4 est livré par la **PR app #19 le 2026-09-17** (merge `b57f4eb`), après re-arbitrage : une spec Playwright plutôt qu'un test PHPUnit, puisque `lumine-admin-app` n'a pas de suite PHPUnit et qu'un test côté bundle ne prouverait pas la configuration d'`OrderResource`. Deux tests dans `e2e/tests/order.spec.ts` : `?tab=pending` répond 200 et ne liste que des commandes `Pending`, après avoir vérifié que la liste non filtrée contient une commande d'un autre statut ; les six onglets s'affichent avec leurs libellés anglais, et le badge de `pending` égale le total que la liste filtrée annonce elle-même. Mutation vérifiée : l'onglet `pending` filtré sur `Confirmed` fait échouer le premier test. Déjà livré côté app : `configureTableTabs()` avec les six onglets, `withBadge()` sur `pending`, clés `order.tab_scope.*` en EN et FR. Relevé au passage, hors périmètre : `OrderStatus::label()` renvoie des libellés français codés en dur, jamais traduits.

**Constat :** `OrderResource::configureTableGroups()` définit déjà un groupe `TableGroup::make('status')`, mais aucun `configureTableTabs()` n'expose de raccourci "un clic" par statut — contrairement à `EmployeeResource` (tabs `all`/`active`/`inactive`), `LeaveRequestResource` (tabs `all`/`pending`/`approved`/`rejected`) et `ArticleResource`, qui suivent tous ce pattern pour leurs statuts respectifs. La démo Filament de référence affiche ces tabs de statut (All/New/Processing/Shipped/Delivered/Cancelled) directement au-dessus du tableau Orders.

**Comportement attendu :** La liste des commandes affiche des tabs `all` / `pending` / `confirmed` / `shipped` / `delivered` / `cancelled` (un par valeur de `OrderStatus`), avec badge de comptage sur `pending` (commandes à traiter en priorité).

**Détail d'implémentation :**

1. Dans `OrderResource`, ajouter `configureTableTabs(): TableTabCollection`, en suivant exactement le pattern de `LeaveRequestResource::configureTableTabs()` (`app/src/Admin/LeaveRequestResource.php:92-113`) : un `TableTab::make('all', 'table_tab.all')`, puis un tab par valeur de `OrderStatus` avec `->withQuery(static function (QueryBuilder $qb) { ... })`.
2. Le tab `pending` doit appeler `->withBadge()` pour afficher le compteur, comme le fait `LeaveRequestResource` sur son tab `pending`.
3. Ajouter les clés de traduction `order.tab_scope.pending`, `order.tab_scope.confirmed`, `order.tab_scope.shipped`, `order.tab_scope.delivered`, `order.tab_scope.cancelled` (fr/en).
4. **Tests** : ajouter un test fonctionnel vérifiant que GET `/admin/order/?tab=pending` retourne 200 et ne contient que des commandes `Pending`.

**Dépend de :** aucune.

---

### BKL-237 - [demo/P3] `EmployeeResource` — démonstration de `TableSummary` (ligne de total) sur `salary` ✅

**Livré :** `MoneyField::new('salary')` chaîne désormais `->summarize('sum')`. Le rendu de la ligne de synthèse (`<tfoot data-lumine-table-summaries>`) était déjà entièrement câblé dans `ResourceListComponent::getSummaries()` et `templates/components/table.html.twig` — aucun code de rendu Twig n'a été ajouté. Test fonctionnel `tests/Functional/EmployeeTableSummaryTest.php` ajouté.

**Constat :** `Table\TableSummary` (opérations `sum`/`avg`/`min`/`max`/`count`) et `SummarizableFieldTrait::summarize()` (disponible sur `NumberField` et `MoneyField`) sont des capacités du framework testées unitairement mais **jamais utilisées dans aucune resource de la démo** (`grep -rl "TableSummary\|->summarize(" app/src/Admin/*.php` ne retourne aucun résultat). La démo Filament de référence affiche systématiquement des lignes "This page" / "All results" sommant les colonnes numériques (Total price sur Orders, Days requested sur Leave Requests, Budget sur Projects). C'est une fonctionnalité vendable du bundle qui n'a aucune vitrine.

**Comportement attendu :** La liste des employés affiche, sous le tableau, une ligne de synthèse "Masse salariale (page)" et "Masse salariale (total)" sommant la colonne `salary`.

**Détail d'implémentation :**

1. Dans `EmployeeResource::configureFields()`, sur `MoneyField::new('salary')` (`app/src/Admin/EmployeeResource.php:61`), chaîner `->summarize('sum')`.
2. Vérifier que le template de liste (`templates/resource/list.html.twig` ou équivalent) rend bien la ligne de synthèse quand un champ a un `getSummary()` non nul — si le rendu n'est pas encore branché côté Twig pour ce champ, c'est un pré-requis à corriger dans le même ticket (vérifier d'abord avec un test manuel avant d'écrire du code de rendu superflu).
3. **Tests** : ajouter un test fonctionnel vérifiant que GET `/admin/employee/` contient la somme attendue des salaires des fixtures (calculée en amont dans le test).

**Dépend de :** aucune.

---

### BKL-238 ✅ - [demo/P3] `HrDashboard` — `configureFilters()` manquant, capability `DashboardFilter` démontrée sur un seul dashboard

**Livré :** `HrDashboard::configureFilters()` ajoute le filtre `department` (select) via `withOptions(Closure)` — démontre la variante non couverte par `AppDashboard`. Les `StatsCard` employees/leave_pending/leave_approved joignent `Employee.department` quand `$filters?->has('department')`. Traductions `dashboard.filter.department` ajoutées (fr/en). Test fonctionnel `HrDashboardTest::testHrDashboardFiltersEmployeesByDepartment`.

**Constat :** `Dashboard\Filter\DashboardFilter` (types `date`/`select`, `withOptions()` sur enum ou closure) n'est utilisé que par `AppDashboard::configureFilters()` (date de début/fin + statut commande). `HrDashboard` ne définit aucun `configureFilters()`, alors qu'il dispose de données idéales pour le démontrer différemment (filtre par `Department`, capability `withOptions(\Closure)` jamais illustrée en démo — seule la variante `withOptions(EnumClass)` l'est actuellement sur `AppDashboard`).

**Comportement attendu :** Le dashboard RH affiche un filtre `department` (select) qui restreint les `StatsCard` `dashboard.widget.employees`, `dashboard.widget.leave_pending` et `dashboard.widget.leave_approved` au département sélectionné.

**Détail d'implémentation :**

1. Dans `HrDashboard::configureFilters(): array`, ajouter `DashboardFilter::make('department')->withLabel('dashboard.filter.department')->withType('select')->withOptions(fn (EntityManagerInterface $em) => ...)` — utiliser une closure retournant `[id => label]` depuis `DepartmentRepository`, afin de démontrer la variante `withOptions(\Closure)` (non couverte par `AppDashboard`, qui utilise uniquement `withOptions(EnumClass)`).
2. Adapter les trois `StatsCard` concernées dans `configureWidgets()` pour lire `$filters?->has('department')` et joindre `Employee.department` en conséquence, en suivant le pattern des closures filtrées de `AppDashboard::configureWidgets()`.
3. Ajouter la clé de traduction `dashboard.filter.department` (fr/en).
4. **Tests** : test fonctionnel vérifiant que GET `/admin/dashboard/hr?filters[department]=X` retourne 200 et un compte d'employés cohérent avec les fixtures du département `X`.

**Dépend de :** aucune.

---

### BKL-239 - [feature/P3] `AbstractField` — badges avec icône par valeur (`icons(array $map)`), en complément de `colors()`

**Constat :** `AbstractField::colors(array $map)` permet de colorer un badge par valeur (utilisé par `OrderResource` sur `status` et par plusieurs autres resources), mais aucune méthode équivalente ne permet d'associer une icône par valeur (`grep -n "function icons" src/Field/*.php` : aucun résultat). La démo Filament de référence associe systématiquement une icône à chaque badge de statut (icône spinner "Processing", icône colis "Shipped", coche "Delivered"...), ce qui améliore nettement la lisibilité des tableaux à forte densité de badges de statut. C'est une amélioration du framework (pas seulement de la démo), du même ordre que `colors()`.

**Comportement attendu :** `AbstractField` expose une méthode `icons(array $map): static` (même signature que `colors()`, clé = valeur brute de l'enum/booléen/choice, valeur = nom d'icône UX Icons). Quand un mapping est défini, `wrapWithBadge()` préfixe le label par l'icône correspondante (`<twig:ux:icon name="..." />` ou balisage HTML équivalent déjà utilisé par le bundle pour les icônes de badge).

**Détail d'implémentation :**

1. Dans `src/Field/AbstractField.php`, ajouter une propriété `private array $icons = []` et une méthode `icons(array $map): static` symétrique à `colors()` (ligne ~216).
2. Adapter `wrapWithBadge()` (ligne ~256) pour injecter l'icône correspondant à la valeur courante si un mapping `icons` est défini pour cette valeur — sinon, comportement inchangé (rétrocompatible, aucun breaking change).
3. **Démo** : dans `OrderResource`, chaîner `->icons([...])` sur l'`EnumField::forEnum('status', OrderStatus::class)` déjà présent (à côté de `->colors([...])`, `app/src/Admin/OrderResource.php:58-64`), avec des icônes UX Icons cohérentes par statut (ex. `tabler:clock` Pending, `tabler:circle-check` Confirmed, `tabler:truck` Shipped, `tabler:check` Delivered, `tabler:x` Cancelled — vérifier la disponibilité de ces icônes via `ux:icons:lock` avant usage, cf. mémoire `feedback_ux_icons_must_be_locked`).
4. **Tests** : test unitaire sur `AbstractField::icons()`/`wrapWithBadge()` vérifiant la présence du bon nom d'icône dans le HTML rendu selon la valeur ; test fonctionnel vérifiant que la liste des commandes affiche l'icône attendue pour au moins un statut.

**Dépend de :** aucune.

**Livré (2026-07-01) :** `icons(array $map)` ajouté sur `AbstractField`, résolu par valeur dans `wrapWithBadge()` via `Symfony\UX\Icons\IconRendererInterface` (injection optionnelle post-construction `withIconRenderer()`, wiring dans `AdminController`/`ResourceListComponent`, dégradation silencieuse si `symfony/ux-icons` absent) ; démo sur `OrderResource::status` (`tabler:clock/circle-check/truck/check/x`).

---

### BKL-242 - [feature/P2] Peupler `getShowcasedFeatures()` sur les resources de la démo

**Constat :** Le mécanisme d'encart (BKL-241) est livré mais aucune resource de la démo ne déclare encore de fonctionnalités : l'encart n'apparaît nulle part.

**Comportement attendu :** Surcharger `getShowcasedFeatures()` sur les resources et dashboards de la démo (`app/src/Admin/`) pour lister les capacités que chaque page illustre, avec libellés traduits et liens de doc pertinents.

**Dépend de :** BKL-241 ✅.

**Livré (2026-07-02, PR #287) :**
- Catalogue central `App\Admin\Showcase\ShowcaseFeature` (enum) — chaque case mappe une clé de traduction (`showcase.*`) et une page de doc (`docs/*.md`), via `descriptors(self ...$features)`.
- `getShowcasedFeatures()` surchargé sur **17 resources** + **3 dashboards** de `app/src/Admin/`, aligné sur la config réelle (fields/actions/filtres/tabs effectivement configurés). Les resources sans capacité distinctive (Comment, AuditLog, InStock/Featured/Locked variants) gardent le défaut `[]` (pas d'encart).
- 49 clés `showcase.*` ajoutées dans `app/translations/messages.{fr,en}.yaml`.
- Test paramétré `DemoShowcaseTest` : resources riches (Order/Article) + simple (Category) → page list 200 + encart peuplé ; `CommentResource` sans features → encart absent.

---

### BKL-241 - [feature/P2] Mécanisme d'encart « Fonctionnalités démontrées » par page

**Constat :** La démo illustre de nombreuses capacités du bundle, mais rien n'indique au visiteur, page par page, quelles fonctionnalités sont démontrées à l'écran.

**Comportement attendu :** En tête de chaque page (list/show/edit/new/import/dashboard), afficher un encart optionnel « Fonctionnalités démontrées » listant les capacités que la page illustre. Rétrocompatible (aucun encart par défaut) et désactivable pour ne pas s'imposer aux applications réelles en production.

**Dépend de :** aucune. **Bloque :** BKL-242 (peuplement des resources de la démo).

**Livré (2026-07-02) :**
- Hook optionnel `getShowcasedFeatures(): array` sur `AbstractResource` **et** `AbstractDashboard` (défaut `[]` = pas d'encart). Descripteur : `{key, label, doc?}` (`label` traduit sur le domaine par défaut, `doc` = lien optionnel).
- Bloc Twig `{% block page_showcase %}` ajouté au-dessus de `{% block content %}` dans `layout.html.twig`, surchargé dans `resource/{list,show,edit,new,import}.html.twig` et `dashboard.html.twig`. Rendu via le nouveau partial `components/_page_showcase.html.twig` (styles alignés sur la variante `info` de `_callout.html.twig`). Encart masqué si la liste est vide.
- Flag de config `lumine_admin.showcase_features` (bool, défaut `false`), exposé en global Twig `admin.showcase_features`, activé en `when@dev` / `when@test` dans l'app démo — jamais imposé en prod.
- Tests : unitaire (`ShowcasedFeaturesTest` — hook défaut vs override sur resource + dashboard) et fonctionnel (`PageShowcaseTest` — encart rendu avec features, absent sans). Fixture témoin `ShowcaseProductResource`.
- **Périmètre :** mécanisme uniquement. Le peuplement des resources de la démo est traité en BKL-242.

---

### BKL-240 - [review-debt/P3] `EmployeeTableSummaryTest` — page/total aggregation paths non distingués

**Constat (review BKL-237) :** `tests/Functional/EmployeeTableSummaryTest.php` crée seulement 3 employés (inférieur à `getPerPage()` = 15), donc la valeur "page" (agrégation PHP sur les entités de la page courante, `ResourceListComponent::getSummaries()` ligne 607) et la valeur "total" (agrégation SQL `SUM()`, ligne 608) sont calculées sur le même jeu de données et produisent toujours le même résultat. Un bug introduit uniquement dans l'un des deux chemins de calcul ne serait pas détecté par ce test.

**Comportement attendu :** Le test crée davantage d'employés que `getPerPage()` (ou force une pagination/filtre) afin que "page" et "total" divergent, et assert deux valeurs différentes.

**Dépend de :** aucune.

**Livré (2026-07-01) :** Le test crée `getPerPage() + 3` employés (lu dynamiquement via `EmployeeResource::getPerPage()`) avec des salaires distincts ; le tri par défaut (`id DESC`) fait que "page" (les derniers employés créés) et "total" (somme SQL sur l'ensemble) divergent réellement, avec une assertion explicite `assertNotSame` sur les deux sommes attendues.

---

### BKL-243 - [demo/P3] Refonte de `FeaturesPage` en index de vitrine ✅

**Statut : ✅ Livré (2026-07-02)** — `/features` est désormais un index de vitrine dérivé des `getShowcasedFeatures()` agrégés des resources et dashboards (catalogue `ShowcaseFeature`, BKL-241/242). `FeaturesPage` injecte `ResourceRegistryInterface` + `DashboardRegistry` + `UrlGeneratorInterface` et construit dans `getContext()` la liste `catégorie → fonctionnalité → (resources de démo liées) + lien doc`, chaque fonctionnalité rattachée à une catégorie via un nouveau `ShowcaseFeature::category()` (+ `CATEGORY_ORDER`). Les clés non cataloguées (fixtures de test) sont ignorées via `tryFrom()`. Template `features.html.twig` réécrit en sections par catégorie ; anciennes clés `page.features.{crud,fields,…}.{title,description}` remplacées par `page.features.category.*` (fr/en). Test fonctionnel `tests/Functional/FeaturesIndexTest.php` (4 cas) : 200 pour ROLE_ADMIN, ≥ 3 liens vers des resources de démo, présence de liens doc, redirection 302 pour l'anonyme.

**Constat :** `app/src/Admin/FeaturesPage.php` (`/features`) affiche une grille statique de 6 cartes descriptives (crud/fields/filters/actions/dashboard/security) **sans lien** vers les resources qui démontrent chaque capacité — l'inverse de l'approche « showcase » de Filament, où l'on navigue de la fonctionnalité vers son exemple vivant.

**Comportement attendu :** `/features` devient l'**index de vitrine** : chaque fonctionnalité du bundle est listée (regroupée par catégorie) avec un lien direct vers la resource/page de la démo qui l'illustre et vers sa doc.

**Détail d'implémentation :**

1. Réécrire `app/templates/admin/features.html.twig` en tableau/grille : `fonctionnalité → resource de démo (lien) → doc (lien)`, en cohérence avec la matrice de `DEMO-SHOWCASE-AUDIT.md` §3.
2. Optionnellement, dériver la liste depuis les `getShowcasedFeatures()` agrégés des resources (BKL-242) pour éviter la duplication — sinon, table statique maintenue à la main.
3. Compléter les clés `page.features.*` (fr/en).
4. **Tests** : test fonctionnel vérifiant que `/features` (ROLE_ADMIN) renvoie 200 et contient des liens vers au moins 3 resources de démo.

**Dépend de :** BKL-241 (idéalement BKL-242).

---

### BKL-244 - [demo/P3] Démontrer les `FilterLayout` non-défaut (`CollapsiblePanel` / `AboveContent`)

**Constat :** Le bundle fournit `src/Filter/FilterLayout.php` avec trois dispositions, mais la démo n'utilisait que le défaut `Inline` (`grep -rn "getFilterLayout" app/src/Admin/` → vide). Ces layouts sont une capacité vendable restée sans vitrine.

**Note d'API :** l'audit initial supposait des cas `Sidebar`/`Modal`, mais l'enum réel expose `Inline`, `CollapsiblePanel` et `AboveContent`. L'intention (démontrer les layouts non-défaut) est câblée sur ces cas réels ; le rendu des trois modes est déjà géré par `templates/components/ResourceList.html.twig` (non modifié).

**Comportement attendu :** au moins une resource démontre chaque layout non-défaut, en plus des resources restant en `Inline`.

**Livré (2026-07-02) :**

- `ProductResource::getFilterLayout()` → `FilterLayout::CollapsiblePanel` (resource riche en filtres, 7 filtres) — panneau repliable `data-controller="lumine-collapsible"`.
- `ArticleResource::getFilterLayout()` → `FilterLayout::AboveContent` (4 filtres) — bandeau de filtres au-dessus du contenu.
- `OrderResource` reste en `Inline` (défaut) pour matérialiser la divergence.
- Aucun rendu ré-implémenté, aucune nouvelle clé de traduction (les layouts réutilisent les clés du bundle).
- Test fonctionnel `tests/Functional/FilterLayoutDemoTest.php` (3 cas, 11 assertions) vérifiant les marqueurs DOM propres à chaque layout.

**Dépend de :** aucune.

---

### BKL-245 - [demo/P3] Démontrer `GroupableFieldInterface` (groupes de champs)

**Statut : ✅ Livré** — bloc « Coordonnées » (+ « Emploi ») via `Section` sur `EmployeeResource`, libellés fr/en, test fonctionnel `EmployeeSectionTest`. Bonus : fix `templates/components/_section.html.twig` — le titre de section (`{{ section.title }}`) n'était pas passé par `|trans` et s'affichait en clé brute.

> ⚠️ Correction d'API : `GroupableFieldInterface`/`GroupableFieldTrait` ne regroupe **pas** des champs dans un formulaire — il groupe les **lignes** de la vue liste par valeur de champ (déjà démontré sur `OrderResource`). Le regroupement visuel de champs en bloc labellisé (« Coordonnées »/« Adresse ») est assuré par la classe `Section`, utilisée ici.

**Constat :** `src/Field/GroupableFieldInterface.php` (+ `GroupableFieldTrait`) permet de regrouper visuellement des champs (ex. bloc « Adresse ») dans un formulaire, mais **aucune resource de la démo ne l'utilise** (`grep -rln "Groupable" app/src/Admin/` → vide).

**Comportement attendu :** Une resource démontre un groupe de champs cohérent (ex. groupe « Coordonnées » ou « Adresse » sur `UserResource`/`EmployeeResource`, ou groupe de champs de facturation sur `QuoteResource`).

**Détail d'implémentation :**

1. Choisir une resource dont l'entité a des champs naturellement groupables (vérifier les propriétés existantes de l'entité avant — ne pas ajouter de colonnes DB juste pour la démo ; réutiliser des champs existants).
2. Appliquer l'API de groupe conformément à `GroupableFieldInterface` (vérifier la signature exacte dans `src/Field/` avant d'écrire).
3. Ajouter les libellés de groupe (fr/en).
4. **Tests** : test fonctionnel vérifiant que la page edit rend le libellé du groupe.

**Dépend de :** aucune.

---

### BKL-246 - [demo/P3] Démontrer `withShortcut()` et `withTooltip()` sur des actions ✅

**Constat :** Le bundle fournit `ShortcutCapableTrait::withShortcut()` (raccourcis clavier, `lumine_shortcuts_controller.js`) et `TooltipActionTrait::withTooltip()` (tooltips), mais aucune action de la démo ne les employait, et le toolbar de la vue liste (`ResourceList.html.twig`) ne rendait ni l'attribut de raccourci ni le tooltip pour les actions Create/Export.

**Comportement attendu :** Sur `ProductResource`/`OrderResource`, l'action Create expose un raccourci clavier et l'action Export un tooltip traduit, visibles dans le DOM de la liste.

**Dépend de :** aucune.

**Livré (2026-07-02) :** `CreateAction::make()->withShortcut('alt+n')` et `ExportAction::make()->withTooltip('<clé>')` sur `ProductResource` et `OrderResource`. Le toolbar de `templates/components/ResourceList.html.twig` rend désormais, via garde `instanceof` (idiome existant des actions `link`/modal) : `data-controller="lumine-shortcuts"` + `data-lumine-shortcuts-target/key` sur le bouton Create, et `title` (échappé `html_attr`, `|trans`) sur les liens Export. Clés de tooltip ajoutées fr/en (`product.action.export_tooltip`, `order.action.export_tooltip`). Test fonctionnel `tests/Functional/ActionShortcutTooltipTest.php` (3 cas, 8 assertions) vérifiant la présence des attributs de raccourci et du `title` dans le DOM. Note : le contrôleur Stimulus canonicalise `ctrl/meta/alt/shift+touche` (pas de `mod`) ; `ctrl+n` entrant en conflit avec le navigateur, `alt+n` est retenu.

---


### BKL-247 - [demo/P4] Démontrer l'infolist ColorPalette sur `SettingsResource`

**Constat (DEMO-SHOWCASE-AUDIT) :** Le helper de couleur `src/Infolist/ColorPalette.php` (normalisation d'un nom de couleur vers l'une des 8 palettes Tailwind, utilisé par `BadgeEntry`/`IconEntry`) n'était exercé par aucune show page de la démo — `SettingsResource` ne définissait pas de `configureInfolist()`.

**Comportement attendu :** La show page de `SettingsResource` rend une section « Branding » via l'Infolist, incluant un swatch de couleur dérivé de `brandColor` (exercice réel de `ColorPalette::normalize()` au travers de `BadgeEntry`).

**Dépend de :** aucune.

**Livré (2026-07-02) :** `SettingsResource::configureInfolist()` ajoute une section `settings.detail.branding` (2 colonnes) : `TextEntry(brandColor)`, `BadgeEntry(brandColor)` dont la couleur est dérivée du hex via une table `PALETTE_BY_HEX` (Tailwind 500 → nom de palette, fallback `gray`) puis normalisée par `ColorPalette`, `TextEntry(itemsPerPage)` et `KeyValueEntry(metadata)`. Clés de traduction EN/FR ajoutées. Test fonctionnel `SettingsInfolistTest` : vérifie le rendu du swatch bleu (`bg-blue-100`/`text-blue-800`) pour `#3b82f6` et le fallback gris (`bg-gray-100`) pour un hex inconnu.

---

### BKL-248 - [demo/P3] Landing par cluster façon Filament (Shop / Blog / HR) ✅

**Statut : ✅ Livré — PR #285** — `app/src/Admin/ShopClusterPage.php` (landing du domaine Shop listant Products/Orders/Categories/Tags avec compteurs et liens), câblée dans la navigation + test fonctionnel.

**Constat :** La démo groupe déjà les resources via `NavigationGroup` collapsible, mais Filament va plus loin avec des **clusters** : un top-level (ex. « Shop ») ouvre une page d'accueil de domaine listant ses resources avec compteurs et raccourcis, avant d'entrer dans une resource précise. La démo n'a pas cette page de domaine.

**Comportement attendu :** Au moins un domaine (ex. « Shop » = Products/Orders/Categories/Tags, ou « HR ») dispose d'une landing page (via `AbstractAdminPage` ou un dashboard dédié) présentant ses resources avec compteurs et liens, façon cluster Filament.

**Détail d'implémentation :**

1. Créer une `AbstractAdminPage` (ou réutiliser le pattern `AbstractDashboard`) par cluster, avec un template listant les resources du domaine + compteurs (COUNT via EntityManager).
2. Câbler l'entrée de navigation du cluster vers cette landing.
3. Rester léger : réutiliser `StatsCard`/composants existants ; ne pas dupliquer la logique CRUD.
4. **Tests** : test fonctionnel vérifiant que la landing cluster renvoie 200 et liste les resources du domaine.

**Dépend de :** aucune.

---

### BKL-249 - [tech-debt/P3] Résoudre les tests fonctionnels en échec pré-existant sur `main` ✅

**Statut : ✅ Livré (2026-07-02)** — Suite désormais **verte** : `Tests: 2147, Assertions: 4682, 0 erreur / 0 échec / 0 risky` (baseline : 3 erreurs + 4 échecs + 1 risky). Diagnostic distinguant vrais bugs et artefacts d'environnement :
- **Artefact de config de test (6 des 7 échecs)** — `AdminControllerEventsConfigTest` (3 erreurs) et `ImpersonationTest` (3 échecs) partageaient une seule cause : les environnements de test dédiés `test_no_events` / `test_impersonation` n'héritent pas des overrides `when@test` de l'env littéral `test`. Deux d'entre eux étaient bloquants au rendu du layout admin : `symfonycasts_tailwind.strict_mode` (défaut `true` hors env `test`, cf. `TailwindExtension::load()`) exigeait le CSS Tailwind compilé (absent en test → `Twig RuntimeError`), et `framework.asset_mapper.missing_import_mode` (défaut `strict`) rejetait l'import `@import "tailwindcss"`. Corrigé en répliquant `strict_mode: false` + `missing_import_mode: warn` dans les deux dossiers d'env (convention déjà en place pour `framework.yaml`). Le firewall `switch_user` / `ROLE_PREVIOUS_ADMIN` n'était **pas** en cause.
- **Vrai bug de test (1 échec)** — `SettingsInfolistTest::testShowFallsBackToGraySwatchForUnknownBrandColor` assertait `assertStringNotContainsString('bg-blue-100')` sur **tout** le HTML de page ; la bannière de vitrine (`_page_showcase.html.twig`, activée par `showcase_features: true` en `when@test`, introduite par la campagne BKL-241→248) contient des chips `bg-blue-100`, d'où le faux négatif — indépendant de l'ordre d'exécution. Corrigé en scopant l'assertion au badge infolist (`dd span.rounded-full`) ; le test frère (faux positif symétrique) a été scopé de la même façon.
- **Test risky (1)** — `NumberFieldTest::testSetMinIsDeprecated` manipulait les error handlers sans les rééquilibrer. Remplacé par l'API idiomatique PHPUnit 11.5 `expectUserDeprecationMessage()`.

**Constat :** La suite complète (2147 tests) présente **3 erreurs + 4 échecs pré-existants** (indépendants des US récentes — vérifiés identiques sur `origin/main` via `git stash push -u`), plus 1 test marqué *risky*. `main` est rouge en CI depuis avant la campagne vitrine (déjà rouge à #279), et aucun ticket ne suit ces échecs. Ils masquent les vraies régressions : chaque livraison doit re-vérifier « les échecs sont-ils les mêmes que sur main ? » au lieu d'avoir une suite verte de référence.

**Tests concernés :**

- `AdminControllerEventsConfigTest::test{Create,Update,Delete}EventNotDispatchedWhenEventsDisabled` (3 **erreurs**) — `InvalidArgumentException: The current node list is empty` (`tests/Functional/AdminControllerEventsConfigTest.php:64/84/103`) : le crawler ne trouve aucun nœud → la page rendue diffère de l'attendu quand les events sont désactivés (config kernel de test probablement non appliquée / isolation du sous-kernel).
- `ImpersonationTest::testSwitchUserFormIsVisibleForAllowedRole` + `...IsHiddenWithoutAllowedRole` + `testExitImpersonationLinkIsShownWhenImpersonating` (3 **échecs**) — `500 Internal Server Error` sur les pages d'impersonation. Fragilité connue `switch_user` / `ROLE_PREVIOUS_ADMIN` (cf mémoire projet).
- `SettingsInfolistTest::testShowFallsBackToGraySwatchForUnknownBrandColor` (1 **échec**) — `bg-gray-100` attendu absent du HTML rendu ; suspicion de dépendance à l'ordre d'exécution / pollution de données inter-tests sur DB partagée (le test passait sur stack isolée en BKL-247).
- `NumberFieldTest::testSetMinIsDeprecated` (*risky*) — « Test code or tested code removed error handlers other than its own » (`tests/Unit/Field/NumberFieldTest.php:87`) : le test manipule les error handlers pour asserter la dépréciation sans les restaurer proprement.

**Comportement attendu :** Suite verte (0 erreur / 0 échec / 0 risky) OU tests correctement isolés. Distinguer les vrais bugs des artefacts d'environnement (isolation DB, ordre d'exécution, config de test).

**Détail d'implémentation :**

1. `AdminControllerEventsConfigTest` : vérifier que la config `lumine_admin.events` désactivée est bien chargée dans le kernel de test utilisé (bundle/config `when@test` dédié) ; asserter sur un marqueur DOM stable plutôt que sur un nœud unique.
2. `ImpersonationTest` : reproduire et dumper l'exception du 500 ; vérifier le firewall `switch_user` + `role_hierarchy` de l'app de test.
3. `SettingsInfolistTest` : garantir l'isolation (`TRUNCATE setting` en `setUp`, un seul `Setting` par test) et l'indépendance à l'ordre.
4. `NumberFieldTest::testSetMinIsDeprecated` : encadrer la manipulation du handler (`restore_error_handler()`) ou basculer sur `expectUserDeprecationMessage()`.

**Dépend de :** aucune.

---

### BKL-264 - [infra/P2] DEC-017 (suite) — le conteneur doit démarrer sans doctrine/orm

**Statut : ✅ Livré et mergé (2026-07-13, PR #312, branche `feat/bkl-264-boot-without-doctrine`)** — **Implémenté** : les 4 services cœur (`AdminController`, `ResourceListComponent`, `InlineCreateController`, `NavigationResolver`) prennent `EntityManagerInterface` en dépendance **optionnelle** (`@?` dans `config/services.yaml` + type `?EntityManagerInterface`, chaque usage null-gardé) ; les 4 extras (`ExportService`, `ImportService`, `GlobalSearchComponent`, `AutocompleteController`) **et** `MakeAdminResource` sont retirés du glob et enregistrés uniquement sous `class_exists(\Doctrine\ORM\EntityManager)` ; dégradation gracieuse (export/import → HTTP 501, recherche globale + autocomplete masqués via le global Twig `lumine_doctrine_available`, liste vide sans Doctrine — le requêtage liste agnostique reste BKL-266) ; boot sans Doctrine prouvé par `CustomDataProviderTest::testContainerCompilesWithoutEntityManagerService`. Suite : 2399 tests verts. Contexte initial : DEC-017 (`DECISIONS.md#DEC-017`, statut *accepted*) visait l'indépendance vis-à-vis de Doctrine ORM. BKL-217 a déplacé `doctrine/orm` + `doctrine/doctrine-bundle` de `require` vers `suggest` (`composer.json`) et rendu `DoctrineOrmDataProvider` conditionnel (`src/LumineAdminBundle.php:163`, `class_exists(\Doctrine\ORM\EntityManager::class)`). **Mais la promesse est creuse** : 8 services encore enregistrés inconditionnellement gardent un argument de constructeur **non-optionnel** `Doctrine\ORM\EntityManagerInterface`. Sans le paquet installé, ce service n'existe pas → **le conteneur ne compile même pas** (`ServiceNotFoundException`). Le seul provider livré dans `src/` reste `DoctrineOrmDataProvider` (l'`InMemoryDataProvider` vit dans `tests/Fixtures/`, c'est un double de test). Conséquence : le bundle **n'est pas utilisable tel quel** avec ODM / MongoDB natif / event store — contrairement à ce qu'annonce DEC-017.

**Inventaire vérifié (2026-07-10) — services enregistrés à dépendance dure `EntityManagerInterface` :**

*Chemin cœur (doit fonctionner SANS Doctrine, via `DataProviderInterface`) :*
- `src/Controller/AdminController.php:74` — CRUD central (a déjà `DataProviderInterface` co-injecté ; l'EM reste un argument obligatoire)
- `src/Component/ResourceListComponent.php:110` — liste LiveComponent (idem : `DataProviderInterface` + EM co-injectés)
- `src/Controller/InlineCreateController.php:24` — création inline
- `src/Navigation/NavigationResolver.php:29` — navigation + badges (enregistré explicitement `config/services.yaml:42`)

*Extras spécifiques Doctrine (dégradation acceptable si le paquet est absent) :*
- `src/Service/ExportService.php:17` + `src/Service/ImportService.php:15` — export/import via `QueryBuilder`
- `src/Component/GlobalSearchComponent.php:32` — recherche multi-entités via `createQueryBuilder()`
- `src/Controller/AutocompleteController.php:23` — autocomplétion de relations via `QueryBuilder`

**Comportement attendu :**

1. **Chemin cœur découplé** — `AdminController`, `ResourceListComponent`, `InlineCreateController`, `NavigationResolver` ne doivent plus dépendre d'un `EntityManagerInterface` résolu inconditionnellement : router persist/find/count/metadata via `DataProviderInterface` + `ResourceMetadataInterface` (patterns BKL-215, [[feedback_dataprovider_alias_not_tag]]). Si un besoin résiduel de metadata/QB subsiste, le rendre **optionnel** (`?EntityManagerInterface $em = null`, injecté par setter `#[Required]` conditionnel) — jamais un argument obligatoire du constructeur.
2. **Extras conditionnels** — `ExportService`, `ImportService`, `GlobalSearchComponent`, `AutocompleteController` enregistrés uniquement sous `class_exists(\Doctrine\ORM\EntityManager::class)` dans `LumineAdminBundle::loadExtension()` (même mécanique que `DoctrineOrmDataProvider`), et **retirés du glob autowire** de `config/services.yaml` (liste `exclude`, comme `../src/DataProvider/Doctrine/`).
3. **Dégradation gracieuse** — quand ces extras sont absents : l'action d'export (`ExportAction`), le champ de recherche globale et l'autocomplétion de relations ne doivent pas produire de fatale. Soit masqués (feature-detection), soit `throw` d'un message explicite « requires doctrine/orm ». Trancher au cas par cas, documenter le choix.
4. **Test de non-régression (boot sans Doctrine)** — prouver que le conteneur se compile sans le service EM. Étendre `tests/Integration/CustomDataProviderTest.php` (précédent BKL-217 : kernel de test fournissant un `DataProviderInterface` custom) : construire le conteneur avec `tests/Fixtures/InMemoryDataProvider.php` et **sans** `EntityManagerInterface`, asserter l'absence de `ServiceNotFoundException` et le bon fonctionnement du chemin liste/show via le provider in-memory.
5. **Doc** — `docs/public-api.md` (section Data Provider) : lister explicitement les fonctionnalités qui **exigent** `doctrine/orm` (export/import, recherche globale, autocomplete de relations) vs celles **agnostiques** (CRUD, liste, show, navigation). Cocher le point correspondant dans `RELEASE_CHECKLIST.md`.

**Contraintes :** PSR-12, strict types, readonly. Détection Doctrine **toujours** via `class_exists(\Doctrine\ORM\EntityManager::class)` — classe concrète : `EntityManagerInterface` est une interface et renvoie `false` (piège documenté BKL-217, [[feedback_optional_dependency_loadextension]]). Tout CompilerPass éventuel dans `build()`, pas `loadExtension()` ([[feedback_compiler_pass_build_not_loadextension]]). Aucune régression : suite complète verte (2397 tests). **YAGNI** — l'objectif est le *boot* sans Doctrine + chemin cœur fonctionnel, **pas** la réécriture des extras.

**Hors périmètre (suite DEC-017, à ticketiser séparément — ne pas traiter ici) :**
- **BKL-265** — abstraire les 8 filtres (`src/Filter/*`) hors de `DoctrineDataQuery` : chacun fait aujourd'hui `assert($query instanceof DoctrineDataQuery); $query->getQueryBuilder()`. Requiert d'enrichir `DataQueryInterface` pour exprimer les critères de façon neutre.
- **BKL-266** — rendre Export/Import/GlobalSearch/Autocomplete réellement *fonctionnels* sur un provider non-Doctrine (au-delà de la dégradation), via `DataProviderInterface` / `DataQueryInterface`.

**Dépend de :** BKL-213→218 (interfaces + composer optionnel, livrés). **Bloque :** la release « ORM-agnostique » annoncée par DEC-017.

### BKL-265 - [infra/P3] Abstraire les 8 filtres hors de DoctrineDataQuery — critères neutres

**Statut : ✅ Livré et mergé (2026-07-13, PR #313, branche `feat/bkl-265-neutral-filter-criteria`)** — suite DEC-017 (initialement hors périmètre BKL-264). Les 8 filtres (`src/Filter/*`) faisaient tous `assert($query instanceof DoctrineDataQuery); $query->getQueryBuilder()`, couplant la couche filtre à Doctrine. Le besoin était d'enrichir `DataQueryInterface` pour exprimer les critères de façon neutre.

**Livré :**

1. **Modèle de critères neutre** — nouveau namespace `Sensiolabs\LumineAdminBundle\DataProvider\Criteria` : `Expression` (interface marqueur), `Comparison` (champ/opérateur/valeur/`association`/`ValueType`), `CompositeExpression` (groupe `AND`/`OR`), `CollectionComparison` (association to-many avec join), et les enums `Operator` (15 cas), `Combinator`, `ValueType` (`Auto`/`Decimal`).
2. **Interface** — `DataQueryInterface::where(Expression): static` ajouté (additif ; `addCriteria`/`addSort` conservés pour compat).
3. **Traduction DQL centralisée** — `DoctrineDataQuery::where()` traduit l'arbre en DQL : valeurs **toujours** liées en paramètres, opérateurs issus de l'enum `Operator` (jamais des données requête), échappement `LIKE` centralisé dans `LikePattern` (ajout de `startsWith()`/`endsWith()`), binding `Types::DECIMAL` préservé pour `NumberRange`/number rules (valeur reste une chaîne — pas de `(float)` sur la valeur liée), `IDENTITY()` pour les associations, join + `distinct()` pour les collections.
4. **8 filtres migrés** — chaque `apply()` ne construit plus que des critères neutres (`$query->where(...)`), sans aucune référence à `DoctrineDataQuery`/`QueryBuilder`. La validation d'identifiants + allowlist d'opérateurs de `QueryBuilderFilter` (`assertIdentifier()`, `OPERATORS`) reste **inchangée**.
5. **Provider in-memory** — `tests/Fixtures/InMemoryDataQuery` enregistre et **évalue** les critères simples (`matches()`), câblé dans `InMemoryDataProvider::findCollection()` ; les critères association/collection lèvent une `LogicException` explicite (limite « filtres simples » documentée).
6. **Tests** — 8 tests de filtre réécrits pour asserter l'`Expression` capturée (au lieu des chaînes DQL) ; nouveaux `DoctrineDataQueryTest` (assertions DQL relocalisées), `CriteriaExpressionTest` (value objects), `NeutralApplicationTest` (application in-memory DB-free). Suite complète verte (2434 tests, 0 échec/erreur).

**Contraintes respectées :** PSR-12, strict types, `readonly`, YAGNI/KISS. Sécurité préservée (injection opérateur structurellement impossible, `LIKE` échappé, validation identifiants QB intacte). Aucune modification `AbstractResource` (le call site `$filter->apply(new DoctrineDataQuery($qb), $value)` compile sans changement). Aucun code de query in-memory dans `src/`.

**Dépend de :** BKL-213→218, BKL-264 (contexte DEC-017). **Reste hors périmètre :** BKL-266 (rendre Export/Import/GlobalSearch/Autocomplete fonctionnels sur un provider non-Doctrine).

### BKL-266 - [infra/P3] DEC-017 (suite) — Export/Import/GlobalSearch/Autocomplete + liste réellement agnostiques

**Statut : ✅ Livré (2026-07-13, branche `feat/bkl-266-agnostic-list-export-search`)** — **Clôt l'arc DEC-017 « ORM-agnostique ».** Implémenté : nouvelle `src/DataProvider/GenericDataQuery.php` (porteur de données neutre : enregistre `where()`/`addSort()`/`setPage()`, le provider exécute filtre/tri/pagination — symétrique au downcast Doctrine `DoctrineDataQuery::getQueryBuilder()`) ; `DataProviderInterface::getResourceMetadata()` ajouté (implémenté dans `DoctrineOrmDataProvider`, le provider in-memory de test, et la démo `WeatherDataProvider`) ; `ResourceListComponent` construit un `GenericDataQuery` quand `$em === null` (liste fonctionnelle) ; `ExportService` itère `DataProviderInterface::findCollection()` (plus de `detach()`) ; `ImportService` + le contrat de handler d'import prennent un `DataProviderInterface` (breaking, bundle non releasé — tous les handlers démo/test migrés vers `(array $row, DataProviderInterface $provider)`) ; `AdminController::export()/import()` retirent les 501 ; `GlobalSearchComponent` + `AutocompleteController` gardent l'EM optionnel (`@?`) et ajoutent une branche agnostique validant les champs via `ResourceMetadataInterface` — enregistrés inconditionnellement, masques Twig `lumine_doctrine_available` retirés. `getSummaries()`/`getTabBadgeCounts()` gardent leur dégradation documentée (agrégats SQL — YAGNI). Chemin Doctrine inchangé (additif) ; agnosticisme prouvé end-to-end par `CustomDataProviderTest` via `InMemoryDataProvider` sans EntityManager. Suite : 2461 tests verts.

Le contexte initial (ci-dessous) est conservé pour mémoire.

**Comportement attendu :**

1. **Liste** : `ResourceListComponent::getPageEntities()`/`getTotal()` construisent aujourd'hui un `DoctrineDataQuery` (nécessite l'EM) — d'où la dégradation « liste vide » de BKL-264. Fournir un `DataQueryInterface` non-Doctrine (via l'enrichissement **BKL-265**) que le composant construit quand `$em === null`, exécuté par le `DataProvider` custom (tri/pagination/filtres via l'API neutre). Idem `getSummaries()`/`getTabBadgeCounts()` (agrégats) — ou documenter la dégradation si hors de portée.
2. **Export/Import** : `ExportService`/`ImportService` prennent un `QueryBuilder`/EM. Les faire travailler via `DataProviderInterface` (itérer la collection du provider) pour un export agnostique ; import via `persist`/`flush` du provider. Retirer alors le `501` de `AdminController::export()`/`import()` (BKL-264) au profit du chemin réel.
3. **GlobalSearch/Autocomplete** : recherche multi-entités + autocomplétion de relations via `DataProviderInterface`/`ResourceMetadataInterface` au lieu de `createQueryBuilder()`. Retirer alors le masquage Twig `lumine_doctrine_available` (BKL-264) là où la fonctionnalité redevient disponible.

**Contraintes :** PSR-12, strict types, readonly. **YAGNI** — ne pas réécrire ce qui marche déjà via le provider ; réutiliser les seams DEC-017 (`DataProviderInterface`, `DataQueryInterface` enrichi, `ResourceMetadataInterface`). Chaque fonctionnalité re-rendue agnostique doit être **prouvée par un test** avec le provider in-memory. Aucune régression Doctrine.

**Dépend de :** BKL-264 (PR #312, mergé) + BKL-265 (PR #313, mergé — `DataQueryInterface` enrichi + arbre `Criteria`). **Clôt :** l'arc DEC-017 « ORM-agnostique ».

### BKL-267 - [infra/P4] [review-debt] Autocomplete agnostique — restreindre l'allowlist aux champs texte

**Statut : ✅ Livré et mergé (2026-07-13, PR #315, branche `fix/bkl-267-autocomplete-text-allowlist`)** — `ResourceMetadataInterface::isTextSearchable(string): bool` ajouté et implémenté dans les 3 impls concrètes (`DoctrineResourceMetadata` via `getTypeOfField()` ∈ `['string','text']`, `InMemoryResourceMetadata`, metadata de `WeatherDataProvider`) ; la branche agnostique d'`AutocompleteController` filtre désormais sur `isTextSearchable()` au lieu de `!isAssociation()` (parité chemin Doctrine, inchangé) ; tests unitaires + intégration ajoutés ; suite 2476 verts. Dette de revue BKL-266 (finding 2). Le chemin Doctrine d'`AutocompleteController` restreint l'allowlist de recherche aux champs de type `string`/`text` (`ClassMetadata::getTypeOfField()`). Le chemin agnostique (`$em === null`) ne peut aujourd'hui qu'**exclure les associations** (`ResourceMetadataInterface` n'expose pas le type des champs), donc un champ mappé non-association mais non-texte (int/bool/datetime) passe l'allowlist et est requêté avec `Operator::Contains` → résultats vides/incorrects. **Ce n'est pas une faille de sécurité** (le champ reste validé contre la metadata avant usage, la valeur reste paramétrée), mais une divergence de comportement vs le chemin Doctrine. **Fix :** enrichir `ResourceMetadataInterface` d'un accesseur de type (p. ex. `isTextSearchable(string $field): bool`), l'implémenter dans `DoctrineResourceMetadata` (via `getTypeOfField`) + les providers in-memory, et restreindre l'allowlist agnostique aux champs texte. **Dépend de :** BKL-266.

### BKL-268 - [infra/P4] [review-debt] Extraire `buildGenericDataQuery` dans `AbstractResource` (DRY liste/export)

**Statut : ✅ Livré et mergé (2026-07-13, PR #316, branche `fix/bkl-268-extract-buildgenericdataquery`)** — `AbstractResource::buildGenericDataQuery(FieldCollection, array): GenericDataQuery` extrait (symétrique à `buildFilteredQueryBuilder`), consommé par `ResourceListComponent::buildGenericDataQuery()` (devenu un wrapper qui pré-résout le fallback reorderable) et la branche `$em === null` d'`AdminController::export()`. Extraction pure, comportement inchangé (chemin Doctrine intact). Test de caractérisation d'abord (`BuildGenericDataQueryCharacterizationTest`, 13 tests couvrant les deux branches `$em === null` : soft-delete/recherche OR/filtre/tri, via le vrai `InMemoryDataProvider`). Suite 2489 verts. Dette de revue BKL-266 (finding 3).  `ResourceListComponent::buildGenericDataQuery()` et la branche `$em === null` d'`AdminController::export()` construisent toutes deux un `GenericDataQuery` neutre (garde soft-delete `IsNull`, recherche OR `Contains`, boucle de filtres via `$filter->apply()`, résolution du tri) — ~30 lignes quasi-identiques. Extraire vers `AbstractResource::buildGenericDataQuery(FieldCollection $fields, array $criteria): GenericDataQuery` (symétrique à `buildFilteredQueryBuilder`). **Pré-requis bloquant :** aucun test comportemental ne couvre aujourd'hui ces deux blocs (`ResourceListComponentTest` construit toujours avec un EM ; le test d'export appelle `ExportService::streamCsv` avec une query montée à la main). Ajouter d'abord un test de caractérisation des deux branches (`$em === null`, exerçant soft-delete + recherche + filtre + tri), **puis** extraire. **Dépend de :** BKL-266.

### BKL-283 - [design/P3] Migrer vers TwigComponent : modales, macros et sidebar/notifications (reprise du périmètre différé de BKL-279) ✅

**Statut : ✅ Livré (2026-07-30, branche `feat/bkl-283-modals-macros-sidebar`)** — Volet 1 (les 4 modales) seul livré dans cette itération : `templates/components/confirm_delete_modal.html.twig`, `modal_action_modal.html.twig`, `modal_crud_modal.html.twig`, `inline_create_modal.html.twig` migrés vers des composants anonymes `ConfirmDeleteModal`, `ModalActionModal`, `ModalCrudModal`, `InlineCreateModal` (`{% props %}` sans paramètre — aucune variable libre héritée du contexte d'origine hormis les globals Twig standard, tout le paramétrage runtime passe déjà par les `data-*-param` Stimulus). Ids de `<turbo-frame>` (`modal-action-frame`, `lumine-modal-crud-frame`, `inline-create-frame`) et ids ARIA (`confirm-delete-title`, `modal-action-title`, `modal-crud-title`, `inline-create-title`) conservés en littéraux statiques dans le markup — vérifié par rendu HTML réel du dashboard (comparaison ligne à ligne avant/après, aucune divergence). `{{ attributes }}` ajouté sur l'élément racine de chacun (le `<dialog>` pour les 3 premiers, le `<div data-controller="lumine-inline-create">` pour `InlineCreateModal`). `templates/layout.html.twig:146-149` : les 4 `{% include %}` remplacés par `<twig:LumineAdmin:ConfirmDeleteModal />`, `<twig:LumineAdmin:ModalActionModal />`, `<twig:LumineAdmin:ModalCrudModal />`, `<twig:LumineAdmin:InlineCreateModal />`. Suite complète : 2597 tests, 0 failure/0 error (10 risky `MakeAdminResourceTest` préexistants inchangés), PHPStan clean. Les volets 2 (macros de layout) et 3 (sidebar/notifications), non traités ici, sont différés vers **BKL-284** (nouveau ticket créé à la clôture de celui-ci).

Constat vérifié (2026-07-27, ticket ouvert à la clôture de BKL-279) : BKL-279 a migré les 8 composants purement présentationnels de `templates/components/` (`stats_card`, `table`, `pagination`, `flash_messages`, les 4 widgets) vers TwigComponent, mais a explicitement laissé de côté trois familles de gabarits pour contenir le volume de la livraison : (1) les 4 modales `confirm_delete_modal.html.twig`, `modal_action_modal.html.twig`, `modal_crud_modal.html.twig`, `inline_create_modal.html.twig` (incluses depuis `templates/layout.html.twig:146-149`), qui embarquent des `<turbo-frame>` et des `data-controller` Stimulus dont les ids/targets doivent rester stables — la migration TwigComponent ne doit pas y substituer un id généré dynamiquement ; (2) les macros `{% from '@LumineAdmin/components/_section.html.twig' import field_row %}` et équivalents (`_section.html.twig`, `_form_fields.html.twig`, `_page_showcase.html.twig`, `_callout.html.twig`, `_tabs.html.twig`, `_wizard.html.twig`), qui devraient devenir de vrais composants à blocs nommés plutôt que des imports de macro ad hoc ; (3) `sidebar.html.twig` et `notifications_panel.html.twig`, la navigation globale de l'admin — grosse surface, dépendante des icônes (`ux_icon()`) et volontairement exclue du lot BKL-279 pour rester dans un périmètre de ~6-8 templates par livraison.

**Comportement attendu :**

1. Migrer les 4 modales de `templates/components/` (`confirm_delete_modal.html.twig`, `modal_action_modal.html.twig`, `modal_crud_modal.html.twig`, `inline_create_modal.html.twig`) vers des composants TwigComponent, en conservant à l'identique les ids de `<turbo-frame>` et les targets `data-controller` Stimulus qu'elles portent (pas d'id généré par le composant) et un comportement HTML/JS strictement identique.
2. Remplacer les macros `{% from '@LumineAdmin/components/_section.html.twig' import field_row %}` par de vrais composants avec blocs nommés — `_section.html.twig`, `_form_fields.html.twig`, `_page_showcase.html.twig`, `_callout.html.twig`, `_tabs.html.twig`, `_wizard.html.twig` — en conservant le contrat d'appel actuel (mêmes paramètres), migration incrémentale template par template. *(→ différé vers BKL-284)*
3. Migrer `sidebar.html.twig` et `notifications_panel.html.twig` (navigation globale, grosse surface). *(→ différé vers BKL-284)*

**Contraintes :** migration purement structurelle, comportement HTML/CSS/JS rendu identique avant/après ; tests de non-régression (`AdminControllerTest`, `DashboardControllerTest`, tests fonctionnels des modales) ; découper en sous-lots si le volume dépasse ~6-8 templates par livraison (pattern déjà utilisé par le bundle, cf. BKL-258 RTL et BKL-279 lui-même) ; chaque composant doit rendre `{{ attributes }}` sur son élément racine ; s'appuyer sur les conventions posées par BKL-279 (composants anonymes `LumineAdmin:*` résolus via le fallback natif `@LumineAdmin/components/`).

**Dépend de :** BKL-280 (dépendance Turbo déclarée), BKL-281 (lazy-loading Stimulus) — les modales ne doivent pas être migrées avant.

### BKL-284 - [design/P4] Migrer vers TwigComponent : macros de layout et sidebar/notifications (reprise du volet 2+3 de BKL-283) ✅

**Statut : ✅ Livré (2026-07-30, branche `feat/bkl-284-layout-macros-sidebar-twigcomponent`)** — 8 templates migrés en composants TwigComponent anonymes (`{% props %}` + `{{ attributes }}`), plus un 9e composant `FieldRow` extrait de la macro `field_row` qui vivait dans `_section.html.twig` (527 lignes couvrant les deux responsabilités) : `Section`, `FieldRow` (nouveau), `Callout`, `Tabs`, `Wizard`, `PageShowcase`, `FormFields` (fragment multi-racines, pas de `{{ attributes }}` — documenté), `Sidebar` (`{% props navigationGroups = null %}`, gotcha isset/null respecté, point d'appel `layout.html.twig` passe `:navigationGroups="navigationGroups|default(null)"`), `NotificationsPanel`. Tous les anciens fichiers renommés via `git mv` (historique conservé) ; tous les appelants (`templates/resource/*`, `relation/form.html.twig`, `dashboard.html.twig`, `layout.html.twig`) basculés de `{% include %}`/`{% from ... import %}` vers `<twig:LumineAdmin:*>`. Aucune classe PHP créée. Références de chemins mises à jour en commentaire (`form_theme.html.twig`, `src/Field/ArrayField.php`, `tests/Functional/PublicFormThemeTest.php`) et dans `docs/rtl.md`. Suite complète **2597 tests, 0 échec, 0 erreur**, PHPStan clean, review indépendante 0 finding.

Constat vérifié (2026-07-30, ticket ouvert à la clôture de BKL-283) : BKL-283 a migré uniquement le volet 1 (les 4 modales) pour respecter le plafond de ~6-8 templates par livraison déjà observé par le bundle (cf. BKL-258, BKL-279). Restent à traiter les volets 2 et 3 du périmètre original de BKL-283, repris ici à l'identique :

**Comportement attendu :**

1. Remplacer les macros `{% from '@LumineAdmin/components/_section.html.twig' import field_row %}` par de vrais composants avec blocs nommés — `_section.html.twig`, `_form_fields.html.twig`, `_page_showcase.html.twig`, `_callout.html.twig`, `_tabs.html.twig`, `_wizard.html.twig` — en conservant le contrat d'appel actuel (mêmes paramètres), migration incrémentale template par template.
2. Migrer `sidebar.html.twig` et `notifications_panel.html.twig` (navigation globale, grosse surface).

**Contraintes :** migration purement structurelle, comportement HTML/CSS/JS rendu identique avant/après ; tests de non-régression (`AdminControllerTest`, `DashboardControllerTest`) ; découper en sous-lots si le volume dépasse ~6-8 templates par livraison ; chaque composant doit rendre `{{ attributes }}` sur son élément racine ; s'appuyer sur les conventions posées par BKL-279/BKL-283 (composants anonymes `LumineAdmin:*` résolus via le fallback natif `@LumineAdmin/components/`, syntaxe HTML `<twig:...>`, `{% props %}`).

**Dépend de :** aucune (BKL-283 volet 1 n'est pas un prérequis technique pour ce volet, juste un découpage de charge issu de la même clôture).

### BKL-282 - [ux/P4] GlobalSearchComponent — lazy/defer + icônes homogénéisées vers ux_icon() ✅

**Statut : ✅ Livré (2026-07-30, branche `fix/bkl-282-globalsearch-lazy-icons`)** — `templates/layout.html.twig:96` : `{{ component('Admin:GlobalSearch', {loading: 'lazy'}) }}` (fonction `component()` classique, la clé `loading` est acceptée telle quelle par `DeferLiveComponentSubscriber` — pas besoin de migrer vers la syntaxe HTML `<twig:...>`). Placeholder défini via `{% macro placeholder() %}` dans `GlobalSearch.html.twig` (mécanisme natif `ux-live-component` : `deferred.html.twig` importe ce macro depuis le template du composant) : loupe + input `disabled` avec le même placeholder traduit, sans `data-model` ni contrôleur `live` tant que le composant n'a pas été hydraté via l'`IntersectionObserver` (`loading="lazy"` + `data-action="live:appear->live#$render"`). Les 3 SVG inline sont remplacés par `ux_icon()` : loupe → `heroicons:magnifying-glass`, spinner de chargement → `heroicons:arrow-path` (aucun composant spinner partagé trouvé ailleurs dans le bundle — le pattern `animate-spin` est dupliqué dans 4 autres templates de modales/liste, hors périmètre de ce ticket), et la flèche de navigation des lignes de résultat (pas un chevron — vérification du code réel : `path d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3"`, une flèche horizontale, pas un chevron vertical) → `heroicons:arrow-right`. Les trois icônes ont été vérifiées par rendu réel (requête à l'API Iconify, HTTP 200) avant commit. Suite complète : 2597 tests, 0 failure/0 error (10 risky `MakeAdminResourceTest` préexistants inchangés) ; aucun test fonctionnel existant ne présuppose un rendu synchrone du composant (vérifié par recherche exhaustive) — `tests/Component/GlobalSearchComponentTest.php` monte le composant directement via `InteractsWithLiveComponents::createLiveComponent()`, sans passer par `layout.html.twig`, donc non affecté par le `lazy`. Comportement vérifié par un test fonctionnel manuel (requête HTTP réelle sur une page admin) : le HTML initial contient le placeholder statique (`loading="lazy"`, texte traduit visible immédiatement) et plus l'input réactif (`data-model="debounce(300)|query"` absent tant que non hydraté) — pas de dégradation perçue puisque le composant est toujours visible dans la topbar (déclenchement quasi immédiat de l'`IntersectionObserver`).

Constat vérifié dans le code (2026-07-27, audit `/symfony-ux` + `/live-component` + `/ux-icons`) : `GlobalSearchComponent` (`src/Component/GlobalSearchComponent.php:28-189`) est un LiveComponent rendu sans `defer` ni `lazy` — probablement inclus dans la sidebar/topbar présente sur **chaque page** admin, ce qui déclenche un rendu serveur du composant dès le premier chargement de page alors qu'il n'a de valeur qu'après interaction utilisateur (recherche). Le skill `/live-component` documente `defer`/`lazy` exactement pour ce cas (« Load component after page renders » / « Load when element scrolls into viewport »). Par ailleurs, `templates/components/GlobalSearch.html.twig` code en dur 3 SVG inline (loupe ligne 3, spinner de chargement ligne 12, chevron ligne 27) alors que le reste du bundle (`sidebar.html.twig`, `resource/list.html.twig`, `ResourceList.html.twig:246`) est passé à `ux_icon()` — incohérence visuelle/maintenance (couleur `currentColor`, taille, dark mode gérés deux fois différemment selon le fichier).

**Comportement attendu :**

1. Vérifier où `<twig:GlobalSearch />` (ou équivalent `component()`) est invoqué dans le layout ; si le composant est bien de portée globale (rendu sur chaque page), ajouter l'attribut `lazy` (avec un placeholder minimal — l'icône loupe seule, pas de contenu réactif tant que non ouvert) pour ne pas payer un rendu LiveComponent complet au chargement initial de chaque page.
2. Remplacer les 3 SVG inline de `GlobalSearch.html.twig` par `ux_icon()` — mapping suggéré : loupe → `heroicons:magnifying-glass` (cohérent avec les autres usages `heroicons:*` de `sidebar.html.twig`), chevron → `heroicons:chevron-down` ou équivalent existant, spinner de chargement → vérifier s'il existe déjà un pattern spinner ailleurs dans le bundle avant d'en introduire un nouveau (ne pas dupliquer une animation `animate-spin` custom si un composant/partial l'encapsule déjà).
3. Test fonctionnel/e2e : la recherche globale reste fonctionnelle après le passage en `lazy` (vérifier qu'aucun test existant ne présuppose un rendu synchrone du composant dès le chargement de la page).

**Contraintes :** ne pas dégrader le temps perçu d'ouverture de la recherche (le `lazy` charge via `IntersectionObserver` — le composant étant probablement toujours visible dans la topbar, le déclenchement sera quasi immédiat, mais à vérifier visuellement). Dépend du point 1 de BKL-278 (icônes) : traiter BKL-278 avant ce ticket pour ne pas introduire de nouveaux appels `ux_icon()` pendant que la dépendance est encore mal déclarée.

**Dépend de :** BKL-278 (rendre `ux-icons` requis avant d'en ajouter de nouveaux usages).

### BKL-281 - [chore/P4] Cohérence lazy-loading Stimulus — toast et contrôleurs modaux ✅

**Statut : ✅ Livré (2026-07-30, branche `fix/bkl-281-stimulus-lazy-loading`)** — Marqueur `/* stimulusFetch: 'lazy' */` ajouté en première ligne de `lumine_toast_controller.js`, `lumine_modal_action_controller.js` et `lumine_modal_crud_controller.js` ; `lumine_layout_controller.js` et `lumine_confirm_modal_controller.js` restent eager (inchangés). Vérification de présence DOM (point 2) : les targets de `lumine-modal-action`/`lumine-modal-crud` étaient déjà des descendants inconditionnels du `<body>` (`data-controller` posé sur `<body>` dans `templates/layout.html.twig:34`, modales incluses sans `{% if %}`) — aucun changement nécessaire. En revanche `templates/components/FlashMessages.html.twig` entourait tout le conteneur `data-controller="lumine-toast"` d'un `{% if flashes is not empty %}` : sans flash au chargement initial, l'élément portant le contrôleur n'existait pas du tout dans le DOM, cassant la précondition du lazy-loading pour tout scénario futur où un toast serait injecté sans passer par le flash bag. Le `{% if %}` a été retiré (conteneur `fixed`, vide et invisible tant qu'aucun item n'est ajouté — zéro impact visuel/CSS) : le contrôleur est désormais toujours présent et connectable. Audit du seul mécanisme d'ajout dynamique de toast (`addItem()` via l'outlet `lumine-toast` de `lumine_clipboard_controller.js`) : déclenché uniquement par clic utilisateur (bouton copier), jamais par un événement serveur immédiat — pas de risque de timing (point 3). Test PHPUnit existant `tests/Unit/Stimulus/StimulusLazyLoadingTest.php` mis à jour pour refléter la nouvelle classification (l'ancienne liste `EAGER_CONTROLLERS` datait d'avant ce ticket et encodait l'état « avant »). Suite complète **2597 tests PHPUnit** (0 échec, 0 erreur, 10 risky préexistants ignorés) + **227 tests Vitest** verts, PHPStan clean.

Constat vérifié dans le code (2026-07-27, audit `/stimulus`) : sur les 33 contrôleurs de `assets/controllers/`, 28 portent le marqueur `/* stimulusFetch: 'lazy' */` en première ligne. Cinq n'en ont pas : `lumine_layout_controller.js` et `lumine_confirm_modal_controller.js` sont légitimement eager (toujours présents dès le premier rendu — layout et modal de confirmation globale). Mais `lumine_toast_controller.js` (vérifié : aucun marqueur lazy en tête de fichier) et `lumine_modal_action_controller.js` / `lumine_modal_crud_controller.js` sont chargés eager alors qu'ils ne sont utiles qu'au déclenchement ponctuel d'un toast ou à l'ouverture d'une modale — ce sont exactement les candidats que le skill `/stimulus` désigne pour `stimulusFetch: 'lazy'` (« heavy dependencies » n'est pas le seul critère : la présence différée sur la page en est un autre).

**Comportement attendu :**

1. Ajouter `/* stimulusFetch: 'lazy' */` en première ligne de `lumine_toast_controller.js`, `lumine_modal_action_controller.js` et `lumine_modal_crud_controller.js`.
2. Vérifier que les éléments porteurs de `data-controller="toast"` / `data-controller="modal-action"` / `data-controller="modal-crud"` sont bien présents dans le DOM au chargement initial (même vides/`hidden`) — condition nécessaire pour que le lazy-loading via `IntersectionObserver` se déclenche correctement (un contrôleur lazy sur un élément qui n'apparaît qu'après un rendu Turbo Stream ultérieur ne se connecterait jamais).
3. Test manuel (ou Vitest existant si présent) : ouverture d'un toast et d'une modale CRUD/action après le passage en lazy — aucune régression de timing (l'contrôleur doit être connecté avant que l'action déclenchante n'ait besoin de lui, ex. `dispatchBrowserEvent` du LiveComponent vers `lumine-confirm-modal:open`).

**Contraintes :** ne pas rendre lazy `lumine_layout_controller` ni `lumine_confirm_modal_controller` (légitimement eager — composants globaux toujours visibles). Vérifier l'ordre d'apparition : si un toast peut être déclenché par un événement serveur avant que l'élément conteneur soit scrollé dans le viewport, le lazy-loading via IntersectionObserver peut introduire un délai de connexion — tester le cas d'un toast déclenché immédiatement après chargement de page.

**Dépend de :** aucune.

### BKL-280 - [infra/P3] Déclarer la dépendance Turbo (ux-turbo + asset hotwired/turbo) ✅

**Statut : ✅ Livré (2026-07-30, branche `fix/bkl-280-turbo-dependency`)** — `symfony/ux-turbo` ajouté en `suggest` dans `composer.json` (pas en `require` : grep complet du bundle confirme l'absence de `TurboStreamResponse`, `#[Broadcast]` ou `TurboBundle::STREAM_FORMAT` ; `MercureResourceSubscriber` utilise le composant Mercure natif `Symfony\Component\Mercure\HubInterface`, sans rapport avec le package Turbo — décision tracée dans **DEC-019**). Doc enrichie plutôt que nouveau fichier : `docs/assets.md` (déjà l'endroit le plus complet sur Turbo) précise le symptôme exact en cas d'absence de l'asset (frame bloqué en chargement, pas d'erreur serveur) et rappelle que seul `@hotwired/turbo` (JS) est requis, pas le package PHP ; `README.md` section `## Requirements` complétée (l'instruction d'installation existait déjà en Quick Start mais manquait de la liste des requirements, incohérence corrigée). Point 3 (vérification) traité par l'alternative légère explicitement permise par le ticket : message dans `recipe/manifest.json` (`post-install-output`, Flex) rappelant `importmap:require @hotwired/turbo` — pas de test de boot PHP, le PHP ne pouvant pas voir l'asset JS (sur-ingénierie écartée, YAGNI). CHANGELOG mis à jour.

Constat vérifié (2026-07-27, audit `/turbo`) : `composer.json` ne mentionne `symfony/ux-turbo` nulle part (ni `require`, ni `require-dev`, ni `suggest` — grep complet du fichier), alors que le bundle repose sur `<turbo-frame>` dans `templates/resource/inline_create_form.html.twig:3`, `templates/resource/modal_crud_form.html.twig:1`, `templates/resource/modal_action_form.html.twig:3` et les modals correspondantes de `templates/components/`. Ça fonctionne aujourd'hui uniquement parce que `@hotwired/turbo` figure dans l'importmap de l'app de test (`tests/Application/importmap.php:31`) — cette app de test n'est pas ce que reçoit un consommateur réel du bundle. Rien ne garantit que `@hotwired/turbo` soit présent côté app consommatrice, et aucune documentation (`docs/`) n'indique que Turbo est un prérequis d'installation.

**Comportement attendu :**

1. Ajouter `symfony/ux-turbo` en `suggest` dans `composer.json` (le bundle n'utilise pas les fonctionnalités PHP de Turbo — pas de `TurboStreamResponse`, pas d'attribut `#[Broadcast]`, pas de Mercure — donc pas de `require` dur nécessaire ; seul le JS `@hotwired/turbo` est réellement requis pour que les `<turbo-frame>` fonctionnent).
2. Documenter explicitement dans `docs/installation.md` (ou équivalent) que l'application consommatrice doit avoir `@hotwired/turbo` dans son importmap/asset pipeline pour que les modales et le formulaire de création inline fonctionnent — avec la commande `importmap:require @hotwired/turbo` si AssetMapper.
3. Ajouter un test d'intégration ou une vérification de boot qui échoue clairement (message explicite, pas un comportement JS silencieusement cassé) si `@hotwired/turbo` est absent de l'app consommatrice — ou, alternative plus légère, un check dans un script de post-install/README plutôt qu'un test runtime si trop coûteux à détecter côté PHP (le PHP ne voit pas l'asset JS).

**Contraintes :** ne pas ajouter `symfony/ux-turbo` en `require` dur si le bundle n'utilise réellement que les custom elements HTML (`<turbo-frame>`) et pas l'API PHP du package — vérifier d'abord si une fonctionnalité PHP du composant Turbo est mobilisée ailleurs avant de trancher entre `require` et `suggest`. Décision à documenter dans DECISIONS.md si le choix a un impact BC.

**Dépend de :** aucune.

### BKL-279 - [design/P2] Migrer templates/components vers TwigComponent (props typées, slots, attributes) ✅

**Statut : ✅ Livré (2026-07-27, branche `feat/bkl-279-templates-twig-component`)** — 8 templates purement présentationnels migrés en composants TwigComponent **anonymes** partout (`stats_card`→`StatsCard`, `table`→`Table` avec ~26 props explicites vu son contexte hérité complet, `pagination`→`Pagination`, `flash_messages`→`FlashMessages`, et les 4 widgets `bar_chart`/`line_chart`/`pie_chart`/`table_widget`) : aucune classe `#[AsTwigComponent]` n'a été nécessaire — aucun de ces gabarits ne porte de logique de calcul/service, la piste évoquée au point 2 (classe pour `stats_card` avec `getTrendLabel()`) ne correspond pas au code réel (`stats_card` n'affiche qu'un compteur brut). `symfony/ux-twig-component` promu en dépendance `require` directe (`^2.33|^3.0`, résolution v3.3.0 inchangée) ; config `twig_component.yaml` de l'app de test déjà présente (`anonymous_template_directory: 'components/'`), aucune config nouvelle nécessaire. Les 4 widgets conservent leurs anciens chemins snake_case comme wrappers d'une ligne (`<twig:LumineAdmin:widgets:Xxx :widget="widget" />`) pour préserver le contrat public `WidgetInterface::getTemplate()` (dispatch dynamique `include()`, incompatible avec `{% props %}`) ; `stats_card`/`table`/`pagination`/`flash_messages` en revanche renommés en PascalCase sans wrapper (pas de contrat public par chemin à préserver) — **breaking potentiel documenté au CHANGELOG** pour les apps qui auraient surchargé ces 4 templates par chemin. Piège découvert en cours de route : une prop `{% props %}` requise sans défaut lève une erreur dès que sa valeur réelle est `null` (`isset()` de `PropsNode::compile()`) — `Table.html.twig` déclare donc `activeGroup = null` en valeur par défaut plutôt qu'en prop requise. Suite complète **2597 tests, 0 échec, 0 erreur**, PHPStan clean. Périmètre différé (modales, macros `_section`/`_form_fields`/`_page_showcase`/`_callout`/`_tabs`/`_wizard`, `sidebar`/`notifications_panel`) repris dans **BKL-283**.

Constat vérifié (2026-07-27, audit `/twig-component` + `/symfony-ux`) : `symfony/ux-twig-component` n'est jamais requis explicitement dans `composer.json` (il arrive en transitif via `symfony/ux-live-component`), et **aucune** classe `#[AsTwigComponent]`, **aucune** syntaxe `<twig:...>`, **aucune** config `twig_component.yaml` n'existe dans tout le bundle (grep complet, zéro résultat). Le dossier `templates/components/` n'est qu'une convention de nommage : tous les gabarits qu'il contient (`stats_card.html.twig`, `table.html.twig`, `pagination.html.twig`, `flash_messages.html.twig`, `sidebar.html.twig`, `notifications_panel.html.twig`, `confirm_delete_modal.html.twig`, `modal_action_modal.html.twig`, `modal_crud_modal.html.twig`, `inline_create_modal.html.twig`, `widgets/bar_chart.html.twig`, `widgets/line_chart.html.twig`, `widgets/pie_chart.html.twig`, `widgets/table_widget.html.twig`, `_section.html.twig`, `_form_fields.html.twig`, `_page_showcase.html.twig`, `_callout.html.twig`, `_tabs.html.twig`, `_wizard.html.twig`) sont invoqués via `{% include '@LumineAdmin/components/xxx.html.twig' with {...} only %}` ou `{% from '@LumineAdmin/components/_section.html.twig' import field_row %}` (ex. `templates/resource/edit.html.twig:152`, `templates/layout.html.twig:67,98,146-150`, `templates/dashboard.html.twig:14,82`). C'est exactement le pattern que TwigComponent remplace nativement (props typées + validation, `{{ attributes }}` pour les classes/attributs consommateurs, `{% block %}` pour les slots au lieu de macros `import` ad hoc).

**Comportement attendu :**

1. Ajouter `symfony/ux-twig-component` en dépendance **directe** de `composer.json` (`require`, pas seulement transitive via `ux-live-component`) et une config minimale `twig_component.yaml` (`anonymous_template_directory: 'components/'`) pour permettre les composants anonymes.
2. Migrer en priorité les composants **purement présentationnels sans état** — meilleurs candidats identifiés : `stats_card.html.twig`, `table.html.twig`, `pagination.html.twig`, `flash_messages.html.twig`, `widgets/bar_chart.html.twig`, `widgets/line_chart.html.twig`, `widgets/pie_chart.html.twig`, `widgets/table_widget.html.twig`. Décider par composant : anonyme (`{% props %}`, si pas de logique) vs classe (`#[AsTwigComponent]`, si calcul/service — ex. `stats_card` a probablement une logique de formatage de tendance qui justifierait une classe avec propriété calculée `getTrendLabel()`).
3. Migrer ensuite les modales de structure (`confirm_delete_modal`, `modal_action_modal`, `modal_crud_modal`, `inline_create_modal`) — attention : ces templates contiennent des `<turbo-frame>` et des `data-controller` Stimulus (voir BKL-280/BKL-281), donc vérifier que le passage en TwigComponent ne casse pas le ciblage du frame par id ni les targets Stimulus (id doit rester stable, pas généré dynamiquement par le composant).
4. Remplacer les macros `{% from '@LumineAdmin/components/_section.html.twig' import field_row %}` par un vrai composant `Section`/`FieldRow` avec blocs nommés (`{% block content %}` / `<twig:block name="...">`), en conservant le contrat d'appel actuel (mêmes paramètres) pour ne pas devoir toucher tous les appelants en une seule fois — migration incrémentale template par template.
5. Ne **pas** migrer `sidebar.html.twig` dans ce lot (dépend de BKL-278 pour les icônes et touche à la navigation globale — trop de surface pour ce ticket) ; ouvrir un sous-ticket dédié si souhaité après ce lot.

**Contraintes :** migration purement structurelle — comportement HTML/CSS/JS rendu identique avant/après (tests de non-régression sur les pages qui incluent ces templates : `AdminControllerTest`, `DashboardControllerTest`, tests fonctionnels des modales). Ne pas migrer tout le dossier `templates/components/` d'un coup — découper en sous-lots si le volume dépasse ~6-8 templates par livraison (pattern déjà utilisé par le bundle pour les gros chantiers, cf. BKL-258 RTL). Respecter [[project_ux_compliance_debt]] si applicable (vérifier que la mémoire n'est pas obsolète avant de s'y référer).

**Dépend de :** aucune bloquante ; livrer après BKL-278 (les composants migrés utilisent `ux_icon()`, autant partir d'une dépendance saine).

### BKL-278 - [infra/P1] Dépendance ux-icons : passer de require-dev à require (usage non gardé en prod) ✅

**Statut : ✅ Livré (2026-07-27, branche `fix/bkl-278-ux-icons-require`)** — `symfony/ux-icons` déplacé de `require-dev` vers `require` (contrainte `^2.36` conservée), entrée `suggest` correspondante retirée (devenue incohérente pour une dépendance obligatoire). Aucune mention d'`ux-icons` comme optionnel trouvée dans `docs/` (rien à corriger côté doc). CI (`\.github/workflows/ci.yml`) installe toujours via `composer update` complet (dev inclus, jamais `--no-dev`) — aucun job ne testait le scénario prod, donc aucun changement de CI nécessaire pour ce ticket (une matrice `--no-dev` dédiée serait un chantier séparé). Changement de déclaration Composer pur, sans impact sur le code PHP/Twig.

Constat vérifié (2026-07-27, audit `/ux-icons`) : `composer.json` déclare `symfony/ux-icons` en `require-dev` (ligne 39) et en `suggest` (ligne 47, « Required to render icons on badge fields configured via AbstractField::icons() » — sous-entendant un usage optionnel/opt-in). Or `ux_icon()` est appelé **sans aucune garde** dans des templates rendus sur **chaque page admin** : `templates/components/sidebar.html.twig:39,51,92,105,125,138` (navigation, incluse sans condition dans `templates/layout.html.twig:67`) et `templates/resource/list.html.twig:35,42,50` (actions de liste). Tout consommateur du bundle qui installe uniquement les dépendances `require` en production (sans ajouter manuellement `symfony/ux-icons`, absent de tout guide d'installation) obtiendra un `Twig\Error\RuntimeError: Unknown "ux_icon" function` sur la première page admin chargée — régression critique et silencieuse (rien ne le détecte avant le premier accès prod).

**Comportement attendu :**

1. Déplacer `symfony/ux-icons` de `require-dev` vers `require` dans `composer.json` (contrainte de version à conserver : `^2.36`).
2. Retirer l'entrée `suggest` correspondante (devenue incohérente si la dépendance devient obligatoire) et corriger sa justification si elle décrivait un usage plus large que les badge fields (elle l'est : sidebar + liste en dépendent aussi).
3. Vérifier qu'aucun test/CI ne dépendait implicitement de l'absence d'`ux-icons` en prod (ex. matrice de compatibilité testant un boot sans certaines dépendances optionnelles, cf. DEC-017 pour Doctrine) — s'assurer qu'`ux-icons` n'est pas concerné par une logique de dégradation gracieuse similaire.
4. `docs/installation.md` (ou équivalent) : retirer toute mention d'`ux-icons` comme optionnel si elle existe.

**Contraintes :** vérifier l'impact sur la taille de l'arbre de dépendances installées par défaut (mineur — `ux-icons` est déjà tiré transitivement dans beaucoup de setups via l'écosystème UX) ; pas de changement de comportement runtime attendu, seulement de déclaration Composer — donc pas de test fonctionnel nouveau nécessaire au-delà d'une vérification `composer validate` / `composer install --no-dev` suivie d'un smoke test de la page liste.

**Dépend de :** aucune. **Bloque :** BKL-279 (composants migrés continueront d'utiliser `ux_icon()`) et BKL-282 (nouveaux usages d'`ux_icon()` dans GlobalSearch).

### BKL-277 - [infra/P3] DataProvider — registry per-resource (routage multi-provider par resource class) ✅

**Statut : ✅ Livré (2026-07-24, branche `feat/bkl-277-per-resource-provider-registry`, pipeline /deliver-us)** — Nouvel attribut `#[AsDataProvider(Foo::class)]` (répétable/variadic, `src/Attribute/`) auto-appliquant le tag `lumine_admin.data_provider` (`for`) via `registerAttributeForAutoconfiguration` dans `LumineAdminBundle::build()`. Nouveau `DataProviderRegistry` (`src/DataProvider/`, `implements DataProviderInterface`, **défini public**) aliasé sur `DataProviderInterface` par le nouveau `DataProviderRegistryPass` (remplace `DataProviderPass`, supprimé) : routage lecture via `getResourceClass()`, lookups via `$resourceClass`, écritures via `$record::class` (match exact), providers lazy derrière un `ServiceLocator`, fallback = cible de l'alias existant (Doctrine par défaut) capturée avant re-alias (re-home si définition sous l'id interface). `flush()` en dirty-set + fallback toujours flushé (les chemins edit/reorder/bulk d'`AdminController` appellent `flush()` sans `persist()`, UoW Doctrine). **BC : zéro tag ⇒ rien d'interposé** (chemin mono-alias strictement inchangé, erreur compile-time legacy conservée) ; ambiguïté / `for` manquant / classe hors interface ⇒ `\LogicException` compile-time (garde par `getReflectionClass()`, valide même les classes non autoloadées du chemin tag-YAML) ; fallback absent autorisé (`\LogicException` runtime sur classe non routée). Démo `WeatherDataProvider` migrée hors du composite (délégation Doctrine supprimée, guards `\InvalidArgumentException`, `flush()` no-op, `#[AsDataProvider(WeatherForecast::class)]`) + override d'alias global retiré de `tests/Application/config/services.yaml`. `DataProviderInterface` et les ~8 consommateurs **inchangés**. Docs `docs/public-api.md` réécrites (déclaration taggée, routage/fallback/flush/compile-time) + CHANGELOG. Tests : 2 nouveaux fichiers unit (`DataProviderRegistryTest`, `DataProviderRegistryPassTest` — routage, fallback, dirty-set flush, laziness, ambiguïté, BC, preuve multi-provider taggé + variadic via conteneur compilé) + 4 tests d'intégration Weather/Custom adaptés. **Suite complète 2592 verts** (0 échec, 0 erreur), PHPStan clean. Review adversariale : 3 findings corrigés — (1) bloquant : définition registry non-`public` → élaguée par `RemoveUnusedDefinitionsPass`, fix `->setPublic(true)` ; (2) bloquant : test BC assérait `hasDefinition()` avant `compile()` (placeholder `container.excluded` du glob) → assertion recentrée sur la cible d'alias ; (3) non-bloquant : garde d'interface sautée pour classe non autoloadée → `getReflectionClass()`.

Constat vérifié dans le code (2026-07-24) : `DataProviderInterface` est résolu par un **alias global unique**. Le bundle aliase `DataProviderInterface → DoctrineOrmDataProvider` quand `doctrine/orm` est présent (`src/LumineAdminBundle.php:200-208`) ; `DataProviderPass` (`src/DependencyInjection/Compiler/DataProviderPass.php`) vérifie seulement qu'**un** alias/définition existe. Tous les consommateurs autowirent ce service unique : `AdminController`, `ResourceListComponent`, `GlobalSearchComponent`, `ExportService`, `ImportService`, `AutocompleteController`, `InlineCreateController`, + l'injection dans `AbstractResource::setDataProvider()`. **Conséquence** : servir une resource DTO avec un provider dédié tout en gardant Doctrine pour le reste force à écrire un **composite à la main** — `WeatherDataProvider` (`tests/Application/src/Weather/WeatherDataProvider.php`) injecte `DoctrineOrmDataProvider` et, dans *chaque* méthode (`findCollection`/`countCollection`/`findOne`/`persist`/`remove`/`getResourceMetadata`), teste `instanceof WeatherForecast` / `=== WeatherForecast::class` puis **délègue tout le reste** au provider Doctrine. Le workaround est documenté dans `tests/Application/config/services.yaml:31-39` (« *this is a single global alias — a per-resource DataProvider registry does not exist yet* ») et un ticket de suivi était explicitement demandé (BKL-229, notes lignes 3515/3539).

**Objectif :** introduire un registry qui route chaque opération vers le provider déclaré pour la resource class concernée, avec fallback ; supprimer la délégation manuelle du composite ; conserver une BC parfaite pour le cas mono-provider (aucune app existante ne casse).

**Comportement attendu :**

1. **Clé de routage déclarative** — un attribut PHP `#[AsDataProvider(WeatherForecast::class)]` (répétable / variadic pour couvrir plusieurs classes) + un tag de service `lumine_admin.data_provider` avec attribut `for` (class-string), auto-appliqué via `registerAttributeForAutoconfiguration()`. **Ne PAS** ajouter de `supports()` à `DataProviderInterface` : le contrat public reste figé (avant de toucher une interface : grep TOUTES ses impls — [[feedback_interface_return_type_widening]]).

2. **`DataProviderRegistry implements DataProviderInterface`** (nouveau, `src/DataProvider/`) — le routeur, aliasé sur `DataProviderInterface`, donc **aucun des ~8 consommateurs ne change** (ils continuent d'injecter `DataProviderInterface`). Il tient une map `array<class-string, DataProviderInterface>` (via un `ServiceLocator` pour rester lazy) + un provider *fallback*. Routage : `findCollection`/`countCollection` via `$query->getResourceClass()` ; `findOne`/`getResourceMetadata` via `$resourceClass` ; `persist`/`remove` via `$record::class` ; `flush` cf. item 4. Une classe sans provider déclaré → fallback ; fallback absent → `\LogicException` explicite (message : classe + « no data provider registered »).

3. **Compiler pass** (`DataProviderRegistryPass`, remplace/étend `DataProviderPass`, enregistré dans `src/LumineAdminBundle.php`) :
   - **Aucun service taggé** (cas courant) → **ne rien interposer** : le chemin mono-alias actuel reste strictement identique (BC). Conserver l'erreur compile-time actuelle si aucun alias/définition de `DataProviderInterface` n'existe.
   - **≥1 service taggé** → construire la map `class → service ref`, capturer la **cible de l'alias `DataProviderInterface` existant comme fallback** (`DoctrineOrmDataProvider` par défaut, ou un override applicatif), enregistrer la définition du registry avec (map, fallback), puis **re-aliaser `DataProviderInterface` → registry**.
   - **Échecs au compile-time** : deux providers taggés pour la même resource class → `\LogicException` explicite (ambiguïté) ; ≥1 provider taggé mais aucun fallback disponible → décision Architect (soit exiger un fallback, soit autoriser un registry sans fallback qui throw à l'exécution sur classe non couverte — documenter le choix).

4. **Dispatch de `flush()`** (le vrai point de design — `flush()` ne prend aucun argument) : le registry maintient un **dirty-set** des providers ayant reçu un `persist()`/`remove()` depuis le dernier flush ; `flush()` ne flushe que ceux-là puis vide le set. Ne PAS flusher inconditionnellement tous les backends. (C'est ce que le composite Weather « trichait » à faire en ne flushant que Doctrine parce que son store mémoire est synchrone — le registry générique ne peut pas présumer ça.)

5. **Migration démo — `WeatherDataProvider`** : supprimer **toutes** les branches de délégation `else → $this->doctrineProvider->…` et l'injection de `DoctrineOrmDataProvider` ; ne garder que la logique in-memory de `WeatherForecast` (dont `getResourceMetadata`) ; tagger la classe `#[AsDataProvider(WeatherForecast::class)]`. Dans `tests/Application/config/services.yaml` : supprimer l'override `DataProviderInterface: { alias: WeatherDataProvider }` (lignes 31-39) **et** le commentaire « single global alias ». Corriger le docblock de classe (« Registered as the global DataProviderInterface alias… delegates everything else to DoctrineOrmDataProvider » devient faux).

6. **Tests** : (a) suite complète verte — chemin Doctrine inchangé, les entités mappées passent par le fallback ; (b) `WeatherResourceTest` + e2e Weather **verts sans modification** (non-régression liste/filtre/tri/pagination/CRUD via le registry) ; (c) unit `DataProviderRegistry` : routage lecture par resource class, routage écriture par `$record::class`, fallback pour classe non déclarée, `flush()` ne touche **que** les providers sales (mock double : un provider taggé + un fallback, asserter les appels) ; (d) compile-time (`DataProviderRegistryPassTest`) : ambiguïté (2 providers même classe) → exception, aucun provider ni fallback → exception (conserver la couverture actuelle de `DataProviderPass`), et un **2ᵉ provider taggé factice** distinct de Weather pour prouver le multi-provider réel (pas seulement Weather + fallback) ; (e) test de BC : sans aucun tag, `DataProviderInterface` reste aliasé sur `DoctrineOrmDataProvider` (registry non interposé).

7. **Docs** : `docs/public-api.md` § *Data Provider* — documenter `#[AsDataProvider]` / le tag, le `DataProviderRegistry`, la règle de fallback et la sémantique de `flush()` (dirty-set) ; **remplacer l'exemple « alias global »** (lignes ~252-296) par la déclaration taggée. Répercuter dans `website/src/content/docs/extending.md` si un § provider custom y existe.

**Contraintes :** changement de `src/` sur un point chaud (compiler pass + routage de toutes les opérations de données) → **pipeline complet avec review adversariale**, pas d'implémentation inline. Ne pas élargir `DataProviderInterface`. **Inventorier les ~8 consommateurs avant de coder** pour confirmer qu'aucun ne casse (tous gardent l'injection du même alias — une branche oubliée = feature silencieusement cassée, cf [[feedback_getcolumnlayout_permission_filter]]). BC non négociable : une app mono-provider (un seul alias, zéro tag) doit se comporter à l'identique. Toute méthode d'`AbstractResource`/registry touchée qui lit `$this->security` → penser `setSecurity()` dans les tests à registry manuel ([[feedback_extracted_resource_method_security_wiring]]).

**Dépend de :** aucune (BKL-266 / BKL-275 livrés). **Débloque :** suppression du pattern composite-délégation dans toute app multi-provider (in-memory + Doctrine, API distante + Doctrine, etc.).

### BKL-276 - [i18n/P4] Dashboard — getTitle()/getSubtitle() traduisibles côté app (domaine messages)

**Statut : ✅ Livré (2026-07-16, branche `feat/bkl-276-translatable-dashboard-titles`, pipeline /deliver-us)** — `templates/dashboard.html.twig` : les deux branches else des ternaires passent par `|trans` nu (domaine `messages` par défaut, +2/−2, seule modification bundle) ; préfixes `nav.`/`dashboard.` inchangés (domaine bundle, défauts préservés) ; littéral sans clé rendu verbatim (fallback id du translator) → zéro BC break. 3 dashboards démo migrés vers `dashboard_page.<slug>.title/.subtitle` (5 clés en/fr, parité, attribution « Powered by Open-Meteo (CC BY 4.0) » dans les deux locales ; `WeatherDashboard` sans override `getTitle()`). 1 seule assertion existante mise à jour (justifiée : `DashboardControllerTest` HR « Ressources Humaines » → « Human Resources », locale test = en). Preuves : 2 dashboards fixtures test-only (`LiteralTitleDashboard`, `DefaultKeysDashboard`) + `DashboardTitleI18nTest` (10 tests : en/fr via Accept-Language, littéral verbatim, résolution bundle des deux préfixes). Suite complète **2536 verts**, review 0 finding. `docs/dashboard.md` documente les règles exactes de résolution.

Constat (review PR #319, 2026-07-16) : `templates/dashboard.html.twig:4-8` ne passe `dashboard_title`/`dashboard_subtitle` par `|trans` que si la valeur commence par `nav.` ou `dashboard.`, et uniquement dans le domaine **LumineAdminBundle**. Un dashboard d'app n'a donc **aucun chemin supporté** vers un titre/sous-titre localisé depuis ses propres fichiers de traduction (domaine `messages`) — une clé app s'affiche en clé brute. Conséquence dans la démo (bilingue en/fr avec locale switcher) : les 3 dashboards (`AppDashboard` « Suivi des ventes… », `HrDashboard` « Gestion des collaborateurs… », `WeatherDashboard` « Prévisions sur 7 jours — Powered by Open-Meteo (CC BY 4.0) ») sont en littéraux français — un visiteur EN les voit en FR.

**Comportement attendu :**

1. **Bundle** (`templates/dashboard.html.twig`) : conserver le comportement actuel pour les préfixes `nav.`/`dashboard.` (domaine bundle, rétrocompat), et pour toute autre valeur passer par `|trans` dans le domaine **`messages`** — le translator Symfony renvoyant l'id tel quel quand la clé n'existe pas, les littéraux existants (« E-commerce »…) restent rendus à l'identique : **zéro BC break**. Les deux points de rendu passent déjà par les variables `_dashboard_title`/`_dashboard_subtitle` (block `title` ligne 10 + `<h1>`/`<p>` lignes 24-25) → un seul point de changement.
2. **Démo** : migrer les 3 dashboards vers des clés `messages` en/fr (naming cohérent, ex. `dashboard_page.<slug>.title`/`.subtitle`) ; la valeur Weather conserve l'attribution « Powered by Open-Meteo (CC BY 4.0) » dans les DEUX locales (obligation de licence).
3. **Tests** : (a) rendu localisé du titre/sous-titre en et fr (fonctionnel avec bascule de locale) ; (b) non-régression : un littéral sans clé correspondante est rendu verbatim ; (c) les clés préfixées `nav.`/`dashboard.` continuent de résoudre dans le domaine bundle.

**Contraintes :** aucun BC break (littéraux et clés bundle inchangés au rendu) ; apostrophes FR → guillemets doubles YAML ; parité clés en/fr ; c'est un changement de template bundle → suite complète en gate.

**Dépend de :** aucune (constat issu de BKL-274/PR #319, indépendant).

### BKL-269 - [release/P1] Préparation open-source : LICENSE MIT + branding README + métadonnées composer

**Statut : ✅ livré — PR marilenaRM/lumine-admin-bundle#27 mergée le 2026-09-03 (`055ab32`).** LICENSE MIT ajoutée (copyright personnel — SensioLabs ne maintient pas le projet, cf. DEC-022), README retitré « LumineAdminBundle », métadonnées Packagist complétées (`description`, `keywords`, `homepage`, `authors`, `support`), et 6 URLs mortes corrigées au passage (recipe, site Astro, 2 exemples `NavigationLink` de la doc). Le renommage du vendor, laissé ouvert par ce ticket, a été arbitré et livré sous BKL-299. Clôture de suivi enregistrée le 2026-09-04 — le marqueur était resté « ouvert » par erreur après la fusion.

Le bundle est fonctionnellement complet (115/115) mais pas publiable en l'état. Constats vérifiés 2026-07-16 : **aucun fichier `LICENSE` à la racine** alors que `composer.json` déclare `"license": "MIT"` et que le badge du README pointe vers `LICENSE` (lien mort) ; le README s'intitule encore « # AdminBundle » (branding pré-rename — le bundle est `Sensiolabs\LumineAdminBundle` depuis le rename).

**Comportement attendu :**

1. Ajouter le fichier `LICENSE` (MIT, copyright SensioLabs) à la racine.
2. README : titre et wording alignés sur **LumineAdminBundle** ; vérifier que les exemples utilisent les noms post-rename (alias Twig `@LumineAdmin`, clé de config `lumine_admin`, tags `lumine_admin.*`) ; le badge licence pointe vers un fichier existant.
3. `composer.json` : compléter les métadonnées de fiche Packagist (`description`, `keywords`, `homepage`, `authors`, `support`).
4. Vérifier la cohérence de branding dans `recipe/` (nom de paquet, fichiers copiés) et sur la page d'accueil de `website/`.

**Contraintes :** aucun changement de code (`src/` intouché). Le renommage éventuel du repo GitHub (`marilenaRM/admin-bundle`) n'est PAS dans ce ticket — décision humaine, cf BKL-270.

**Dépend de :** aucune.

### BKL-270 - [release/P1] Release v0.1.0 : tag semver + release GitHub + publication Packagist + recipe Flex

Statut : ouvert

**Aucun tag n'existe** — `git tag -l` est vide côté local comme côté `origin` ; la mention d'un tag `doctrine-orm-only` dans une version antérieure de ce ticket est périmée. Aucune release GitHub, et le paquet n'est pas sur Packagist (`repo.packagist.org` répond 404, vérifié le 2026-09-03). La recipe Flex de `recipe/` est inutilisable tant que le paquet n'est pas publié. C'est la dernière marche de l'objectif du brief (« open source, plug-and-play »).

**Le nom de paquet est tranché depuis le 2026-09-03 et n'est plus une question ouverte de ce ticket** : ce sera `marilenarm/lumine-admin-bundle`, namespace racine `LumineAdmin\` — cf. **BKL-299**, qui porte le renommage, et DEC-022. Le point 3 ci-dessous conserve les deux autres prérequis humains (visibilité du dépôt, transfert éventuel vers une org).

**Comportement attendu :**

1. `CHANGELOG.md` : consolider une section `## [0.1.0]` (format Keep a Changelog) à partir des entrées existantes.
2. Tag annoté `v0.1.0` + release GitHub avec notes (résumé des capacités, lien démo/docs).
3. Publication sur Packagist, sous `marilenarm/lumine-admin-bundle` (arbitré, cf. BKL-299). **Prérequis restants à valider avec l'humain AVANT toute soumission** : visibilité du dépôt (public ?), éventuel transfert vers une org. Rien de tout cela n'est réversible proprement.
4. Soumettre la recipe à `symfony/recipes-contrib` (PR) une fois le paquet visible sur Packagist ; vérifier que la recipe installe une config et des routes conformes au getting-started de `website/`.
5. Webhook Packagist (auto-update) + badge version Packagist dans le README.

**Contraintes :** actions publiques irréversibles (Packagist, recipes-contrib) → chaque étape publique est soumise à confirmation humaine explicite, pas d'autonomie pipeline sur ce ticket. Pas d'auto-merge de la PR recipes-contrib.

**Dépend de :** BKL-269 ✅ (PR #27 mergée le 2026-09-03), **BKL-299** ✅ (renommage mergé — PR #28, 2026-09-03 ; répercussion app sous BKL-300 ✅ PR #7 mergée le 2026-09-04) et **BKL-298** ✅ (PR #30 mergée le 2026-09-04 — le guide d'intégration documente le nommage réel). **Rectifié le 2026-09-23** à la revue des tickets ouverts : les gates internes de nommage sont levées, mais l'affirmation « toutes les gates sont levées » était fausse. Prérequis réellement ouverts, vérifiés ce jour :

- **CI suspendue pour facturation** depuis au moins le 2026-09-07 : aucune livraison n'est validée par la CI, et le badge `ci.yml` du README serait rouge le jour de la publication.
- **Le dépôt est privé** (`gh api repos/marilenaRM/lumine-admin-bundle` renvoie `private: true`) : Packagist ne peut pas le lire. C'est le prérequis humain que le point 3 mentionne, et il n'est pas satisfait.
- **Le numéro de version est à trancher** : `CHANGELOG.md:98` porte déjà `## [0.9.0] — 2026-05-22`, au-dessus de `## [0.1.0] — Initial` (`:140`). Taguer `v0.1.0` serait une régression de version.
- **Le `CHANGELOG` est à assainir** : sa section `[Unreleased]` range des suppressions sous `### Added`, et la section `[0.1.0]` répète deux lignes et cite encore Alpine.js.
- **`README.md:5` et `:193` et `website/…/getting-started.mdx:11` annoncent encore « Symfony 6.4 | 7.x »** alors que `composer.json` accepte `^6.4|^7.0|^8.0` : la page d'accueil du paquet serait fausse dès la publication — **résolu le 2026-10-02 par BKL-397** (PR #156, `407b262`).
- **`recipe/` n'est couvert par aucun test**, alors que le point 4 exige que sa config et ses routes suivent le getting-started.

Sont en revanche en place : le nom de paquet dans `composer.json`, `recipe/manifest.json` et ses deux fichiers de config, dont toutes les clés existent dans l'arbre de configuration. BKL-342 et BKL-350, qui corrigent la documentation publique, sont souhaitables avant publication sans être bloquants. Ce ticket ne dépend pas de BKL-325.

### BKL-271 - [infra/P2] Compatibilité Symfony 8

**Statut : ✅ Livré (2026-07-17, PR #323, /orchestrate-us) — support SF8 CONDITIONNEL.** Investigation exhaustive (`composer show -a` par dépendance) : tout l'écosystème (`ux-live-component`, `ux-twig-component`, `stimulus-bundle`, `symfonycasts/tailwind-bundle`, `doctrine/doctrine-bundle`) a une version SF8-compatible **sauf Symfony 8 lui-même qui exige `php >=8.4`** sur tous ses composants. Preuve empirique : `SYMFONY_REQUIRE=^8.0 composer update` sur PHP 8.3.31 résout silencieusement en 7.4.x. La contrainte du ticket (« ne pas monter le minimum PHP >=8.3 ») est donc **incompatible avec un support SF8 natif** — décision utilisateur (2026-07-17) : livrer un état **SF8-ready sans bump PHP** (un consommateur sous PHP 8.4 installe le bundle en SF8, un consommateur 8.3 reste en SF7). Livré : contraintes `composer.json` racine + `app/` élargies à `^6.4|^7.0|^8.0` (inertes sous PHP<8.4) ; **6 dépréciations corrigées** (`TaggedLocator`→`AutowireLocator`, `voteOnAttribute` + param `?Vote` ×3 voters, `property_info` constructor extractor, doctrine `auto_mapping`, routing `errors.xml`→`errors.php`, précédence Twig `??`) — vertes sur SF 7.4.14 ; job CI `php 8.4 / symfony 8.0.*` ajouté (bump conditionnel `doctrine/doctrine-bundle:^3.0`). Suite **2566 verts** (SF 7.4.14, PHP 8.3). README/ComparisonPage **non touchés** (parité non revendiquée). ⚠️ La validation SF8 réelle attend un runner CI PHP-8.4 (CI GitHub actuellement bloquée par la facturation du compte, hors scope technique). Reliquat éventuel → une US future « bump PHP 8.4 + SF8 natif » quand 8.4 sera courant.

Les contraintes composer du bundle sont `^6.4|^7.0` sur les paquets Symfony, alors que Symfony 8.0 est sorti fin novembre 2025 et qu'EasyAdmin 5 supporte 6.4→8 (avantage EasyAdmin acté dans la matrice de comparaison, § BKL-251). Pour un bundle qui se veut plug-and-play sur les nouveaux projets, la compat 8 devient vite bloquante (un `symfony new` récent tire du 8.x).

**Comportement attendu :**

1. **Vérifier d'abord** la disponibilité SF8 des dépendances de l'écosystème (`symfony/ux-live-component`, `symfony/ux-twig-component`, `symfony/stimulus-bundle`, `symfonycasts/tailwind-bundle`, `doctrine/doctrine-bundle`) — si un paquet bloque, documenter et re-découper plutôt que promettre une compat partielle.
2. Élargir les contraintes `composer.json` (racine ; `app/` démo si pertinent) à `^6.4|^7.0|^8.0` pour tous les paquets `symfony/*`.
3. Corriger les dépréciations révélées (la CI racine tourne en weak mode — au minimum lister ce qui casse en strict sous 8.0).
4. Matrice CI : jobs 6.4 (lowest) / 7.x / 8.0 (stratégie `SYMFONY_REQUIRE` + `symfony/flex`), suite complète verte sur les deux extrêmes.
5. README/docs/badges + ligne « Versions » de la `ComparisonPage` (et matrice source § BKL-251) mis à jour si la parité est atteinte.

**Contraintes :** ne pas monter le minimum PHP (>=8.3 assumé, choix documenté). Le chemin 6.4 LTS reste vert.

**Dépend de :** aucune (peut sortir en 0.2.0 après la release initiale BKL-270).

### BKL-272 - [i18n/P3] Locales du bundle — parité EasyAdmin (~20 locales)

**Statut : ✅ Livré (2026-07-17, PR #322, /orchestrate-us).** 12 locales ajoutées — `ar` (RTL), cs, da, el, fi, hu, ja, ko, ru, tr, uk, zh_CN — chacune avec EXACTEMENT les 212 clés du référentiel `en` (zéro trou, zéro vide), portant le bundle de 8 à 20 locales. `LocaleParityTest` et `RtlDirectionTest` (hérités BKL-255/BKL-258, glob sur `translations/*.yaml` + `rtl_locales` par défaut incluant `ar`) couvrent automatiquement les nouvelles locales — aucune modification de test nécessaire. `CONTRIBUTING.md` documente l'origine machine des 12 nouvelles locales et appelle à relecture native. Les 8 locales existantes sont intactes. Suite complète **2566 verts**.

Le bundle expédie 8 locales (`translations/` : en, fr, + de/es/it/pt/nl/pl ajoutées par BKL-255) contre ~20 pour EasyAdmin — avantage EasyAdmin acté sur la ligne i18n de la page de comparaison. Par ailleurs le support RTL est livré (BKL-258, `lumine_admin.rtl_locales`) mais **aucune locale RTL n'est expédiée** — la feature n'est réellement exerçable qu'avec une trad arabe ou hébraïque.

**Comportement attendu :**

1. **Vérifier la liste réelle des locales EasyAdmin 5** avant de choisir, puis ajouter ~12 locales en priorisant : `ar` (RTL), puis cs, da, el, fi, hu, ja, ko, nb, ro, ru, sv, tr, uk, zh_CN selon la liste EA.
2. Étendre `LocaleParityTest` (BKL-255) à toutes les nouvelles locales — clés complètes, zéro trou.
3. `ar` : au moins un test fonctionnel prouvant le rendu `dir="rtl"` de la démo via `lumine_admin.rtl_locales` (première locale RTL réelle du bundle).
4. Documenter l'origine des traductions (machine vs relecture native) dans CONTRIBUTING pour appeler des contributions de locuteurs natifs.

**Contraintes :** langues à apostrophes → guillemets doubles YAML ([[feedback_yaml_single_quote_apostrophe]]). Ne pas toucher aux 8 locales existantes.

**Dépend de :** aucune.

### BKL-273 - [feature/P4] ModalAction — implémenter TooltipActionInterface (withTooltip no-op silencieux)

**Statut : ✅ Livré (2026-07-17, PR #321, /orchestrate-us).** `ModalAction implements TooltipActionInterface` via `TooltipActionTrait` (`withTooltip(string): static` / `getTooltip(): ?string`, pattern `AbstractAction`/`RowAction` — constructeur `::make()` inchangé, aucune collision). Démo : `OrderResource::cancelOrderAction()->withTooltip(...)` + clés EN/FR. Tests unitaire (fluent + getTooltip) + fonctionnel (attribut `title` traduit et échappé `html_attr`). **Bonus** : bug préexistant corrigé sur le chemin de rendu réellement exercé (`|trans` manquant avant `|e('html_attr')` sur le tooltip modal, `modalActionTooltip`/`primaryTooltip` + show.html.twig). `rowActionTooltip`/`groupItemTooltip` flaggés en tâche séparée (hors scope). Suite complète **2542 verts** au moment de la livraison.

Constat de BKL-246 (2026-07-02) : `templates/components/table.html.twig` rend déjà un tooltip pour les actions modales, gardé par `instanceof TooltipActionInterface` — mais `ModalAction` n'implémente PAS cette interface (elle n'a que `ShortcutCapableInterface` et n'utilise pas `TooltipActionTrait`). Le rendu est prêt, la classe ne peut pas l'alimenter ; c'est pour cette raison que la démo BKL-246 a mis le tooltip sur Export plutôt que sur une action modale.

**Comportement attendu :**

1. `ModalAction implements TooltipActionInterface` via `TooltipActionTrait` (pattern identique à `AbstractAction`/`RowAction` — `withTooltip(string): static` / `getTooltip(): ?string`).
2. Aucun changement template attendu (`table.html.twig` garde déjà par `instanceof`) — le vérifier.
3. Démo : `withTooltip()` sur une ModalAction existante (ex. l'action d'annulation d'`OrderResource`) + clés de trad FR/EN.
4. Tests : unitaire (fluent + getTooltip) + fonctionnel (attribut `title` rendu et échappé `html_attr`).

**Contraintes :** re-vérifier l'état réel du code avant d'implémenter — le constat date de BKL-246 ([[feedback_backlog_status_drift_verify_code]]).

**Dépend de :** aucune.

### BKL-275 - [infra/P3] Couture GenericDataQuery pour resources non-Doctrine dans une app Doctrine — migrer Weather hors du side-channel

**Statut : ✅ Livré (2026-07-16, branche `feat/bkl-275-generic-query-routing`, pipeline /deliver-us)** — Routage per-resource : `shouldUseGenericQuery()` mémoïsé dans `ResourceListComponent` (getTotal/getPageEntities routés, getTabBadgeCounts/getSummaries dégradent à vide) + guards `isTransient()` dans `AdminController::export()`/`findAdjacentRecords()`, `GlobalSearchComponent::getResults()`, `AutocompleteController::autocomplete()` — chemin Doctrine inchangé pour les entités mappées, aucune nouvelle API publique. `InMemoryCriteriaEvaluator` promu `src/DataProvider/` (non-final, `@internal` retiré, documenté dans `docs/public-api.md`), fixture conservée en alias `extends` vide ; **normalisation générique BackedEnum côté record ajoutée à l'évaluateur** (le `SelectFilter` émet la valeur string, le DTO porte l'enum — l'ancien `applyInMemoryFilter` comparait `->value`). Weather migré : side-channel `setWeatherCriteria`/`$pendingCriteria`/`applyInMemoryFilter`/marqueur QB vide supprimés, `findDataCollection()` override supprimé (aucun appelant restant, vérifié), `countDataCollection()` conservé (fallback dashboard), docblock « BKL-230 » corrigé. 3 nouvelles classes de test (21 tests) : query prod-type capturée (`getExpressions()`), routage transient vs mappé (avec `setSecurity()` explicite), couverture évaluateur. Suite complète **2510 verts** (base `app_test_nr` vierge), `WeatherResourceTest`/charts **inchangés**. Review : 1 non-blocker `[design]` **accepté puis acté dans BKL-274 (item 6)** (duplication du tri entre `WeatherDataProvider::filterAndSort()` et la fixture `InMemoryDataProvider::applySorts()` — le fix propre = promouvoir le tri dans l'évaluateur public, hors périmètre BKL-275) ; bug pré-existant hors périmètre flaggé en tâche séparée (`ResourceListComponent::getIdField()` gate seulement `$em === null`, code mort aujourd'hui).

Constat vérifié dans le code (2026-07-16) : le domaine Météo utilise encore le **side-channel pré-BKL-266** — `WeatherResource::buildFilteredQueryBuilder()` stocke les critères via `WeatherDataProvider::setWeatherCriteria()` puis retourne un **QueryBuilder vide comme marqueur** (`app/src/Admin/WeatherResource.php:113-124`) ; `WeatherDataProvider::findCollection()` détecte « `DoctrineDataQuery` à root entities vides » et applique un filtre/tri/pagination **écrit à la main** (`applyInMemoryFilter()`), dupliquant ce que l'arbre `Criteria` (BKL-265) + `InMemoryCriteriaEvaluator` (BKL-266) savent déjà faire. **Cause racine côté bundle** : `ResourceListComponent` et `AdminController::export()` ne construisent un `GenericDataQuery` que quand `$em === null` — dans une app Doctrine (la démo), une resource DTO n'a **aucun moyen supporté** d'emprunter le chemin neutre. Le docblock du provider renvoie d'ailleurs à un « BKL-230 per-resource registry » périmé (BKL-230 a été réutilisé pour les titres de dashboard).

**Comportement attendu :**

1. **Bundle — routage per-resource vers le chemin neutre** : quand `$em !== null` mais que la classe de la resource n'est **pas une entité Doctrine mappée**, construire un `GenericDataQuery` (via `AbstractResource::buildGenericDataQuery()`, BKL-268) au lieu du `DoctrineDataQuery`. Mécanisme recommandé : auto-détection via `$em->getMetadataFactory()->isTransient($entityClass)` (aucune nouvelle API publique) ; n'introduire un hook opt-in explicite que si l'auto-détection s'avère piégeuse. **Inventorier TOUS les points de décision avant de coder** : `ResourceListComponent` (liste + count + reorderable fallback), `AdminController::export()`, branches agnostiques GlobalSearch/Autocomplete (BKL-266) — chaque branche routée de façon cohérente (une branche oubliée = feature silencieusement cassée, cf [[feedback_getcolumnlayout_permission_filter]]).
2. **Bundle — promouvoir `InMemoryCriteriaEvaluator`** de `tests/Fixtures/` vers `src/DataProvider/` (API publique, documentée dans `docs/`/`website/` § custom data provider) : c'est la brique dont tout auteur de provider custom (in-memory, API distante, fichier) a besoin pour exécuter l'arbre `Criteria` sans le retraduire — et la démo ne peut pas consommer une classe de `tests/`. Fixtures de test mises à jour pour l'importer depuis `src/`.
3. **Démo — migrer `WeatherDataProvider`** : `findCollection()`/`countCollection()` gardent sur **`instanceof GenericDataQuery` — le type de base envoyé par la PROD, pas un sous-type de test ([[feedback_agnostic_provider_executes_production_query]])** — et évaluent search/filtres/tri/pagination via l'évaluateur promu. Supprimer `setWeatherCriteria()`/`$pendingCriteria`/`applyInMemoryFilter()` et l'override `buildFilteredQueryBuilder()` (marqueur QB vide) de `WeatherResource` ; réévaluer les overrides `findDataCollection()` (throw) et `countDataCollection()` — supprimer ce qui devient mort avec le nouveau routage (vérifier les appelants réels avant). Corriger le docblock « BKL-230 » périmé.
4. **Tests** : (a) chemin Doctrine inchangé — les resources entité passent toujours par `buildFilteredQueryBuilder` (suite complète verte, baseline) ; (b) `WeatherResourceTest` + e2e Weather verts **sans modification** (preuve de non-régression liste/filtre/tri/pagination) ; (c) nouveau test : le provider Weather reçoit un `GenericDataQuery` et le test asserte l'**Expression capturée** ([[feedback_neutral_criteria_expression_tree]]) ; (d) test bundle du routage : resource DTO + EM présent → chemin neutre ; (e) tests de l'évaluateur suivent la promotion dans la suite bundle.

**Contraintes :** changement de `src/` sur un point chaud (routage des queries) → pipeline avec review adversariale, pas d'implémentation inline. Ne pas élargir `DataProviderInterface` (si une interface devait bouger : grep TOUTES les impls d'abord — [[feedback_interface_return_type_widening]]). Toute méthode d'`AbstractResource` touchée qui lit `$this->security` → penser `setSecurity()` dans les tests à registry manuel ([[feedback_extracted_resource_method_security_wiring]]).

**Dépend de :** aucune. **Bloque BKL-274** (l'API réelle se branche sur un provider déjà débarrassé du side-channel).

### BKL-274 - [demo/P3] Weather — brancher le WeatherDataProvider sur une vraie API météo (Open-Meteo)

**Statut : ✅ Livré (2026-07-16, branche `feat/bkl-274-open-meteo-provider`, pipeline /deliver-us)** — OpenMeteoForecastSource (client scoped `open_meteo.client`, 10 villes en 1 appel, mapping WMO→WeatherCondition total avec default, cache `cache.app` TTL 1h) ; WeatherDataProvider lazy/memoïsé, fallback déterministe + 1 warning loggé sur tout Throwable, overlay persist/remove conservé ; source câblée uniquement en when@dev/when@prod (les 3 envs de test gardent le fallback, zéro réseau, zéro réplication de config) ; item 6 : `InMemoryCriteriaEvaluator::sort()` public, les deux consommateurs délèguent ; fixture Open-Meteo réelle enregistrée + 15 nouveaux tests réseau-free ; attribution CC BY 4.0 sur le dashboard Weather + demo.mdx.

Le domaine Météo de la démo (BKL-229/263) prouve la couture `DataProviderInterface` sans Doctrine, mais sur des **données in-memory générées** (`WeatherDataProvider::buildInitialForecasts()` : 10 villes × 7 jours, oscillation déterministe). Un « 2ᵉ provider réel » adossé à une vraie API HTTP prouverait la couture contre un backend distant (I/O réseau, latence, indisponibilité) — bien plus convaincant en vitrine (« vos données peuvent venir de n'importe où, pas seulement d'une base ») et zéro nouveau domaine à inventer. API cible : **Open-Meteo** (`api.open-meteo.com/v1/forecast`) — gratuite, **sans clé API**, usage non-commercial, supporte plusieurs points lat/lon par appel (les 10 villes en 1 requête).

**Comportement attendu :**

1. **Fetch réel** : `WeatherDataProvider` obtient ses prévisions via `HttpClientInterface` (client scopé dédié) — lat/lon des 10 villes existantes codées en dur (pas de géocodage), horizon `FORECAST_HORIZON_DAYS` conservé. Mapping vers le DTO `WeatherForecast` existant : `daily=temperature_2m_max,temperature_2m_min,weather_code,wind_speed_10m_max` + humidité (moyenne quotidienne si l'API l'expose en `daily`, sinon agréger l'horaire — **vérifier l'API réelle avant**, ne pas inventer de valeurs) ; codes météo WMO → enum `WeatherCondition` existant (Sunny/Cloudy/Rainy/Stormy/Snowy).
2. **Cache** : réponses cachées (`cache.app`, TTL ≥ 1 h) — fair-use Open-Meteo, et la liste/les widgets ne doivent pas déclencher un appel HTTP par requête de page.
3. **Fallback déterministe** : en cas d'échec réseau/timeout/réponse invalide, retomber sur le générateur actuel (`buildInitialForecasts()` conservé) + log warning. La démo doit fonctionner **hors ligne** à l'identique d'aujourd'hui.
4. **Tests sans réseau (CI)** : `MockHttpClient` + fixture JSON enregistrée pour tester le mapping (codes WMO → conditions, températures, multi-villes) et le chemin de fallback. En environnement `test`, forcer le fallback déterministe (ou le mock) via la config — `WeatherResourceTest` (villes Athens/Lisbon en page 1, cf BKL-263) et les e2e doivent rester verts **sans aucune modification** : c'est la preuve de non-régression.
5. **Vitrine** : mettre à jour le descripteur `ShowcaseFeature` du domaine Weather (« custom data provider » → « live API data provider ») + la page `website/src/content/docs/demo.mdx` ; mentionner la source « Powered by Open-Meteo » sur le dashboard Weather (attribution demandée par leur licence — vérifier les termes).
6. **DRY du tri in-memory (finding review PR #317, acté)** : promouvoir le tri dans l'évaluateur public — p. ex. `InMemoryCriteriaEvaluator::sort(GenericDataQuery, array $records): array` (ou un petit exécuteur complet filtre+tri+pagination) — en unifiant la sémantique **riche** de `WeatherDataProvider::filterAndSort()` (BackedEnum via `->value`, `DateTimeImmutable`, numeric-aware, tie-break stable) avec `applySorts()` de la fixture `tests/Fixtures/InMemoryDataProvider` ; les deux consommateurs (fixture bundle + provider Weather) s'y branchent, la duplication disparaît. Tests unitaires dédiés sur le helper (enum/date/numeric/stabilité). Origine : non-blocker `[design]` DRY accepté sur PR #317 — le fix propre exigeait d'élargir l'API publique de l'évaluateur, hors périmètre de BKL-275.

**Contraintes :** `persist()`/`remove()` : l'API est en lecture seule — conserver le comportement overlay in-memory actuel (les enregistrements créés localement s'ajoutent par-dessus les données API) et le couvrir d'un test ; vérifier d'abord quelles actions `WeatherResource` expose réellement. Aucune modification de `src/` (démo uniquement). Aucune clé/secret à gérer (choix Open-Meteo).

**Dépend de :** **BKL-275** (migration préalable vers la couture `GenericDataQuery` : le fetch API se branche sur un provider déjà débarrassé du side-channel `setWeatherCriteria` — la correction du docblock « BKL-230 » périmé part avec BKL-275).

### BKL-259 - [demo/P2] Démontrer les permissions au niveau champ (setPermission) dans la démo

**Statut : ✅ Livré (PR #301, 2026-07-09)** — Analyse d'écart 2026-07-08 (post-livraison BKL-258) : la démo exploite désormais quasiment toute la surface du bundle (tous les fields, filtres, entries infolist, layouts de filtres, `visibleWhen`/`disabledWhen`/`requiresConfirmation`/`validateUsing`/`withBadge` sur les actions). **Un vrai gap subsiste côté champs** : `SecuredFieldInterface`/`SecuredFieldTrait` (`setPermission(string $role | Expression $expr)` + `getPermission()`) n'est démontré **nulle part** dans `app/src/` (vérifié : `grep -rn setPermission app/src/Admin/` → aucune occurrence hors cache de build). C'est la dernière capacité transverse de champ sans vitrine. La feature bundle existe et est documentée (sync docs `docs/security.md`, campagne DOC-SYNC-01) — il ne manque que la démonstration + les fixtures de rôles qui la rendent observable.

**Comportement attendu :**

1. Appliquer `setPermission()` sur des champs **sensibles** de resources existantes, avec les **deux formes** de l'API :
   - forme **rôle** (string) : ex. `EmployeeResource.salary` → visible seulement pour `ROLE_HR` (ou `ROLE_ADMIN`) ; `UserResource.roles` → `ROLE_SUPER_ADMIN`.
   - forme **expression** (`new \Symfony\Component\ExpressionLanguage\Expression(...)`) : au moins un champ gardé par une expression (ex. `"is_granted('ROLE_HR') or is_granted('ROLE_ADMIN')"`), pour montrer la variante avancée. **Vérifier d'abord** que `symfony/expression-language` est bien installé (sinon l'ajouter à `app/composer.json`, cf [[feedback_optional_dependency_loadextension]]).
2. **Fixtures de rôles** (`app/src/DataFixtures/AppFixtures.php`) : ajouter au moins un utilisateur démo au rôle distinct (ex. `hr@example.com` / `ROLE_HR`) **sans renommer** l'existant, pour qu'un visiteur observe la différence de rendu en se connectant tour à tour. Documenter les identifiants dans `website/src/content/docs/demo.mdx` (bloc credentials).
3. Vérifier **le point d'application** dans le bundle (`grep getPermission src/` — probablement filtré dans `FieldCollection`/`AdminController`/`InfolistRenderer`) pour choisir des champs effectivement gardés dans les contextes voulus (liste, form new/edit, show) et ne pas promettre un masquage non implémenté.
4. **Afficher la feature dans l'encart « Fonctionnalités démontrées » de chaque page concernée** (mécanisme `getShowcasedFeatures()` → bloc `_page_showcase`, BKL-241/242) : nouveau case `ShowcaseFeature::FieldPermissions` (match exhaustif `category()`/`docPage()` — [[feedback_showcasefeature_match_exhaustive]]), déclaré dans le `getShowcasedFeatures()` des resources concernées + clés `showcase.*` FR/EN + lien doc. Le test fonctionnel asserte la présence du marqueur DOM `data-lumine-showcase` avec le libellé sur la page.

**Contraintes :** démo uniquement (`app/` + fixtures + traductions), **aucune modification de `src/`** — si le masquage s'avère non implémenté dans un contexte visé, re-découper en ticket bundle séparé plutôt que de bricoler. Ne pas casser les e2e existants (les specs cherchent l'employée « alice » et se connectent en `admin@example.com` — ajouter, ne pas renommer ; [[feedback_createadminuser_unique_email]]). Test fonctionnel : le champ gardé est **présent** pour un utilisateur autorisé et **absent** (`assertSelectorNotExists`) pour un utilisateur non autorisé, en show ET en edit. Apostrophes FR → guillemets doubles YAML ([[feedback_yaml_single_quote_apostrophe]]).

**Dépend de :** aucune.

### BKL-260 - [demo/P3] Hooks de cycle de vie des actions (before, after) + badge coloré + notifications

**Statut : ✅ Livré (PR #303, 2026-07-09)** — Analyse d'écart 2026-07-08 : sur `LifecycleActionInterface`, seule `validateUsing()` est démontrée (`ProductResource`) ; **`before(callable)` et `after(callable)` ne le sont nulle part** (vérifié : `grep -rn '->before(\|->after(' app/src/Admin/` → vide). De même, sur `BadgeCapableInterface`, `withBadge()` est démontré (Order, Employee) mais **`withBadgeColor()` non**. Enfin le bundle embarque un sous-système de notifications complet (`NotificationService`, `NotificationController`, `NotificationExtension` Twig, `SessionNotificationStorage` → cloche + compteur non-lu dans le layout, testé e2e BKL-208) mais **aucune action métier de la démo ne dispatche de notification réelle** (`grep -rn 'NotificationService\|->notify(' app/src/` → vide). Trois finitions cohérentes à regrouper.

**Comportement attendu :**

1. **Hooks `before()`/`after()`** sur une action existante à effet de bord clair — ex. `OrderResource::cancelOrder` (ModalAction) ou `ArticleResource` publish/duplicate : `before()` pour une pré-vérification / journalisation, `after()` pour l'effet de bord post-exécution.
2. **Notification depuis `after()`** : dispatcher une notification via `NotificationService` (toast + cloche) après l'action, pour que la cloche reflète une **activité réelle** de la démo. **Vérifier d'abord** le wiring/seed existant de la cloche ([[feedback_backlog_status_drift_verify_code]]) : si elle n'est aujourd'hui alimentée que par des données de session/fixtures, ce ticket la rend dynamique.
3. **`withBadgeColor()`** sur un badge d'action déjà porté par `withBadge()` (ex. compteur de commandes en attente) → badge coloré, pour compléter la vitrine de l'API badge d'action.
4. **Afficher les features dans l'encart « Fonctionnalités démontrées » des pages concernées** (via `getShowcasedFeatures()` → bloc `_page_showcase`, BKL-241/242) : case(s) `ShowcaseFeature` (`action_lifecycle`, `notifications` — match exhaustif) sur les resources concernées + clés `showcase.*` FR/EN + liens doc. Test : marqueur `data-lumine-showcase` avec le libellé sur la page.

**Contraintes :** démo uniquement, **aucune modification de `src/`**. Vérifier **comment atteindre `NotificationService`** depuis le handler d'action : les closures de `ModalAction`/`RowAction` reçoivent `$em` (pas le service de notif) — si l'injection n'est pas propre depuis la closure, préférer un `EventListener`/`EventSubscriber` sur le changement de statut du domaine ([[feedback_event_subscriber_test_psr4]]) plutôt que de forcer une dépendance. Aucune régression sur les tests d'action existants (comportement de `cancelOrder`/publish inchangé). Test fonctionnel : après l'action, une notification existe en storage / le compteur cloche s'incrémente ; classe de couleur du badge assertée. Idempotence de l'`after()` si l'action peut être rejouée ([[feedback_em_clear_after_catch]]).

**Dépend de :** aucune (indépendante de BKL-259).

### BKL-261 - [design/P3] Passe de design de l'admin via /frontend-design

**Statut : ✅ Livré (PR #308, 2026-07-09)** — L'UI admin (templates du bundle `templates/` + `app/assets/styles/app.css`, Tailwind CSS v4) a grandi feature-first : elle est fonctionnelle et cohérente mais son identité visuelle reste proche des défauts Tailwind. Objectif : une **passe de design délibérée et distinctive** en s'appuyant sur le skill `/frontend-design`, sans régresser l'accessibilité, le RTL (BKL-258) ni le dark mode.

**Comportement attendu :**

1. Lancer **`/frontend-design`** pour poser une direction assumée (échelle typographique, accents de couleur/marque au-delà du seul `primary`, rythme d'espacement, élévations/ombres, états hover/focus/disabled) et produire une courte note de rationale design.
2. Appliquer aux surfaces clés : **login**, **dashboard** (cartes stats / widgets / charts), **liste** (toolbar, table, empty states, pagination), **formulaires** (Section/Tabs/Wizard), **sidebar & navigation**, **modales/slide-over**, encarts vitrine (`_page_showcase`, `_callout`).
3. Préserver strictement : Tailwind v4 + **logical properties** (RTL — ne pas réintroduire de classes physiques `ml-*/pl-*/left-*`, [[feedback_sidebar_css_transition_prefers_reduced]]), **dark mode** (persistance localStorage), **a11y** (ARIA, `inert`, `prefers-reduced-motion` — [[feedback_stimulus_prefers_reduced_motion]]). Styliser par **classes CSS**, jamais d'inline `style` (synergie BKL-262).
4. Rebuild Tailwind après modifications (`rm -rf app/public/assets` + `tailwind:build` + `importmap:install` — [[feedback_tailwind_assetmap_rebuild]]).

**Contraintes :** **aucun changement de comportement** — marqueurs LiveComponent, attributs `data-*`, cibles Stimulus, blocs Twig et hooks de test préservés → la suite fonctionnelle reste verte (comparer avant/après, [[feedback_test_baseline_comparison]]). Changements concentrés dans `templates/` + `app.css` (+ overrides démo). Vérification visuelle via `/verify` ou preview (`preview_start` — [[reference_preview_launch_json_docker]]) sur login / dashboard / liste / form, en clair ET en dark. Périmètre = rafraîchissement visuel, **pas** une ré-architecture des templates.

**Dépend de :** idéalement après BKL-262 (partir d'une base sans styles inline) ; sinon indépendante.

### BKL-262 - [chore/P3] Passer /twig-declass sur le bundle et l'app de démo

**Statut : ✅ Livré (PR #300, 2026-07-09)** — Convention projet : pas d'inline `style="..."` sauf valeur réellement dynamique. Audit rapide 2026-07-08 : `app/templates/` = **0** style inline ; `templates/` (bundle) = **1** restant → `templates/infolist/_entry.html.twig:55` (`style="grid-column: span {{ item.entry.getColumnSpan() }} ..."`). Ce cas est **dynamique** (span calculé) → per la règle projet + le skill, il devient une **CSS custom property** (pas une classe statique). Faire tourner `/twig-declass` pour confirmer exhaustivement (le grep manuel peut manquer `style='…'` simple-quote ou des styles posés en JS) et migrer proprement.

**Comportement attendu :**

1. `/twig-declass --check` sur `templates/` (bundle) **et** `app/templates/` (démo) → rapport d'audit (le skill auto-détecte le setup Tailwind/AssetMapper et saute les templates d'email).
2. Migrer les occurrences trouvées vers des classes ; pour le `grid-column` dynamique de `_entry.html.twig`, exposer une **custom property** (ex. `--lumine-col-span`) consommée par une classe utilitaire, plutôt qu'un `style` inline — le skill gère la conversion dynamique→variable.
3. Rebuild Tailwind si de nouvelles classes sont introduites ; vérifier que le rendu des column-spans de l'infolist est **inchangé**.

**Contraintes :** ne pas toucher aux templates d'email (le skill les ignore) ; **aucune régression visuelle** (comparer le rendu des spans infolist avant/après) ; suite fonctionnelle verte. Périmètre volontairement petit (1 fichier connu côté bundle) mais il établit la **baseline propre** et documente l'état « 0 inline style » des deux côtés.

**Dépend de :** aucune. À séquencer **avant** BKL-261 pour que la passe de design démarre sur une base déjà « declassée ».

### BKL-263 - [demo/P2] Weather — fixtures enrichies + graphiques du dashboard

**Statut : ✅ Livré (PR #302, 2026-07-09)** — Le domaine Weather est la **vitrine du DataProvider custom non-Doctrine** (DEC-017, `WeatherDataProvider` in-memory). Pourtant `WeatherDashboard` n'a aujourd'hui **qu'une seule `StatsCard`** (« Cities monitored » = 7) et **aucun graphique** (vérifié : `grep -c Chart app/src/Admin/WeatherDashboard.php` → 0), alors que le bundle fournit Line/Bar/Pie (Chart.js) déjà exploités par `AppDashboard`. Les fixtures (`WeatherDataProvider::buildInitialForecasts`) sont 20 lignes générées procéduralement avec des températures peu réalistes (modulo `% 20`) sur un horizon plat de 7 jours. Le DTO `WeatherForecast` porte pourtant une matière riche (min/max temp, humidité, vent, condition) qui mérite un dashboard aussi vivant que l'e-commerce.

**Comportement attendu :**

1. **Fixtures enrichies** (`WeatherDataProvider::buildInitialForecasts`) : plus de villes + un vrai **prévisionnel multi-jours par ville** (ex. horizon 7 jours × N villes), températures **plausibles** (min < max, humidité/vent cohérents avec la condition, léger réalisme saisonnier), conditions variées. Données **déterministes** (pas d'aléatoire). Préserver les contrats existants : recherche `city`/`country`, filtres `condition`/`city`, tri, et `findOne(id)` (ids stables).
2. **Graphiques sur `WeatherDashboard`** : `LineChart` (tendance de température sur l'horizon — ex. min/max moyens par jour), `BarChart` (temp max moyenne ou humidité par ville), `PieChart` (répartition des conditions sur le jeu de données), + 2-3 `StatsCard` supplémentaires (temp moyenne, ville la plus humide/ventée, nombre de jours prévus).
3. **Widgets pilotés par la donnée** : les charts doivent lire la donnée **in-memory**. Les closures de charts de dashboard reçoivent `$em` (Doctrine), pas le provider DTO → réutiliser le **pattern d'injection de service dans les widgets** (BKL-222 / `ServiceAwareWidget`) : un widget custom (ex. `WeatherStatsWidget`, class-string dans `configureWidgets()`) qui reçoit `WeatherDataProvider` par DI et calcule les agrégats. Trancher le wiring le plus propre à l'architecture.
4. **Afficher les features dans l'encart « Fonctionnalités démontrées » du dashboard** (via `getShowcasedFeatures()` → bloc `_page_showcase`, BKL-241/242 — `WeatherDashboard` implémente déjà le hook : `StatsCards` + `RequireRole`) : y **ajouter** `ShowcaseFeature::Charts`/`LineChart`… (match exhaustif) + clés `showcase.*` FR/EN + note doc ; conserver `requiredRole: ROLE_ADMIN` sur le dashboard. Test : marqueur `data-lumine-showcase` avec les nouveaux libellés.

**Contraintes :** **aucune modification de `src/`** (charts + injection de service dans les widgets sont des capacités bundle déjà livrées ; la démo ne fait que les câbler) — si un chart widget ne peut structurellement pas lire un provider custom, le **documenter** en écho au TODO déjà présent dans `WeatherDataProvider` (registre de provider par resource) et re-découper en ticket bundle. Fixtures : ne pas casser la liste/tri/filtre de `WeatherResource` ni le `findOne` par id. Test fonctionnel : `WeatherDashboard` rend ≥1 chart de chaque type + les stats, avec des **données non vides** ; e2e optionnel. Apostrophes FR → guillemets doubles YAML.

**Dépend de :** aucune (DataProvider custom + widgets charts + injection de service déjà en place).

### BKL-252 - [feature/P2] Alignement EA5 — fields triviaux manquants (Url, Telephone, Percent, Hidden, Id)

**Statut : ✅ Livré (2026-07-08, PR #294)** — 5 fields (Url, Telephone, Percent, Hidden, Id) + démo UserResource/ProductResource. Matrice ComparisonPage à mettre à jour par l'orchestrateur (ligne Fields). — Issu de la matrice de comparaison BKL-251 : EasyAdmin 5 fournit ~13 types de fields absents de Lumine. Ce ticket couvre la famille « triviale » (aucune dépendance, variantes de fields existants).

**Comportement attendu :**

1. `UrlField` (`src/Field/UrlField.php`) — modèle : `EmailField`. Form : `input type="url"` (`UrlType`). Liste/show : lien cliquable `target="_blank" rel="noopener noreferrer"`, tronqué au-delà d'une longueur raisonnable.
2. `TelephoneField` — form : `TelType`. Liste/show : lien `tel:`.
3. `PercentField` — modèle : `NumberField`/`MoneyField`. Form : `PercentType` avec option `withStoredAsFractional(bool)` (0.15 ↔ 15 %). Liste/show : suffixe `%`, décimales configurables `withDecimals(int)`.
4. `HiddenField` — form : `HiddenType` ; masqué par défaut en liste/show (équivalent `hideOnIndex()`+`hideOnDetail()` d'office).
5. `IdField` — lecture seule (PK), `readOnly` par défaut, masqué sur les forms par défaut, `Copyable` (réutiliser `CopyableFieldTrait`).

**Contraintes :** chaque field = classe finale étendant `AbstractField`, setters fluents `with*` ([[feedback_twig_setter_naming]]), template(s) dans `templates/fields/`, tests unitaires + rendu fonctionnel, entrée dans `docs/fields.md`, démo sur une resource existante (`getShowcasedFeatures()` + case `ShowcaseFeature` si pertinent). À la livraison, **mettre à jour la matrice de `ComparisonPage`** (BKL-251) : cellules « Types fournis » des deux colonnes.

**Dépend de :** aucune.

### BKL-253 - [feature/P2] Alignement EA5 — fields Intl (Country, Currency, Language, Locale, Timezone)

**Statut : ✅ Livré (2026-07-08, PR #297)** — 5 fields Intl + `symfony/intl` en dépendance explicite + démo SettingsResource. Matrice ComparisonPage à mettre à jour par l'orchestrateur (ligne Fields). — Issu de la matrice BKL-251. Famille des fields adossés au composant `symfony/intl` (EasyAdmin les fournit tous les cinq).

**Comportement attendu :**

1. `CountryField` — choix parmi `Countries::getNames(locale courante)` ; rendu liste/show : nom localisé + drapeau emoji optionnel `withFlag(bool)`.
2. `CurrencyField` — `Currencies::getNames()` ; rendu : code ISO ou nom localisé (`withDisplayFormat('code'|'name'|'symbol')`).
3. `LanguageField` — `Languages::getNames()`.
4. `LocaleField` — `Locales::getNames()`.
5. `TimezoneField` — `TimezoneType` Symfony, groupé par continent.

**Contraintes :** base commune = `ChoiceField` (étendre ou composer — trancher à l'architecture) ; `symfony/intl` en dépendance **explicite** de `composer.json` (vérifier s'il est déjà transitif) ; labels rendus dans la locale de l'admin courant ; recherche/filtre compatibles (valeur stockée = code ISO). Tests unitaires + fonctionnels, `docs/fields.md`, démo (ex. `EmployeeResource` ou `SettingsResource`). Mettre à jour la matrice `ComparisonPage` à la livraison.

**Dépend de :** aucune (parallélisable avec BKL-252).

### BKL-254 - [feature/P3] Alignement EA5 — fields riches (CodeEditor, Avatar, Array)

**Statut : ✅ Livré (2026-07-08, PR #299)** — CodeEditorField (CodeMirror 6 via importmap, packages `@codemirror/*` individuels), AvatarField (repli initiales), ArrayField (réutilise RepeaterType). Matrice ComparisonPage à mettre à jour par l'orchestrateur (ligne Fields). — Issu de la matrice BKL-251. Famille « riche » : chaque field demande soit une lib JS, soit une vraie décision UX.

**Comportement attendu :**

1. `CodeEditorField` — édition de code avec coloration syntaxique. Approche : CodeMirror 6 via importmap + contrôleur Stimulus **lazy** (`stimulusFetch: 'lazy'`), langages configurables `withLanguage(string)`, thème clair/sombre suivant le dark mode admin. ⚠️ passer par le skill `/symfony-ux` et respecter la dette [[project_ux_compliance_debt]] (pas de nouvelle dérive).
2. `AvatarField` — variante d'`ImageField` : rendu rond en liste/show, taille configurable, fallback initiales (à partir d'un champ nom configurable) quand pas d'image.
3. `ArrayField` — édition d'un tableau de scalaires (lignes ajout/suppression, contrôleur Stimulus existant du `RepeaterField` si réutilisable) ; distinct de `KeyValueField` (paires clé/valeur) ; rendu liste : badges ou liste séparée par virgules, tronquée.

**Contraintes :** mêmes exigences que BKL-252 (finale, `with*`, templates, tests, docs, démo, showcase). CodeMirror : vérifier la compatibilité importmap/AssetMapper AVANT de choisir la lib (sinon alternative légère). Mettre à jour la matrice `ComparisonPage` à la livraison.

**Dépend de :** aucune, mais livrer APRÈS BKL-252/253 (priorité aux quick wins).

### BKL-255 - [i18n/P2] Alignement EA5 — locales du bundle au-delà de EN/FR

**Statut : ✅ Livré (2026-07-08, PR #293)** — 6 locales (de, es, it, pt, nl, pl) + test de parité des clés. Matrice ComparisonPage à mettre à jour par l'orchestrateur (ligne i18n). — Issu de la matrice BKL-251 (ligne « i18n », avantage EasyAdmin : ~20+ locales communautaires vs 2). Le domaine `LumineAdminBundle` n'existe qu'en `en` et `fr` (`translations/LumineAdminBundle.{en,fr}.yaml`).

**Comportement attendu :**

1. Ajouter au minimum **6 locales** : `de`, `es`, `it`, `pt`, `nl`, `pl` (traduction du fichier `en` complet, ~même volume que les 8,3 K existants).
2. Test unitaire de parité des clés : chaque locale expose exactement le même arbre de clés que `en` (échec explicite si une clé manque/diverge) — protège les ajouts futurs.
3. `docs/configuration.md` : documenter la liste des locales fournies et comment contribuer une locale.

**Contraintes :** traduction automatique acceptable en première passe MAIS relecture des termes métier admin (« record », « soft delete », « bulk »…) pour rester idiomatique ; pluriels ICU préservés ; apostrophes en guillemets doubles YAML ([[feedback_yaml_single_quote_apostrophe]] vaut pour toutes les langues à apostrophe). La démo (`app/translations/messages.*`) n'est PAS dans le périmètre (elle reste EN/FR). Mettre à jour la matrice `ComparisonPage` à la livraison (ligne i18n : avantage easyadmin → tie selon le nombre atteint).

**Dépend de :** aucune.

### BKL-256 - [feature/P3] Alignement EA5 — form theme admin pour formulaires Symfony arbitraires

**Statut : ✅ Livré (2026-07-08, PR #296)** — Form theme public `@LumineAdmin/form_theme.html.twig` + page démo contact-form + doc. Matrice ComparisonPage à mettre à jour par l'orchestrateur (ligne Config/Pages). — Issu de la matrice BKL-251. EasyAdmin 5.0.14 permet de rendre n'importe quel formulaire Symfony avec le design du backend. Lumine a `#[AdminAction]` (BKL-224) pour intégrer une action controller dans le layout, mais un `FormType` Symfony arbitraire rendu dans une telle page n'hérite pas du style admin (inputs Tailwind, labels, erreurs, dark mode).

**Comportement attendu :**

1. Extraire/exposer un **form theme Twig public** `@LumineAdmin/form_theme.html.twig` couvrant les types Symfony courants (text, choice, checkbox, date, file, collection, erreurs, help) avec les classes Tailwind du design system admin (dark mode inclus). Point de départ : le rendu de formulaire existant des pages resource (form theme interne actuel — l'auditer avant, ne pas dupliquer).
2. Documentation `docs/pages.md` : recette « rendre un form Symfony dans une page `#[AdminAction]`/`#[AsAdminPage]` » (`{% form_theme form '@LumineAdmin/form_theme.html.twig' %}` ou config globale `twig.form_themes`).
3. Démo : une page custom de la démo rend un `FormType` non lié à une resource, stylé admin.

**Contraintes :** ne PAS casser le rendu des forms resource existants (si le theme interne est réutilisé, tests de non-régression sur edit/new). Test fonctionnel sur la page démo (classes attendues sur input + label + bloc erreur). Mettre à jour la matrice `ComparisonPage` à la livraison.

**Dépend de :** aucune.

### BKL-257 - [ux/P3] Alignement EA5 — split buttons sur `ActionGroup`

**Statut : ✅ Livré (2026-07-08, PR #295)** — `ActionGroup::withPrimaryAction()`, rendu split button rétrocompatible, démo OrderResource. Matrice ComparisonPage à mettre à jour par l'orchestrateur (ligne Actions). — Issu de la matrice BKL-251. EasyAdmin 5.0 introduit les « split buttons » (bouton principal cliquable + caret ouvrant le dropdown). L'`ActionGroup` Lumine rend uniquement un dropdown complet.

**Comportement attendu :**

1. `ActionGroup::withPrimaryAction(ActionInterface $action)` (ou premier élément promu via `withSplit(bool)`) : l'action principale devient un bouton direct, le reste sous le caret.
2. Template : réutiliser le contrôleur Stimulus dropdown existant ([[feedback_dropdown_keydown_wrapper]]) ; a11y : caret = `aria-haspopup`/`aria-expanded`, bouton principal garde son rôle propre.
3. Démo sur une resource existante + test fonctionnel (bouton principal soumet/naviguer sans ouvrir le dropdown ; caret ouvre le menu).

**Contraintes :** rétrocompatible (sans opt-in, rendu actuel inchangé). Respecter permissions par action existantes ([[feedback_action_group_role_twig]]). Mettre à jour la matrice `ComparisonPage` à la livraison.

**Dépend de :** aucune.

### BKL-258 - [ux/P3] Alignement EA5 — support RTL

**Statut : ✅ Livré (2026-07-08, PR #298)** — Audit `docs/rtl.md` (104 classes / 19 templates), migration 100% vers logical properties Tailwind v4, `dir` toggle via `lumine_admin.rtl_locales`, test fonctionnel. Matrice ComparisonPage à mettre à jour par l'orchestrateur (ligne UX/Thème → tie). — Issu de la matrice BKL-251 (ligne « UX/Thème » : EasyAdmin a le RTL natif). Chantier transverse : tous les templates du bundle utilisent des classes directionnelles physiques.

**Comportement attendu :**

1. **Audit** : inventorier dans `templates/` les classes physiques (`ml-*`, `mr-*`, `pl-*`, `pr-*`, `left-*`, `right-*`, `text-left`, `text-right`, `border-l`, `border-r`, `rounded-l`, `rounded-r`…) → produire la liste chiffrée (ce ticket peut être re-découpé après l'audit si le volume l'exige).
2. **Migration** vers les logical properties Tailwind v4 (`ms-*`, `me-*`, `ps-*`, `pe-*`, `start-*`, `end-*`, `text-start`, `text-end`, `border-s`, `border-e`, `rounded-s`, `rounded-e`).
3. `dir="rtl"` posé sur `<html>` du layout quand la locale admin est RTL (ar, he, fa…) — détection via une liste de locales RTL configurable.
4. Vérification : capture/e2e sur 2-3 pages clés (liste, form, dashboard) en `dir="rtl"` — sidebar, dropdowns, modales et tables ne doivent pas se casser.

**Contraintes :** aucune régression LTR (suite fonctionnelle complète verte) ; la sidebar/transitions Stimulus utilisent des translations X — vérifier les `translate-x` négatifs en RTL. Synergie avec BKL-255 (une locale RTL réelle, ex. `ar`, rendrait la démo testable de bout en bout — optionnel ici). Mettre à jour la matrice `ComparisonPage` à la livraison (ligne UX : tie → à réévaluer).

**Dépend de :** rien de bloquant ; idéalement après BKL-255.

### BKL-251 - [demo/P2] Page de comparaison LumineAdminBundle vs EasyAdminBundle 5 ✅

**Statut : ✅ Livré (2026-07-08)** — `ComparisonPage` (`/admin/comparison`, groupe Configuration, order 11, icône `squares-2x2`) + `comparison.html.twig` + traductions EN/FR + `ComparisonPageTest` (suite verte : 2150 tests, 0 échec). URL du dashboard widgets générée via `admin_dashboard_slug` (slug `ecommerce`). — La démo dispose d'une FeaturesPage (BKL-243) qui indexe les capacités du bundle, mais rien ne positionne LumineAdminBundle face à la référence du marché Symfony. Objectif : une **vraie page de comparaison honnête** (les deux colonnes gagnent chacune des lignes) versus **EasyAdminBundle 5.1.0** (dernière version, sortie 2026-06-20).

**Comportement attendu :**

1. **Nouvelle page statique** `ComparisonPage` (`app/src/Admin/ComparisonPage.php`) suivant exactement le pattern de `FeaturesPage` (BKL-243) :
   - `#[AsAdminPage(route: '/comparison', title: 'page.comparison.title', label: 'page.comparison.label', icon: 'scale', group: 'nav.group.configuration', order: ...)]` — placée juste après la FeaturesPage dans le groupe Configuration.
   - Route auto-générée `admin_page_comparison` → `/admin/comparison` (aucun routing manuel, `AdminRouteLoader` s'en charge).
   - Les données de comparaison vivent dans `getContext()` sous forme de structure PHP typée (liste de catégories → liste de lignes `{aspect, lumine, easyadmin, advantage}`), labels via clés i18n. `advantage` ∈ `lumine|easyadmin|tie` pour le rendu visuel.
2. **Template** `app/templates/admin/comparison.html.twig` (`{% extends '@LumineAdmin/layout.html.twig' %}`) :
   - En-tête : positionnement (« LumineAdminBundle vs EasyAdminBundle 5.1 »), date de la comparaison et versions comparées affichées (EasyAdmin 5.1.0 — juin 2026), lien vers <https://github.com/EasyCorp/EasyAdminBundle>.
   - Une table par catégorie (voir matrice ci-dessous), 3 colonnes : Aspect / LumineAdminBundle / EasyAdminBundle 5, avec badge visuel sur la colonne avantagée (✓ vert des deux côtés quand `tie`). Dark mode Tailwind respecté (classes `dark:` comme `features.html.twig`).
   - Encart final honnête « Quand choisir EasyAdmin ? » (maturité, écosystème, communauté) et « Quand choisir Lumine ? ».
   - Liens croisés : chaque ligne où Lumine a une démo pointe vers la resource/dashboard de démo (réutiliser les URLs connues : `/admin/product`, `/admin/order`, dashboards, etc.) — au minimum pour les lignes différenciantes (wizard, relation manager, widgets, import/export, soft delete, recherche globale).
3. **Traductions** EN + FR (`app/translations/messages.{en,fr}.yaml`) : `page.comparison.title`, `page.comparison.label`, intro, libellés de catégories/lignes/notes. Apostrophes FR → guillemets doubles YAML.
4. **Test fonctionnel** `tests/Functional/ComparisonPageTest.php` (WebTestCase, pattern `ShopClusterPageTest`) : page 200 en admin, 302 anonyme, `h1` attendu, présence des tables de catégories (ancres/ids), présence d'au moins un badge « avantage » de chaque type, lien vers le repo EasyAdmin.

**Matrice de comparaison à embarquer (données vérifiées le 2026-07-08 — sources : doc officielle EasyAdmin 5.x sur symfony.com, annonce EasyAdmin 5.0 de J. Eguiluz, releases GitHub v5.0.0→v5.1.0) :**

| Catégorie | Aspect | LumineAdminBundle | EasyAdminBundle 5.1 | Avantage |
|---|---|---|---|---|
| Prérequis & stack | PHP / Symfony | PHP 8.3+, Symfony 7.x | PHP 8.2+, Symfony 6.4/7.x/8.x | easyadmin (couverture versions) |
| Prérequis & stack | Couche données | ORM-agnostique (`DataProviderInterface`, DEC-017) — Doctrine ORM optionnel, démo DTO météo sans Doctrine | Doctrine ORM uniquement (ODM non supporté) | lumine |
| Prérequis & stack | Frontend | Tailwind CSS v4, Symfony UX LiveComponent + Stimulus, Chart.js | Bootstrap 5, Twig Components, RTL natif | tie (Tailwind/UX moderne vs RTL + maturité) |
| Configuration | Déclaration | Attributs `#[AsAdminResource]` / `#[AsDashboard]` / `#[AsAdminPage]`, auto-discovery + registres | CRUD controllers hérités (`configureFields()` etc.), `#[AdminDashboard]`, pretty URLs | tie |
| Configuration | Pages custom | `#[AsAdminPage]` (sidebar auto) + `#[AdminAction]` + cluster landing pages | `#[AdminRoute]` (nouveauté 5.0) intègre tout contrôleur Symfony dans le layout | tie |
| Fields | Types fournis | 27 types dont différenciants : `BuilderField` (page builder), `RepeaterField`, `KeyValueField`, `TagsField`, `RangeField`, `MediaField`, `EnumField` natif | ~30 types dont différenciants : `CountryField`, `CurrencyField`, `LanguageField`, `LocaleField`, `TimezoneField`, `PercentField`, `CodeEditorField`, `AvatarField`, `ArrayField` | tie (périmètres différents — l'annoncer tel quel) |
| Fields | Capacités transverses | Traits : copyable, groupable (lignes), réactif (`ReactiveFieldTrait`), résumable (`TableSummary`), stacked columns, visibilité conditionnelle `hideWhen/showWhen` | Visibilité par page (`hideOnIndex`, `onlyOnDetail`…), configurators | lumine |
| Formulaires | Layouts | `Section`, `Tabs` (persistance hash), **`Wizard` multi-étapes avec validation progressive** | Tabs, columns, fieldsets, rows (grille Bootstrap) — pas de wizard | lumine |
| Listes | Tableaux | Table tabs, groupes de lignes, colonnes toggleables, résumés de colonnes, réordonnancement drag & drop, polling | Tri multi-colonnes, pagination classique | lumine |
| Filtres | Types & rendu | 8 filtres + `QueryBuilderFilter` custom, 3 layouts (`Inline`, `CollapsiblePanel`, `AboveContent`), état URL via LiveComponent | Filtres prêts à l'emploi (texte, bool, date, num, entité) + filtres custom, y c. propriétés non mappées | tie |
| Actions | Palette | 17 types : CRUD, bulk custom, `ModalAction` (formulaire en modale), `ReplicateAction`, `ActionGroup`, force delete | CRUD, custom, batch ; 5.0 : groupes en dropdown, split buttons, messages de confirmation custom | lumine |
| Import/Export | Natif | Export CSV natif + XLSX (phpspreadsheet optionnel, protection injection CSV), `ImportAction` CSV avec mapping | Rien en natif — bundles tiers/extensions requis | lumine |
| Détail (show) | Infolist | 10 types d'entries (`BadgeEntry`, `TableEntry`, `RepeatableEntry`, `KeyValueEntry`…), sections collapsibles | Page detail = mêmes fields en lecture seule | lumine |
| Relations | Gestion | `RelationField`, `OneToManyField` inline, **`RelationManager`** (CRUD complet de la relation depuis la fiche, contrôle ownership) | `AssociationField` (+ autocomplete configurable en 5.0), `CollectionField` — pas de relation manager | lumine |
| Dashboards | Widgets | Widgets natifs : stats cards (tendance), Line/Bar/Pie (Chart.js), tableaux, widgets service-aware (DI), **filtres de dashboard partagés**, multi-dashboards par domaine | Multi-dashboards supportés, mais aucun widget natif — contenu du dashboard à templater soi-même (chart.js à intégrer manuellement) | lumine |
| Recherche | Portée | Live search par resource (debounce) + **recherche globale cross-resources** (soft-delete aware) | Recherche par CRUD (multi-champs, y c. relations) — pas de recherche globale native | lumine |
| Sécurité | Permissions | `guard_role` global, hooks resource + record-level (`canEditRecord`…), rôle par action, voters Symfony | Permissions menu/action/field/entité + voters custom — granularité équivalente | tie |
| Cycle de vie | Soft delete | Natif : `SoftDeletableInterface` (ou duck-typing `deletedAt`), corbeille, restore, force delete | Absent — à implémenter soi-même (events Doctrine) | lumine |
| UX | Thème | Dark mode (persistance localStorage), a11y travaillée (ARIA, inert, prefers-reduced-motion) | Dark mode natif, RTL natif, personnalisation via variables CSS | tie |
| i18n | Langues UI | EN + FR fournis | ~20+ locales fournies par la communauté | easyadmin |
| Écosystème | Maturité | Bundle récent, démo exhaustive, mais communauté naissante | Référence de facto depuis 2015, dizaines de milliers de projets, doc symfony.com, releases sécurité régulières | easyadmin |
| Tests | Outillage | WebTestCase + suite fonctionnelle/unitaire, Vitest pour les contrôleurs Stimulus | Utilitaires de test dédiés + assertions fournies par le bundle | tie |

**Contraintes :**
- Honnêteté : conserver les lignes où EasyAdmin gagne (versions supportées, i18n, RTL, maturité/écosystème) — pas une page marketing à sens unique.
- Aucune modification du bundle (`src/`) : uniquement l'app démo + tests.
- `getShowcasedFeatures()` non requis (la page n'est pas une resource) mais la page doit apparaître dans la sidebar, groupe Configuration.

**Dépend de :** BKL-243 (pattern FeaturesPage, livré).

### BKL-250 - [demo/P3] Fixtures démo évolutives : dates relatives + catalogue produits étoffé ✅

**Statut : ✅ Livré (2026-07-06, PR #291)** — Suite de l'état des lieux post-vitrine : les dashboards restaient représentatifs *au moment de l'écriture des fixtures* mais se dégradaient avec le temps (dernière commande figée au 2026-04-01, embauche la plus récente en 2023), et le catalogue de 7 produits restait mince face à la démo Filament.

**Comportement livré :**

1. **Dates relatives partout** (`app/src/DataFixtures/AppFixtures.php`) — deux helpers privés :
   - `monthsAgo(int $months, int $day)` — ancré sur le 1er du mois courant (pas de débordement fin de mois) ; utilisé pour les `publishedAt` des 24 articles (12 mois glissants → le LineChart `articles_by_month` est toujours plein) et les dates des enregistrements soft-deleted.
   - `daysFromToday(int $offset)` — commandes (23, réparties sur 8 mois glissants jusqu'à J-1, statuts cohérents avec l'âge : ancien = Delivered, récent = Pending), congés (passé = Approved/Rejected, futur = Pending), `deletedAt`.
   - Embauches : chaînes relatives (`'-6 weeks'` … `'-10 years -2 months'`) → le widget `RecentHiresWidget` montre toujours des embauches fraîches.
2. **Contenus intemporels** — titres/slugs/keywords saisonniers dé-datés (« Black Friday 2025 » → « Ventes flash », « Noël 2025 » → « Idées cadeaux high-tech », etc.) pour rester cohérents avec des dates glissantes.
3. **Catalogue étoffé** — 7 → 24 produits, 3 → 5 catégories (+ `Stockage`, `Mobilité`), 4 produits remisés via `applyDiscount()` (contrainte `ProductDiscountFixtureTest` : « Webcam HD 1080p » -20% et « Casque audio » -15% préservés), mix in/out of stock (3 hors stock). Commandes réparties sur les 24 produits.

**Contraintes vérifiées :** noms attendus par `ProductDiscountFixtureTest` et par les specs e2e (`globalSearch` cherche « hub » et « alice ») préservés ; aucun produit nommé exactement « Laptop Pro » (collision avec `AdminControllerTest`).

**Dépend de :** aucune.

### BKL-285 - [bug/P1] Inline create : le bouton « + » est hors du scope Stimulus du contrôleur `lumine-inline-create` (fonctionnalité morte en UI)

**Statut : ✅ Livré et mergé — PR marilenaRM/lumine-admin-bundle#24 fusionnée le 2026-09-02 (`cd96f90`, branche `fix/bkl-285-inline-create-stimulus-scope`).** Le ticket avait été tenu `⏳` jusqu'à la fusion, conformément à l'erreur requalifiée sur BKL-286 le 2026-09-01 ; la fusion constatée le lève. 
**Critère d'acceptation 3 — vérifié, les 4 specs passent (2026-09-02).** La suite Playwright de `lumine-admin-app` a été exécutée contre ce correctif, sur une stack compose isolée montant ce worktree à la place du checkout principal. Résultat sur l'ensemble de la suite : **378 passés / 3 échecs / 4 skipped** (référence BKL-287 : 371 / 10 / 4). Les 4 échecs `inlineCreate` ont disparu ; les 3 restants sont attribués et étrangers à ce ticket — `employee.spec.ts` ×2 sur **BKL-291** (contexte d'erreur : `This value should be greater than 0.`, le garde `if (await salaryInput.isVisible())` de la spec sautant un champ masqué par `setPermission('ROLE_HR')`) et `notifications.spec.ts` ×1 sur **BKL-294**.

**Cette exécution a révélé un troisième défaut, corrigé ici.** Le correctif de scope appelait `selectFromInlineCreate()` pour la première fois, et cette méthode ne fonctionnait pas : `RelationField` rend un `EntityType`, donc la cible `hidden` de `lumine-autocomplete` est un `<select>` ne portant que les options rendues par le serveur, et `#sync()` affectait `select.value = id` — un no-op silencieux en DOM quand l'`<option>` n'existe pas, ce qui est toujours le cas d'une entité créée après le chargement de la page. Preuve en base avant correction : catégorie `Persist-Cat-…` créée, produit enregistré avec `category_id` **NULL**. Du point de vue utilisateur c'était une perte de données silencieuse — le champ paraissait rempli, la relation disparaissait à l'enregistrement. La branche `multiple` était cassée indépendamment de l'inline create : `select.value = JSON.stringify(ids)` sur un `<select multiple>` ne correspond à aucune valeur d'option, donc **la sélection multiple d'entités existantes était elle aussi silencieusement perdue**. Les deux sont corrigés par `#syncSelect()`/`#ensureOption()`.

**Deux specs donnaient une fausse assurance.** `…have it auto-selected` et `…appear as a pill` passaient déjà avant ce correctif de persistance : elles n'assertent que l'UI visible (l'input et la pastille), jamais la valeur soumise. Seule `full flow: … is persisted` disait la vérité.

**Une correction d'une ligne reste à fusionner côté app** (branche `fix/bkl-285-inline-create-spec-locator` sur `lumine-admin-app`) : `full flow` assertait `page.locator('main').getByText(categoryName).first()`, qui résout d'abord l'`<option>` d'un `<select>` `sr-only` — masqué en permanence — avant la cellule visible du tableau. La ligne du produit est correctement rendue (`cell "Persist-Cat-…"` dans l'instantané Playwright) et la relation est bien persistée ; l'assertion vise la cellule désormais. Sans elle, la spec reste rouge pour une raison qui n'a rien à voir avec le produit.

**Constat vérifié dans le code et par exécution réelle (2026-08-31, triage de la suite Playwright de l'app de démo).** La fonctionnalité « inline create » (créer une entité liée à la volée depuis un `RelationField` configuré `withAllowCreate()`) était **totalement non fonctionnelle côté navigateur** : cliquer sur le bouton « + » à côté d'un champ d'autocomplétion ne produisait aucun effet.

**Cause racine.** Le contrôleur est déclaré sur un élément qui ne contient pas ses déclencheurs :

- `templates/components/InlineCreateModal.html.twig:2` déclare `<div data-controller="lumine-inline-create" ...>`. Ce composant est rendu par `templates/layout.html.twig` en fin de `<body>` : le `<div>` est donc un **enfant direct de `<body>`**, et son scope DOM se limite à la modale elle-même.
- `templates/components/FieldRow.html.twig:434` et `:455` rendent le déclencheur `<button data-action="click->lumine-inline-create#open" data-lumine-inline-create-resource-slug-param="...">` **à l'intérieur du `<form>`**, donc en dehors du `<div>` porteur du `data-controller`.

Stimulus ne lie une `data-action` que si l'élément est dans le scope d'un élément portant le `data-controller` correspondant. Les boutons étant hors scope, **l'action n'est jamais liée** et le clic est silencieusement ignoré.

**Preuve d'exécution** (Chromium, app de démo, `/admin/product/new`) :

- `document.querySelector('[data-controller~="lumine-inline-create"]').contains(button)` → **`false`** pour les deux boutons présents (slugs `category` et `tag`).
- Après clic : l'attribut `open` du `<dialog>` reste `null`, `isVisible()` reste `false`, et **aucune requête HTTP** n'est émise vers `/admin/inline-create/*`.
- Ce n'est **pas** une course au lazy-loading Stimulus : le contrôleur se connecte bien (console `lumine-inline-create #lazy:loaded` puis `#initialize` puis `#connect`), et le comportement est identique après une attente de 4 s **et** après un second clic.

**Contraste révélateur :** les trois autres contrôleurs de modale (`lumine-modal-action`, `lumine-confirm-modal`, `lumine-modal-crud`) sont déclarés sur `<body>` (`templates/layout.html.twig:34`), ce qui met tout le document dans leur scope et fait fonctionner leurs déclencheurs où qu'ils soient. `lumine-inline-create` est le seul à ne pas l'être — l'incohérence est la source du bug.

**Antériorité :** le bug **précède** la migration TwigComponent des modales (BKL-283). Le commit `c6cbec6` s'est borné à renommer `_inline_create_modal.html.twig` → `InlineCreateModal.html.twig` (+4 lignes) ; le `<div data-controller>` existait déjà sous cette forme. À traiter comme un bug de fond, pas comme une régression de BKL-283.

**Comportement attendu :**

1. Mettre les déclencheurs dans le scope du contrôleur. Piste la plus cohérente avec l'existant : ajouter `lumine-inline-create` à la liste `data-controller` de `<body>` dans `templates/layout.html.twig:34`, en y déplaçant les `data-lumine-inline-create-*-value` / `-class` actuellement portées par le `<div>` du composant. Alternative si l'on veut éviter d'alourdir `<body>` : conserver le contrôleur sur un wrapper mais l'ouvrir via un événement (`window` custom event) émis par le bouton.
2. Vérifier au passage `data-lumine-inline-create-base-url-value="{{ path('admin_inline_create_form', {resourceSlug: 'PLACEHOLDER'}) }}"` (`InlineCreateModal.html.twig:3`) : le littéral `PLACEHOLDER` est substitué côté JS à partir du `resource-slug-param` du bouton — s'en assurer une fois le scope corrigé.
3. **Test de non-régression e2e obligatoire** : les 4 specs `e2e/tests/inlineCreate.spec.ts` (`inline create modal opens when clicking the + button`, `create a new category on the fly and have it auto-selected`, `create a new tag on the fly and have it appear as a pill`, `full flow: product with inline-created category is persisted`) doivent passer sans `test.skip()`. Elles échouent aujourd'hui et sont le seul garde-fou de la feature.

**Note sur les specs :** ces 4 tests utilisaient un sélecteur ambigu `dialog[aria-modal="true"]` qui résout 4 éléments (les 4 modales du layout) et échouait donc en *strict mode violation*, **masquant** le vrai symptôme. Le sélecteur a été resserré en `dialog[data-lumine-inline-create-target="dialog"]` côté app de démo ; les tests échouent désormais avec le message exact (« dialog jamais visible »), ce qui est le signal correct tant que ce ticket n'est pas livré.

**Livré (2026-09-02)** — implémentation :

1. **Racine du défaut et parcours pris.** Le contrôleur `lumine-inline-create` est maintenant déclaré sur `<body>` dans `templates/layout.html.twig`, cohérent avec les trois autres contrôleurs modaux (`lumine-modal-action`, `lumine-confirm-modal`, `lumine-modal-crud`). Ses huit attributs `data-lumine-inline-create-*-value` / `-class` ont été déplacés de `InlineCreateModal.html.twig` vers le `<body>` de `layout.html.twig`. Le composant `InlineCreateModal` se réduit à un élément `<dialog>` racine avec `{{ attributes.defaults({class: ...}) }}`, miroir de `ModalCrudModal.html.twig`.

2. **Deuxième défaut latent corrigé en même temps.** Le contrôleur déclarait une outlet `lumine-autocomplete` que aucun template ne wirait jamais — l'auto-sélection post-création n'a donc **jamais fonctionné** depuis l'arrivée de la feature. L'outlet a été supprimé et remplacé par du routage basé sur l'ouvreur : `open(event)` enregistre le champ propriétaire via `event.currentTarget.closest('[data-reactive-wrapper]').querySelector('[data-controller~="lumine-autocomplete"]')`, et `handleSuccess` résout ce contrôleur avec `this.application.getControllerForElementAndIdentifier(...)` avant d'appeler `selectFromInlineCreate`. Cette stratégie évite le piège singulier des outlets — un formulaire avec deux champs inline-create visant la même modale verrait une outlet unique retourner le premier match en DOM, créant une redirection vers le mauvais champ ; le routage opener-based rend la sélection correcte pour chaque champ. Enregistré en **DEC-020**.

3. **Couverture regression.** `tests/js/lumine_inline_create_controller.test.js` (le trigger hors du `<dialog>` ouvre la modale ; le succès route vers le second champ et non le premier ; un ouvreur sans autocomplete est sûr) + `tests/Functional/InlineCreateScopeTest.php` (containment des deux triggers sur `/admin/product/new`, élément scope unique, dialogue target, attribut PLACEHOLDER). PHPUnit **2602 tests / 0 failures / 0 errors**, PHPStan clean, Vitest **244**.

4. **Critère d'acceptation 3 (e2e) non vérifié par cette livraison.** Les 4 specs Playwright de `e2e/tests/inlineCreate.spec.ts` vivent dans le dépôt `lumine-admin-app` et ne peuvent pas être exécutées depuis le bundle. La suite E2E complète de l'app doit être relancée là-bas contre un checkout contenant ce fix pour que le critère soit réputé satisfait. La livraison du bundle repose donc sur les deux suites de tests locales (Vitest + fonctionnel HTTP), qui valident que le scope est correct et que l'ouverture fonctionne ; l'absence de requête HTTP en succès et la navigation vers l'enregistrement créé seront validés par les specs Playwright une fois l'app mise à jour.

**Portée :** bundle. **Dépend de :** aucune.

### BKL-286 - [demo/P3] `EmployeeResource` annonce `ShowcaseFeature::FormTabs` mais rend des `Section` (badge vitrine mensonger)

**Constat vérifié dans le code et par rendu HTML réel (2026-08-31, triage de la suite Playwright).** `src/Admin/EmployeeResource.php` (app de démo) déclare `ShowcaseFeature::FormTabs` dans `getShowcasedFeatures()` (ligne 44), et le badge **« Form tabs » est effectivement rendu** sur `/admin/employee`. Or `configureFields()` (lignes 53-88) n'utilise que `Section::make('employee.section.contact')` et `Section::make('employee.section.employment')` : le formulaire `/admin/employee/new` contient **zéro élément `role="tab"`** (vérifié par comptage sur le HTML servi).

La démo annonce donc une fonctionnalité qu'elle ne démontre pas — exactement le contraire de son objet.

**Éléments pour trancher :**

- `Tabs::make()` / `Tab` existent bien dans le bundle (`src/Field/Tabs.php`, `src/Field/Tab.php`) et sont utilisés par `UserResource.php:82` et `ArticleResource.php:95`, tous deux également porteurs de `ShowcaseFeature::FormTabs`. La couverture « form tabs » de la vitrine est donc **déjà assurée** par deux autres resources.
- Les 5 specs `e2e/tests/employee.spec.ts` en échec (`:9` create form renders tabs, `:116` renders Profile and Employment tabs, `:122` create employee…, `:182` show page department in Employment tab, `:233` delete employee…) attendent des onglets nommés **« Profile »** et **« Employment »**. Or aucune clé `employee.tab.*` n'existe dans `translations/` ; la seule clé `*.tab.profile` est `user.tab.profile` (donc `UserResource`). Les sections d'Employee sont libellées « Contact details » / « Employment ».
- `:122` et `:233` échouent en *timeout 30 s* et non en assertion : elles cliquent `getByRole('tab', {name: /employment/i})` qui n'existe pas.

**Deux lectures possibles — décision maintainer requise :**

1. **La vitrine a raison** : `EmployeeResource` a perdu son enveloppe `Tabs` lors d'un refactor et doit la retrouver (onglets « Contact details » / « Employment », en réutilisant les clés `employee.section.*` existantes ou en introduisant des `employee.tab.*`). Les 5 specs redeviennent pertinentes, mais celle attendant `/profile/i` doit être réalignée sur le libellé réel.
2. **Les `Section` sont le design voulu** : retirer `ShowcaseFeature::FormTabs` de `getShowcasedFeatures()` (la feature restant démontrée par User et Article) et réécrire les 5 specs pour asserter des sections (`Contact details` / `Employment`) au lieu d'onglets.

L'option 2 est la moins invasive et n'appauvrit pas la vitrine (couverture `FormTabs` déjà doublée) ; l'option 1 restaure une démo plus riche pour la resource la plus « métier » de l'app. À arbitrer avant implémentation — les specs ne doivent **pas** être réécrites tant que le choix n'est pas fait, au risque de figer le mauvais comportement.

**Portée :** app de démo (`lumine-admin-app`), + éventuellement `translations/messages.{en,fr}.yaml`. **Dépend de :** aucune.

**Statut : ✅ Livré et mergé — PR marilenaRM/lumine-admin-app#4 fusionnée le 2026-09-01 (`774919b`, branche `feat/bkl-286-employee-form-tabs`).** Le `⏳` posé lors de la requalification du 2026-09-01 est levé ; les 2 specs `employee` encore rouges relèvent de BKL-291, pas de ce ticket.

> **Correction du 2026-09-01 :** cette entrée a été marquée « ✅ Livré » le 2026-08-31 alors que la PR #4 **n'a jamais été mergée**. Vérifié : `gh pr view 4` renvoie `"state":"OPEN"`, et `origin/main` de l'app rend toujours `Section::make('employee.section.contact')` — pas un seul `role="tab"`. Le badge vitrine « Form tabs » est donc **toujours mensonger en production**, c'est-à-dire que le défaut décrit par ce ticket n'est pas corrigé. Le travail lui-même est fait et revu ; il ne manque que le merge. Le ✅ a été posé sur l'ouverture de la PR et non sur son atterrissage — confusion à ne pas reproduire, elle a fait disparaître un ticket ouvert des compteurs pendant une journée.
>
> La branche a été **rebasée sur `main` le 2026-09-01** (`1f0a435` → `11e63d4`, rebase propre, 5 commits, apport inchangé à 4 fichiers +19/−25). Elle était restée en arrière du merge de la PR #5, ce qui la faisait apparaître à 17 fichiers dans un diff de pointes — artefact d'un diff *two-dot*, et non un risque d'écrasement : son périmètre réel n'a toujours été que `EmployeeResource.php`, `employee.spec.ts` et les deux catalogues. `employee.spec.ts` était le seul fichier touché des deux côtés ; après rebase, l'attente des marqueurs `data-lumine-dirty-form-ready` / `data-lumine-form-guard-ready` posée par BKL-287 précède bien le clic sur l'onglet puis la saisie, et la garde `if (await profileTab.isVisible())` reste supprimée au profit d'une assertion franche.

**Arbitrage rendu le 2026-08-31 : option 1.** La vitrine avait raison — `EmployeeResource` retrouve son enveloppe `Tabs` ; le badge « Form tabs » n'est pas retiré.

Livré côté app de démo :

- `src/Admin/EmployeeResource.php` — les deux blocs `Section::make(...)` de `configureFields()` remplacés par `Tabs::make()->tab('employee.tab.contact', [...])->tab('employee.tab.employment', [...])`. Équivalence champ à champ vérifiée contre `main`, `setPermission(new Expression(...))` sur `hireDate` et `setPermission('ROLE_HR')` sur `salary` compris : aucune permission perdue.
- `translations/messages.{en,fr}.yaml` — nouvelles clés `employee.tab.contact` (« Contact details » / « Coordonnées ») et `employee.tab.employment` (« Employment » / « Emploi »). Les clés de titre `employee.section.contact` / `employee.section.employment`, devenues orphelines, sont supprimées ; les clés `*_description` sont **conservées** volontairement (cf. BKL-292).
- `e2e/tests/employee.spec.ts` — assertions `/profile/i` réalignées sur `/contact/i` (« Profile » est un libellé de `UserResource`), et retrait du garde `if (await tab.isVisible())` de la spec d'édition, qui restait vert même si le formulaire régressait vers une mise en page sans onglet — c'est-à-dire précisément le défaut objet de cette US.

**Piège à connaître, vérifié dans le bundle :** `FormSectionBuilder::buildSections()` (`src/Field/FormSectionBuilder.php:78-95`) ne conserve un item trouvé dans un `Tab` que s'il est un `Callout` ou satisfait un filtre exigeant `$field instanceof FieldInterface`. `Section` implémente `FieldOrSectionInterface` mais **pas** `FieldInterface` : une `Section` imbriquée dans un `Tab` est silencieusement écartée et le panneau se rend vide, sans erreur. Les champs doivent donc être **aplatis** dans l'onglet.

**Effet de bord favorable :** la page show gagne ses onglets **sans aucune modification de template** — `EmployeeResource` n'a pas de `configureInfolist()` et retombe donc sur `configureFields()`, que `resource/show.html.twig` rend déjà via sa branche `item.type == 'tabs'`. Vérifié par inspection du DOM sur les trois pages (new, edit, show), et non déduit du code.

**Résultat honnête : 3 des 5 specs listées sont vertes** (`:9`, `:116`, `:182`). Les 2 restantes (`:122`, `:233`) demeurent rouges pour une cause **préexistante et étrangère aux onglets**, reproduite à l'identique sur `main` et requalifiée sous **BKL-291**. Exécution ciblée `employee.spec.ts` : 22 passées / 2 échouées.

**Perte cosmétique connue et acceptée :** la conversion perd `withColumns(2)` et les deux descriptions de section, `Tab` n'exposant ni l'un ni l'autre — suivi sous **BKL-292**.

### BKL-287 - [debt/P3] Fragilités de la suite E2E : ids en dur dépendants des séquences, et course au lazy-loading Stimulus sur `dirty-form` ✅

**Statut : ✅ Livré (2026-09-01, sur les deux dépôts — app `marilenaRM/lumine-admin-app` PR #5 mergée en `0c8d580`, bundle `marilenaRM/lumine-admin-bundle` PR #20 mergée en `c2e7a12`, branche `fix/bkl-287-dirty-form-ready-marker`)** — les quatre points sont traités, mais deux d'entre eux ont démenti le correctif prescrit plus bas : le diagnostic initial était incomplet sur le volet 2, et la prémisse inexacte sur une partie du volet 3. Les deux formulations d'origine sont conservées telles quelles ci-dessous, l'écart entre ce qui était prescrit et ce qui s'est avéré étant lui-même l'information utile.

**Volet 1 — ids résolus depuis la liste** (`settings.spec.ts`, `dirtyForm.spec.ts`) : plus aucun id littéral. Preuve décisive obtenue en rechargeant les fixtures **sans drop** — `select id from setting` → `2`, et les cinq specs concernées passent **79/79**, là où l'ancienne spec aurait fait 404 sur `/admin/setting/1`. Le prérequis tacite « la suite exige `make fixtures` » est donc levé, et non simplement documenté.

**Volet 2 — le correctif prescrit (attendre un marqueur de connexion) s'est révélé insuffisant.** Il aurait déplacé la course sans la supprimer, parce que la cause n'était pas le seul lazy-loading : `lumine-form-guard` et `lumine-dirty-form` écrivaient **tous deux** `btn.disabled` sur les mêmes boutons, avec des verdicts opposés (invalide → bloqué / vierge → bloqué). Le dernier chunk connecté écrasait la décision de l'autre, donc l'état initial dépendait de l'ordre d'arrivée. Chaque contrôleur pose désormais un veto `data-lumine-block-*` qui lui appartient, et le bouton reflète leur **union** — activé ⇔ valide **et** modifié. Détection par préfixe dans `assets/submit_blocking.js` : aucun registre à tenir à jour, et aucun moyen pour un contrôleur d'annuler silencieusement le veto d'un autre. Marqueurs et vetos retirés au `disconnect()` **et** au `turbo:before-cache`, sinon Turbo met en cache une page portant un état déjà périmé. Paire sensible **21/21** sur plusieurs runs consécutifs.

**Défaut utilisateur découvert en chemin, non corrigé ici :** l'instantané de `lumine-dirty-form` étant construit à la connexion, une saisie qui la précède y est absorbée et le formulaire se croit vierge. Le marqueur d'attente rend le symptôme invisible en E2E sans rien corriger côté produit — ouvert sous **BKL-293** [bug/P2].

**Volet 3 — les 4 tests de filtres étaient morts deux fois :** panneau replié *et* locators sans correspondance. Ces inputs n'ont **pas** d'attribut `name` — ce sont des champs Live Component liés par `data-model` —, si bien que déplier le panneau seul, comme prescrit ci-dessous, n'aurait réveillé aucune assertion. Nuance qui corrige la prémisse de cette US : `article.spec.ts` n'a pas de panneau repliable du tout (`ArticleResource::getFilterLayout()` → `FilterLayout::AboveContent`, là où `ProductResource` renvoie `FilterLayout::CollapsiblePanel`) ; pour ce fichier, seul le locator était en cause.

**Volet 4 — `baseURL` dérivée de `E2E_BASE_URL` si elle est posée, sinon du projet compose du checkout courant** (`docker compose port nginx 80`, chemin de projet dérivé de l'emplacement du fichier et non de `process.cwd()`, pour rester lié au code sous test même invoqué d'ailleurs), et **refus de démarrer** si la cible ne peut pas être identifiée — plutôt qu'un repli sur 8081, qui est précisément le défaut. `e2e/global-setup.ts` imprime la cible retenue et sa provenance, et vérifie qu'elle répond avant la première spec : l'application réellement exercée est visible dans la sortie du run, au lieu d'être déduite après coup de noms de conteneurs et d'horodatages.

**Suite complète finale : 371 passés / 10 échecs / 4 skipped.** Les 10 échecs sont pré-existants et tous attribués : `employee` ×5 → BKL-286 / **BKL-291**, `inlineCreate` ×4 → **BKL-285**, `notifications.spec.ts:173` → dépendance à l'ordre d'exécution, ouverte sous **BKL-294**.

**Non vérifié, à signaler :** `./bin/agent-check` n'a **jamais** pu être exécuté de la session — le port 5432 était détenu par une autre stack du projet, empêchant la stack du bundle de démarrer. La livraison repose donc sur les tests JS et la suite E2E, sans PHPStan ni PHPUnit. Même classe de défaut que le volet 4, côté pipeline qualité — ouvert sous **BKL-295**.

**Constat établi par exécution répétée de la suite complète (2026-08-31, 4 runs, `workers: 1`, `retries: 0`).** Quatre fragilités indépendantes rendent la suite E2E sensible à l'environnement plutôt qu'au code.

**1. Ids en dur cassés par les séquences PostgreSQL.**

`e2e/tests/settings.spec.ts:4-5` (`/admin/setting/1`) et `e2e/tests/dirtyForm.spec.ts:10,29,59,107` (`/admin/product/1/edit`) codent en dur l'id `1`.

Or `doctrine:fixtures:load` purge **par DELETE** et ne réinitialise pas les séquences. Preuve : après un simple rechargement des fixtures sans drop, l'unique ligne `setting` porte `id = 2` (`select id from setting` → `2`, `setting_id_seq.last_value` → `2`) et `/admin/setting/1` répond **404**. Seul `make fixtures` — qui fait `doctrine:database:drop --force` puis recrée — ramène l'id à `1`.

Conséquence : la suite ne passe que sur une base *droppée*, jamais sur une base simplement re-fixturée. Le mode de rechargement devient un prérequis tacite et non documenté.

**Correctif attendu :** ne plus dépendre d'un id littéral — résoudre l'enregistrement depuis la liste (cliquer la première ligne, ou lire le `href` de l'action « View »/« Edit »), ou exposer un helper e2e qui récupère l'id via l'API d'autocomplétion. À défaut, documenter explicitement que la suite exige `make fixtures` (drop) et non `doctrine:fixtures:load`.

**2. Course au lazy-loading sur les contrôleurs `lumine-dirty-form` / `lumine-form-guard`.**

Trois specs partagent une assertion identique — `expect(page.locator('[data-lumine-dirty-form-target="submit"]').first()).toBeDisabled()` — et échouent de façon **intermittente**, toutes avec `Received: enabled` et un bouton portant encore `aria-disabled="false"` :

- `e2e/tests/dirtyForm.spec.ts:9` — *Edit form — submit buttons are disabled on initial load*
- `e2e/tests/dirtyForm.spec.ts:106` — *Edit form — file-only change does not enable submit buttons*
- `e2e/tests/user.spec.ts:125` — *edit form — submit buttons are disabled on initial load (dirty-form)*

Observations : sur 4 exécutions complètes, ce trio est passé intégralement 2 fois, `:106` seul a échoué 1 fois, et les 3 ont échoué ensemble 1 fois. **Relancés isolément, les 3 passent systématiquement** (vérifié). Les contrôleurs concernés sont marqués `stimulusFetch: 'lazy'` (cf. BKL-281) : tant que le chunk n'est pas chargé et connecté, le bouton reste `enabled`, et l'assertion peut gagner la course selon la charge machine.

**Correctif attendu :** faire attendre aux specs la connexion effective du contrôleur avant d'asserter (p. ex. `await expect(page.locator('form[data-controller~="lumine-dirty-form"]')).toHaveAttribute(...)` sur un marqueur posé au `connect()`, ou exposer un attribut `data-lumine-dirty-form-ready` côté bundle). Poser un `waitForTimeout` arbitraire est à proscrire : cela déplace la course sans la supprimer. Si le marqueur doit venir du bundle, ce point est à traiter côté bundle et non côté app.

**Note de périmètre :** ces fragilités **ne sont pas** la cause des 23 échecs stables triés le 2026-08-31 (ceux-ci relèvent de BKL-285, BKL-286 et de specs devenues obsolètes, corrigées côté app). Elles expliquent en revanche les écarts de résultat observés d'un environnement à l'autre, et notamment pourquoi `e2e/tests/notifications.spec.ts` a pu échouer sur une machine et passer 4/4 sur une autre sans changement de code.

**3. Tests de filtres vacants (faux verts).**

Corollaire du panneau de filtres livré replié (`class="hidden"`, `templates/components/ResourceList.html.twig:518-520`) : plusieurs specs gardent leur corps derrière un `if (await input.isVisible()) { ... }` et, le panneau étant fermé, **n'exécutent aucune assertion** tout en étant comptées vertes — `product.spec.ts` (`NumberRange price filter narrows list when min > max existing price`, `NumberRange price filter with valid range shows filtered results`, `DateRange filter with future-only range yields empty list or partial list`) et `article.spec.ts` (`DateRange filter restricts results when set to past-only range`). Ces tests ne protègent donc plus rien. **Correctif attendu :** déplier le panneau (clic sur `[aria-controls="filter-panel-body-<slug>"]`) avant d'interagir, puis supprimer la garde `isVisible()` pour que l'absence d'input redevienne un échec franc plutôt qu'un skip silencieux.

**4. Le port du `baseURL` Playwright est en dur et entre en collision avec les autres stacks du projet.**

`e2e/playwright.config.ts` code en dur `baseURL: 'http://localhost:8081'`, tandis que `compose.yaml` mappe nginx sur `${HTTP_PORT:-8081}:80`.

Or chaque worktree ou checkout du projet démarre son propre projet compose. Lorsque plusieurs coexistent, seul le premier obtient 8081 ; les autres atterrissent sur un autre port — observé le 2026-08-31 : `intelligent-swartz-2ddae2-nginx-1` sur 8082 pendant que `adminbundle-nginx-1` détenait 8081.

**Conséquence réellement observée, pendant la livraison de BKL-286 :** une campagne complète lancée depuis un worktree secondaire s'est exécutée **contre la mauvaise application** — celle servant 8081, sur une autre branche — et a produit un jeu de résultats plausible mais entièrement dénué de sens : des échecs sur la fonctionnalité de la branche, et des « succès » sur du code jamais exercé. Rien dans la sortie ne signale la méprise ; la suite est verte ou rouge à propos d'un code que l'on ne teste pas. C'est, des quatre points de cette entrée, le plus coûteux : les trois autres font douter d'un résultat, celui-ci le rend faux sans le dire.

**Correctif attendu :** dériver le `baseURL` d'une variable d'environnement (p. ex. `process.env.E2E_BASE_URL ?? 'http://localhost:8081'`) alimentée par le même `HTTP_PORT` que consomme `compose.yaml`, et/ou faire vérifier à la suite, au démarrage, que la cible est bien le checkout sous test — par exemple en exposant le SHA git sur un point de santé. Une exécution silencieusement hors cible est pire qu'une exécution en échec.

**Portée :** app de démo (specs) + bundle (marqueur de connexion éventuel). **Dépend de :** aucune.


### BKL-288 - [bug/P2] WeatherResource expose un CRUD impossible sur un DTO immuable ✅

**Statut : ✅ Livré (2026-08-31, branche `fix/bkl-285-weather-resource-readonly-crud` — la branche porte l'ancien numéro : le ticket a été renuméroté 285 → 288 au rebase, BKL-285 ayant été attribué entre-temps à l'inline create par le lot « triage suite E2E »)** — `tests/Application/src/Admin/WeatherResource.php:configureActions()` réduit à `ShowAction::make()` seul (imports `CreateAction`/`EditAction`/`DeleteAction` retirés), docblock expliquant le raisonnement. Vérifié empiriquement après correction : `GET /new`, `POST /new`, `GET /{id}/edit`, `POST /{id}/edit` et `POST /{id}/delete` renvoient tous **403** — `AdminController::denyUnauthorizedAction()` (`src/Controller/AdminController.php:1222-1248`) refuse une action absente du jeu d'actions, donc la route n'est pas seulement masquée visuellement mais réellement fermée (les routes restent enregistrées inconditionnellement par `AdminRouteLoader`, seul le contrôleur filtre) ; `GET /` (liste) et `GET /{id}` (show) restent en 200, et la page de liste comme la page show n'exposent plus aucun lien `new`/`edit`. `tests/Functional/WeatherResourceTest.php` : les deux tests `...CreateIsAccessible`/`...EditIsAccessible` et `testWeatherForecastDeleteIsAccessible` supprimés et remplacés par 3 tests réels — `testWeatherForecastWriteEndpointsAreRefused` (dataProvider sur les 5 couples verbe/URL), `testForecastRemovalDoesNotSurviveTheRequest`, `testWeatherForecastIsImmutableSoWriteActionsStayOff` (réflexion sur les propriétés promues + jeu d'actions attendu `['show']`). Non-régression du test lui-même vérifiée : avec le CRUD réintroduit temporairement, la suite passe à **5 échecs** (4 endpoints + jeu d'actions) — les tests discriminent bien le défaut. Suite complète **2601 tests, 14055 assertions, 0 échec / 0 erreur** (2597 avant : −3 tests `...IsAccessible` supprimés, +7 ajoutés dont 5 jeux de données ; 1 deprecation, 9 PHPUnit deprecations, 11 skipped, tous préexistants), **PHPStan `[OK] No errors`**, **Vitest 227 tests / 32 fichiers verts**.

Constat vérifié (2026-08-31, reproduction empirique sur la stack Docker du dépôt, défaut identique corrigé côté application dans `marilenaRM/lumine-admin-app` PR #2) : `WeatherResource` exposait `CreateAction` + `ShowAction` + `EditAction` + `DeleteAction` sur `App\Weather\WeatherForecast`, un DTO immuable à propriétés promues `readonly` (`tests/Application/src/Weather/WeatherForecast.php:13-23`). Les écrans de création et d'édition **s'affichent** correctement (HTTP 200 — la couche formulaire sait lire un objet immuable), mais la soumission échoue : `Symfony\Component\PropertyAccess\Exception\NoSuchPropertyException: The property "city" in class "...WeatherForecast" is a promoted readonly property.` — soit un **HTTP 500**, pas une erreur de validation. Le delete est cassé différemment : `POST /admin/weatherforecast/20/delete` répondait **302 vers la liste** (indiscernable d'une suppression réussie) alors que `WeatherDataProvider` conserve son jeu de données dans une propriété mémoïsée par requête (`private ?array $forecasts`, `tests/Application/src/Weather/WeatherDataProvider.php:33`) alimentée par l'API Open-Meteo, et que son propre `flush()` est un no-op documenté (ligne 127-130) : la ligne réapparaissait au chargement suivant. Vérifié par exécution (et non par simple lecture du provider) : `GET /{id}` → 200 avant suppression, `POST /delete` → 302, `GET /{id}` → **200 à nouveau** dans une requête distincte.

Pourquoi la suite ne l'a pas vu : `tests/Functional/WeatherResourceTest.php` ne contenait que `testWeatherForecastCreateIsAccessible()` et `testWeatherForecastEditIsAccessible()`, deux `GET` suivis d'un `assertResponseIsSuccessful()`. Aucun test ne soumettait le formulaire, donc le 500 était invisible. `testWeatherForecastDeleteIsAccessible()` soumettait bien le formulaire mais n'assertait que la redirection 302 — c'est-à-dire précisément le symptôme trompeur. Un test `...IsAccessible` en `GET` ne couvre pas un chemin d'écriture.

**Comportement attendu :**

1. Réduire le jeu d'actions de `WeatherResource` à `ShowAction` seul : une prévision est **observée, pas rédigée**. Le raisonnement est plus fort ici que côté application — le provider est alimenté par Open-Meteo, une API publique en lecture seule, et son magasin meurt avec la requête. Rendre le DTO muable (setters ou reconstruction `withX()`) ne corrigerait donc rien : cela transformerait un 500 bruyant en **perte de données silencieuse**, ce qui est strictement pire. `AuditLogResource` (`tests/Application/src/Admin/AuditLogResource.php:50-55`) est le précédent interne d'un jeu d'actions en lecture seule.
2. Remplacer la couverture fonctionnelle : asserter que les cinq points d'entrée en écriture sont refusés (verbe par verbe, `GET` **et** `POST`), et qu'une suppression appliquée au provider ne survit pas à la requête.
3. Épingler la raison du choix par un test de réflexion sur l'immuabilité du DTO, pour qu'une mutation future du DTO fasse échouer la suite en désignant le jeu d'actions comme le point à reconsidérer.

**Contraintes :** le fixture reste un fixture de test — la question « faut-il un CRUD complet pour exercer les chemins d'écriture du bundle ? » a été instruite avant de trancher, et la réponse est non : le flux HTTP create/edit/delete est déjà largement couvert sur les ressources Doctrine (`AdminControllerTest`), `persist()`/`remove()` sur le provider custom le sont directement par `tests/Integration/WeatherDataProviderFallbackTest.php:47-79`, et la dispatch d'écriture vers un provider non-Doctrine par `tests/Integration/CustomDataProviderTest.php` (fixture `InMemoryDataProvider` + `CustomDataProviderTestRecord`, muable). Aucune couverture réelle n'est donc perdue — celle qui existait sur Weather était fictive puisque le POST plantait. Ne pas asserter le refus du delete au seul niveau HTTP : `AdminController::delete()` refuse l'action absente (ligne 759) **et** le jeton CSRF invalide (ligne 761) avec le même 403, donc une assertion d'endpoint passerait dans les deux états et ne prouverait rien — l'assertion de non-persistance doit passer par le provider, entre deux requêtes du `KernelBrowser` (qui ne redémarre le noyau qu'à partir de la deuxième requête, cf. `KernelBrowser::doRequest`). Ne pas toucher au dépôt applicatif (`marilenaRM/lumine-admin-app`), déjà corrigé.

**Reste ouvert (hors périmètre) :** il n'existe aucune couverture **fonctionnelle HTTP** du chemin d'écriture à travers un DataProvider non-Doctrine — `CustomDataProviderTest` s'arrête au niveau conteneur, et Weather ne peut pas jouer ce rôle puisqu'il n'a aucune persistance à asserter. Combler ce trou supposerait une nouvelle ressource de démo adossée à un DTO muable et à un provider persistant : surface de fixture non négligeable pour un chemin déjà couvert par ailleurs, à ouvrir en ticket dédié si les mainteneurs le jugent utile (YAGNI ici).

**Dépend de :** aucune.

### BKL-289 - [demo/P2] CRUD complet sur une ressource non-Doctrine — prouver la capacité déjà annoncée par la doc ✅

Statut : ✅ Livré et mergé — PR #47 fusionnée le 2026-09-11, complétée par la PR #49 (exemple de provider complété et adossé à l'interface).

Constat vérifié dans le code (2026-08-31, ouvert à la clôture de BKL-288) : `docs/public-api.md:235` **annonce déjà** que « create, edit and delete (persist/remove/flush) » fonctionnent à travers `DataProviderInterface`, sans `doctrine/orm`. Cette capacité n'est prouvée nulle part. L'arc DEC-017 (BKL-264/265/266) a rendu agnostiques la liste, l'export, l'import, la recherche globale et l'autocomplétion — mais **jamais le CRUD par formulaire HTTP**. La seule ressource non-Doctrine du dépôt (`WeatherResource`) vient d'être passée en lecture seule par BKL-288 précisément parce qu'elle ne peut rien persister, et `tests/Integration/CustomDataProviderTest.php` s'arrête au niveau conteneur (il n'émet aucune requête HTTP). Il n'existe donc **aucune couverture fonctionnelle HTTP du chemin d'écriture à travers un provider non-Doctrine**, alors que la doc publique le promet à la veille de la release 0.1.0 (BKL-269/270).

Trois contraintes de contrat, réelles et non documentées, ont été relevées en lisant le contrôleur — elles sont la vraie raison pour laquelle ce ticket n'est pas qu'un ajout de fixture :

1. **Constructeur sans argument obligatoire.** `$entity = new $entityClass();` est codé en dur dans 5 chemins : `AdminController::new()` (`src/Controller/AdminController.php:260`), le CRUD modal (`:1439`, `:1471`) et `InlineCreateController` (`:48`, `:73`). Aucun point d'extension (pas de fabrique sur `AbstractResource`, pas d'événement) ne permet à une ressource de décider comment instancier un enregistrement neuf. Toute classe non-Doctrine exposant `CreateAction` doit donc être instanciable sans argument — `CustomDataProviderTestRecord` (`tests/Integration/CustomDataProviderTest.php:404-411`) ne l'est pas, `WeatherForecast` ne l'est que par accident (tous ses paramètres ont une valeur par défaut).
2. **L'édition n'appelle jamais `persist()`.** `AdminController::edit()` ne fait que `$this->dataProvider->flush()` (`src/Controller/AdminController.php:496`) : le flux repose entièrement sur la **mutation en place** de l'instance renvoyée par `findOne()`. Doctrine offre cette sémantique gratuitement via son identity map ; un provider custom dont `findOne()` renvoie une copie (ou reconstruit l'objet depuis une source distante) perdra les modifications **silencieusement**, sans erreur.
3. **`persist()` doit assigner l'identifiant.** `resolvePostSubmitRedirect()` appelle `getEntityIdentifier($entity)` immédiatement après la création (`src/Controller/AdminController.php:1794`) pour construire la redirection « voir » / « continuer l'édition ». Sans séquence de base de données, c'est au provider d'attribuer l'id pendant `persist()` — rien ne le documente, et un id resté à `0` produirait une redirection vers une page inexistante.

4. **Les champs de relation restent Doctrine-dépendants.** `RelationField::getFormType()` renvoie `EntityType::class` (`src/Field/RelationField.php:101-104`, import du pont Doctrine ligne 7). Une ressource non-Doctrine ne peut donc pas exposer de `RelationField` **dans un formulaire** ; la démo doit s'en tenir à des champs scalaires/enum, ou n'afficher les relations qu'en lecture.

Point favorable vérifié : `buildEntityForm()` (`src/Controller/AdminController.php:1691-1709`) construit le formulaire à partir des types explicites de la `FieldCollection` (`$field->getFormType()`), sans aucun *type guessing* Doctrine — le chemin est donc viable pour tous les champs scalaires. La validation l'est aussi : elle provient des contraintes Symfony Validator portées par la classe, jamais du mapping Doctrine.

**Comportement attendu :**

1. Ajouter à l'application de test une ressource de démo réellement **CRUD-able hors Doctrine** : un enregistrement muable, instanciable sans argument, servi par un provider in-memory qui **persiste au-delà de la requête** (service partagé côté conteneur, pas une propriété mémoïsée par requête comme `WeatherDataProvider`) et qui **attribue les identifiants** dans `persist()`.
2. Couvrir le chemin d'écriture par des tests **fonctionnels HTTP** qui soumettent réellement les formulaires : création (le formulaire POSTé crée l'enregistrement, la redirection pointe vers un id valide), édition (la modification est visible **dans une requête ultérieure**, pas seulement dans la requête courante), suppression (l'enregistrement a réellement disparu à la requête suivante). Un test qui n'asserte qu'un `GET` à 200 ou une redirection 302 ne couvre pas un chemin d'écriture — c'est exactement l'angle mort qui a laissé passer BKL-288.
3. Décider et tracer le sort de la contrainte « constructeur sans argument » : soit la **documenter** explicitement comme contrat de `DataProviderInterface`, soit introduire un point d'extension d'instanciation sur `AbstractResource` (une seule fabrique, consommée par les 5 sites d'appel). Trancher sur les mérites — ne pas ajouter le point d'extension « au cas où ».
4. Compléter `docs/public-api.md` : le contrat d'écriture d'un provider custom — qui attribue l'id, la sémantique d'identité exigée par l'édition, l'instanciation sans argument, et l'indisponibilité de `RelationField` en formulaire — afin que l'affirmation existante de la ligne 235 devienne vérifiable au lieu d'être une promesse. L'exemple d'implémentation de la section « Data Provider » est aujourd'hui un squelette à corps de méthodes vides : le compléter au moins pour `persist()`/`flush()`.

**Contraintes :** YAGNI/KISS — ne pas dupliquer `WeatherResource`, qui reste légitimement en lecture seule (BKL-288) ; ne pas transformer ce ticket en refonte du contrat `DataProviderInterface`, le périmètre est de **prouver et documenter** l'existant, en ne corrigeant que ce que la preuve met réellement en défaut. Si l'un des trois points de contrat ci-dessus s'avère cassé et non simplement non documenté, ouvrir un ticket `[bug]` distinct plutôt que de l'absorber ici. Aucune régression sur le chemin Doctrine. La nouvelle ressource de démo doit rester cohérente avec la vitrine (`ShowcaseFeature`) et ne pas fausser les comptages de `DemoShowcaseTest`.

**Dépend de :** aucune (BKL-288 est le déclencheur, pas un prérequis technique). Prolonge l'arc **DEC-017 « ORM-agnostique »** (BKL-264 → BKL-265 → BKL-266), qui avait clos le côté lecture sans jamais traiter le CRUD par formulaire.

**Statut : ✅ Livré et mergé — PR #47 fusionnée le 2026-09-11**, complétée par la PR #49 (voir plus bas). `Task` (enregistrement muable non-Doctrine) et `TaskDataProvider` (attribution d'identifiant dans `persist()`, store en état de processus) sont ajoutés à `tests/Application/`, et `tests/Functional/TaskResourceCrudTest.php` couvre le chemin d'écriture en HTTP — **chaque assertion dans une requête postérieure à celle qui écrit**, ce qui est tout le contenu de l'affirmation et précisément l'angle mort qui a laissé passer BKL-288.

**Arbitrage du mainteneur sur le point 3 : le point d'extension, pas la documentation seule.** `AbstractResource::instantiateEntity()` est cette fabrique unique, de comportement par défaut strictement équivalent à l'ancien `new $entityClass()`, donc sans rupture pour les resources existantes. Les **5** sites d'appel y passent : `git grep -n 'new $entityClass' -- src` ne renvoie plus que la fabrique elle-même, et `instantiateEntity()` apparaît exactement 5 fois dans les deux contrôleurs. Le garde-fou `EntityInstantiationHookTest` **compte les appels** au lieu de chercher l'absence d'une chaîne, de sorte qu'un sixième chemin de création ne puisse pas apparaître en silence.

**Les quatre contraintes de contrat sont désormais documentées** dans `docs/public-api.md` (qui attribue l'id, l'identité que `findOne()` doit préserver puisque l'édition n'appelle que `flush()`, l'instanciation sans argument ou son override, la survie de l'enregistrement au-delà de la requête), ainsi que l'indisponibilité de `RelationField` en formulaire et l'origine Validator-seule de la validation. **Aucune des quatre n'était cassée** — ce sont des arêtes vives non documentées, donc aucun ticket `[bug]` distinct n'était requis. Vérification rouge-avant-vert : rendre `TaskDataProvider` porteur de `ResetInterface` — l'erreur exacte que son propre commentaire proscrit, le resetter de services tournant au reboot par requête — fait tomber **4 des 6** tests, et ce sont les quatre tests inter-requêtes.

**Défaut de la livraison, corrigé sous PR #49 :** l'exemple `MyDataProvider` publié par la PR #47 et présenté comme implémentation réelle n'implémentait que **6 des 7** méthodes de `DataProviderInterface` — `getResourceMetadata()` manquait, donc une classe que PHP refuse d'instancier. Même classe de défaut que celle que cette US corrige, réintroduite par la prose écrite pour la corriger. Corrigé, avec l'omission préexistante d'`isTextSearchable()` dans la liste de `ResourceMetadataInterface` (5 méthodes documentées sur 6), et `tests/Unit/Documentation/PublicApiProviderDocsTest.php` épingle désormais la page aux deux interfaces par réflexion.

### BKL-290 - [debt/P4] Ancres cassées dans le sommaire de BACKLOG.md ✅

Statut : ✅ livré et mergé (PR #37, squash `2b4c30e`, 2026-09-07) — liens d'ancre régénérés via github-slugger, garde-fou Vitest ajouté (tests/js/backlog_anchors.test.js)

Constat vérifié (2026-08-31, mesuré avec `github-slugger`, l'implémentation de référence utilisée par GitHub, et non une approximation maison) : **55 des 155 liens d'ancre internes du fichier — de la forme `#bkl-nnn-…` — ne pointent vers aucune ancre existante**, soit 35 %. Le sommaire en tête de fichier est donc majoritairement décoratif : cliquer sur une entrée ne descend pas au ticket. Le défaut est silencieux — un lien d'ancre mort ne casse aucun rendu et aucun test, il ne se voit qu'au clic.

Trois causes distinctes, toutes reproductibles :

- **A — tiret final avalé par le `✅` (11 liens).** GitHub supprime `✅` (catégorie symbole) mais **conserve l'espace qui le précède**, converti en tiret. Le titre `### BKL-288 - […] … DTO immuable ✅` produit donc l'ancre `…-dto-immuable-`, avec un tiret final, alors que le lien écrit à la main s'arrête à `…-dto-immuable`. 18 titres du fichier se terminent par `✅`.
- **B — double tiret aplati (22 liens).** ` : `, ` — ` et ` / ` entourés d'espaces disparaissent en laissant **deux** tirets consécutifs. `Migrer vers TwigComponent : macros` donne `…twigcomponent--macros`, mais le lien écrit à la main n'en met qu'un.
- **C — titre reformulé après coup (22 liens).** Le titre du ticket a été réécrit sans mettre à jour le lien correspondant du tableau.

**Comportement attendu :**

1. Régénérer les 154 liens du sommaire à partir des titres réels, en s'appuyant sur `github-slugger` plutôt que sur une réimplémentation — les trois causes ci-dessus montrent que le slug se devine mal (le piège du `✅` est contre-intuitif : le symbole disparaît mais son espace laisse un tiret).
2. Ajouter un garde-fou automatisé pour que la dette ne se reconstitue pas : un test, ou une étape CI, qui échoue si un lien `(#…)` de `BACKLOG.md` ne correspond à aucune ancre de titre du même fichier. C'est le point qui a réellement de la valeur — sans lui, la correction sera repartie en dérive au bout de quelques tickets, exactement comme aujourd'hui.
3. Envisager de retirer le `✅` des **titres** (`###`) en le laissant uniquement dans la ligne `Statut :` et dans la colonne du tableau : cela supprime la cause A à la racine et rend les ancres prévisibles. À trancher — c'est un changement cosmétique sur 18 titres, qui invalide au passage tout lien externe existant vers ces ancres.

**Décision d'architecture (tranchée, non rouverte) :** ne pas retirer le `✅` des titres. Une fois les liens régénérés par `github-slugger` et gardés par le test du point 2, la cause A n'est plus un défaut vivant ; retirer le `✅` réécrirait 21 titres historiques (le « 18 » de l'énoncé était figé au dépôt du ticket) cités dans des commits/PR passés pour un gain purement cosmétique.

**Contraintes :** aucune modification de code (`src/` intouché) ; correction purement documentaire. Ne pas renommer les titres pour « simplifier » les slugs au-delà du point 3 : les titres portent l'historique du backlog et sont cités dans les messages de commit et les descriptions de PR. Si le point 2 est implémenté en test PHPUnit, il doit rester hors des suites fonctionnelles (aucun besoin de kernel ni de base) — un test unitaire pur lisant le fichier suffit.

**Dépend de :** aucune.

### BKL-291 - [bug/P2] Un `ROLE_ADMIN` simple ne peut pas créer d'employé : le champ `salary` est masqué par permission mais requis par la validation ✅

**Constat vérifié par exécution réelle de l'application (2026-08-31, au cours de la livraison de BKL-286).**

Chaîne causale, chaque maillon vérifié dans le code :

- `src/Entity/Employee.php` déclare `private string $salary = '0.00';` porteur de `#[Assert\NotBlank]` et `#[Assert\GreaterThan(0)]`.
- `src/Admin/EmployeeResource.php` déclare `MoneyField::make('salary')->required()->summarize('sum')->setPermission('ROLE_HR')`.
- L'utilisateur de fixtures `admin@example.com` porte les rôles `['ROLE_ADMIN', 'ROLE_SUPER_ADMIN']` (`src/DataFixtures/AppFixtures.php`) — **pas** `ROLE_HR` — et `config/packages/security.yaml` ne déclare aucun `role_hierarchy` qui le lui accorderait.

Conséquence : pour un `ROLE_ADMIN` simple, `FormSectionBuilder` retire le champ `salary` du formulaire, `salary` conserve son défaut `'0.00'`, `GreaterThan(0)` échoue, et le formulaire se réaffiche avec l'erreur **« This value should be greater than 0. »** sans aucun champ visible permettant de la corriger. Créer un `Employee` est donc **impossible** pour ce persona : ce n'est pas un refus de permission, c'est une impasse.

**Reproduction :** se connecter en `admin@example.com`, aller sur `/admin/employee/new`, renseigner firstName / lastName / email / department / hireDate, soumettre → retour au formulaire avec l'erreur ci-dessus.

**Antériorité établie :** reproduit à l'identique sur `main` (formulaire rendu avec `Section`, avant les onglets) **et** sur `feat/bkl-286-employee-form-tabs`. Le défaut est donc préexistant et indépendant de BKL-286 ; les onglets fonctionnels n'ont fait que le **démasquer**, les deux specs mourant auparavant plus tôt sur un timeout de 30 s en attente d'un onglet inexistant.

**Impact :** bloque `e2e/tests/employee.spec.ts:122` (*create employee with required fields appears in list*) et `:233` (*delete employee removes it from the list*), toutes deux créant un employé en `admin@example.com`.

**Arbitrage requis.** Le point touche directement la vitrine des permissions par champ introduite par BKL-259 — le persona `hr@example.com` existe précisément pour démontrer que `salary`/`hireDate` sont réservés aux RH. Le correctif est donc un choix produit, pas une correction mécanique. Directions candidates, sans préférence :

1. faire authentifier les specs de création/suppression d'employé en `hr@example.com`, le persona qui peut réellement remplir le formulaire — sémantiquement défendable, mais exige un second projet de setup Playwright ;
2. relâcher ou rendre conditionnelles les contraintes `NotBlank` / `GreaterThan(0)` sur `salary` ;
3. doter le champ d'un défaut conscient des permissions, afin qu'un champ requis masqué ne puisse pas invalider le formulaire.

**À noter :** le problème général — *un champ masqué par `setPermission()` mais requis par la validation rend l'entité incréable* — n'a aucune raison d'être propre à `Employee` et relève plausiblement du bundle plutôt que de la seule démo.

**Portée :** app de démo (`lumine-admin-app`), possiblement bundle. **Dépend de :** aucune.

**Statut : ✅ Livré et mergé — PR marilenaRM/lumine-admin-app#11 fusionnée le 2026-09-11.** Arbitrage du mainteneur : **direction 1** — les specs de création et de suppression s'authentifient en `hr@example.com`, le persona qui peut réellement remplir `salary`. Les contraintes de validation, le `setPermission('ROLE_HR')` et les rôles des fixtures existantes sont **intacts** : la vitrine des permissions par champ de BKL-259 est préservée, les specs reflètent désormais ce choix de conception au lieu de le contourner. Diagnostic confirmé par sonde sur l'application en marche, même formulaire, deux personas : `admin@example.com` → 0 champ `salary` et soumission bloquée, `hr@example.com` → 1 champ et employé créé. Suite Playwright complète **385 passés / 0 échec / 1 skippé**, contre 382/2/1 en ligne de base.

**Écart assumé par rapport au plan :** routage par `test.use({ storageState })` au niveau d'un `describe` dédié plutôt que par un troisième projet Playwright — un projet `chromium-hr` aurait imposé un `testIgnore` à maintenir indéfiniment sur `chromium`, qui ne déclare aucun `testMatch` et aurait sinon réclamé les mêmes specs **en les exécutant en admin**, soit un faux vert silencieux. **Deux corrections à l'énoncé :** la spec de suppression est à `:238` au HEAD, pas `:233` ; et les trois échecs d'édition annoncés comme bruit de base ne se sont pas produits, le correctif BKL-293 étant déjà présent dans le checkout du bundle. Le défaut **général** relevé par la note de cet énoncé est ouvert sous **BKL-306**, comme prescrit, plutôt qu'absorbé ici.

### BKL-292 - [design/P4] `Tab` n'expose ni `withDescription()` ni `withColumns()` : la conversion `Section` vers `Tabs` perd le sous-titre et la grille à deux colonnes ✅

**Constat vérifié dans les templates du bundle (2026-08-31, au cours de la livraison de BKL-286).**

- `Section.html.twig` rend une grille à deux colonnes (`grid-cols-2`, pilotée par `withColumns()`) et un sous-titre de description (`section.getDescription`).
- Le corps de panneau d'onglet dans `Tabs.html.twig` est une pile monocolonne figée (`class="px-5 py-5 space-y-5"`), sans emplacement pour une description ; et `Tab` n'expose d'API pour ni l'un ni l'autre.

**Conséquence observée sur BKL-286 :** convertir `EmployeeResource` de `Section` vers `Tabs` a silencieusement supprimé la mise en page à deux colonnes ainsi que les deux sous-titres `employee.section.contact_description` / `employee.section.employment_description`. Ces deux clés de traduction ont été **délibérément conservées** dans les deux catalogues, plutôt que supprimées, afin d'être réutilisables dès que `Tab` saura porter une description. Les clés de titre `employee.section.contact` / `employee.section.employment`, elles, ont bien été supprimées : `employee.tab.*` les remplace.

**Correctif attendu :** doter `Tab` d'un `withDescription()` et d'un `withColumns()` en miroir de ceux de `Section`, et les rendre dans `Tabs.html.twig`.

**Risque général à retenir :** tant que ce n'est pas fait, **toute** migration `Section` vers `Tabs` est une régression cosmétique silencieuse — rien dans le code ni dans les tests ne signale la perte.

**Portée :** bundle. **Dépend de :** aucune.

**Statut : ✅ Livré et mergé — PR marilenaRM/lumine-admin-bundle#40 fusionnée le 2026-09-09 (branche `feat/bkl-292-tab-description-columns`) — `Tab::withDescription()`/`Tab::withColumns()` en miroir de `Section`, `Tabs::addTab()` pour attacher un `Tab` pré-construit, rendu dans `Tabs.html.twig` (description + `grid-cols-N`), pile monocolonne inchangée par défaut. Reliquat de sa revue finale ouvert sous BKL-304 (rendu show).**

### BKL-293 - [bug/P2] Saisie précoce dans un formulaire d'édition : `lumine-dirty-form` absorbe dans son instantané ce qui est saisi avant sa connexion ✅

**Constat établi au cours de la livraison de BKL-287 (2026-09-01), puis reproduit indépendamment le même jour en creusant trois échecs E2E jusque-là non attribués.**

`lumine-dirty-form` est marqué `stimulusFetch: 'lazy'` (cf. BKL-281) et construit son instantané de référence **à la connexion**, en lisant la valeur courante des champs. Une saisie qui arrive avant cette connexion est donc enregistrée comme faisant partie de l'état initial : le formulaire se croit vierge alors qu'il ne l'est plus, et le bouton Save reste désactivé jusqu'à une modification **ultérieure**.

Le défaut est **utilisateur réel**, pas seulement de test : sur une machine chargée ou un réseau lent, un utilisateur rapide voit sa première frappe ignorée par la garde, sans aucun signal. BKL-287 a supprimé la course *dans les specs* — celles-ci attendent désormais explicitement le marqueur de connexion — ce qui rend le symptôme invisible en E2E sans rien corriger côté produit. La suite ne le rattrapera donc plus.

**Reproduction déterministe :** ouvrir `/admin/<resource>` → « Edit » sur la première ligne → remplir le champ → « Save ».

| Ressource | saisie immédiate | après 1,5 s d'attente |
|---|---|---|
| `category` | **Save verrouillé** | Save actif, enregistrement effectif |
| `department` | **Save verrouillé** | Save actif, enregistrement effectif |
| `note` | **Save verrouillé** | Save actif, enregistrement effectif |

**Sortie de secours, mesurée :** retaper un caractère réactive le bouton, l'annuler le re-verrouille. Le formulaire est donc piégé sur *exactement* la valeur que l'utilisateur voulait enregistrer, et rien à l'écran ne signale que sa saisie a été requalifiée en état initial. Même motif que BKL-291 — un contrôle bloquant qui ne dit pas ce qu'il attend — en plus trompeur, le travail saisi restant visible à côté d'un bouton mort.

**Attribution E2E :** ce défaut explique à lui seul les trois échecs `e2e/tests/category.spec.ts:97`, `department.spec.ts:92` et `note.spec.ts:61` (*edit … reflected …*), tous en timeout 30 s. Vérifié indépendant de toute branche applicative : ils échouent à l'identique en exécution isolée et avec le code applicatif ramené à `main`. Playwright remplit le champ moins de 100 ms après le chargement et perd donc la course systématiquement. La spec d'édition d'`Employee` n'est pas immunisée pour autant — elle vérifie puis clique un onglet avant de remplir, et ce délai suffit à laisser le contrôleur se connecter : elle passe par accident de timing.

**Correctif envisagé puis écarté en session :** construire l'instantané depuis `defaultValue` / `defaultChecked` / `defaultSelected` plutôt que depuis la valeur courante — ce sont les attributs rendus par le serveur, insensibles au moment de la connexion. Écarté parce que les champs peuplés en JS (rich text, tags, autocomplétion) n'ont pas d'attribut `value` : leur `defaultValue` est vide, et ils passeraient donc pour **modifiés dès le chargement**. On troquerait un faux « vierge » contre un faux « modifié », plus visible et plus gênant pour l'utilisateur.

Une variante — sérialiser l'état vierge côté serveur, dans un attribut rendu par Twig — a été proposée séparément et **tombe sur la même objection** : un champ peuplé en JS n'a pas d'état vierge connu du serveur, quel que soit le véhicule choisi pour le transporter. Le problème n'est pas *où* est lue la référence, mais que pour ces champs elle n'existe pas au rendu.

**À arbitrer.** Deux pistes non instruites : ne prendre l'instantané qu'après un signal de fin d'hydratation des champs riches ; ou n'appliquer la lecture `defaultValue` qu'aux types de champs dont on sait qu'ils sont intégralement rendus par le serveur, en laissant les autres sur la valeur courante.

**Portée :** bundle (`assets/controllers/lumine_dirty_form_controller.js`), avec retombée sur les trois specs d'édition de l'app de démo. **Dépend de :** aucune.

**Statut : ✅ Livré et mergé — PR #46 fusionnée le 2026-09-11.** Arbitrage du mainteneur : **eager + instantané différé jusqu'à l'hydratation**, avec repli borné. Les trois variantes fondées sur `defaultValue` restent écartées. Le marqueur `lazy` est retiré (entrée déplacée dans `StimulusLazyLoadingTest`, `docs/stimulus-controllers.md` réconcilié) et le nouveau `assets/hydration.js` porte le contrat `markHydrated`/`awaitHydration`. Le repli n'est **pas terminal** : l'écouteur reste armé au-delà du délai, sinon un participant simplement lent — endpoint de calcul répondant en 1400 ms plus 300 ms de debounce contre 1500 ms de repli — voyait son signal jeté et l'instantané figé sur une valeur que la page allait écraser (défaut trouvé en revue pré-merge, corrigé avant fusion ; ce n'était pas une régression, `main` était faux-dirty aussi).

**Trois corrections au diagnostic de cet énoncé, établies en lisant les contrôleurs et confirmées en revue :** (1) le contrat d'hydratation n'a **qu'un seul** participant, `lumine-reactive-form`, et non les champs riches que l'énoncé implique — `lumine-tags` ne fait que *lire* son input caché au `connect()`, et `lumine-autocomplete` écrit dans un input combobox sans attribut `name`, invisible à `FormData` ; (2) `lumine-reactive-form` écrit aussi de façon **synchrone**, en vidant les champs que leur condition masque, pas seulement en asynchrone depuis l'endpoint ; (3) **l'objection sur laquelle cet énoncé écarte la lecture `defaultValue` ne tient pas** pour `lumine-rich-text` ni `lumine-code-editor` : tous deux *lisent* un textarea rendu par le serveur au connect et ne le réécrivent qu'à la soumission, donc leur `defaultValue` n'est pas vide. La prémisse ci-dessus est donc partiellement fausse ; la solution retenue ne change pas pour autant.

**Limite assumée :** la frappe *antérieure* au `connect()` n'est récupérable que depuis `defaultValue`, écarté par l'arbitrage. Cette fenêtre n'est couverte que par le passage en eager et n'est **structurellement pas testable** — BKL-287 ayant fait attendre le marqueur de connexion aux specs E2E, la suite ne la rattrapera pas non plus. Sur les 6 tests Vitest ajoutés, 4 échouent contre les contrôleurs non modifiés. **La vérification E2E côté app reste à faire** (`category.spec.ts:97`, `department.spec.ts:92`, `note.spec.ts:61`).

### BKL-294 - [debt/P4] `e2e/tests/notifications.spec.ts:173` passe en isolation mais échoue dans la suite complète

**Constat établi au cours de la livraison de BKL-287 (2026-09-01).**

La spec de la ligne 173 (*badge is hidden again when unread count drops to zero*) passe **20/20 relancée isolément**, et échoue à l'intérieur de la suite complète. C'est donc une dépendance à l'ordre d'exécution — état laissé par une spec antérieure sur le compteur de notifications non lues — et non un défaut de la fonctionnalité.

Elle n'a **pas été diagnostiquée** : le triage de BKL-287 s'est arrêté à la caractérisation (isolée verte / en suite rouge, reproductible), sans chercher quelle spec laisse l'état. C'est l'un des 10 échecs restants de la suite complète (371 passés / 10 échecs / 4 skipped), et le seul qui ne soit pas déjà rattaché à un ticket de défaut fonctionnel.

**Correctif attendu :** identifier la spec qui laisse l'état, puis rendre celle-ci indépendante de lui — fixture dédiée ou remise à zéro explicite en préambule. Réordonner les fichiers ou épingler un ordre d'exécution ne ferait que déplacer le couplage en le rendant plus difficile à voir.

**⚠️ Requalification mesurée le 2026-09-02 (vérification e2e de BKL-285) — l'énoncé ci-dessus est faux sur un point : le test n'est pas « vert en isolation ».** Exécutions du seul fichier `notifications.spec.ts`, fixtures rechargées avant chaque passage, contre le bundle sur `main` **sans aucun correctif BKL-285** : passage 1 → **0 échec**, passage 2 → **1 échec** (`badge becomes visible when unread count is set`). Le fichier est donc **instable en isolation**, pas seulement en suite complète, et l'instabilité est présente sur `main`. Trois passages avec le correctif BKL-285 monté ont donné 2, 1 et 1 échec — plages recouvrantes, aucune régression attribuable à BKL-285, mais aucune exclusion formelle non plus faute d'un test déterministe.

Le diagnostic « dépendance à l'ordre d'exécution » est donc au mieux incomplet : il y a une source de non-déterminisme **intra-fichier** (timing du badge, probablement une course entre le polling des notifications et l'assertion). Le correctif doit viser ce non-déterminisme-là en premier ; l'ordre inter-fichiers est une hypothèse secondaire tant que le fichier seul n'est pas stable sur 10 passages consécutifs.

**Portée :** app de démo (`lumine-admin-app`). **Dépend de :** aucune.

**Statut : ✅ Livré (2026-09-04, branche `fix/bkl-294-notifications-spec-flake`, PR marilenaRM/lumine-admin-app#8)**

**⚠️ Le diagnostic des deux énoncés ci-dessus est faux, et la requalification du 2026-09-02 ne l'était qu'à moitié.** Ce n'est ni une dépendance à l'ordre inter-fichiers, ni « une course entre le polling des notifications et l'assertion » : il n'y a pas de polling en cause. La course est **intra-test**, et se reproduit depuis un unique chargement de page, sans qu'aucune autre spec ni aucun autre test du même fichier n'intervienne.

**Mécanisme, vérifié en exécutant l'application (et non en relisant le code) :** `assets/controllers/lumine_notifications_controller.js` porte `/* stimulusFetch: 'lazy' */` alors qu'il est monté sur un élément rendu globalement. Son `connect()` appelle inconditionnellement `#updateBadge()`, qui réaligne le badge sur `unreadCountValue` — lequel vaut **0 par défaut**, le contrôleur n'ayant pas de callback `unreadCountValueChanged()`. Or le helper `setUnreadCount()` de la spec écrit le badge directement dans le DOM (il y est contraint, et son propre commentaire l'explique déjà). Toute écriture qui atterrit avant la connexion du chunk est donc **écrasée** au moment où `connect()` s'exécute.

Mesures : sur un chargement à froid, le badge lit `{hidden:false, text:'3'}` à t=0 puis `{hidden:true, text:''}` à t=50 ms. Sur 10 reproductions de la séquence exacte de la ligne 173, **6 avaient le badge déjà masqué avant même que l'assertion du test ne s'exécute**.

**Correctif livré côté app :** un helper `waitForNotificationsControllerReady()` qui attend la réponse réseau du chunk du contrôleur avant toute écriture DOM, et remplace `page.goto('/admin')` dans les 7 blocs `beforeEach`. C'est un point de synchronisation réel — le module doit être chargé avant que Stimulus puisse instancier le contrôleur — et non un délai déguisé : aucun `waitForTimeout`, aucune assertion touchée, aucun réordonnancement.

**Pourquoi pas une attente sur un attribut du DOM.** Une première revue proposait d'attendre l'`inert` du panneau. Ce serait un **no-op** : `templates/components/NotificationsPanel.html.twig` rend `hidden` **et** `inert` sur le panneau côté serveur, `aria-expanded="false"` sur le trigger, et le badge déjà `hidden` à texte vide quand le compteur vaut zéro. **Aucun attribut posé par `connect()` n'est distinguable du rendu serveur** — c'est précisément pour cela que la spec doit écrire le badge en direct, et cela signifie qu'aucun signal de disponibilité n'est observable côté app. Le constat est gravé en commentaire dans le helper pour qu'une future « amélioration » ne le retransforme pas en no-op silencieux.

**Vérification :** 19 passages isolés consécutifs de `notifications.spec.ts`, `21 passed` à chaque fois (la barre fixée par ce ticket était de 10) ; suite complète ×2 → `379 passés / 4 skipped / 2 échecs`, ces deux échecs étant `employee.spec.ts` create/delete, préexistants et suivis sous BKL-291. Sonde dédiée sur l'intervalle résiduel entre « réponse reçue » et « `connect()` exécuté » : une écriture faite juste après l'ouverture de la barrière n'a **jamais** été écrasée (0/15).

**Cause racine : BKL-297** — `lumine-notifications` portait `lazy` sur un point de montage global. Au moment de la livraison de ce ticket, BKL-297 était ouverte et le correctif app se contentait de rendre la spec déterministe face au comportement d'alors, sans prétendre corriger le défaut. **Elle a été traitée depuis** : le marqueur `lazy` est retiré du contrôleur (`8c6f963`, 2026-09-07), qui est désormais eager.

**Épilogue (2026-09-07) — la barrière côté app a été retirée, redondante depuis BKL-297** (PR marilenaRM/lumine-admin-app#9, qui annule #8 ; le fichier revient à l'octet près à son état antérieur).

Ce paragraphe affirmait la veille que le correctif app « n'est pas à retirer », au motif qu'un contrôleur eager reste fetché comme module individuel via l'importmap — donc que la barrière continuerait de synchroniser. Le premier point est vrai et a été vérifié (`200 lumine_notifications_controller-38ObSag.js` : aucun risque de pendaison). La conclusion, elle, ne tenait pas : **synchroniser encore n'est pas être encore utile.**

Mesuré contre le contrôleur eager : la séquence d'origine sans barrière — écrire le badge juste après `page.goto` — n'est **plus jamais écrasée (0/15)**, et la spec sans barrière passe **10/10** en passages consécutifs. `connect()` ne gagne plus la course.

Ce qui a tranché n'est pas ce chiffre, qui autorisait encore de la garder par prudence — un module eager se charge toujours de façon asynchrone, et 0/15 sur une machine au repos ne prouve pas une fenêtre nulle sous charge. C'est que le commentaire du helper affirmait **au présent** que le contrôleur porte `stimulusFetch: 'lazy'`, devenu faux : la conserver imposait de réécrire la justification d'un défaut qui n'existe plus. Un commentaire qu'il faut réécrire pour rester vrai signale du code à retirer.

**Le correctif durable de ce ticket est donc BKL-297, pas le correctif app.** Ce dernier a bien été livré et corrigeait le comportement d'alors — l'attribution ci-dessus reste exacte pour la période — mais il n'existe plus dans le code. Ce qui subsiste de son apport est le diagnostic consigné dans cette entrée, en particulier le constat qu'aucun attribut posé par `connect()` n'est distinguable du rendu serveur : c'est lui qui établissait qu'aucune correction côté app ne pouvait être autre chose qu'un contournement.

**Note de méthode :** les deux diagnostics erronés de ce ticket ont été produits sans exécuter l'application — le premier a coûté une recherche de « quelle spec laisse l'état » qui n'avait pas d'objet. Une caractérisation (vert/rouge, reproductible) n'est pas un diagnostic.

### BKL-295 - [infra/P3] `./bin/agent-check` est inutilisable dès qu'une autre stack du projet détient le port 5432 ✅

**Statut : ✅ Livré et mergé — PR #41 fusionnée le 2026-09-09** (branche `fix/bkl-295-agent-check-port-preflight`). L'option (2) de l'énoncé a été retenue : Docker attribue un port libre.

**Le correctif porte sur deux fichiers, et non sur le seul `docker-compose.yml` que l'énoncé désigne.** `.env` est versionné et fixait `POSTGRES_PORT=5432` ; Compose charge `.env` automatiquement, donc ne changer que le défaut du fichier compose aurait été **entièrement sans effet** — `docker compose config --format json` résolvait toujours `published: '5432'`. Les deux sont corrigés : défaut `${POSTGRES_PORT:-0}` et `POSTGRES_PORT=0`. Le port **interne** reste `5432`, donc `php.environment.DATABASE_URL`, `tests/Application/.env` et `phpunit.xml.dist`, qui visent tous `db:5432`, sont intacts, et un `POSTGRES_PORT=<valeur>` explicite continue d'épingler le port hôte.

**Vérifié en exécutant, pas en lisant.** Avec le port 5432 détenu par la stack d'une autre worktree : `POSTGRES_PORT=5432 docker compose up -d` échoue en `Bind for 0.0.0.0:5432 failed: port is already allocated` (le défaut reproduit), tandis que `docker compose up -d` sans surcharge démarre `db` *healthy* sur le port éphémère 32770. La surcharge explicite reste fonctionnelle (`POSTGRES_PORT=5551` → `published: '5551'`).

**Préflight.** `bin/agent-check` vérifie désormais `docker`, `docker compose` puis l'état du service `php` **avant tout `docker compose exec`**, et sort en erreur en 0,2 s en nommant `docker compose up -d --build`. Chaque test est écrit comme condition directe d'un `if`, forme sur laquelle `set -e` ne se déclenche pas, afin que le diagnostic puisse s'afficher.

**Correction apportée à l'énoncé du ticket.** Celui-ci affirme que « ses `docker compose exec` n'aboutissent pas », au pluriel, ce qui laisse entendre neuf échecs successifs. Le script tourne sous `set -eu` et son tout premier énoncé était déjà un `exec` : il **abandonnait donc dès cette ligne**, et aucune des neuf vérifications ne démarrait. La conséquence pratique décrite par le ticket — pipeline qualité sauté — est exacte, le mécanisme ne l'était pas.

**Un troisième défaut, hors énoncé, corrigé dans la foulée.** Une fois le préflight franchi, le script mourait toujours en `fatal: not a git repository: (null)` (exit 128) sur la ligne `safe.directory` : elle s'exécutait depuis `/srv`, où le `.git` d'une worktree est un *gitfile* pointant vers un chemin hôte non monté dans le conteneur, et git abandonne à la découverte du dépôt même pour une opération `--global` qui n'en a pas besoin. Le script restait donc inutilisable depuis une worktree secondaire — exactement la situation que ce ticket existe pour débloquer — d'où sa correction ici plutôt qu'en dette : la ligne s'exécute depuis un répertoire neutre.

**Garde-fou, en deux assertions distinctes.** `tests/Unit/Infra/DockerComposePortTest.php` vérifie d'une part le **port effectif**, résolu à partir des deux fichiers en reproduisant la sémantique `${VAR:-défaut}` de Compose (repli si la variable est vide *ou* absente), d'autre part le **défaut inscrit dans `docker-compose.yml` lui-même**. La seconde n'est pas redondante : tant que `.env` fixe `POSTGRES_PORT=0`, le port effectif reste `0` même si le fichier compose repasse à `${POSTGRES_PORT:-5432}`, si bien que la seule assertion sur le port effectif restait **aveugle à cette voie de régression** — laquelle mordrait dès que le fichier est résolu sans le `.env` de ce dépôt (`--env-file`, `--project-directory`, ou fichier réutilisé ailleurs). Les deux voies ont été **prouvées par mutation** : rétablir `5432` dans `.env` fait échouer la première assertion, le rétablir dans `docker-compose.yml` fait échouer la seconde. Une assertion naïve, elle, aurait été vacante — découpé au dernier `:`, le membre hôte de `"${POSTGRES_PORT:-5432}:5432"` est la chaîne littérale `${POSTGRES_PORT:-5432}`, qui n'est pas `5432`.

**Diagnostic du préflight : ne pas confondre deux pannes.** La première version écrasait la sortie d'erreur de `docker compose ps` (`2>/dev/null`), si bien qu'un démon injoignable était rapporté comme un service `php` arrêté — et la commande conseillée échouait alors à l'identique, envoyant l'opérateur en boucle. C'était une **régression de diagnostic par rapport à la branche de base**, qui laissait passer le message réel. Le préflight conserve désormais la sortie de Compose et distingue les deux cas (vérifié avec `DOCKER_HOST` pointant sur une socket inexistante). Le second critère d'acceptation n'avait par ailleurs aucune couverture, alors que ce défaut a régressé à l'intérieur même de la branche : `tests/Unit/Infra/AgentCheckPreflightTest.php` verrouille les deux invariants qui le portent — aucun `docker compose exec` au-dessus du préflight, et pas de `2>/dev/null` sur la sonde — chacun **prouvé par mutation** (remonter l'`exec` en tête ou rétablir la redirection fait échouer le test).

**Suites :** PHPUnit **2609 / 14148 assertions / 0 échec / 0 erreur / 11 ignorés** (+6 tests sur la ligne de base de 2603 : 2 pour le garde-fou de port, 4 pour celui du préflight), PHPStan **[OK]**, Vitest **250 / 34 fichiers**, `composer validate`, `lint:container` et `lint:yaml` **[OK]**. **`lint:twig` échoue**, mais indépendamment de ce ticket : la commande n'est pas enregistrée du tout — défaut antérieur ouvert sous **BKL-304**, et révélé seulement parce que les correctifs ci-dessus laissent enfin le script arriver jusque-là.

**Constat établi au cours de la livraison de BKL-287 (2026-09-01) : le script n'a pas pu être exécuté une seule fois de la session.**

`docker-compose.yml` publie le service `db` sur `${POSTGRES_PORT:-5432}:5432`. Comme chaque worktree ou checkout démarre son propre projet compose, le premier arrivé prend 5432 et le `docker compose up` des suivants **échoue au bind**. `./bin/agent-check` n'ayant pas de stack où entrer, ses `docker compose exec -T php` n'aboutissent pas.

**Précision qui oriente le correctif :** le script lui-même ne dépend pas du port publié — il se connecte à `postgresql://app:app@db:5432/app_test`, un hostname du réseau interne de compose. Changer sa chaîne de connexion ne réglerait donc rien. Le blocage est **entièrement** dans la publication du port sur l'hôte, en amont.

C'est **la même classe de défaut que le volet 4 de BKL-287**, transposée du port HTTP au port PostgreSQL et de la suite E2E au pipeline qualité : un port par défaut codé en dur dans un projet dont plusieurs instances coexistent par construction. Conséquence pratique déjà subie : la vérification qualité a été sautée sur la livraison de BKL-287, et l'est potentiellement sur toute livraison faite depuis une worktree secondaire.

**Correctif attendu, à arbitrer entre deux options :** (1) ne plus publier le port du tout — à vérifier, mais aucun consommateur hôte n'est connu, les tests du bundle s'exécutant tous dans le conteneur via `docker compose exec` ; (2) le rendre non conflictuel, en laissant docker attribuer un port libre. Dans les deux cas, `./bin/agent-check` doit **échouer en disant pourquoi** lorsque la stack n'est pas démarrable, plutôt que de dérouler des `exec` qui échouent un à un.

**Portée :** bundle (`docker-compose.yml`, `bin/agent-check`). **Dépend de :** aucune.

### BKL-296 - [debt/P3] Trois contrôleurs modaux restent `lazy` tout en étant déclarés sur `<body>` — même course que BKL-285, et la doc les décrit eager ✅

**Constat vérifié dans le code à la livraison de BKL-285 (2026-09-02).** `lumine-modal-action`, `lumine-modal-crud` et `lumine-toast` portent `/* stimulusFetch: 'lazy' */` alors qu'ils sont déclarés sur `<body>` (`templates/layout.html.twig:34`, `templates/components/FlashMessages.html.twig` pour le toast). C'est exactement la configuration corrigée sur `lumine-inline-create` par BKL-285.

**Pourquoi c'est un défaut et pas un choix.** Le loader vendored `vendor/symfony/stimulus-bundle/assets/dist/loader.js` (`loadLazyController`) n'enregistre **rien** tant que l'import dynamique n'est pas résolu : `controllerLoader().then((module) => registerController(name, module.default, application))`. Il n'existe aucun contrôleur-façade intermédiaire. Tant que le chunk n'est pas arrivé, l'identifiant est absent du routeur Stimulus et les `data-action` correspondantes ne sont pas liées — le clic est perdu sans erreur console.

Deux conséquences, toutes deux mesurables :

1. **Le lazy n'économise aucun octet ici.** Un contrôleur déclaré sur `<body>` voit son `data-controller` présent sur chaque page, donc son chunk est téléchargé sur chaque page de toute façon. Le marqueur ne diffère que l'*enregistrement*, jamais le transfert. Le bénéfice est nul et le coût est une fenêtre d'interaction perdue.
2. **La fenêtre est réelle.** Sur cache froid ou réseau lent, un clic sur un déclencheur de modale d'action / de CRUD modal, ou l'affichage d'un toast, tombe dans l'intervalle entre le premier paint et la résolution du chunk. C'est la classe de défaut déjà payée par BKL-287 (course `dirty-form`) et BKL-293 (saisie précoce absorbée).

**Divergence documentaire à corriger dans le même geste.** `docs/stimulus-controllers.md` liste `lumine-modal-action`, `lumine-modal-crud` et `lumine-toast` dans son tableau « Why it stays eager », alors que `tests/Unit/Stimulus/StimulusLazyLoadingTest.php` les classe dans `LAZY_CONTROLLERS`. La doc et le test se contredisent depuis BKL-281, et c'est cette contradiction qui a rendu le défaut invisible : un lecteur de la doc croit ces contrôleurs eager.

**✅ Livré et mergé — PR marilenaRM/lumine-admin-bundle#25 fusionnée le 2026-09-02 (`810f82f`, branche `fix/bkl-296-modal-toast-controllers-eager`)** — implémentation :

1. **Marqueur lazy retiré.** `/* stimulusFetch: 'lazy' */` supprimé des trois fichiers contrôleurs : `assets/controllers/lumine_modal_action_controller.js`, `lumine_modal_crud_controller.js` et `lumine_toast_controller.js`.

2. **Entrées déplacées.** Les trois contrôleurs ont été déplacés de `LAZY_CONTROLLERS` vers `EAGER_CONTROLLERS` dans `tests/Unit/Stimulus/StimulusLazyLoadingTest.php`, portant le test de 5 eager / 28 lazy à **6 eager / 27 lazy** (33 total, comptage exact vérifié).

3. **Garde-fou ajouté.** Un nouveau test `testControllersOnGlobalMountPointsAreEager()` a été ajouté : il extrait les `data-controller` de deux templates comme source de vérité (`layout.html.twig` et `templates/components/FlashMessages.html.twig` — tous deux rendus inconditionnellement dans chaque page), **asserte une extraction non vide pour chaque template** (prévention du jeu de test vacuant), et échoue si l'un des contrôleurs extraits n'est pas dans `EAGER_CONTROLLERS` ou porte le marqueur lazy. Ce garde-fou aurait attrapé BKL-285 (un seul template parcouru) et tout contrôleur global oublié ultérieurement. **Point : le garde-fou couvre les deux templates**, c'est pourquoi il voit aussi le `lumine-toast` de `FlashMessages.html.twig` — le critère 4 de l'énoncé original parlait de layout.html.twig seulement, ce qui aurait raté ce contrôleur.

4. **Documentation réconciliée.** `docs/stimulus-controllers.md` : compteurs corrigés (« 6 controllers stay eager, 27 stay lazy »), deux tableaux alignés avec le test, et la colonne « Why it stays eager » énonce maintenant la raison réelle (déclaré sur un élément global, donc chunk téléchargé de toute façon, lazy n'économise rien et ouvre une fenêtre de non-liaison) au lieu de simplement l'endroit du rendu. Le nom de fichier stale `flash_messages.html.twig` a été corrigé vers `templates/components/FlashMessages.html.twig` dans les deux tableaux.

**Couverture regression.** PHPUnit **2603 tests / 0 failures / 0 errors** (delta +1 : le nouveau garde-fou), **PHPStan clean**, **Vitest 248 tests / 33 fichiers**.

**Portée :** bundle. **Dépend de :** aucune.

### BKL-297 - [debt/P3] `lumine-notifications` est `lazy` alors qu'il est déclaré sur un point de montage global — même défaut que BKL-296 ✅

**✅ Livré et mergé — PR marilenaRM/lumine-admin-bundle#34 fusionnée le 2026-09-07 (`8c6f963`, branche `fix/bkl-297-notifications-controller-eager`).** Le `⏳` posé le même jour est levé.

**Vérification comportementale ajoutée à la clôture.** La livraison n'avait été vérifiée que statiquement — listes de contrôleurs, compteurs de documentation, suites unitaires vertes — ce qui atteste que le marqueur a bien été retiré, non que la course qu'il causait a disparu. Mesuré depuis, en navigateur, contre le contrôleur désormais eager :

- le chunk du contrôleur est **toujours** requêté comme module individuel via l'importmap (`200 lumine_notifications_controller-38ObSag.js`) — passer en eager ne supprime pas la requête, il l'avance ;
- la séquence qui échouait — écrire le badge immédiatement après `page.goto('/admin')`, sans aucune barrière — n'est **plus jamais écrasée par `connect()` : 0/15**, contre 6 échecs sur 10 avant la livraison ;
- `e2e/tests/notifications.spec.ts` passe **10/10** en exécutions consécutives sans aucune synchronisation ajoutée.

**Conséquence côté app de démo :** la barrière `waitForResponse` livrée par BKL-294 (PR marilenaRM/lumine-admin-app#8) est devenue redondante et a été retirée (PR #9). Cette entrée est donc le correctif durable de BKL-294, dont le correctif app n'était qu'un contournement du comportement d'alors — cf. l'épilogue de BKL-294.

**Détail de l'implémentation.** Le marqueur `/* stimulusFetch: 'lazy' */` a été retiré de `assets/controllers/lumine_notifications_controller.js` ; l'entrée `lumine-notifications` a été déplacée de `LAZY_CONTROLLERS` vers `EAGER_CONTROLLERS` dans le test (portant le compte à 7 eager / 26 lazy, 33 total) ; `templates/components/NotificationsPanel.html.twig` a été ajoutée à la liste `GLOBAL_TEMPLATES` du garde-fou `testControllersOnGlobalMountPointsAreEager` ; les compteurs et tableaux de `docs/stimulus-controllers.md` ont été réalignés et une entrée CHANGELOG ajoutée. Vérification : PHPUnit 2603 / 14116 assertions / 0 échec (+6 assertions, 0 nouveau test), PHPStan [OK], Vitest 248 ; revue FINDINGS: 0/0/0 ; branche `fix/bkl-297-notifications-controller-eager`.

**Constat vérifié dans le code lors de BKL-296.** `lumine_notifications_controller.js` porte `/* stimulusFetch: 'lazy' */` et est listé dans `LAZY_CONTROLLERS` de `StimulusLazyLoadingTest.php`. Or `templates/components/NotificationsPanel.html.twig` (qui déclare `data-controller="lumine-notifications"` sur son élément racine) est **rendu inconditionnellement** par le layout header (`templates/layout.html.twig:106`), ce qui place ce contrôleur dans chaque page du site. C'est la **même configuration défectueuse que celle corrigée par BKL-296** sur `lumine-modal-action`, `lumine-modal-crud` et `lumine-toast`.

Le loader Stimulus ne lie aucune `data-action` tant que le contrôleur lazy n'a pas résolu son chunk dynamique — donc un clic précoce sur le panneau de notifications (qui dépend de ce contrôleur pour s'ouvrir/fermer et afficher le contenu) tombe dans la même **fenêtre d'interaction morte** sur cache froid ou réseau lent. Et le marqueur lazy n'économise aucun octet puisque le chunk est téléchargé sur chaque page de toute façon. C'est exactement le rapport coût/bénéfice défavorable de BKL-285 et BKL-296.

Le panneau est rendu sur chaque page (il figure dans l'en-tête du layout) donc le défaut touche **tous les utilisateurs de la première interaction** sur le panneau avant la résolution du chunk, pas un cas rare. Cela ne s'est pas vu sur la suite de tests parce que les fixtures de tests n'émettent aucune notification d'abord (seul `NotificationListenerTest.php` teste la dispatch, pas le UI).

**Comportement attendu :**

1. Retirer `/* stimulusFetch: 'lazy' */` de `assets/controllers/lumine_notifications_controller.js`.
2. Déplacer l'entrée `lumine-notifications` de `LAZY_CONTROLLERS` vers `EAGER_CONTROLLERS` dans `tests/Unit/Stimulus/StimulusLazyLoadingTest.php`, ce qui portera le test à **7 eager / 26 lazy** (33 total).
3. Ajouter `templates/components/NotificationsPanel.html.twig` à la liste `GLOBAL_TEMPLATES` de la constante du garde-fou `testControllersOnGlobalMountPointsAreEager` ajouté par BKL-296 (qui la couvrira lors de son exécution future).
4. Mettre à jour les compteurs et tableaux de `docs/stimulus-controllers.md` (« 7 controllers stay eager, 26 stay lazy »).

**Note : `lumine-nav-group` (sidebar) n'entre pas dans ce ticket.** Ce contrôleur est déclaré conditionnellement sur `<nav data-controller="lumine-nav-group">` dans `templates/layout.html.twig:70`, une présence subordonné à `if navigation is not empty and navigation.items|length > 0` (configuration de navigation groupée). Le montage n'est donc pas **global** — le chunk lazy ne s'est pas téléchargé une seule fois l'année si la navigation n'existe pas — donc le marqueur est légitime. L'énoncé de ce ticket concerne les montages **inconditionnels**.

**Portée :** bundle. **Dépend de :** BKL-296.

### BKL-298 - [doc/P2] `INTEGRATION.md` documente encore le namespace pré-rename `Maruf\AdminBundle\`, le chemin de ressource `@AdminBundle` et la classe `Maruf\AdminBundle\AdminBundle::class`

**Statut (2026-09-07) : ✅ livré — PR #30 mergée le 2026-09-04 (squash `ed5833c`), promotion du marqueur enregistrée le 2026-09-07.** `INTEGRATION.md` est intégralement réaligné sur le nommage courant : paquet `marilenarm/lumine-admin-bundle` (ligne 6), classe de bundle `LumineAdmin\LumineAdminBundle::class` (ligne 15), chemin de ressource `@LumineAdminBundle/config/routes.yaml` (le namespace Twig `@LumineAdmin` n'était pas concerné et n'apparaît pas dans le fichier), et les onze `use LumineAdmin\...` de l'exemple de ressource manuelle. Au titre du point 5 de l'énoncé, trois résidus supplémentaires ont été corrigés : la clé de configuration `admin:` → `lumine_admin:` (avec son commentaire de chemin de fichier), l'option `login_route` — inexistante dans l'arbre de configuration — remplacée par `logout_route: 'app_logout'` (conforme à `src/LumineAdminBundle.php` et à la recipe), et le bloc d'import de routes `# config/routes/admin.yaml` / `_admin:` devenu `# config/routes/lumine_admin.yaml` / `lumine_admin:`. Vérifications menées : grep de la chaîne complète (0 résidu `Maruf`/`maruf`/`sensiolabs`/`@AdminBundle`), revue croisée contre `src/LumineAdminBundle.php`, `composer.json` et `recipe/` (FINDINGS: 0/0/0), ancres de ce fichier stables (55 mortes avant comme après, vérifié par `github-slugger`). Branche `docs/bkl-298-integration-md-post-rename`. **BKL-301** ouvert à cette livraison pour la section « Limitations Phase 1 » d'`INTEGRATION.md`, périmée au-delà du nommage et volontairement laissée hors périmètre.

**Constat vérifié en marge de la livraison de BKL-269 (2026-09-02).** `INTEGRATION.md` n'a jamais été mis à jour lors du renommage du bundle. Il documente encore intégralement l'ancien nommage : la commande d'installation `composer require maruf/admin-bundle` (ligne 6), l'enregistrement `Maruf\AdminBundle\AdminBundle::class` dans `config/bundles.php` (ligne 15), le chemin de ressource `@AdminBundle/config/routes.yaml` (ligne 38), et onze `use Maruf\AdminBundle\...` dans l'exemple de ressource manuelle (lignes 60 à 70 : `Action\ActionCollection`, `Action\CreateAction`, `Action\DeleteAction`, `Action\EditAction`, `Attribute\AsAdminResource`, `Field\BooleanField`, `Field\DateTimeField`, `Field\EmailField`, `Field\FieldCollection`, `Field\TextField`, `Resource\AbstractResource`).

Le nommage réel, confirmé dans le code et dans `README.md`, est `Sensiolabs\LumineAdminBundle\` (`src/LumineAdminBundle.php:5` et tout l'espace de noms des classes chargées par le bundle), le chemin de ressource `@LumineAdminBundle` pour l'import des routes (`README.md:58`) et le paquet `sensiolabs/lumine-admin-bundle` (`README.md:19`). Aucune des chaînes documentées dans `INTEGRATION.md` n'existe plus dans le paquet publié.

**⚠️ Piège à ne pas retourner contre soi.** `@AdminBundle` en ligne 38 d'`INTEGRATION.md` est un **chemin de ressource de bundle** (`resource: '@AdminBundle/config/routes.yaml'`), que Symfony résout depuis le *nom de la classe de bundle* : son remplaçant est donc `@LumineAdminBundle`. Ce n'est **pas** le namespace Twig. Le namespace Twig du bundle est `@LumineAdmin` — nom de bundle **moins le suffixe `Bundle`** — et c'est bien lui que `src/LumineAdminBundle.php` utilise pour enregistrer ses templates (`'@LumineAdmin/form/lumine_form_theme.html.twig'`, lignes 129 et 238). Réécrire les `@LumineAdmin` en `@LumineAdminBundle` casserait le rendu.

**Pourquoi c'est bloquant pour un consommateur.** `INTEGRATION.md` est le guide d'intégration pas-à-pas du bundle. Un consommateur qui le suit à la lettre déclare `Maruf\AdminBundle\AdminBundle::class` dans `config/bundles.php` : cette classe n'existe pas dans le paquet publié, le bundle ne peut pas être trouvé, et l'enregistrement échoue immédiatement. Même défaut sur l'alias de ressource Twig `@AdminBundle` pour l'import des routes. Le fichier est sur le point d'être exposé publiquement par la release 0.1.0.

**Trouvé en marge de BKL-269, laissé de côté par décision mainteneur du 2026-09-02** — sollicité pour savoir s'il fallait élargir le périmètre de BKL-269 à `INTEGRATION.md`, le mainteneur a répondu de s'en tenir au périmètre du ticket (`LICENSE`, `README.md`, `composer.json`, `recipe/`, `website/`), d'où ce ticket séparé.

**Comportement attendu :**

1. Remplacer `Maruf\AdminBundle\` par le namespace racine réel du moment.
2. Remplacer le chemin de ressource `@AdminBundle` (ligne 38, import de routes) par `@LumineAdminBundle` — et ne toucher à aucun `@LumineAdmin` existant, qui est le namespace Twig et non ce chemin.
3. Remplacer `Maruf\AdminBundle\AdminBundle::class` par la classe de bundle réelle du moment.
4. Remplacer `composer require maruf/admin-bundle` (ligne 6) par le nom de paquet réel du moment.
5. Relire le reste du fichier pour tout autre résidu pré-rename (clé de configuration, tags DI) et l'aligner sur les noms confirmés dans le code.

**⚠️ Ordonnancement — à lire avant de commencer.** Ce ticket doit être livré **après BKL-299** (renommage `sensiolabs/` → `marilenarm/`, namespace `LumineAdmin\`), sinon il réécrit `INTEGRATION.md` vers `Sensiolabs\LumineAdminBundle\` que BKL-299 remplacera aussitôt — deux passes pour rien, et une fenêtre où le guide est faux d'une autre manière. Les points 1, 3 et 4 disent volontairement « du moment » plutôt que de figer un nom : appliquer ce que le code dit au moment de la livraison.

**Portée :** bundle (documentation uniquement, aucun changement `src/`). **Dépend de :** BKL-299 (ordonnancement, cf. ci-dessus) — **PR #28 mergée le 2026-09-03, ce ticket est donc débloqué** : `INTEGRATION.md` doit désormais être réécrit vers `LumineAdmin\` et `marilenarm/lumine-admin-bundle`. **Gate de release** : arbitré le 2026-09-03 comme devant précéder le tag `v0.1.0` de BKL-270.

### BKL-299 - [infra/P1] Renommer le vendor et le namespace avant le tag 0.1.0 : `marilenarm/lumine-admin-bundle`, racine `LumineAdmin`

**Statut (2026-09-03) : ✅ livré — PR #28 mergée le 2026-09-03.** ⚠️ **La fusion a effectivement cassé `lumine-admin-app`** (consommateur local par repository `path`), et immédiatement plutôt qu'à terme : le `vendor/` de l'app est un symlink vers le checkout du bundle, donc son autoloader s'est mis à pointer sur des sources ne portant plus `Sensiolabs\LumineAdminBundle` à l'instant même où `main` a bougé. Réparation sous **BKL-300** (PR #7 sur `marilenaRM/lumine-admin-app`) — la prochaine fois, merger les deux dans la même fenêtre. Branche `feat/bkl-299-vendor-namespace-rename`. Paquet `sensiolabs/lumine-admin-bundle` → `marilenarm/lumine-admin-bundle`, namespace racine `Sensiolabs\LumineAdminBundle` → `LumineAdmin`, classe de bundle `LumineAdmin\LumineAdminBundle` ; substitution scriptée, comptages avant/après assertés (2963 occurrences de namespace + 12 occurrences du nom de paquet, ramenées à 0 hors des quatre fichiers historiques assumés) ; suites à la baseline (PHPUnit 2603 / 14110 assertions / 0 failure, PHPStan `[OK]`, Vitest 248), `composer validate --strict` valide ; les points de rupture silencieuse (recipe, `is instanceof` Twig, chemins Tailwind `@source`) vérifiés à la main et non seulement par la suite verte ; correction additionnelle apportée en cours de livraison : les imports générés par `make:admin:resource` sont désormais couverts par `tests/Unit/Maker/MakeAdminResourceTest.php` (garde-fou mutation-vérifié), un `php -l` seul ne les aurait pas détectés morts. **Deux corrections à l'énoncé ci-dessous, constatées à la livraison :** la commande d'acceptation citée au point « Critère d'acceptation » est incomplète (voir note en fin de section) et les comptages du point 6 sont inexacts (voir même note).

**Arbitrage rendu le 2026-09-03**, à la clôture de BKL-269 et sur la base de DEC-022.

Le paquet s'appelle `sensiolabs/lumine-admin-bundle` et le namespace racine est `Sensiolabs\LumineAdminBundle` — **626 fichiers sous `src/` et `tests/`, 2639 occurrences** (`git grep -oE "Sensiolabs\\\\LumineAdminBundle" -- src/ tests/`). Or la mainteneure a confirmé le 2026-09-02 que **SensioLabs ne maintiendra pas ce projet**, et le fichier `LICENSE` livré par BKL-269 porte un copyright personnel. Publier sur Packagist sous un vendor qu'on n'occupe pas, pour un paquet à copyright personnel, n'est pas tenable — sur Packagist un vendor se revendique.

**Pourquoi maintenant et pas après.** Vérifié le 2026-09-03 : `git tag -l` est vide localement **et** sur `origin`, et `repo.packagist.org/p2/sensiolabs/lumine-admin-bundle.json` répond **404**. Il n'existe donc aucun consommateur et aucune compatibilité ascendante à préserver : le renommage coûte aujourd'hui zéro. Après le tag `v0.1.0`, le même renommage devient un changement cassant pour chaque application consommatrice (namespace des `use`, nom de paquet dans `composer.json`, classe dans `config/bundles.php`). C'est la seule fenêtre où ce ticket est bon marché.

**Comportement attendu :**

1. Nom de paquet `composer.json` : `sensiolabs/lumine-admin-bundle` → `marilenarm/lumine-admin-bundle`. Répercuter dans `README.md`, `website/src/content/docs/`, et partout où la commande `composer require` est documentée.
2. Namespace racine `Sensiolabs\LumineAdminBundle` → `LumineAdmin` dans `src/` et `tests/`. La classe de bundle devient `LumineAdmin\LumineAdminBundle`.
3. `composer.json` : mettre à jour `autoload.psr-4` **et** `autoload-dev.psr-4` (qui mappe aussi `Sensiolabs\LumineAdminBundle\Tests\`).
4. `recipe/manifest.json` : la clé `bundles` porte la chaîne littérale `Sensiolabs\\LumineAdminBundle\\LumineAdminBundle`, que Flex lit pour enregistrer le bundle. Un renommage qui l'oublie casse toute installation par recipe **sans que rien n'échoue à la compilation**.
5. **`config/services.yaml` et `config/routes.yaml`** — le préfixe de découverte PSR-4 (`Sensiolabs\LumineAdminBundle\:`), 14 FQCN de services et l'`AdminRouteLoader` de `routes.yaml`. Oubli bruyant : le conteneur ne compile plus.
6. **Les 5 templates Twig portant `is instanceof('Sensiolabs\\LumineAdminBundle\\…')`** — `ResourceList.html.twig`, `Table.html.twig` (12 occurrences à elle seule), `Tabs.html.twig`, `resource/show.html.twig`, plus `tests/Application/templates/admin/contact_form.html.twig`. **Oubli silencieux, et c'est le point le plus dangereux du ticket** : `is instanceof` sur un FQCN inexistant ne lève rien, il retourne `false`. Les tooltips d'action, les raccourcis de création, les colonnes empilées et les callouts d'onglet cessent simplement de s'afficher, sans erreur, sans exception, et sans qu'un test de rendu qui n'assert que le statut HTTP ne le voie.
7. Documentation : `ARCHITECTURE.md`, `ARCHITECTURE.en.md`, `COMPARATIF.md`, `DECISIONS.md`, `CHANGELOG.md`, `docs/` (13 fichiers), `website/src/content/docs/` (9 fichiers, dont `navigation.md`, `getting-started.mdx`, `index.mdx`), `README.md`. Vérifier aussi le nommage des catalogues de `translations/`.
8. Les chemins `@source "../vendor/sensiolabs/lumine-admin-bundle/templates/**/*.twig"` de la configuration Tailwind, documentés dans `README.md:79`, `docs/assets.md:14`, `docs/configuration.md:115` et `website/src/content/docs/getting-started.mdx:63` : ils portent le **nom de paquet**, donc le chemin d'installation dans `vendor/`. Un oubli ici et le CSS du bundle n'est plus scanné chez le consommateur — encore un échec silencieux, à l'exécution du build front.
9. Vérifier qu'aucune chaîne `Sensiolabs` ne subsiste : `git grep -i sensiolabs` doit ne ramener que les mentions **historiques assumées** (l'énoncé de DEC-022, les entrées de CHANGELOG antérieures, l'énoncé du présent ticket).

**Volumétrie mesurée le 2026-09-03** (`git grep -lI` sur les fichiers suivis) : **673 fichiers** au total — 238 dans `src/`, 374 dans `tests/`, 33 en Markdown/MDX, 14 en YAML, 5 en Twig, 2 en JSON. Le renommage doit être **atomique** : tout état intermédiaire où la doc et le code divergent est pire que l'état actuel.

**⚠️ Ne pas toucher, ce sont des faux positifs :**

- **Le namespace Twig `@LumineAdmin`** (`src/LumineAdminBundle.php`, lignes 129 et 238) et **le chemin de ressource `@LumineAdminBundle`** (`README.md:58`, import de routes) dérivent tous deux du **nom de la classe de bundle**, pas du namespace PHP. La classe reste `LumineAdminBundle`, donc **les deux restent valides à l'identique**. Les réécrire casse le rendu des templates ou le chargement des routes.
- **La clé de configuration `lumine_admin` et les tags DI `lumine_admin.*`** sont indépendants du namespace — inchangés.

**Critère d'acceptation :** suite verte au niveau de la baseline du jour (PHPUnit 2603 / 0 failure, PHPStan `[OK]`, Vitest 248) et `composer validate --strict` valide — **mais la suite verte ne suffit pas**, puisque trois des points ci-dessus échouent sans rien casser. À vérifier en plus, à la main :

- une installation par recipe Flex (point 4) ;
- le rendu réel d'une liste et d'un formulaire à onglets, tooltips et colonnes empilées compris (point 6) — idéalement via les specs Playwright de `lumine-admin-app`, seul juge de bout en bout des correctifs de ce bundle ;
- `git grep -c "is instanceof('Sensiolabs" -- '*.twig'` doit retourner 0 (point 6) ;
- le build Tailwind d'une application consommatrice (point 8).

**Portée :** bundle — `src/`, `tests/`, `config/`, `templates/`, `composer.json`, `recipe/`, docs et `website/`. **Dépend de :** BKL-269 (PR #27 ouverte, à fusionner d'abord — elle pose le `LICENSE` dont ce renommage est la conséquence). **Bloque :** BKL-270 (doit précéder le tag) et BKL-298 (qui doit écrire les noms d'après-renommage).

**Corrections constatées à la livraison (2026-09-03), l'énoncé ci-dessus est erroné sur deux points :**

1. La commande d'acceptation `git grep -c "is instanceof('Sensiolabs" -- '*.twig'` ne couvre pas la forme `is not instanceof(...)`, présente dans `templates/components/Table.html.twig:463` : elle aurait pu retourner 0 tout en laissant un FQCN mort en place — exactement le point 6 qu'elle est censée clore. Le motif de vérification correct est le plus large `instanceof('Sensiolabs`.
2. Les comptages du point 6 sont faux : `Table.html.twig` porte 10 occurrences de namespace, pas 12 ; `tests/Application/templates/admin/contact_form.html.twig` n'est pas un cinquième fichier `is instanceof` — son seul hit est un FQCN cité dans un commentaire Twig. Il y a en réalité 4 templates `is instanceof` pour 15 occurrences, et le total d'occurrences remplaçables était de 2963 + 12, pas 2639.


### BKL-300 - [infra/P1] Répercuter le renommage du vendor et du namespace dans `lumine-admin-app`

**Statut (2026-09-04) : ✅ livré — PR #7 mergée (merge commit `9648a29`).** PR #7 sur `marilenaRM/lumine-admin-app`, branche `feat/bkl-300-follow-vendor-namespace-rename`, commit `1af40b3`, 52 fichiers. Substitution scriptée à comptages assertés, `composer.lock`/`symfony.lock` régénérés par un `composer update` partiel (jamais édités à la main). Suite Playwright revenue **exactement à sa ligne de base : 378 passés / 3 échecs / 4 skipped** — les 3 échecs sont les pré-existants suivis (BKL-291 `employee.spec.ts:122` et `:238`, BKL-294 `notifications.spec.ts:166`), non traités ici. Le seul résidu `sensiolabs` du dépôt est l'e-mail d'un auteur de paquet tiers dans `composer.lock`, conservé intentionnellement.

**Trois corrections à l'énoncé ci-dessous, constatées à la livraison.** (1) Les comptages du point 4 sont inexacts : **426 occurrences dans 48 fichiers**, et non 425/47 — l'énoncé omettait `config/bundles.php`. (2) Le critère d'acceptation « `git grep -i sensiolabs` ne ramène plus rien » est littéralement inatteignable : `composer.lock` porte `jeanfrancois.simon@sensiolabs.com`, l'e-mail d'un auteur de paquet tiers qu'un `sed` insensible à la casse corromprait ; le critère de sortie réel est « énumérer et classer chaque résidu », pas « asserter 0 ». (3) La rupture n'était pas à venir mais **déjà effective** au moment de la livraison : BKL-299 ayant été mergée en premier, le `vendor/` symlinké de l'app résolvait déjà vers le bundle renommé.

**Deux vérifications qui ont réellement porté**, la suite verte ne prouvant presque rien sur un renommage mécanique : le marqueur Tailwind `animate-spin` — utilitaire présent uniquement dans les templates du bundle — survit dans `var/tailwind/app.built.css` (3 occurrences), ce qui prouve que le nouveau chemin `@source` est bien scanné (le mode d'échec est silencieux : aucune commande ne sort en erreur, l'app perd simplement ses styles) ; et la résolution mécanique des **128 références FQCN `LumineAdmin\...` distinctes** (littéraux de chaîne compris, pas seulement les `use`) contre le `src/` réel du bundle — 0 manquante. C'est précisément ce qu'une suite verte ne peut pas voir, un `use` mort ne provoquant une erreur fatale que sur le chemin de code qui l'instancie.

**Ouvert le 2026-09-03**, à la revue finale de BKL-299, qui a invalidé une prémisse partagée par l'énoncé de BKL-299 et par DEC-022.

Ces deux textes affirment qu'il n'existe **aucun consommateur** — vrai pour les consommateurs *publiés* (`git tag -l` vide localement et sur `origin`, Packagist en 404), faux localement : le dépôt compagnon `/home/maruf/projects/lumine-admin-app` consomme ce bundle par un repository Composer de type `path` pointant sur `../lumine-admin-bundle`, c'est-à-dire le checkout principal — donc `main` après la fusion de BKL-299.

**Constaté le 2026-09-03 dans `lumine-admin-app` :**

1. `composer.json:22` requiert `"sensiolabs/lumine-admin-bundle": "*"` — le nom de paquet n'existera plus après la fusion. **Échec bruyant**, à l'installation.
2. `config/bundles.php:10` enregistre `Sensiolabs\LumineAdminBundle\LumineAdminBundle::class`. **Échec bruyant**, au boot.
3. `assets/styles/app.css:8-9` porte `@source "../../vendor/sensiolabs/lumine-admin-bundle/…"` (templates *et* `src/`). **Échec silencieux** — le build Tailwind cesse simplement de scanner le bundle et l'application perd ses styles sans qu'aucune commande n'échoue. C'est exactement le mode de défaillance que le point 8 de BKL-299 existe pour empêcher, déplacé d'un cran, côté consommateur.
4. **425 occurrences** de l'ancien namespace dans **47 fichiers** de `src/`.

**Pourquoi c'est bloquant.** L'énoncé de BKL-299 désigne les specs Playwright de `lumine-admin-app` comme « seul juge de bout en bout » de son point 6. Tant que ce ticket n'est pas livré, ce juge est hors service : la seule suite e2e du projet ne démarre plus, et la vérification de rendu réel exigée par BKL-299 devient inexécutable.

**Comportement attendu :** appliquer dans `lumine-admin-app` la même substitution scriptée à comptages assertés que BKL-299 (`Sensiolabs\LumineAdminBundle` → `LumineAdmin`, `sensiolabs/lumine-admin-bundle` → `marilenarm/lumine-admin-bundle`), puis `composer update` du paquet path, et rejouer la suite Playwright complète — sa ligne de base connue est 378 passés / 3 échecs / 4 skipped (BKL-285).

**Critère d'acceptation :** `git grep -i sensiolabs` ne ramène plus rien dans `lumine-admin-app` hors mentions historiques assumées ; l'application boote ; le build Tailwind scanne bien `vendor/marilenarm/lumine-admin-bundle` ; suite Playwright au niveau de sa ligne de base.

**Portée :** dépôt `lumine-admin-app` uniquement — aucun changement dans ce dépôt-ci. **Dépend de :** BKL-299 (doit être livré d'abord, ou dans la même fenêtre). **Bloque :** la fusion de BKL-299 en pratique, et la vérification e2e du point 6 de BKL-299.

### BKL-301 - [doc/P3] La section « Limitations Phase 1 » d'INTEGRATION.md est périmée au-delà du nommage ✅

**Statut : ✅ Livré et mergé — PR #39 fusionnée le 2026-09-09** (branche `docs/bkl-301-integration-md-limitations`).

La section a été renommée « Limites connues » et réécrite : les quatre affirmations qu'elle portait étaient fausses (`route_prefix` hardcodé, absence de `RelationField`, absence de Live/TwigComponent, Tailwind via CDN), alors que l'énoncé du ticket n'en dénonçait que trois — la quatrième (CDN) a été trouvée au passage. Elle énonce désormais quatre limites réelles et vérifiées contre le code — la quatrième, l'exigence de l'asset `@hotwired/turbo` pour les actions modales, le CRUD en modale (`inlineModal()`) et la création inline, ajoutée en revue finale : les six templates concernés chargent leur contenu dans un `<turbo-frame>`, `symfony/ux-turbo` n'est qu'un `suggest` — c'est l'asset JavaScript qui manque, pas le paquet PHP — et l'échec est silencieux (la modale reste sur son état de chargement, sans erreur serveur). Sur une ressource en `inlineModal()`, la création perd son seul point d'entrée dans l'interface ; l'édition survit par la page *Voir*, dont le lien *Modifier* pleine page n'est pas conditionné par `isInlineModal` (`templates/resource/show.html.twig:130`, `_resource_nav.html.twig:12`, et `edit.html.twig` ne porte aucun `<turbo-frame>`) — la formulation initiale, « emporte la création et l'édition », surestimait la panne et a été resserrée en revue. Le commentaire inline mensonger sur `route_prefix` a été retiré. La relecture complète exigée par le point 3 a aussi mis au jour un `->hideInForm()` inexistant dans l'exemple de ressource manuelle, corrigé en `hideOnForm()` (la méthode réelle, celle que génère le maker). BKL-303 a été ouvert à cette relecture pour une dérive de documentation distincte, sur `README.md` et `docs/configuration.md`.

**Constaté le 2026-09-04 à la livraison de BKL-298**, qui l'a volontairement laissée hors périmètre : son ticket ne couvre que les résidus de nommage, et réécrire ces limitations est un problème d'exactitude fonctionnelle, pas de rename.

La section (lignes ~119-124 d'`INTEGRATION.md`) affirme trois choses désormais fausses : « `route_prefix` est hardcodé » — faux, configurable via `src/Routing/AdminRouteLoader.php` ; « Pas de `RelationField` » — faux, `src/Field/RelationField.php` existe ; « Pas de LiveComponent / Twig Component UX » — faux, `src/Component/*Component.php` utilisent `AsLiveComponent`/`AsTwigComponent`.

Même dérive dans le bloc de configuration du guide : le commentaire inline `# non fonctionnel Phase 1 — hardcodé` sur la ligne `route_prefix` (ligne ~26) est le même mensonge sous une autre forme.

**Comportement attendu :**

1. Réécrire ou retirer la section « Limitations Phase 1 » pour qu'elle reflète les capacités réelles du moment (vérifier chaque affirmation contre le code, pas contre la mémoire du fichier).
2. Retirer le commentaire inline mensonger sur `route_prefix`.
3. Relire le guide entier pour toute autre affirmation fonctionnelle périmée — le guide est une gate de release de fait, il sera public avec le tag `v0.1.0`.

**Portée :** documentation uniquement. **Dépend de :** BKL-298 (même fichier — à livrer après sa fusion pour éviter un conflit — condition remplie, PR #30 mergée le 2026-09-04).

### BKL-302 - [debt/P3] 23 `waitForTimeout` subsistent dans la suite E2E, dont 9 peuvent produire un vert imméritant ✅

**Constat établi le 2026-09-07, en clôturant BKL-294.** Inventaire exhaustif : `grep -rn "waitForTimeout" e2e/tests/` → **23 occurrences dans 8 fichiers**, pour **15,1 s** d'attente fixe cumulée par exécution de la suite.

BKL-287 avait posé la règle — « poser un `waitForTimeout` arbitraire est à proscrire : cela déplace la course sans la supprimer » — mais ne l'a appliquée qu'à la course `dirty-form` qu'il traitait. Le reste n'a jamais été recensé. Les entrées existantes n'en parlent nulle part ; le mot n'apparaît qu'une fois dans ce fichier, dans cette phrase de BKL-287.

Le classement ci-dessous distingue ce qui est **dangereux** de ce qui est seulement **lent** : traiter les 23 au même titre ferait rater les 9 qui comptent.

**A — L'assertion qui suit ne peut pas échouer si l'attente a été trop courte (5 occurrences, vert imméritant).**

| Occurrence | Attente | Pourquoi c'est un faux vert |
|---|---|---|
| `globalSearch.spec.ts:89` | 600 ms | assertion **négative** (`.not.toBeVisible()`) juste après une attente fixe : si le dropdown n'est pas encore rendu, le test passe pour la mauvaise raison. Le pire cas du lot — il ne testera jamais rien d'autre que sa propre lenteur. |
| `leaveRequest.spec.ts:89` | 1000 ms | sous garde `if (isVisible)`, puis assertion « un tableau **ou** un état vide est visible » — vraie avant comme après le filtrage. Doublement vacante. |
| `auditLog.spec.ts:169` | 800 ms | après filtrage, n'asserte que la visibilité du champ de recherche : vraie que le filtre se soit appliqué ou non. |
| `department.spec.ts:30` | 500 ms | `rows.count()` est une lecture **unique, sans réessai**. Si le tableau est momentanément vide pendant le rafraîchissement, `count === 0` saute toute la boucle et le test passe sans asserter quoi que ce soit. |
| `inlineCreate.spec.ts:369` | 500 ms | `count()` sans réessai immédiatement après l'attente ; `count < 2` déclenche `test.skip()`. L'attente est ici **porteuse** : une connexion lente produit un skip silencieux. |

**B — `test.skip()` sur absence : l'attente n'est pas porteuse, le motif l'est (4 occurrences).**

`inlineCreate.spec.ts:298`, `:316`, `:338`, `:403` — chacune attend 500 ms « pour que les contrôleurs Stimulus se connectent », puis `isVisible({ timeout: 3000 }).catch(() => false)` et, en cas d'absence, `test.skip()`. Le réessai de 3 s amortit ici l'attente fixe ; le défaut est le **skip sur absence**, qui transforme une fonctionnalité cassée en test « ignoré » plutôt qu'en échec. C'est exactement le piège qui a laissé passer BKL-285 (inline create mort en UI pendant que la suite restait verte). À traiter avec le groupe, mais le correctif diffère : supprimer la garde, pas l'attente.

**C — Redondantes et lentes, sans danger (12 occurrences).**

`auditLog.spec.ts:146`, `weather.spec.ts:91`, `:107`, `:125` sont suivies d'un `expect(async () => {…}).toPass({ timeout: 8000 })` ; `inlineCreate.spec.ts:202`, `:211`, `:222`, `:229`, `:248`, `:254`, `:271`, `:277` d'un `toBeVisible({ timeout: 5000 })`. Ces assertions réessaient déjà : l'attente fixe n'apporte rien qu'un ralentissement. Suppression sèche, sans remplacement.

**D — Défendables (2 occurrences).**

`rowLink.spec.ts:83` (300 ms) laisse le temps de détecter une navigation accidentelle, puis asserte que l'URL n'a pas changé. Asserter que *rien* ne s'est produit exige une fenêtre bornée : il n'existe pas d'événement à attendre. Le commentaire justifie déjà l'attente — à conserver.

`tag.spec.ts:137` (1000 ms) laisse le temps à une requête de persistance de se terminer avant de vérifier l'absence d'erreurs console. Semi-défendable, et améliorable : attendre la réponse HTTP du réordonnancement plutôt qu'une durée.

**Correctif attendu, par groupe :** A → remplacer par une attente sur l'événement réellement visé (réponse réseau du filtre, ou assertion positive sur l'état d'arrivée plutôt que négative sur l'état de départ) ; B → supprimer le `test.skip()` sur absence, un bouton manquant doit être rouge ; C → suppression sèche ; D → conserver `rowLink`, convertir `tag` en `waitForResponse`.

**Ne pas traiter ce lot comme une passe cosmétique.** Les 12 du groupe C ne coûtent que du temps ; les 9 des groupes A et B sont des tests qui rapportent vert sans rien vérifier. Le gain de 15,1 s par exécution est un effet secondaire, pas l'objectif.

**Portée :** app de démo (`lumine-admin-app`), fichiers de specs uniquement. **Dépend de :** aucune. **Origine de la règle :** BKL-287 (clôturé) ; **illustration du coût :** BKL-285 (fonctionnalité morte non détectée), BKL-293 (course produit masquée en E2E).

**Statut : ✅ Livré et mergé — PR marilenaRM/lumine-admin-app#10 (squash `948f073`).** Attentes fixes et gardes « skip sur absence » retirées de la suite E2E. **À noter pour la méthode** : cette clôture arrivait en retard sur le code, ce fichier affichant encore le ticket comme ouvert alors que sa PR était fusionnée depuis un moment — la portée étant app-only, sa PR vivait dans l'autre dépôt et le contrôle « une PR mergée nomme-t-elle cet id » n'avait été fait que sur le bundle. Le contrôle doit porter sur **tous** les dépôts où un ticket peut vivre, pas seulement celui où l'on se trouve.

### BKL-303 - [doc/P2] README.md et docs/configuration.md documentent la clé fantôme security.login_route et n'ont aucune trace d'events ni d'audit_log ✅

**Constaté le 2026-09-07, en relisant `INTEGRATION.md` de bout en bout au titre du point 3 de BKL-301** — dérive hors périmètre de cette correction, qui ne touchait qu'`INTEGRATION.md`.

`README.md:71` documente `security.login_route: 'app_login'`. Cette clé **n'existe pas** dans l'arbre de configuration : `src/LumineAdminBundle.php:88-92` ne déclare sous `security` que `guard_role` (défaut `ROLE_ADMIN`) et `logout_route` (défaut `app_logout`). `docs/configuration.md:237` porte en plus une section entière `### \`security.login_route\`` avec tableau clé/défaut/type et description — la même clé fantôme, documentée comme si elle existait.

Symétriquement, `security.logout_route`, qui existe réellement, n'est documentée ni dans `README.md` ni dans `docs/configuration.md`.

Deux nœuds de configuration réels ne sont documentés nulle part : `events` (`enabled`, `create`, `update`, `delete`, `replicate`, tous `true` par défaut) et `audit_log` — `docs/configuration.md` n'en contient aucune occurrence.

Origine de la dérive : BKL-298 a corrigé exactement ce défaut (`login_route` → `logout_route`) dans `INTEGRATION.md`, sans propager la correction aux deux autres fichiers.

**Pourquoi c'est bloquant.** `README.md` et `docs/configuration.md` seront publics avec le tag `v0.1.0`. Un intégrateur qui copie `login_route` obtient une clé silencieusement ignorée par l'arbre de configuration — ou une erreur de configuration selon la strictness — et ne trouve nulle part la clé réelle.

**Comportement attendu :**

1. Remplacer `login_route` par `logout_route` dans `README.md` et `docs/configuration.md`, en vérifiant chaque occurrence contre l'arbre de configuration plutôt qu'en corrigeant au jugé.
2. Documenter `events` (`enabled`, `create`, `update`, `delete`, `replicate`) et `audit_log` dans `docs/configuration.md`.
3. Passer l'arbre de configuration (`LumineAdmin\LumineAdminBundle::configure()`) en revue exhaustive, nœud par nœud, pour aligner `README.md` et `docs/configuration.md` dessus — pas une correction au cas par cas de ces seuls symptômes.

**Portée :** documentation uniquement (`README.md`, `docs/configuration.md`). **Dépend de :** aucune.

**Statut : ✅ Livré et mergé — PR #43 fusionnée le 2026-09-11.** Les 17 nœuds réels de `configure()` sont désormais tous documentés et aucune clé fantôme ne subsiste dans les trois fichiers. **Correction au décompte de l'énoncé : 6 défauts, pas 3.** Le fantôme `login_route` avait **6 occurrences dans 3 fichiers** — l'énoncé n'en citait que deux et omettait `docs/configuration.md:56`, `:75`, `:241` et surtout **`docs/security.md:73`**, fichier qu'il ne mentionne nulle part. Plus grave, **la description du fantôme était fausse indépendamment du nom de clé** : elle annonçait un lien « Back to login » et une redirection d'accès refusé, alors que la valeur alimente un **lien de déconnexion dans la sidebar** (`src/Twig/AdminExtension.php:58-59` → `templates/components/Sidebar.html.twig:183`), masqué si la route ne résout pas — renommer la clé aurait laissé une phrase fausse derrière. Enfin `rtl_locales` avait une section mais manquait au bloc de clés qui se présente comme exhaustif. En revanche la liste d'omissions de l'énoncé était **complète** : `impersonation` était déjà documenté. **Reste ouvert hors périmètre :** `website/src/content/docs/` est une copie abrégée maintenue à la main, non générée depuis `docs/`, où 4 occurrences du fantôme subsistaient — traitées séparément (PR #48).

### BKL-304 - [review-debt/P4] La branche tabs de `show.html.twig` ne rend ni la description ni les colonnes d'un `Tab`, alors que le rendu show des `Section` affiche leur description ✅

**Constat établi le 2026-09-07, en relisant la revue finale pré-PR de BKL-292, délibérément laissé hors de son périmètre.**

Vérification dans les templates du bundle :

- `templates/resource/show.html.twig` rend `section.getDescription` dans l'en-tête de chaque section (lignes ~192-194).
- Sa branche inline `{% elseif item.type == 'tabs' %}` (lignes ~253-269) rend les `Tab` en lecture seule, pairs dt/dd — c'est un rendu de liste de définitions, pas de structure d'onglets.
- Cette branche n'a aucun emplacement ni pour la description d'un `Tab` ni pour sa grille de colonnes.

**Conséquence :** depuis que BKL-292 a doté `Tab` de `withDescription()` et `withColumns()`, un `Tab` configuré avec ces deux méthodes affiche son sous-titre et sa grille correctement sur les pages new/edit — mais les perd silencieusement sur la page show. C'est la même régression cosmétique silencieuse que BKL-292 fermait sur new/edit : l'invariant « conversion `Section` → `Tabs` sans perte de mise en page » n'est qu'à moitié couvert.

**Correctif attendu :** doter la branche tabs de `show.html.twig` d'un rendu de `tab.getDescription()` au même style que celui des `Section` (en en-tête ou sous le titre du tab). Arbitrer aussi si `withColumns()` a un sens en lecture seule dt/dd — le rendu des `Section` sur show est la référence à miroiter.

**Portée :** bundle. **Dépend de :** BKL-292 (fusion de sa PR).

**Statut : ✅ Livré et mergé — PR #45 fusionnée le 2026-09-11.** La branche tabs de `show.html.twig` rend désormais `tab.getDescription()` en premier enfant de chaque panneau, avec les classes de texte et le `|trans` de la description de la branche `section`. **Arbitrage tranché sur preuve, pas sur préférence :** `withColumns()` est délibérément **non** honoré sur show, parce que `Section` ne l'honore pas non plus — `grep -c getColumns templates/resource/show.html.twig` renvoie **0** et la branche section dispose ses champs en pile `divide-y` plate. L'invariant à rétablir était la parité `Section`/`Tab`, pas un rendu show plus riche. **Honnêteté de test consignée dans la PR :** sur les 3 tests ajoutés, **un seul** est porteur (`testShowPageRendersTabDescription`, vérifié rouge contre le template non modifié) ; les deux autres sont verts sur `main` par construction et sont présentés comme caractérisation, pas comme preuve.

### BKL-305 - [infra/P2] `lint:twig` n'est jamais enregistrée : `symfony/console` en `require-dev` empêche TwigBundle de charger ses commandes, donc `./bin/agent-check` ne peut pas aller au bout ✅

**Constat vérifié en exécutant `./bin/agent-check` de bout en bout à la livraison de BKL-295 (2026-09-07), une fois levés les deux blocages qui empêchaient jusque-là d'atteindre cette étape.** Le script franchit `composer validate`, PHPStan, les commandes Doctrine, PHPUnit et `lint:container`, puis meurt sur :

```
[critical] Error thrown while running command "'lint:twig' templates".
Message: "Command "lint:twig" is not defined.
```

**Cause établie, pas supposée.** `vendor/symfony/twig-bundle/Command/LintCommand.php` existe bien et porte `#[AsCommand(name: 'lint:twig')]`, et le service `twig.command.lint` est bien déclaré dans `Resources/config/console.php`. Mais `TwigExtension` ne charge ce fichier que sous condition (`DependencyInjection/TwigExtension.php:52`) :

```php
if ($container::willBeAvailable('symfony/console', Application::class, ['symfony/twig-bundle'])) {
    $loader->load('console.php');
}
```

Or `symfony/console` est déclaré en **`require-dev` seulement** dans le `composer.json` du bundle. `willBeAvailable()` renvoie faux pour un paquet installé uniquement en dépendance de développement et non exigé par l'un des paquets parents cités — vérifié à l'exécution dans le conteneur : `InstalledVersions::isInstalled('symfony/console')` vaut `true` mais `InstalledVersions::isInstalled('symfony/console', false)` vaut `false`. `console.php` n'est donc jamais chargé et la commande n'existe pas. `php tests/Application/bin/console list` le confirme (le bundle n'a pas de `bin/console` à lui : `bin/` ne contient que `agent-check` et `test-js`) : `lint:container`, `lint:translations`, `lint:xliff` et `lint:yaml` sont présentes, `lint:twig` est absente.

**Conséquence.** `./bin/agent-check` **n'a jamais pu se terminer**, indépendamment de la collision de port traitée par BKL-295 : même sur une stack saine et dans le checkout principal, il sort en erreur à cette étape. Les templates Twig ne sont donc lintés nulle part, ni ici ni en CI (le workflow passe par le module Dagger, qui n'exécute pas ce script).

**Même classe de défaut que BKL-278** — `symfony/ux-icons` était en `require-dev` alors qu'il était utilisé sans garde en production. Ici la dépendance manquante ne casse pas le rendu mais désactive silencieusement une étape de qualité.

**À arbitrer, car ce n'est pas une correction mécanique :** promouvoir `symfony/console` en `require` change le contrat de dépendances du paquet publié et mérite une décision explicite (le bundle expose un maker, `make:admin:resource`, ce qui plaide pour) ; l'alternative est de retirer l'étape `lint:twig` du script, ce qui revient à acter que les templates ne sont pas lintés. Ne pas se contenter de rendre l'étape tolérante à l'échec : cela transformerait un échec visible en étape sautée sans bruit, précisément le défaut que BKL-295 corrigeait.

**Portée :** bundle (`composer.json`, `bin/agent-check`). **Dépend de :** aucune. **Ouvert à la livraison de** BKL-295.

**Statut : ✅ Livré et mergé — PR #44 fusionnée le 2026-09-11.** Arbitrage du mainteneur : `symfony/console` promu en `require` (contrainte inchangée), l'alternative « retirer l'étape » écartée. Le maillon mécanique a été testé et non déduit : `InstalledVersions::isInstalled('symfony/console', false)` passe de `false` à `true` et `dev_requirement` de `true` à `false` dans `installed.php`, après quoi `lint:twig` apparaît. **Critère central vérifié par exécution** : `./bin/agent-check` sort en 1 sur `lint:twig` avant, en 0 après (`agent-check passed`). **Contre l'attente de l'énoncé, aucun défaut en aval** — les 46 templates étaient déjà syntaxiquement valides (`[OK] All 46 Twig files contain valid syntax`, 46 correspondant au `find`, donc l'étape a réellement lintré) et `lint:yaml --parse-tags config`, jamais atteinte non plus jusqu'ici, passe aussi. **Nuance d'exactitude apportée à la justification de l'énoncé** : `symfony/maker-bundle` reste légitimement en `require-dev`, le maker étant enregistré sous garde `class_exists()` ; l'argument qui tient est que `src/Maker/MakeAdminResource.php` importe `Symfony\Component\Console\*` sans garde, console n'étant jusqu'ici atteignable que transitivement.

### BKL-306 - [bug/P2] Un champ masqué par `setPermission()` mais requis par la validation rend l'entité incréable, et rien ne le signale

**Statut :** ✅ Livré et mergé — PR #53 fusionnée le 2026-09-14

**Constat établi à la livraison de BKL-291 (2026-09-11), délibérément laissé hors de son périmètre — celle-ci a traité l'instance applicative (`Employee::$salary`), pas la classe de défaut.**

Un champ retiré du formulaire par `setPermission()` conserve sa valeur par défaut, que les contraintes Symfony Validator portées par la propriété continuent d'évaluer. Si ces contraintes rejettent ce défaut, le formulaire se réaffiche avec une erreur **sans aucun champ visible permettant de la corriger** : ce n'est pas un refus de permission, c'est une impasse. Le bundle ne dispose d'aucun mécanisme pour réconcilier les deux.

Faits vérifiés dans le code :

- Le filtre de permission était implémenté **deux fois**, chacun avec son propre `isFieldPermissionGranted()` privé : `src/Field/FieldCollection.php` (`getFormFields()`) et `src/Field/FormSectionBuilder.php` (`buildFormSections()`). Le premier produit l'impasse — `AdminController` n'ajoute au form builder que le résultat de `getFormFields()` — le second ne servant qu'à la mise en page. Duplication corrigée à la livraison.
- Ni l'un ni l'autre ne communiquait au formulaire la liste des champs retirés, donc aucune contrainte ne pouvait être neutralisée en conséquence.
- `AbstractResource::configureFormOptions(string $operation)` permet bien de passer des `validation_groups`, mais ne reçoit que l'opération — jamais les rôles accordés — donc une resource ne peut pas s'en servir pour conditionner la validation aux permissions effectives.
- `tests/Functional/FieldPermissionsFunctionalTest.php` ne **soumettait aucun formulaire** : la couverture de l'interaction permission/validation était entièrement absente, ce qui explique que le défaut ait survécu à BKL-259.

**Pourquoi les autres `setPermission()` de la démo ne l'ont pas révélé** (vérifié, et instructif pour le correctif) : `Employee::$hireDate` est sauf deux fois — son `Expression` accorde `ROLE_ADMIN` et le constructeur initialise la date — et `User::$password` ne porte aucune contrainte. `Employee::$salary` était le seul cas dangereux des trois.

**Direction retenue : détecter la contradiction et échouer bruyamment en dev.**

La direction alternative, faire recevoir à `configureFormOptions()` les permissions effectives via un paramètre optionnel, serait un BC break fatal : ajout d'une signature `configureFormOptions(string $operation, array $denied = []): array` tue toute subclasse overridant le proto documenté `configureFormOptions(string $operation): array` en PHP 8.3 avec `Fatal error: Declaration of C::f(string $op): array must be compatible with P::f(string $op, array $denied = []): array`. `docs/public-api.md:22` désigne `AbstractResource` comme « le point d'extension stable principal » et `docs/public-api.md:481` n'autorise ajouter un argument que « quand la compatibilité PHP permet aux subclasses existantes et aux appelants de continuer à fonctionner ». `AbstractResource` reste inchangée à la livraison.

**Correctif livré :**

- Nouvelle classe `LumineAdmin\Field\FieldPermissionValidationGuard` — appelée une seule fois depuis `AdminController::buildEntityForm()` après le calcul de `$formOptions` et avant la création du form builder. Pour chaque champ masqué pour une raison de permission, elle valide la propriété de l'entité avec sa valeur courante et les `validation_groups` effectives du formulaire ; si une contrainte est violée, elle lève `LumineAdmin\Field\FieldPermissionValidationConflictException` (une `\LogicException`).
- Détection **inoffensive en production** : gater sur `kernel.debug`, no-op si le service `validator` est absent ou absorbée quand la résolution des `validation_groups` échappe à l'analyse statique (Closure, Callable, GroupSequence, array hétérogène). Capture aussi les `Symfony\Component\Validator\Exception\ValidatorException` et saute le champ — un nom de champ ne correspond pas toujours à une propriété mappée.
- Déduplication : `FieldCollection::isFieldPermissionGranted()` est rendue `public`, la copie privée de `FormSectionBuilder` supprimée — `buildFormSections()` et `buildDetailSections()` délèguent à `FieldCollection`.
- Nouvelle méthode `FieldCollection::getPermissionDeniedFormFields(Security): array` énumère exactement ce que `getFormFields()` retire pour une raison de permission.

**Trois limites délibérées** — consignées en conséquence de DEC-023 et énoncées dans la PR comme dans la documentation, plutôt que passées sous silence :

- La garde est un **diagnostic de développement** : elle ne se déclenche que sous `kernel.debug`. En production le comportement est strictement inchangé — une resource dont l'auteur ne traite pas la contradiction reste aussi bloquée qu'avant. C'est la conséquence assumée de l'interdiction posée par ce ticket : le bundle ne choisit pas un défaut à la place de l'application.
- Les contraintes portées seulement dans un groupe de validation personnalisé ne sont **pas** détectées si le formulaire n'active pas ce groupe : la garde juge sur les groupes effectifs du formulaire, pas sur l'ensemble des contraintes déclarées.
- La garde couvre uniquement les formulaires construits via `AdminController::buildEntityForm()` — `InlineCreateController` et `ReactiveFormController`, qui les construisent par d'autres chemins, ne sont **pas** couverts.

**Portée :** bundle : `src/Field/FieldPermissionValidationGuard.php`, `src/Field/FieldPermissionValidationConflictException.php`, modifications à `src/Field/FieldCollection.php`, `src/Field/FormSectionBuilder.php`, `src/Controller/AdminController.php`, `config/services.yaml`, `tests/Unit/Field/FieldPermissionValidationGuardTest.php`, `tests/Unit/Field/FieldCollectionTest.php`, `tests/Fixtures/Entity/ConstrainedDefaultRecord.php`, `tests/Functional/FieldPermissionsFunctionalTest.php`. **Dépend de :** aucune. **Décision d'architecture** : DEC-023. **Livré le** 2026-09-14 sur branche `feat/bkl-306-hidden-required-field`.

### BKL-307 - [debt/P4] Le tableau des 29 routes de `docs/configuration.md` et de sa copie website n'est adossé à aucun test — une route renommée les rend faux en silence

**Statut :** ✅ livré et mergé — **PR #56 le 2026-09-14** (`tests/Unit/Infra/DocumentedRoutesTest.php` vérifié présent sur `origin/main`) — le test confronte les deux tableaux à `AdminRouteLoader` sur le nom, le chemin et la méthode, dans les deux sens, en ancrant la lecture sur le tableau à quatre colonnes (le piège des deux lignes du tableau notifications est donc écarté par construction). **Arbitrage tranché : les conventions d'écriture `ANY` et `GET/POST` sont assumées et assertées**, parce que `docs/configuration.md` énonce déjà la première en prose sous le tableau — une convention que la documentation explique à ses lecteurs est un contrat. La colonne `Action` reste hors assertion. 0 écart à la livraison, comme à l'ouverture : le garde-fou est préventif.

**Constat établi le 2026-09-11 à la livraison de la PR #48**, et consigné dès ce moment comme limite délibérée dans `docs/internal/website-docs-sync.md` — ce ticket est la reprise de cette limite, pas une découverte ultérieure.

Faits vérifiés, pas déduits :

- Le tableau des routes vit en **deux exemplaires** : `docs/configuration.md:481-509` (29 lignes) et son miroir dans `website/src/content/docs/configuration.md`, que la PR #48 porte de 8 à 29 lignes. Rien ne génère l'un depuis l'autre.
- `src/Routing/AdminRouteLoader.php` contient **31 appels `$routes->add()`** : 29 noms statiques, plus deux noms dynamiques (`$page->getRouteName()` pour les pages autoconfigurées, `$action['routeName']` pour `#[AdminAction]`) qui n'ont pas leur place dans un tableau fixe.
- **Comparaison mécanique nom / chemin / méthode faite le 2026-09-11 : 0 écart.** Ce ticket est préventif, pas correctif : rien n'est faux à cet instant, et rien ne garantit que ça le reste.
- Le garde-fou livré par la PR #48, `tests/Unit/Infra/DocumentedConfigKeysTest.php`, ne couvre **que les clés de configuration**. Une suite verte ne dit rien du tableau des routes.

**Pourquoi ce n'est pas théorique.** La copie website portait exactement cette dérive jusqu'à la PR #48 : elle annonçait « Eight routes are generated automatically » sur 8 lignes, avec une colonne `Method` que le loader dément — `admin_dashboard`, `admin_resource_list`, `admin_resource_new`, `admin_resource_show` et `admin_resource_edit` ne posent aucun `methods:`. Personne ne l'avait vu parce que rien ne le regardait.

**Conséquence.** Renommer une route, en ajouter une ou restreindre sa méthode laisse les deux tableaux faux sans aucun signal — et c'est ce tableau qu'un intégrateur lit pour générer ses URLs et écrire ses tests.

**Correctif attendu.** Un test unitaire qui confronte les deux tableaux à la collection rendue par le loader, sur le nom, le chemin et la méthode, **dans les deux sens** (ligne documentée sans route, route sans ligne). Aucun kernel à booter : `AdminRouteLoader` s'instancie directement, précédent en place à `tests/Unit/Routing/AdminRouteLoaderTest.php:57` (`(new AdminRouteLoader('/admin'))()`), et laisser ses deux registres optionnels à `null` écarte naturellement les routes dynamiques.

**Piège vérifié, à ne pas redécouvrir.** `docs/configuration.md` contient **31** lignes commençant par `` | `admin_ `` et non 29 : les deux dernières (lignes 746-747) appartiennent à un second tableau à deux colonnes qui décrit les routes de notifications. Un test qui se contente de ce préfixe croira à deux lignes malformées. Ancrer la lecture sur le tableau à quatre colonnes.

**À arbitrer, car le test fige des conventions de rédaction.** Le tableau écrit `ANY` l'absence de `methods:` et `GET/POST` la jointure de deux méthodes ; ce sont des choix d'écriture qu'une assertion transformerait en contrat. Soit on les assume et on les énonce comme tels, soit le test normalise plus souplement. La colonne `Action` est de la prose libre : la laisser hors assertion.

**Hors périmètre :** l'inventaire des champs, l'autre fait transcrit à la main relevé par la PR #48. Ses énoncés chiffrés y ont été remplacés par un renvoi à la référence, ce qui supprime la dérive sans test ; le rouvrir ici mélangerait deux problèmes.

**Portée :** bundle (`tests/Unit/Infra/`, plus la section « Conséquences » de `docs/internal/website-docs-sync.md`, qui énumère ce qui reste non gardé et devra être amendée). **Dépend de :** fusion de la PR #48, qui crée `docs/internal/website-docs-sync.md` et porte la copie website à 29 lignes. **Ouvert à la livraison de** la PR #48.

### BKL-308 - [demo/P2] L'impersonation n'a aucune vitrine : les trois conditions de rendu du widget sont absentes de l'app de démo

**Constat vérifié dans le code le 2026-09-14**, lors d'un audit de représentativité de l'app de démo demandé par le mainteneur (« l'app de démo est-elle représentative de toutes les fonctionnalités offertes par le bundle ? »).

Le widget switch-user n'est rendu que si trois conditions sont réunies simultanément — `templates/components/Sidebar.html.twig:159` exige `admin.impersonation_enabled and is_granted('ROLE_ALLOWED_TO_SWITCH')`, et Symfony exige en plus `switch_user` sur le firewall pour que `_switch_user` ait le moindre effet. Le drapeau Twig vient de `src/Twig/AdminExtension.php:60`, alimenté par le paramètre `lumine_admin.impersonation` (`src/LumineAdminBundle.php:200`), dont `enabled` vaut `false` par défaut (`src/LumineAdminBundle.php:107`).

Les trois sont absentes côté démo, vérifiées une à une :

- `config/packages/lumine_admin.yaml` ne déclare aucune clé `impersonation` — le défaut `false` s'applique.
- `config/packages/security.yaml` ne déclare pas `switch_user` sur le firewall `main` (lignes 21-33). Même drapeau à `true`, rien ne se passerait.
- Aucun utilisateur des fixtures ne porte `ROLE_ALLOWED_TO_SWITCH` (`grep -rn ROLE_ALLOWED_TO_SWITCH app/src/ app/config/ app/e2e/` ne remonte qu'une ligne de `config/reference.php`, le dump de référence Symfony, jamais exécuté).

**Ce que ce ticket ne traite pas.** `README.md:5` de l'app annonçait que celle-ci « exercises the full feature set of the bundle — ... soft-delete, impersonation… ». La mention a été retirée le 2026-09-14, à l'audit. Le mensonge est corrigé ; ce ticket porte sur le trou qu'il recouvrait.

**Pourquoi ça compte.** L'impersonation est la seule capacité du bundle qui dispose d'un rendu UI complet — widget de saisie, bandeau « impersonation active », lien de sortie, 5 clés de traduction (`impersonation.active`, `.exit`, `.label`, `.placeholder`, `.switch`) — et d'aucune démonstration. Un intégrateur qui lit `docs/security.md` n'a nulle part où la voir fonctionner.

**Comportement attendu.** Depuis la démo, un super-admin prend l'identité d'un autre utilisateur, voit le bandeau d'impersonation active, et en sort par le lien dédié.

**À arbitrer, car c'est une décision de sécurité et non un ornement de démo.** Ouvrir `switch_user` à `ROLE_ADMIN` rendrait tout administrateur capable de devenir n'importe qui, y compris un super-admin — c'est une escalade de privilèges, pas une commodité. Restreindre à `ROLE_SUPER_ADMIN` est le choix défendable, mais il doit être énoncé explicitement plutôt que déduit, et la démo porte des comptes aux deux rôles.

**Arbitrage tranché le 2026-09-14 : `ROLE_ADMIN`.** Décision du mainteneur, prise en connaissance de la réserve ci-dessus et **contre la recommandation `ROLE_SUPER_ADMIN`**. La conséquence est celle que le paragraphe précédent décrit et qui reste vraie : dans la démo, tout porteur de `ROLE_ADMIN` pourra prendre l'identité d'un `ROLE_SUPER_ADMIN`. À l'implémentation, deux exigences non négociables découlent de ce choix — la configuration `switch_user` doit rester cantonnée au dépôt de démonstration et ne jamais être proposée comme défaut dans `docs/security.md`, et le ticket doit porter une note visible expliquant que ce réglage est un raccourci de vitrine et non une recommandation d'intégration.

**Statut :** ✅ livré et mergé le 2026-09-17, en deux PR. **Correctif du bundle, PR #63** (merge `6d0af17`) : le « Dépend de : aucune » ci-dessous était faux. `templates/components/Sidebar.html.twig` conditionnait le bandeau et le lien de sortie à `is_granted('ROLE_PREVIOUS_ADMIN')`, rôle qu'aucune version de Symfony prise en charge par le bundle n'accorde à un utilisateur substitué : le bandeau ne s'affichait jamais. La condition teste désormais `IS_IMPERSONATOR`, et `ImpersonationTest`, qui simulait l'état en stockant le rôle littéral, effectue une vraie bascule. **Vitrine, PR app #21** (merge `b67973f`) : `impersonation.enabled: true`, `switch_user: true` et `role_hierarchy: { ROLE_ADMIN: [ROLE_ALLOWED_TO_SWITCH] }`, sans modification des fixtures. `e2e/tests/impersonation.spec.ts` s'authentifie dans ses propres contextes de navigation : `admin@example.com` prend l'identité de `hr@example.com`, voit le bandeau et sort par le lien ; `hr@example.com`, administrateur sans `ROLE_SUPER_ADMIN`, prend celle du super-admin ; un `ROLE_USER` est refusé. Le widget ajoutant un champ texte à la sidebar de chaque page, trois specs existantes ont été ajustées : `category` et `order` à la conception, `department` après que la suite complète l'a révélé.

**Note exigée par l'arbitrage : ce réglage est un raccourci de vitrine, pas une recommandation d'intégration.** Dans la démo, tout porteur de `ROLE_ADMIN` peut prendre l'identité de n'importe quel utilisateur, `ROLE_SUPER_ADMIN` compris. La même note figure à côté du réglage dans `config/packages/security.yaml` et dans la ligne de `docs/demo-coverage.md` ; la documentation du bundle garde son exemple restreint à `ROLE_SUPER_ADMIN`.

**Portée :** app de démo (`config/packages/lumine_admin.yaml`, `config/packages/security.yaml`, `src/DataFixtures/AppFixtures.php`, `e2e/tests/`, `docs/demo-coverage.md`). **Dépend de :** aucune. **Ouvert le** 2026-09-14 à l'audit de représentativité de la démo.

### BKL-309 - [demo/P3] Le RTL n'est atteignable dans aucun environnement de la démo, et la config qui devait le rendre atteignable est morte

**Constat vérifié dans le code le 2026-09-14**, même audit que BKL-308.

`docs/rtl.md` annonce que le bundle rend `dir="rtl"` sur `<html>` quand la locale admin courante appartient à `rtl_locales` (défaut `['ar', 'he', 'fa', 'ur']`, `src/LumineAdminBundle.php:84`). La condition nécessaire est qu'une locale RTL figure dans `locales`, dont le défaut est `['en', 'fr']` (`src/LumineAdminBundle.php:80`).

Côté démo, `config/packages/lumine_admin.yaml` ne déclare `locales: ['en', 'fr', 'ar']` **que sous `when@test`**. Conséquences vérifiées :

- En `dev` et en `prod` — les deux seuls environnements que la démo fait tourner (`make install` puis `http://localhost:8081`) — le sélecteur de langue n'expose que `en` et `fr`. Aucun chemin utilisateur ne produit `dir="rtl"`.
- Le bloc `when@test` ne sert rien : `phpunit.dist.xml` pointe son unique testsuite sur `tests/`, qui ne contient que `bootstrap.php` — **zéro classe de test dans le dépôt app**. Aucun processus de ce dépôt ne s'exécute en `APP_ENV=test`. C'est le même fait que la PR #52 a relevé en rétrogradant BKL-236 à « partiel ».
- La suite Playwright ne compense pas : elle attaque l'application en `dev`, et `grep -rn 'rtl\|dir=' app/e2e/tests/` ne remonte **aucune** occurrence. Le RTL n'est pas davantage couvert e2e.

**Conséquence.** La déclaration `ar` sous `when@test` donne l'apparence d'une couverture RTL sans en produire aucune, ni visuelle ni testée. C'est plus trompeur qu'une absence franche : un relecteur qui ouvre le fichier conclut que le cas est traité.

**Correctif attendu.** Rendre `ar` atteignable depuis l'application navigable — donc `locales` hors de tout bloc `when@` — et ajouter une spec e2e qui bascule sur `ar` et assert `dir="rtl"` sur `<html>`. Si le mainteneur préfère ne pas exposer l'arabe dans le sélecteur par défaut de la démo, alors retirer la ligne morte de `when@test` et acter dans `docs/demo-coverage.md` que le RTL est classé « not UI-representable » — ce que sa couverture actuelle traduirait honnêtement.

**Piège vérifié, à ne pas redécouvrir.** Le bundle livre 8 catalogues de traduction (`en, fr, de, es, it, pt, nl, pl`) mais **aucun `ar`** : passer la démo en `ar` affichera les clés non traduites ou le repli `en`, selon la configuration de `framework.translator.fallbacks`. Le test doit assert la **direction** du document, pas un libellé traduit, sous peine d'être rouge pour une raison sans rapport avec le RTL.

**Statut :** ✅ livré et mergé — **PR app #18 le 2026-09-16** (merge `90be438`). **Arbitrage du mainteneur, 2026-09-16 : seconde sortie.** La ligne morte `locales: ['en', 'fr', 'ar']` quitte `when@test`, et `docs/demo-coverage.md` classe la direction RTL « not UI-representable », avec `tests/Functional/RtlDirectionTest.php` du bundle pour preuve. **Le « piège vérifié » ci-dessus est faux** : le bundle livre `translations/LumineAdminBundle.ar.yaml`, dont `LocaleParityTest` impose les mêmes clés qu'à `en`. La décision a été reprise en connaissance de cause, pour une autre raison : les catalogues propres à la démo n'existent qu'en anglais et en français, et une bascule en `ar` afficherait une interface à moitié traduite.

**Portée :** app de démo (`config/packages/lumine_admin.yaml`, `e2e/tests/locale.spec.ts`, `docs/demo-coverage.md`). **Dépend de :** aucune. **Ouvert le** 2026-09-14 à l'audit de représentativité de la démo.

### BKL-310 - [demo/P3] Les huit événements CRUD du bundle n'ont aucun consommateur dans la démo, qui démontre à leur place un contournement Doctrine

**Constat vérifié dans le code le 2026-09-14**, même audit que BKL-308.

Le bundle expose huit événements de cycle de vie — `BeforeCreate`, `AfterCreate`, `BeforeUpdate`, `AfterUpdate`, `BeforeDelete`, `AfterDelete`, `BeforeReplicate`, `AfterReplicate` (`src/Event/`) — pilotés par la clé de configuration `events` (`src/LumineAdminBundle.php:94-102`, tous les sous-drapeaux à `true` par défaut). C'est le point d'extension recommandé pour brancher du métier sur les écritures de l'admin.

`grep -rn 'LumineAdmin.Event' app/src/` ne remonte **aucune** occurrence : aucun listener, aucun subscriber de la démo ne les consomme.

Le fait notable n'est pas l'absence, c'est ce qui occupe la place. `src/EventSubscriber/OrderCancellationNotifier.php` écoute `Doctrine\ORM\Events::preUpdate` et documente en en-tête (lignes 15-26) pourquoi il n'utilise pas les événements du bundle : les hooks `before()`/`after()` d'une `ModalAction` ne reçoivent que `($record, $data, DataProviderInterface $dataProvider)`, et `DataProviderInterface` étant ORM-agnostique par construction, ils n'ont aucune route vers un service applicatif comme `NotificationService`.

**Ce que ce constat dit du bundle, et qu'il faut trancher avant d'écrire la démo.** Le raisonnement du subscriber porte sur les hooks d'action, pas sur les événements `src/Event/` — qui, eux, transitent par le dispatcher et donc par le conteneur. Soit les événements répondent au besoin et la démo doit les employer ; soit ils ne le permettent pas non plus, et c'est alors un défaut du point d'extension lui-même, pas un manque de vitrine. **Vérifier lequel avant d'ouvrir le clavier** : ce ticket est classé `[demo]` sur l'hypothèse la plus favorable, et devra être requalifié `[bug]` si la seconde lecture est la bonne.

**Comportement attendu, sous réserve de l'arbitrage ci-dessus.** Au moins un listener applicatif de la démo consomme un événement du bundle, et `docs/demo-coverage.md` porte la ligne correspondante. Les sous-drapeaux `events.*` restent non démontrés tant qu'aucun scénario ne justifie d'en couper un — ne pas fabriquer un cas artificiel pour cocher la case.

**Portée :** app de démo (`src/EventSubscriber/`, `docs/demo-coverage.md`), et bundle (`src/Event/`, `docs/`) si l'arbitrage conclut au défaut. **Dépend de :** aucune. **Ouvert le** 2026-09-14 à l'audit de représentativité de la démo.

**Statut :** ✅ livré et mergé le 2026-09-21 — PR app #35, merge `af91175`, depuis la branche `feat/bkl-310-crud-event-listener`. L'arbitrage a conclu sans défaut bundle : l'action `cancelOrder` ne déclenche aucun événement et `BeforeUpdate` arrive après l'écriture du statut soumis, si bien que seul le changeset Doctrine voit la transition et `OrderCancellationNotifier` reste. La démo consomme désormais `LumineAdmin\Event\AfterCreate` par `LeaveRequestNotifier`, et `docs/demo-coverage.md` porte la ligne des événements CRUD ; les sous-drapeaux `events.*` restent à leur défaut.

### BKL-311 - [demo/P4] `TimeField` est le seul champ concret du bundle sans aucune preuve fonctionnelle, ni dans la démo ni dans `tests/Application`

**Constat vérifié dans le code le 2026-09-14**, même audit que BKL-308.

Sur les 41 classes de champ concrètes de `src/Field/`, la démo en instancie 40. La seule exception est `TimeField`, et son absence est plus large que la démo :

- `grep -rnE '(^|[^e])TimeField' app/src/` → aucune occurrence (les 8 correspondances brutes de « TimeField » dans la démo sont toutes des `DateTimeField`).
- Même recherche sur `tests/Application/` → aucune occurrence, pour la même raison.
- Le champ est pourtant documenté à deux endroits de `docs/fields.md` : le tableau de synthèse ligne 20 (`TimeField` → `TimeType`, rendu `HH:mm`, modificateur `->withFormat(string)`) et sa section dédiée ligne 447.
- Sa seule couverture est `tests/Unit/Field/TimeFieldTest.php`, qui teste la classe isolée.

**Conséquence.** Aucun test ne traverse jamais `TimeField` à travers un formulaire réel : ni sa soumission, ni son rendu en liste, ni son aller-retour de persistance. Un test unitaire vert sur la configuration d'un champ ne dit rien de son `TimeType` une fois monté dans un form builder — c'est exactement la classe de défaut que la couverture fonctionnelle existe pour attraper.

**Correctif attendu.** Une propriété `\DateTimeInterface` à granularité horaire sur une entité de démo, exposée par `TimeField`, avec un aller-retour création/édition couvert. Un cas métier honnête existe déjà dans le domaine RH : des horaires de journée sur `Employee`, ou une heure de prise d'effet sur `LeaveRequest`. Ne pas ajouter une entité dédiée pour un seul champ.

**Statut :** ✅ livré et mergé — **PR app #15 le 2026-09-15** (merge `2fc92c5`). `Employee` porte une propriété `workdayStartTime` en `time_immutable` **nullable** — les formulaires admin sont rendus `novalidate`, donc une saisie vidée atteint le data mapper à `null` et une propriété non nullable ferait lever l'accesseur avant la validation, transformant un champ vide en 500 plutôt qu'en erreur de formulaire. Elle est exposée par `TimeField::make('workdayStartTime')` dans `EmployeeResource`, alimentée par 15 horaires échelonnés entre 08:00 et 10:00 dans `AppFixtures`, libellée dans les deux catalogues, et couverte par 3 specs Playwright : rendu `HH:mm` en colonne de liste, aller-retour création, aller-retour édition. Aucune entité dédiée n'a été créée et aucun fichier du bundle n'a été touché. Pas de migration : le dépôt app n'a pas de répertoire `migrations/` et passe par `doctrine:schema:update`.

**Vérification indépendante.** Suite complète relancée sur les deux arbres : 386 passés / 2 échecs préexistants sur la branche, contre 382 / 3 sur `main` — aucune régression, aucun test passé de vert à rouge, les 3 nouvelles specs vertes. L'échec en moins n'est **pas** une correction : `switching from Active to All tab restores full list` dépend de l'état de la base, et les nouvelles specs créent des employés avant lui, ce qui change les compteurs actif/inactif et le masque. Même classe de défaut que BKL-302 ; traité séparément par la PR app #16.

**Reste ouvert, hors périmètre.** `TimeField` demeure absent de `tests/Application/` — le ticket ne demandait qu'une preuve fonctionnelle côté démo, et le combler relève de la couverture du bundle, pas de celle de l'app.

**Portée :** app de démo (`src/Entity/`, `src/Admin/`, `src/DataFixtures/AppFixtures.php`, `e2e/tests/`, `docs/demo-coverage.md`). **Dépend de :** aucune. **Ouvert le** 2026-09-14 à l'audit de représentativité de la démo.

### BKL-312 - [demo/P4] `Tab::withDescription()` et `Tab::withColumns()`, livrés par BKL-303, sont inatteignables par l'API que la démo emploie

**Constat vérifié dans le code le 2026-09-14**, même audit que BKL-308.

BKL-303 a livré le 2026-09-09 le miroir de `Section` sur `Tab` : `withDescription()` (`src/Field/Tab.php:24`) et `withColumns()` (`src/Field/Tab.php:31`), BKL-304 ayant ensuite corrigé leur rendu sur la page show. Aucune des deux n'est démontrée.

La cause est structurelle et pas seulement un oubli. `Tabs` expose deux voies d'ajout (`src/Field/Tabs.php`) :

- `tab(string $label, array $fields)`, qui construit le `Tab` en interne et **ne rend jamais l'instance** — il retourne `$this`. Aucun modificateur du `Tab` n'est atteignable par cette voie.
- `addTab(Tab $tab)`, qui accepte un `Tab` déjà configuré.

Les trois ressources de la démo qui emploient des onglets — `UserResource:82`, `ArticleResource:95`, `EmployeeResource:57` — passent toutes par `tab()`. `grep -rn 'addTab' app/src/` → aucune occurrence. Les deux options sont donc hors d'atteinte de tout le code de démonstration existant, sans qu'aucune de ces trois ressources ait à être « en tort ».

**Conséquence.** Deux options publiques livrées il y a cinq jours n'ont pas de vitrine, et la voie d'API la plus naturelle — celle que la démo a choisie trois fois sur trois — n'y mène pas.

**Correctif attendu.** Une ressource passe à `addTab(Tab::make(...)->withDescription(...)->withColumns(...))` et la description apparaît sur le formulaire comme sur la page show. `ArticleResource` est le candidat naturel : elle porte déjà des `Callout` par onglet, donc la lisibilité de l'en-tête d'onglet y est un besoin réel et non un prétexte.

**À arbitrer, et c'est le vrai sujet du ticket.** Le déséquilibre entre `tab()` et `addTab()` est une aspérité d'API : le raccourci est celui que tout le monde prend, et il ferme l'accès à la moitié des options de l'objet qu'il construit. Trois sorties possibles — faire retourner le `Tab` par `tab()` (rupture de chaînage, donc BC), ajouter des paramètres optionnels `$description`/`$columns` à `tab()`, ou documenter `addTab()` comme la voie complète et assumer le raccourci. Trancher sur les mérites ; se contenter de la vitrine laisserait le piège en place pour les intégrateurs.

**Arbitrage tranché le 2026-09-14 : paramètres optionnels sur `tab()`.** La signature devient `tab(string $label, array $fields, ?string $description = null, ?int $columns = null)` et continue de retourner `$this` — le chaînage est préservé, les trois ressources de la démo qui appellent `tab()` restent valides sans modification, et la voie que tout le monde emprunte cesse de fermer l'accès aux options. `addTab()` est conservée pour les cas où le `Tab` est construit ailleurs. Périmètre bundle : `src/Field/Tabs.php` et `docs/fields.md` ; périmètre app : `ArticleResource` démontre les deux options.

**Statut :** ✅ livré et mergé le 2026-09-17, en deux PR. **PR bundle #64** (merge `decc0d7`) : `Tabs::tab(string $label, array $fields = [], ?string $description = null, ?int $columns = null)` applique les deux options par les setters du `Tab` ; le défaut `$fields = []` est conservé, `docs/layouts.md` cesse de présenter `addTab()` comme la voie d'accès aux options, `docs/fields.md` documente la signature et la ligne `addTab()` qui manquait, et DEC-024 consigne l'arbitrage. **PR app #20** (merge `0bccda0`) : l'onglet Metadata d'`ArticleResource` passe `description` et `columns: 2`, prouvés par une spec Playwright. **Deux écarts avec l'énoncé.** Les méthodes de `Tab` viennent de BKL-292 (PR #40), pas de BKL-303. La description ne peut pas apparaître sur la page show d'Article, qui rend son infolist dédiée : la démonstration côté show est reportée à **BKL-318**.

**Portée :** app de démo (`src/Admin/ArticleResource.php`, `e2e/tests/article.spec.ts`, `docs/demo-coverage.md`), et bundle (`src/Field/Tabs.php`, `docs/fields.md`) selon l'arbitrage. **Dépend de :** aucune. **Ouvert le** 2026-09-14 à l'audit de représentativité de la démo.

### BKL-313 - [debt/P2] `demo-coverage.md` prescrit un garde-fou de revue qui n'existe nulle part, et la matrice qu'il protège a dérivé au point d'induire en erreur

**Constat vérifié dans le code le 2026-09-14**, même audit que BKL-308. Ce ticket est le seul des six à porter sur l'instrument de mesure plutôt que sur ce qu'il mesure.

`app/docs/demo-coverage.md:5` énonce une règle de processus : « Every new public bundle capability must either be added to this matrix with a demo proof, linked to a follow-up backlog item, or explicitly classified as not UI-representable. **Review should fail** when a new public capability changes demo coverage without updating this page. »

**Rien n'applique cette règle, et rien ne pourrait l'appliquer.** Le dépôt `lumine-admin-app` n'a **aucun répertoire `.github/`** — donc aucune CI, aucun workflow, aucune revue automatisée. Son `bin/` ne contient que `console` et `phpunit`, et son unique testsuite PHPUnit pointe sur `tests/`, qui ne contient que `bootstrap.php` (même fait que celui invoqué par la PR #52 pour rétrograder BKL-236, et par BKL-309). `bin/agent-check` vit dans le dépôt bundle et ne lit pas la matrice de l'app. La phrase est une intention, pas un mécanisme.

**Dérive mesurée.** Dernière mise à jour de la page : commit `2af09c1`, 2026-08-31. Écarts constatés le 2026-09-14 :

- **10 classes de `app/src/Admin/` ne sont nommées nulle part dans la matrice** (`grep -c` à 0 pour chacune) : `ArticleBuilderResource`, `QuoteResource`, `AuditLogResource`, `ComparisonPage`, `ShopClusterPage`, `LockedProductResource`, `PrivateProductResource`, `TagResource`, `CategoryResource`, `HrDashboard`.
- Six capacités démontrées par la démo n'y figurent pas davantage : replicate, reorder, notifications, audit log, champs réactifs, `BuilderField`.
- **La section « Follow-up Gaps » (lignes 116-119) est fausse à 100 %** : elle liste BKL-054, BKL-055, BKL-057 et BKL-058 comme gaps ouverts ; les quatre portent `Statut : fait` dans ce fichier.
- La page **se contredit deux fois** : sa ligne 63 donne l'export XLSX pour couvert (gap « None ») pendant que sa ligne 116 annonce BKL-054 « make XLSX export demonstrable or remove the demo claim » ; sa ligne 106 classe le maker « Not UI-representable » (gap « None ») pendant que sa ligne 117 annonce BKL-055 « represent `make:admin:resource` in the demo workflow ».
- Sa ligne 110 qualifie le trou d'écriture non-Doctrine de « Bundle-side gap (not tracked yet) », alors que BKL-289 a été ouvert le 2026-08-31 et promu ✅ depuis.

**Préjudice constaté, pas supposé.** L'audit du 2026-09-14 a lui-même conclu à tort que BKL-055 était ouvert et que le maker constituait un trou de couverture non traité, sur la seule foi de la section « Follow-up Gaps ». Une page dont la fonction est de répondre à « la démo est-elle représentative ? » a donné une réponse fausse à cette question précise, à un lecteur qui la lisait pour cela. C'est la raison du P2 : la dérive n'est pas cosmétique, elle produit des conclusions erronées.

**À arbitrer, et c'est tout l'enjeu — ne pas se contenter de régénérer la matrice.** La régénérer sans rien d'autre reproduit l'état du 2026-08-31 : juste le jour même, dérivant dès le lendemain. Deux sorties cohérentes, à choisir explicitement :

1. **Adosser la prescription à un garde-fou réel.** Le contrôle mécaniquement faisable et suffisant pour la dérive observée : assert que chaque classe de `app/src/Admin/` est nommée au moins une fois dans `docs/demo-coverage.md`. Il aurait attrapé les 10 manquantes. Un second contrôle, plus utile encore vu l'état de la section « Follow-up Gaps », confronterait chaque `BKL-xxx` cité par la matrice à son statut dans ce `BACKLOG.md` — mais c'est une lecture inter-dépôts, donc fragile, et il faut décider si on l'assume. **Coût réel à ne pas sous-estimer** : le dépôt app n'ayant ni CI ni suite de test, ce choix implique de créer les deux avant d'écrire la moindre assertion.
2. **Rétrograder la page en instantané daté** et retirer la phrase « Review should fail ». Une matrice indicative et honnête sur son statut vaut mieux qu'un contrat que personne n'honore. C'est la sortie bon marché, et elle est défendable tant que le dépôt app n'a pas d'infrastructure de test.

Ce qui n'est pas défendable, c'est de laisser la prescription en place sans mécanisme : elle donne aux relecteurs l'assurance d'une garantie inexistante, ce qui est précisément le mode de défaillance que ce ticket documente.

**Arbitrage tranché le 2026-09-14 : sortie 1 — adosser la matrice à un garde-fou réel.** La phrase « Review should fail » est donc conservée, mais elle devient exécutable. Le coût annoncé est accepté et doit être planifié comme tel : le dépôt `lumine-admin-app` n'ayant **ni `.github/`, ni CI, ni suite de test** (vérifié le 2026-09-14 — `.github` absent de `origin/main`), ce choix impose de créer cette infrastructure **avant** d'écrire la première assertion. Découpage attendu, dans cet ordre : (1) suite PHPUnit réelle dans le dépôt app et workflow GitHub Actions qui l'exécute ; (2) assertion que chaque classe de `app/src/Admin/` est nommée au moins une fois dans `docs/demo-coverage.md` — c'est le contrôle qui aurait attrapé les 10 manquantes ; (3) régénération de la matrice, à faire **après** BKL-308 à BKL-312 puisqu'elle en consomme les résultats. Le second contrôle envisagé — confronter chaque `BKL-xxx` cité par la matrice à son statut dans ce fichier — reste **hors périmètre** : c'est une lecture inter-dépôts, et rien ne garantit que le dépôt app puisse lire le `BACKLOG.md` du bundle en CI. ⚠️ Dépendance externe : la CI GitHub Actions est suspendue pour facturation depuis le 2026-09-07 — un workflow ajouté maintenant ne s'exécutera pas tant que ce point n'est pas débloqué.

**Hors périmètre.** Les trous fonctionnels eux-mêmes — impersonation, RTL, événements, `TimeField`, options de `Tab` — sont couverts par BKL-308 à BKL-312. Les mélanger ici confondrait le contenu de la matrice et le processus censé la tenir à jour.

**Portée :** app de démo (`docs/demo-coverage.md`, plus `.github/` et une suite de test si l'arbitrage retient la sortie 1). **Dépend de :** aucune, mais la mise à jour de la matrice consomme les résultats de BKL-308 à BKL-312 — la régénérer avant leur livraison obligera à y repasser. Au 2026-09-17, seul BKL-310 reste à livrer dans cette plage. **Ouvert le** 2026-09-14 à l'audit de représentativité de la démo.

**Statut :** ✅ livré et mergé le 2026-09-21 — PR app #41, merge `ac5811d`, depuis la branche `feat/bkl-313-demo-coverage-guard`. Sortie 1 : suite PHPUnit dans le dépôt app, `DocumentedAdminClassesTest` qui échoue quand une classe de `src/Admin/` n'est nommée nulle part sur la page (20 l'étaient), workflow `.github/workflows/ci.yml`, et matrice régénérée. Le workflow n'a jamais tourné : il attend la clé de déploiement `LUMINE_ADMIN_BUNDLE_DEPLOY_KEY`, à créer par le mainteneur, et la levée de la suspension de facturation de GitHub Actions. Les capacités sans ligne sont BKL-349.

### BKL-314 - [bug/P3] 24 libellés anglais en dur dans la démo — 22 `setLabel()` et 2 `withLabel()` — plus une clé de navigation absente des deux catalogues

**Constat vérifié dans le code le 2026-09-15**, au reliquat de la PR app #17.

La PR app #17 a corrigé le premier mécanisme : un champ déclaré sans `->setLabel()` retombe sur `AbstractField::generateLabel()`, qui humanise le nom de la propriété ; la chaîne humanisée traverse bien `|trans` mais ne correspond à aucune clé et ressort telle quelle. 25 appels ajoutés sur 7 ressources ont fermé ce trou-là.

Le second mécanisme reste entier : le libellé **est** fourni, mais c'est une chaîne anglaise littérale plutôt qu'une clé de catalogue. Mesuré sur `origin/main` :

- 22 `setLabel('Texte')` — `WeatherResource` 10, `QuoteResource` 7, `ArticleResource` 3, `ArticleBuilderResource` 2.
- 2 `withLabel('Texte')` sur des actions — `TagResource:58` (`Export tags`) et `UserResource:119` (`Import users (CSV)`).

Le résultat visible est identique à celui que la PR app #17 vient de corriger : `Wind km/h`, `Min °C`, `Daily rate`, `Export tags` s'affichent en anglais quelle que soit la locale. Le correctif est plus coûteux parce qu'il suppose de créer des sections `weather.*` et `quote.*` entières dans les deux catalogues — c'est la raison pour laquelle la PR app #17 l'a explicitement laissé hors périmètre plutôt que de doubler son diff.

**Défaut distinct, même page.** `nav.link.ecommerce_dashboard` est référencée par `HrDashboard.php:127` et `WeatherDashboard.php:71` et n'existe dans aucun des deux catalogues — la clé brute est donc rendue à l'écran. Préexistant sur `main`, invisible à `debug:translation` : l'extracteur Symfony ne voit pas un argument PHP littéral, ce qui explique aussi pourquoi 364 des 456 clés y sont rapportées inutilisées.

**Correctif attendu.** Remplacer les 24 littéraux par des clés `resource.field.snake_case` conformes à la convention existante, avec les valeurs `en` et `fr` en miroir, et ajouter `nav.link.ecommerce_dashboard`. La valeur anglaise doit reproduire le texte actuellement rendu à la casse près, pour qu'aucune spec E2E n'ait à être touchée — c'est la contrainte que la PR app #17 s'était donnée et qui a permis de livrer sans modifier un seul test.

**Nit relevé au passage, à trancher dans la foulée.** La PR app #17 a introduit `employee.field.is_active: 'Is active'` là où `user.field.is_active: Active` existait déjà. L'écart est délibéré — `employee.spec.ts` assertait `/is active/i` sur le filtre — mais il laisse deux conventions pour la même notion. Les aligner sur `Active` est une ligne de catalogue plus un ajustement de spec.

**Statut :** ✅ livré et mergé le 2026-09-17, en deux PR. **PR bundle #72** (merge `f2909f9`) : `ExportAction` et `ImportAction` exposent `hasLabelOverride()`, et les quatre points de rendu des boutons export/import traduisent un libellé personnalisé dans le domaine par défaut de l'application, les libellés du bundle restant dans `LumineAdminBundle` — sans cela, les deux clés `withLabel()` seraient rendues brutes. DEC-026 consigne le changement de comportement. **PR app #25** (merge `29efaab`) : les 22 `setLabel()` et 2 `withLabel()` passent à des clés `<resource>.<field|filter|action|action_group>.<name>`, chaque valeur anglaise reproduisant le texte rendu à la casse près, donc aucune spec existante n'a changé ; les deux catalogues portent les mêmes 480 clés. **Une prémisse du ticket était fausse** : `nav.link.ecommerce_dashboard` n'est rendue nulle part aujourd'hui, le bundle ne construisant la sidebar qu'à partir du `configureNavigation()` du tableau de bord par défaut — la clé est ajoutée aux deux catalogues malgré tout. **Reliquats hors périmètre**, consignés par BKL-329 : l'alignement d'`employee.field.is_active`, laissé de côté parce qu'une autre livraison modifiait `employee.spec.ts` au même moment, et les littéraux anglais hors des 24 recensés.

**Portée :** app de démo (`src/Admin/`, `translations/messages.en.yaml`, `translations/messages.fr.yaml`). **Dépend de :** PR app #17, à fusionner d'abord — elle fixe la convention de nommage que ce ticket étend. **Ouvert le** 2026-09-15 au reliquat de la PR app #17.

### BKL-315 - [review-debt/P4] `clicking Active tab filters to active employees only` cesse silencieusement de détecter la régression qu'elle teste au-delà de ~25 employés

**Constat relevé le 2026-09-15** à la revue de la PR app #16, par l'auteur de cette PR, et laissé hors de son périmètre.

La PR app #16 corrige `switching from Active to All tab restores full list`, qui échouait à tort dès que la base dépassait 15 employés : la liste est triée `id DESC` et paginée à 15, donc les lignes de fixtures glissaient en page deux et la spec rapportait l'état laissé par les specs précédentes plutôt que le comportement des onglets.

La spec voisine porte la même faiblesse sous une forme plus discrète, et c'est ce qui la rend plus dangereuse : elle n'échoue **jamais** à tort, parce que le filtre serveur garantit l'absence de la ligne attendue quel que soit le nombre de lignes. Mais sa **capacité de détection**, elle, se dégrade. Si le filtre Actif régressait, l'onglet retomberait sur la page une du tri `id DESC` — où la ligne de fixture visée n'apparaît que sur une base raisonnablement propre. Au-delà d'environ 25 employés, la spec continue de passer au vert sans plus rien attraper.

**Conséquence.** Un test vert qui ne teste plus rien est strictement pire qu'un test rouge : il consomme du temps de suite et achète une confiance qu'il n'honore pas. C'est la même classe de défaut que les 9 verts imméritants recensés par BKL-302, avec une cause différente — pagination plutôt qu'attente fixe.

**Correctif attendu.** Appliquer à cette spec le remède déjà écrit pour sa voisine : restreindre la table à une ligne connue par la recherche live avant de toucher aux onglets, puis asserter présence et absence sur cette ligne. Le helper `searchEmployeeList()` existe déjà dans le fichier depuis BKL-311 et la PR app #16 ; il n'y a rien à créer.

**À vérifier avant d'écrire.** Le même raisonnement s'applique probablement à d'autres specs qui assertent sur une ligne de fixture sans restreindre la table au préalable. Recenser d'abord `e2e/tests/` sur ce motif plutôt que de traiter ce seul cas — sinon le ticket suivant réapparaîtra au prochain audit.

**Portée :** app de démo (`e2e/tests/employee.spec.ts`, et les autres specs que le recensement fera remonter). **Dépend de :** PR app #16, à fusionner d'abord. **Ouvert le** 2026-09-15 au reliquat de la PR app #16.

**Statut :** ✅ livré et mergé le 2026-09-18 — PR app #26, merge `b402a09`, branche `fix/bkl-315-employee-tab-spec-detection`. La spec Actif restreint la liste à Antoine Girard par la recherche live, prouve sa ligne présente, bascule sur Actif et l'exige absente. La spec Inactif partageait le défaut sous une autre forme : elle assertait qu'une ligne Girard ou Leclerc était visible, ce que la première page de l'onglet All satisfait déjà. Elle applique désormais le même remède dans les deux sens : Sophie Lambert, active, présente sur All puis absente sur Inactif, puis Girard retrouvé sur Inactif par une recherche dans une table vide. Elle nomme des lignes plutôt que d'exiger que chaque ligne soit Girard ou Leclerc, pour qu'un troisième employé inactif ne la fasse pas échouer à tort.
- **Prémisse reproduite.** Canari à 45 employés, portée Actif mutée en `OR 1 = 1` : l'ancienne spec reste verte, la nouvelle échoue. Le seuil réel est de 21 employés, et non d'environ 25 : Girard est le sixième des 15 employés de fixtures.
- **Mutations.** Portée Actif élargie ou inversée, portée Inactif élargie ou vidée : chacune fait échouer la seule spec visée. Les deux élargissements le font encore à 45 employés, dont un troisième inactif.
- **Recensement** des 28 specs : aucune autre assertion sur une ligne de fixture d'une liste non restreinte. Sept assertions d'une forme voisine, déjà vraies avant l'action qu'elles suivent, sont hors du motif du ticket et consignées par BKL-330 ; deux occurrences du cinquième point de BKL-327 le complètent.
- Suite Playwright complète : 397 passés / 1 sauté, inchangée.

### BKL-316 - [infra/P1] La matrice Dagger échoue sur ses 10 cellules : un test exige Symfony 8.1, un autre lit `website/` que Dagger n'envoie pas

**Constat vérifié le 2026-09-16 en exécutant la CI en local sur `main` (`8588262`)**, GitHub Actions restant suspendu pour facturation — l'annotation des jobs du run `35094323820`, déclenché ce jour-là par la fusion de la PR #59, le confirme. Même pipeline que le workflow : le module Dagger, lancé sur un export propre de `HEAD`.

- `test validate-composer`, `test phpstan`, `vitest` (257 tests) et le build de la documentation (`docs.yml`, Node 20) : verts.
- **Les 10 cellules de `.dagger/src/matrix-versions.json`**, de Symfony 6.4 / PHP 8.3 / ORM 2 à Symfony 8.0 / PHP 8.5 : **rouges, avec une signature identique** — `Tests: 2662, Assertions: 14317, Errors: 1, Failures: 3, Warnings: 1`. Versions résolues contrôlées par la fonction `versions` sur les deux cellules extrêmes : Symfony 6.4.46 avec ORM 2.20.13, Symfony 8.0.15 avec ORM 3.6.7.
- `test coverage` : rouge, pour la même raison, sur la cellule par défaut du module (Symfony 7.3).

`main` échouera donc à la CI le jour où la facturation sera réglée. Deux défauts indépendants, arrivés tous deux par des PR vérifiées sur la seule suite locale :

1. **`FieldPermissionValidationGuardTest::testFieldNamingNoMappedPropertyIsSkippedWhenTheValidatorChecksPropertyExistence`** (`tests/Unit/Field/FieldPermissionValidationGuardTest.php:144`, PR #53, BKL-306) appelle `ValidatorBuilder::enablePropertyMetadataExistenceCheck()`, **méthode ajoutée par `symfony/validator` 8.1** — c'est la première entrée de la section 8.1 de son `CHANGELOG.md`. Le `composer.json` accepte `^6.4|^7.0|^8.0` et la matrice s'arrête à 8.0 : `Error: Call to undefined method` sur les 10 cellules.
2. **`DocumentedRoutesTest`, jeu de données « public website copy »** (PR #56, BKL-307), lit `website/src/content/docs/configuration.md`. Or `LumineAdminBundle::test()` et `testsMatrix()` excluent `./website/` de l'envoi vers le conteneur : `file_get_contents()` échoue, d'où 3 échecs et 1 avertissement PHP. Même classe de défaut que le commit `351e853`, qui avait cessé d'exclure `docs/` pour la même raison.

**Aggravant, et silencieux celui-là.** `DocumentedConfigKeysTest::documentationFiles()` parcourt le même répertoire par `glob()`. Sous Dagger le glob ne rend rien et le test passe **sans avoir lu une seule page de la copie website** : en CI, la moitié du garde-fou des clés de configuration n'a jamais rien vérifié.

**Pourquoi aucun des deux n'a été vu.** La stack Compose installe la version la plus récente que les contraintes autorisent — **Symfony 8.1.7** le 2026-09-16 — alors que la matrice s'arrête à 8.0 et que la cellule par défaut du module est 7.3. `./bin/agent-check` y est vert de bout en bout (2662 tests), mais sur une version que la CI n'exerce pas, et sur un arbre complet où `website/` existe. Les suites locale et CI ne partagent aucune version de Symfony.

**Correctif attendu**, validé le 2026-09-16 sur une copie jetable de l'arbre — les deux cellules extrêmes passent, `Tests: 2662, Assertions: 14359`, OK :

- dans les deux listes `#[Ignore]` du module, remplacer `./website/` par ses seuls artefacts de build (`node_modules/`, `dist/`, `.astro/`) ;
- marquer le test de `FieldPermissionValidationGuardTest` `#[RequiresMethod(ValidatorBuilder::class, 'enablePropertyMetadataExistenceCheck')]`, pour qu'il soit sauté avant 8.1 et exécuté à partir de 8.1 ;
- ajouter à la matrice une cellule **Symfony 8.1 / PHP 8.5 / ORM 3**, pour que la CI exerce la version que reçoit toute nouvelle installation — sans elle, le test ci-dessus ne s'exécuterait nulle part en CI. Mesurée verte le même jour **sans** le plafond `<3.6.8` de la branche 8.0 : ORM 3.7.1 et DBAL 4.4.4 résolus, `Tests: 2662, Assertions: 14360`, le test réservé à 8.1 compris. Ce plafond reste en revanche nécessaire sur Symfony 8.0 : levé à titre d'essai, `doctrine:schema:create` y meurt toujours sur `setSchema()`, faute de DBAL 4.5 ;
- faire échouer `DocumentedConfigKeysTest` quand le glob de `website/` ne rend aucun fichier, pour qu'une exclusion future casse le test au lieu de le vider.

**Hors périmètre.** La facturation GitHub Actions, que seul le mainteneur peut régler ; les 9 dépréciations PHPUnit « Metadata found in doc-comment », qui ne bloqueront que la montée vers PHPUnit 12 ; les 10 tests *risky* préexistants de `MakeAdminResourceTest`.

**Portée :** bundle (`.dagger/src/LumineAdminBundle.php`, `.dagger/src/matrix-versions.json`, `tests/Unit/Field/FieldPermissionValidationGuardTest.php`, `tests/Unit/Infra/DocumentedConfigKeysTest.php`). **Dépend de :** aucune. **Ouvert le** 2026-09-16 à l'exécution locale de la CI. Numéroté 316 et non 314 : BKL-314 et BKL-315 ont été attribués le même jour par la PR #60, dont les entrées n'ont atteint `main` qu'avec la PR #61 — la PR #60 avait été fusionnée dans la base de la PR #59, alors que cette base était déjà fusionnée.

**Statut :** ✅ livré et mergé le 2026-09-17 — PR #62, merge `5b7c319`, depuis la branche `fix/bkl-316-dagger-matrix-green` et son commit de code `084b000`. Les deux listes `#[Ignore]` de `test()` et de `testsMatrix()` n'excluent plus de `website/` que `node_modules/`, `dist/` et `.astro/`, les entrées de `website/.gitignore`. Le test réservé à 8.1 porte `#[RequiresMethod(ValidatorBuilder::class, 'enablePropertyMetadataExistenceCheck')]` : sauté avant 8.1, exécuté à partir de 8.1. La matrice gagne une cellule Symfony 8.1 / PHP 8.5 / ORM 3 sans plafond ; les deux cellules 8.0 le conservent, et `CONTRIBUTING.md` le dit désormais. `DocumentedConfigKeysTest` échoue quand le glob de `website/` ne rend aucune page — preuve par mutation : `$websiteRoot` pointé vers un répertoire absent, les deux méthodes échouent sur le nouveau message, `Tests: 2, Failures: 2`, puis le fichier est restauré. **Rejeu local du workflow par le module Dagger sur `084b000`, rebasé sur la PR #61 : les 15 jobs sont verts** — validate-composer, PHPStan, Vitest, coverage et les 11 cellules, `Tests: 2666` partout, 12 tests sautés sur les 10 cellules antérieures à Symfony 8.1 et 11 sur la cellule 8.1, où le test réservé s'exécute.

### BKL-317 - [bug/P2] La démo répond 500 sur `/admin/employee/new` au compte admin : la garde de BKL-306 y bute sur `Employee::$salary`

**Constat vérifié le 2026-09-16 en exécutant l'application**, lors de l'exécution locale de la CI décrite par BKL-316 : stack Compose dédiée de l'app sur `origin/main` (`2fc92c5`), bundle monté sur `origin/main` (`8588262`), `APP_ENV=dev`, suite Playwright complète — 386 passés, 2 échecs, 1 sauté.

- Les deux échecs sont `e2e/tests/employee.spec.ts:165` (*create form renders Contact details and Employment tabs*) et `:171` (*create form required fields have HTML required attribute*). Tous deux ouvrent `/admin/employee/new` avec la session `admin@example.com` par défaut, et la page rend une `FieldPermissionValidationConflictException` en HTTP 500 : `Field "salary" is excluded from the form because its setPermission() is not granted to the current user, but App\Entity\Employee::$salary still fails validation with its current value: "This value should be greater than 0."`
- La chaîne causale est celle de BKL-291, inchangée : `Employee::$salary = '0.00'` sous `#[Assert\NotBlank]` et `#[Assert\GreaterThan(0)]`, `MoneyField::make('salary')->setPermission('ROLE_HR')`, et un `admin@example.com` sans `ROLE_HR`. BKL-291 a fait passer les specs de création et de suppression en `hr@example.com` sans toucher à l'app ; BKL-306, fusionné le 2026-09-14 par la PR #53, a ensuite rendu la contradiction bruyante sous `kernel.debug`. Les deux specs restées en admin ne font que la révéler.
- Hors suite, c'est le compte que `README.md` donne pour se connecter à la démo qui obtient une page d'erreur en ouvrant le formulaire de création d'employé, sur la ressource qui sert de vitrine aux permissions par champ. La garde fait exactement ce pour quoi BKL-306 l'a écrite : la démo est simplement la première resource à ne pas avoir traité la contradiction.

**Arbitrage rendu le 2026-09-16 : groupe de validation**, la deuxième remédiation que nomme l'exception. Directions écartées :

- passer ces deux specs en `hr@example.com`, comme BKL-291 : la suite repasse au vert, mais la page reste en 500 pour le compte de démo ;
- relâcher les contraintes ou changer le défaut de `salary` : BKL-291 les a déclarées intactes ;
- retirer la permission : la vitrine des permissions par champ disparaît.

**Correctif attendu.**

- Porter `NotBlank` et `GreaterThan(0)` de `Employee::$salary` dans un groupe dédié.
- Faire rendre par `EmployeeResource::configureFormOptions()`, pour les opérations `create` et `edit`, des `validation_groups` qui n'ajoutent ce groupe à `Default` que si l'utilisateur courant se voit accorder la permission du champ. `AdminController::buildEntityForm()` fusionne ce retour et le transmet tel quel à la garde. L'injection de `Security` par le constructeur a un précédent dans la démo : `MediaResource` reçoit déjà un paramètre autowiré.
- Rendre une **liste de chaînes**, pas une Closure : la garde se tait sur les groupes qu'elle ne peut pas résoudre statiquement, limite énoncée par BKL-306, si bien qu'une Closure masquerait la contradiction au lieu de la résoudre.

**Conséquence assumée, à rendre visible.** Un employé créé par un `ROLE_ADMIN` sans `ROLE_HR` est enregistré avec `salary` à `0.00`, puisque la contrainte ne s'applique plus qu'à qui voit le champ. C'est le prix de cette option ; une spec doit le figer plutôt que de le laisser se découvrir.

**À trancher en écrivant.** Le rôle vit alors à deux endroits, `setPermission('ROLE_HR')` et le choix du groupe. Une constante partagée suffit ; `FieldCollection::isFieldPermissionGranted()`, publique depuis BKL-306, supprimerait la seconde source mais suppose d'avoir le champ sous la main dans `configureFormOptions()`. Décider aussi du sort de `modal_create` et `modal_edit` : les formulaires qu'ils servent échappent à la garde selon BKL-306, pas à la validation.

**Critères d'acceptation.**

- `/admin/employee/new` et l'édition d'un employé répondent 200 à `admin@example.com` en `dev`.
- `employee.spec.ts:165` et `:171` passent sans changer de persona.
- En `hr@example.com`, une création avec `salary` à 0 reste refusée sur « This value should be greater than 0. ».
- En `admin@example.com`, une création aboutit et le salaire enregistré vaut `0.00`.
- La suite Playwright complète ne gagne aucun échec.

**Statut :** ✅ livré et mergé le 2026-09-17 — PR app #22, merge `809c8f6`, branche `fix/bkl-317-employee-create-500`. `NotBlank` et `GreaterThan(0)` passent dans `Employee::SALARY_VALIDATION_GROUP`, et `EmployeeResource::configureFormOptions()` rend `['Default']`, augmenté de ce groupe quand l'utilisateur courant se voit accorder le champ. Le rôle n'est écrit qu'une fois, dans `setPermission()` : le test passe par `FieldCollection::isFieldPermissionGranted()`. La liste rendue est statique, donc la garde continue de l'évaluer. Aucune injection par constructeur, `AbstractResource` fournissant déjà `$security`. **Une prémisse du ticket était fausse** : `modal_create` et `modal_edit` passent bien par la même garde, et reçoivent donc les mêmes groupes — ne rien rendre pour eux aurait laissé un utilisateur `ROLE_HR` enregistrer un salaire nul par la route modale générique. La conséquence assumée est figée par une spec : un employé créé sans `ROLE_HR` est enregistré avec `salary` à `0.00`. Le test « create form renders tabs » passait sur la page d'erreur 500 elle-même, qui rend ses propres contrôles `role="tab"` : il est renommé et asserte désormais le code 200. Suite Playwright complète : 396 passés / 0 échec / 1 sauté, contre 392 / 2 / 1 à la base. **Limite connue, côté bundle**, consignée par BKL-328 : `InlineCreateController` construit son formulaire sans `configureFormOptions()`.

**Portée :** app de démo (`src/Entity/Employee.php`, `src/Admin/EmployeeResource.php`, `e2e/tests/employee.spec.ts`). **Dépend de :** aucune, la garde de BKL-306 est sur `main`. **Ouvert le** 2026-09-16 à l'exécution locale de la CI.

### BKL-318 - [review-debt/P4] Aucune page show de la démo ne montre la description d'un onglet : `ArticleResource` la porte sur son formulaire, mais sa page show rend une infolist dédiée

**Constat vérifié le 2026-09-17**, à la revue finale de la PR app de BKL-312.

BKL-312 a rendu `Tab::withDescription()` et `Tab::withColumns()` atteignables par `Tabs::tab()`, et `ArticleResource` les démontre sur son onglet Metadata. Le correctif attendu voulait aussi la description « sur la page show » : c'est impossible pour Article, car `ArticleResource::configureInfolist()` renvoie une `Infolist` et `templates/resource/show.html.twig` prend alors la branche infolist, sans jamais atteindre celle des onglets qui affiche la description. Le rendu côté show est prouvé par le bundle (`tests/Functional/TabLayoutTest.php`, BKL-304), pas par la démo. La ligne « Tabs » de `docs/demo-coverage.md` renvoie à ce ticket.

**Correctif attendu.** Une ressource à onglets sans infolist dédiée affiche une description d'onglet sur son formulaire et sur sa page show, et une spec Playwright l'asserte sur les deux pages. `EmployeeResource` est le candidat naturel : elle est à onglets, n'a pas de `configureInfolist()`, et ses deux catalogues portent déjà `employee.section.contact_description` et `employee.section.employment_description`, conservées lors de BKL-292 pour ce réemploi.

**Portée :** app de démo (`src/Admin/EmployeeResource.php`, `e2e/tests/employee.spec.ts`, `docs/demo-coverage.md`). **Dépend de :** BKL-312 ✅. **Ouvert le** 2026-09-17 à la revue finale de BKL-312.

**Statut :** ✅ livré et mergé le 2026-09-18 — PR app #27, merge `d7f5cfd`, branche `feat/bkl-318-employee-tab-descriptions`. Les deux onglets d'`EmployeeResource` passent `description:`, et deux specs assertent chaque description dans son propre panneau, sur le formulaire de création et sur la page show d'un employé de fixtures. `docs/demo-coverage.md` referme le renvoi de sa ligne Tabs.
- **Description corrigée.** La description Employment disait « salary », un champ que le compte admin de la démo ne voit pas, et omettait l'heure de prise de poste, qu'il voit. Les deux catalogues nomment désormais département, date d'embauche, heure de prise de poste et statut.
- **Effet de bord évité.** La description Contact contient « email » : la spec show existante, qui cherchait `/first.?name|last.?name|email/i` avec `.first()`, se serait résolue sur ce paragraphe et serait restée verte sans aucun champ. Elle asserte désormais les trois libellés exacts dans le panneau Contact details.
- **Mutations.** Descriptions retirées, descriptions permutées entre les onglets, champs de contact masqués sur la page show, panneaux jamais masqués côté bundle : chacune est attrapée par l'assertion attendue.
- Suite Playwright complète : 399 passés / 1 sauté, soit les deux nouvelles specs.

### BKL-319 - [bug/P3] `OrderStatus::label()` renvoie des libellés français codés en dur : l'interface anglaise de la démo affiche « En attente », « Confirmée »…

**Constat vérifié le 2026-09-17**, pendant la livraison de BKL-236.

`src/Entity/OrderStatus.php` définit `label()` par un `match` qui renvoie « En attente », « Confirmée », « Expédiée », « Livrée » et « Annulée », sans passer par le traducteur. Le bundle appelle `label()` là où il affiche une valeur d'enum : badge de liste et page show (`src/Field/EnumField.php:46`), choix de filtre de la liste (`src/Component/ResourceListComponent.php:866`), en-têtes de groupe (`src/Field/GroupableFieldTrait.php:57`) et options des filtres de tableau de bord (`src/Navigation/NavigationResolver.php:57`), qu'`AppDashboard` emploie avec `DashboardFilter::make('order_status')->withOptions(OrderStatus::class)` (lignes 53-56). `AppDashboard` s'en sert aussi comme libellés de son graphique en barres `dashboard.chart.orders_by_status` (lignes 148-154). En anglais, la liste des commandes, ses filtres et ses groupes, ainsi que le filtre et le graphique du tableau de bord, affichent donc du français. `e2e/tests/order.spec.ts` asserte ces chaînes françaises en connaissance de cause (BKL-236).

**Correctif attendu.** Les cinq libellés sont traduits en EN et en FR sur chacun des points de rendu ci-dessus, et les specs qui assertent le texte français suivent. Vérifier d'abord si le bundle traduit la valeur renvoyée par `label()` ; sinon, le manque est côté bundle et se traite avec ce ticket.

**Portée :** app de démo (`src/Entity/OrderStatus.php`, `src/Admin/AppDashboard.php`, `translations/messages.{en,fr}.yaml`, `e2e/tests/order.spec.ts`), et bundle si ses points de rendu ne traduisent pas `label()`. **Dépend de :** aucune ; à coordonner avec BKL-314 (libellés anglais codés en dur, PR #61) et la PR app #17, qui touchent les mêmes catalogues — toutes deux mergées avant cette livraison. **Ouvert le** 2026-09-17.

**Statut :** ✅ livré et mergé le 2026-09-18 — PR #75, merge `84da9e4`, depuis la branche `fix/bkl-319-translatable-enums`, puis PR app #28, merge `999974e`, depuis `fix/bkl-319-order-status-labels`. La vérification demandée a tranché : aucun point de rendu du bundle ne traduisait `label()`, et le ticket en omettait un cinquième, les widgets de tableau du tableau de bord (`RecentOrdersWidget`). Un cas d'enum qui implémente `Symfony\Contracts\Translation\TranslatableInterface` est désormais affiché par `trans()` dans la locale courante, avant `label()` (DEC-027), et `EnumField` reçoit `withTranslator()`. Côté démo, sur arbitrage du mainteneur, quatre enums au lieu d'une : `OrderStatus`, `ArticleStatus` et `MediaType`, françaises, et `LeaveStatus`, anglaise ; `label()` disparaît et `AppDashboard` traduit ses deux graphiques de statut. `order.spec.ts` asserte le badge anglais, et `enumLabels.spec.ts` couvre chaque point de rendu en anglais et trois d'entre eux en français. Hors périmètre, ouverts à la clôture : BKL-332, BKL-334 et BKL-335.

### BKL-320 - [bug/P3] La sidebar code en dur le paramètre `_switch_user` : une application qui configure `switch_user.parameter` obtient un widget d'impersonation inopérant

**Constat vérifié le 2026-09-17**, pendant la livraison de BKL-308.

`templates/components/Sidebar.html.twig` écrit le nom du paramètre en dur à deux endroits : le lien de sortie `href="?_switch_user=_exit"` (ligne 154) et le champ du formulaire `name="_switch_user"` (ligne 165). Symfony permet pourtant de le changer (`firewalls.<nom>.switch_user.parameter`, défaut `_switch_user`). Avec un autre nom, le formulaire envoie un paramètre que le pare-feu ignore, et le lien de sortie ne fait rien. `docs/configuration.md` ne signale pas cette contrainte. Le Twig bridge fournit `impersonation_exit_path()`, qui respecte le paramètre configuré ; aucune fonction ne renvoie le nom du paramètre seul, le champ du formulaire demande donc une autre solution.

**Correctif attendu.** Le lien de sortie utilise `impersonation_exit_path()`. Le champ reçoit le nom configuré, par exemple via une option du bundle (défaut `_switch_user`) ou une lecture de la configuration du pare-feu, et `docs/configuration.md` le documente. Un test fonctionnel sur un environnement à paramètre personnalisé vérifie la bascule et la sortie.

**Portée :** bundle (`templates/components/Sidebar.html.twig`, configuration du bundle si une option est ajoutée, `docs/configuration.md` et sa copie `website/`, `tests/Functional/ImpersonationTest.php`). **Dépend de :** BKL-308 ✅. **Ouvert le** 2026-09-17.

**Statut :** ✅ livré et mergé le 2026-09-17 — PR #70, merge `e6618be`, depuis la branche `fix/bkl-320-switch-user-parameter`.
- **Solution retenue.** Des deux solutions du correctif, c'est la lecture de la configuration du pare-feu : `Security::getFirewallConfig()` et `FirewallConfig::getSwitchUser()['parameter']` existent de Symfony 6.4 à 8.1. Aucune option du bundle n'est ajoutée, car elle doublerait un réglage que l'application déclare déjà (DEC-025).
- **Fonction Twig.** La nouvelle extension interne `LumineAdmin\Twig\ImpersonationExtension` expose `lumine_switch_user_parameter()`. Elle renvoie le paramètre du pare-feu qui traite la requête, ou `null` s'il n'y en a pas.
- **Sidebar.** Le champ prend ce nom, avec `_switch_user` à défaut. Le lien de sortie vient d'`impersonation_exit_path()`, qui conserve la query string courante.
- **Lien de sortie conditionnel.** Il n'est rendu que si le pare-feu courant configure `switch_user`. Sinon, la fonction de Symfony lève une `LogicException`, par exemple quand deux pare-feux partagent un `context`.
- **Tests.**
  - Un environnement `test_impersonation_custom_parameter` (`switch_user.parameter: _impersonate`) vérifie la bascule par le formulaire rendu et la sortie par le lien rendu.
  - Un second test fonctionnel rend une impersonation sur un pare-feu sans `switch_user` et attend le bandeau sans lien de sortie. Garde retirée, il répond 500.
  - Deux pare-feux partageant un `context` étaient irréalisables, car un fichier d'environnement ne peut pas ajouter de pare-feu. Le test place donc un `SwitchUserToken` en session dans l'environnement `test`.
  - La copie `website/` de `docs/configuration.md` est inchangée : sa seule mention de l'impersonation reste vraie.

### BKL-321 - [debt/P3] 32 gardes `isVisible()` subsistent dans la suite E2E, dont 26 avec un `timeout` que Playwright ignore : des assertions peuvent être sautées sans échec

**Constat vérifié le 2026-09-17** sur `main` (app `b67973f`).

Dans `@playwright/test` 1.61, l'option `timeout` de `locator.isVisible()` est dépréciée et ignorée : la méthode répond immédiatement (`node_modules/playwright-core/types/types.d.ts`). BKL-302 a retiré 8 de ces gardes (`e655f42`) ; il en reste **26**, dans 8 fichiers : `leaveRequest.spec.ts` (12), `order.spec.ts` (5), `quote.spec.ts` (3), `media.spec.ts` (2), et une dans chacun de `category.spec.ts`, `product.spec.ts`, `tag.spec.ts` et `user.spec.ts`. Toutes sauf `product.spec.ts:169` ajoutent `.catch(() => false)`. **Six autres gardes** lisent `isVisible()` sans délai, avec le même effet : `article.spec.ts:197` et `:218`, `category.spec.ts:66`, `locale.spec.ts:7`, `rowLink.spec.ts:57` et `:79`.

Chaque occurrence lit la visibilité sans attendre, puis choisit une branche d'après ce résultat : sauter un bloc d'actions ou d'assertions (`if (await …)`), accepter un état vide (`quote.spec.ts:19`), créer des données (`quote.spec.ts:160`, `:182`), ou appeler `test.skip()` (`leaveRequest.spec.ts:320`, `:340`, `:355`). Ce dernier cas est la garde « skip sur absence » que BKL-302 visait. Dans tous les cas, un élément pas encore rendu fait prendre la branche silencieuse et le test reste vert.

**Correctif attendu.** Pour chaque occurrence, décider si l'élément doit exister : si oui, `await expect(x).toBeVisible()` puis les actions sans garde ; sinon, rendre l'état attendu explicite. Aucune garde `isVisible()`, avec ou sans délai, ni `.catch(() => false)` ne subsiste, et chaque assertion ainsi libérée est fausse dans l'état qui précède son action.

**Portée :** app de démo (`e2e/tests/{article,category,leaveRequest,locale,media,order,product,quote,rowLink,tag,user}.spec.ts`). **Dépend de :** aucune. **Ouvert le** 2026-09-17.

**Statut :** ✅ livré et mergé — partie 1 le 2026-09-17 par la PR app #24, merge `41a1e4a`, branche `test/bkl-321-drop-isvisible-guards`, qui traite 10 des 11 specs : 27 gardes `isVisible()`, leurs `.catch(() => false)` et quatre `test.skip()` ; partie 2 le 2026-09-18 par la PR app #32, merge `c017380`, branche `test/bkl-321-order-spec-guards`, qui retire les cinq gardes de `order.spec.ts` et deux faux verts de plus (un filtre client jamais exécuté, un retour d'assistant asserté sur un texte déjà présent). Vérifié le 2026-09-21 sur l'app `main` `6711fad` : `git grep` ne trouve plus aucun `isVisible(` ni `.catch(() => false)` dans `e2e/`.

### BKL-322 - [doc/P4] La démo annonce « 8 locales » fournies par le bundle, qui en livre 20

**Constat vérifié le 2026-09-17**, à la revue finale de BKL-309.

Le bundle livre 20 catalogues `translations/LumineAdminBundle.*.yaml`, dont `ar`, tous soumis à la parité de clés de `LocaleParityTest`. Trois textes disent 8. D'abord la ligne « Translations and locale switcher » de `docs/demo-coverage.md` dans l'app (`{en,fr,de,es,it,pt,nl,pl}`, « 8 locales ») ; la même cellule parle aussi des « other 6 locales » vérifiées au seul niveau des fichiers, alors qu'il y en a 18. Ensuite la clé `page.comparison.row.locales.lumine` des catalogues de l'app (`translations/messages.en.yaml:307`, `messages.fr.yaml:308`, page de comparaison). Enfin sa copie dans l'application de test du bundle (`tests/Application/translations/messages.{en,fr}.yaml`). La réserve de cette ligne de `demo-coverage.md`, selon laquelle seuls EN et FR sont vérifiés au rendu, reste vraie.

**Correctif attendu.** Corriger les décomptes, ou adopter une formulation qui ne se périme pas, aux trois endroits, y compris le « 6 » de `demo-coverage.md`. Cette ligne relève aussi de BKL-313, qui traite la dérive de la matrice.

**Portée :** app de démo (`docs/demo-coverage.md`, `translations/messages.{en,fr}.yaml`) et bundle (`tests/Application/translations/messages.{en,fr}.yaml`). **Dépend de :** aucune. **Ouvert le** 2026-09-17.

**Statut :** ✅ livré et mergé le 2026-09-17 — PR #69, merge `9fda5d1`, puis PR app #23, merge `cf81d22`, depuis les branches `docs/bkl-322-bundle-locale-count` des deux dépôts.
- **Formulation sans décompte**, pour qu'elle ne se périme pas : la cellule Lumine de la ligne « UI languages » dit « Fewer locales, Arabic (right-to-left) included; a test keeps every catalogue at key parity with English ».
- **La cellule EasyAdmin devient relative elle aussi** (« More locales, provided by the community ») : à côté d'une cellule Lumine sans nombre, son « ~20+ » aurait suggéré que le bundle en livre moins de 20. EasyAdmin 5.x livre 38 fichiers dans `translations/`, au tag `v5.1.0` que la page épingle comme sur `5.x`, donc l'avantage `easyadmin` de la ligne reste acquis.
- **`page.comparison.when.easyadmin.body`, hors du périmètre nommé, a suivi** : « out-of-the-box support for 20+ UI locales and native RTL » devient « a wider choice of ready-made UI locales ». Le bundle livre 20 locales et gère le RTL (`lumine_admin.rtl_locales`, défaut `ar`/`he`/`fa`/`ur`), ce que la ligne Thème de la même page porte déjà au crédit des deux ; la phrase aurait contredit la ligne corrigée juste au-dessus.
- **`docs/demo-coverage.md`** cite `LumineAdminBundle.*.yaml` et « one catalogue per locale », et ses « other 6 locales » deviennent « every other bundled locale ». La réserve sur EN et FR reste, elle est vraie.
- **La matrice de BKL-251 dans ce fichier n'est pas touchée** : elle est datée « données vérifiées le 2026-07-08 » et l'était ; c'est BKL-272 qui a porté le bundle de 8 à 20 locales, le 2026-07-17. La réécrire falsifierait le relevé.
- **La copie `tests/Application/translations/` n'est alignée que sur ces trois clés.** Elle diverge des catalogues de l'app sur 36 autres lignes (clés ajoutées par les PR app #15, #17 et #20, plus `showcase.writable_data_provider`, qui n'existe que dans le bundle) : hors périmètre.
- **Vérifications** : chaîne de 33 contrôles (aucun décompte résiduel, clés présentes une fois, valeurs identiques entre les deux dépôts, YAML parsé, et chaque fait affirmé par la nouvelle prose revérifié dans le code) ; page rendue en EN et FR sur une stack ; suite Playwright complète à 396 passés ; cellule Dagger Symfony 7.3 / PHP 8.4 / ORM 3 à `Tests: 2666` sans échec.

### BKL-323 - [doc/P4] `docs/fields.md` documente `Section` avec ses méthodes dépréciées au lieu des `with*`

**Constat vérifié le 2026-09-17**, à la planification de BKL-312.

La section « Section — Form Layout Component » de `docs/fields.md` montre `->description()`, `->collapsible()`, `->columns()` et `->fields()`, dans l'exemple comme dans son tableau d'API. Ces quatre méthodes sont marquées `@deprecated` dans `src/Field/Section.php` au profit de `withDescription()`, `withCollapsible()`, `withColumns()` et `withFields()`. `docs/layouts.md` emploie déjà les `with*`.

**Correctif attendu.** Aligner l'exemple et le tableau de `docs/fields.md` sur les `with*`, en signalant au besoin les anciennes méthodes comme dépréciées. La copie `website/` ne documente pas `Section` : rien à y reporter.

**Portée :** bundle (`docs/fields.md`). **Dépend de :** aucune. **Ouvert le** 2026-09-17.

**Statut :** ✅ livré et mergé le 2026-09-17 — PR #68, merge `04da341`, depuis la branche `docs/bkl-323-section-with-methods`. L'exemple et le tableau d'API montrent `withDescription()`, `withCollapsible()`, `withColumns()` et `withFields()`. Une phrase précise que les anciennes méthodes fonctionnent encore mais émettent `E_USER_DEPRECATED`. Deux mentions hors de la section citaient aussi une méthode dépréciée et sont corrigées :
- la note sur `withHelp()` dans `docs/fields.md`, qui citait `Section::description()` ;
- une puce des limites connues de `docs/layouts.md`, qui citait `Section::fields()`.

L'énoncé ci-dessus, selon lequel `docs/layouts.md` emploie déjà les `with*`, était donc inexact pour cette puce. L'affirmation sur la copie `website/` est vérifiée : elle ne documente pas la `Section` de formulaire. `docs/infolists.md` et `docs/resources.md` appellent `description()`/`columns()` sur `LumineAdmin\Infolist\Section`, une autre classe dont ces méthodes ne sont pas dépréciées.

### BKL-324 - [debt/P4] Deux specs E2E ont échoué une fois sous forte charge puis sont passées seules : `settings.spec.ts:192` et `wizard.spec.ts:38`

**Constat du 2026-09-16**, pendant le run qui a livré BKL-236, BKL-308, BKL-309 et BKL-312 : quatre stacks app et des suites bundle tournaient en même temps, pour une charge moyenne d'environ 67 sur 8 cœurs.

- `settings.spec.ts:192` (« edit: changing itemsPerPage via range input and saving persists the value ») : après l'enregistrement, `expect(page.locator('main').getByText('50').first()).toBeVisible({ timeout: 10000 })` n'a pas trouvé la valeur sur la page show.
- `wizard.spec.ts:38` (« step 2 shows both Back and Next buttons ») : délai de 30 s dépassé en attendant le bouton Back.

Chacune est passée relancée seule, et aucune n'a échoué dans les suites complètes suivantes. La cause n'est pas établie : course réelle révélée par la lenteur, ou délai trop court.

**Une troisième spec, le 2026-09-18**, pendant le run de BKL-319 et de la partie 2 de BKL-321 : `department.spec.ts:124` (« delete department removes it from the list ») n'a pas trouvé la ligne qu'il venait de créer, deux fois en six suites complètes, à une charge d'environ 8 puis d'environ 1,6. Il est passé 12 sur 12 chaque fois lancé seul. La charge n'en est donc pas la cause. Cause probable, lisible dans le code : le test clique Create puis enchaîne `page.goto('/admin/department')` sans attendre la redirection, si bien que la navigation peut prendre le pas sur l'envoi du formulaire. C'est la forme relevée pour `category.spec.ts:120` dans BKL-327.

**Correctif attendu.** Reproduire sous charge, par exemple en limitant le CPU du conteneur `php`, puis corriger la course ou l'attente selon le résultat. Sans reproduction, fermer le ticket. Pour `department.spec.ts:124`, attendre la redirection qui suit la création avant de naviguer.

**Portée :** app de démo (`e2e/tests/settings.spec.ts`, `e2e/tests/wizard.spec.ts`, `e2e/tests/department.spec.ts`). **Dépend de :** aucune. **Ouvert le** 2026-09-17.

**Statut :** ✅ livré et mergé le 2026-09-21 — PR app #36, merge `67deff3`, depuis la branche `test/bkl-324-e2e-flaky-under-load`. Reproduits sous `docker update --cpus 0.3` puis corrigés : `department.spec.ts:124` (5 échecs sur 10, le clic Create attend désormais la navigation hors de `/new`) et `wizard.spec.ts:38` (1 sur 10, le test attend la connexion de `lumine-wizard`). `settings.spec.ts` n'a pas été reproduit, mais sa course se lit dans le code et ses six enregistrements attendent désormais la redirection.

### BKL-326 - [bug/P2] La cible `confirmLabel` de `ConfirmDeleteModal` est posée sur le bouton **Annuler** : une action groupée avec confirmation renomme le mauvais bouton

**Constat vérifié le 2026-09-17**, à la revue finale de BKL-321 (PR app #24).

`templates/components/ConfirmDeleteModal.html.twig:31` porte `data-lumine-confirm-modal-target="confirmLabel"` sur le bouton **Annuler**, pas sur le bouton de confirmation rouge qui le suit (ligne 36). Or `assets/controllers/lumine_confirm_modal_controller.js:37` écrit dans cette cible le libellé reçu : `this.confirmLabelTarget.textContent = confirmLabel || this.#defaultText.confirmLabel`.

`templates/components/ResourceList.html.twig:622` transmet `data-lumine-confirm-modal-confirm-label-param="{{ bulkAction.label|trans }}"` dès qu'une action groupée renvoie `requiresConfirmationPrompt()` vrai — c'est-à-dire dès qu'un intégrateur appelle `requiresConfirmation()`, méthode publique de `ConditionalActionTrait` et documentée par `docs/actions.md:236` (« `requiresConfirmation()` routes the submit through the shared confirmation dialog while preserving selected IDs »).

**Conséquence.** Pour une action groupée « Publish » avec confirmation, la modale s'ouvre avec le bouton **Annuler** libellé « Publish » — cliquer dessus annule — pendant que le bouton rouge de confirmation garde le libellé « Delete » de la suppression. Le libellé transmis inverse donc le sens des deux boutons. La suppression d'un enregistrement seul n'est pas touchée : elle ne transmet pas de `confirmLabel`, et la valeur par défaut relue au `connect()` est le texte d'Annuler lui-même.

**Pourquoi les tests ne l'ont pas vu.** `tests/js/lumine_confirm_modal_controller.test.js:29` construit sa propre modale et place `data-lumine-confirm-modal-target="confirmLabel"` sur le bouton de confirmation, celui qui porte `click->lumine-confirm-modal#confirm`. La fixture affirme donc le câblage que le template contredit, et le test reste vert. Même classe de défaut que l'`ImpersonationTest` de BKL-308 : un test qui fabrique l'état que le code réel est censé produire.

**Correctif attendu.** Déplacer la cible `confirmLabel` sur le bouton de confirmation, et faire porter la parité par un test qui lit le vrai template plutôt qu'une fixture — un test fonctionnel qui rend une liste avec une action groupée à confirmation et vérifie que le libellé transmis atterrit sur le bouton `#confirm`. Vérifier au passage que `#defaultText.confirmLabel` capture bien le libellé de confirmation après le déplacement.

**Portée :** bundle (`templates/components/ConfirmDeleteModal.html.twig`, `tests/js/lumine_confirm_modal_controller.test.js`, un test fonctionnel). **Dépend de :** aucune. **Ouvert le** 2026-09-18.

**Statut :** ✅ livré et mergé le 2026-09-18 — PR #79, merge `4849c75`, depuis la branche `fix/bkl-326-confirm-label-target`. La cible `confirmLabel` est sur le bouton de confirmation, et une suppression unitaire, qui ne transmet pas de libellé, garde « Delete », capturé par `connect()` sur ce bouton.

### BKL-327 - [review-debt/P4] Six faiblesses relevées à la revue de BKL-321 et laissées hors périmètre

**Constat relevé le 2026-09-17**, aux revues de BKL-321 (phase 4 et revue finale), sur des tests que ce ticket ne réécrivait pas.

- `e2e/tests/rowLink.spec.ts` — les quatre tests de navigation (trois clics sur une cellule et « pressing Enter on a focused row ») agissent une seule fois sans attendre que le contrôleur `lumine-row-link`, chargé à la demande, soit connecté. Sous une charge d'environ 18, « pressing Enter » a échoué une fois dans un run complet de la branche BKL-321 (`waitForURL` en timeout, la page restant sur la liste) puis est passé deux fois lancé seul. Le fichier porte déjà, depuis BKL-321, un enregistreur de navigations et un `expectRowLinkConnected` qui résolvent ce cas pour les deux tests de garde.
- `e2e/tests/employee.spec.ts:53` et `e2e/tests/leaveRequest.spec.ts` portent chacun une copie de `switchTableTab()`. BKL-321 ne les a pas mutualisés parce que `employee.spec.ts` était alors modifié par deux autres branches ouvertes ; le dépôt partage déjà des helpers dans `e2e/` (`signIn.ts`, `paths.ts`, `deleteFromEditPage.ts`).
- `e2e/tests/article.spec.ts:188` modifie le premier article de la liste, qu'il n'a pas créé, alors que `articleBuilder.spec.ts` s'exécute juste après sur la même charge de fixtures.
- `e2e/tests/media.spec.ts` (suppression groupée) vérifie seulement que les noms ont disparu, jamais où la page a atterri : une page d'erreur sans liste passerait.
- `e2e/tests/category.spec.ts:120` (« delete category removes it from the list ») quitte la page alors que la requête de création peut être encore en vol ; échec unique observé pendant BKL-321, passant seul.
- `e2e/tests/accessControl.spec.ts:87` conserve un `test.skip()` sur absence — le fichier ne figurait pas dans la liste de BKL-321.

**Correctif attendu.** Traiter les six points, chacun avec la règle déjà appliquée par BKL-302 et BKL-321 : un élément absent rend le test rouge, et une assertion doit être fausse dans l'état qui précède son action.

**Portée :** app de démo (`e2e/tests/{accessControl,article,category,department,employee,leaveRequest,media,rowLink}.spec.ts`, `e2e/`). **Dépend de :** BKL-321. **Ouvert le** 2026-09-18.

**Complément du 2026-09-18**, relevé au recensement de BKL-315 : le cinquième point, quitter la page pendant que la requête de création peut être encore en vol, se retrouve à deux autres endroits. `e2e/tests/department.spec.ts:133-135` (« delete department removes it from the list ») et `e2e/tests/article.spec.ts:220-222` (« delete article removes it from the list ») cliquent Create puis appellent aussitôt `page.goto()` sur la liste. Même correctif ; la portée s'étend à `department.spec.ts`.

**Statut :** ✅ livré et mergé le 2026-09-21 — PR app #39, merge `7e22aaa`, depuis la branche `test/bkl-327-e2e-review-debt`. Les six points sont traités : navigations de `rowLink.spec.ts` par `expectRowLinkConnected()`, `switchTableTab()` mutualisé dans `e2e/switchTableTab.ts`, article édité créé par son test, flash de suppression groupée asserté dans `media.spec.ts`, créations attendues par `e2e/clickCreateAndWait.ts`, `test.skip()` d'`accessControl.spec.ts` remplacé par des assertions. `department.spec.ts` relevait de BKL-324.

### BKL-328 - [bug/P3] `InlineCreateController` construit son formulaire sans `configureFormOptions()` : les groupes de validation d'une resource y sont ignorés

**Constat relevé le 2026-09-17**, à la livraison de BKL-317 (PR app #22), et laissé hors de son périmètre.

`AdminController::buildEntityForm()` fusionne le retour de `AbstractResource::configureFormOptions()` dans les options du formulaire, et c'est par là que BKL-317 fait dépendre les `validation_groups` de la permission du champ. `src/Controller/InlineCreateController.php` construit le sien par un autre chemin et n'appelle pas `configureFormOptions()` : il valide donc `Default` seul, quelles que soient les options que la resource déclare.

**Conséquence.** Une resource qui restreint une contrainte à un groupe conditionnel voit ce groupe silencieusement ignoré sur la route de création inline. Sur la démo, une requête forgée d'un utilisateur `ROLE_HR` y enregistrerait un salaire non positif. Aucun écran de la démo n'offre la création inline d'un `Employee` — les seuls `withAllowCreate()` visent `category` et `tag` — donc le défaut n'est pas atteignable par l'interface aujourd'hui.

**Défaut voisin mais distinct** de la limite déjà énoncée par BKL-306, qui porte sur la *garde* de cohérence : ici, ce sont les options de formulaire elles-mêmes qui n'atteignent pas le contrôleur. `ReactiveFormController` est à vérifier pour la même raison.

**Correctif attendu.** Les trois chemins de construction de formulaire consomment les mêmes options de resource, ou la divergence est documentée et couverte par un test qui la fige.

**Portée :** bundle (`src/Controller/InlineCreateController.php`, `src/Controller/ReactiveFormController.php` à vérifier, `docs/`, `tests/`). **Dépend de :** aucune. **Ouvert le** 2026-09-18 à la clôture de BKL-317.

**Statut :** ✅ livré et mergé le 2026-09-21 — PR #80, merge `567ab7f`, depuis la branche `fix/bkl-328-inline-create-form-options`. `InlineCreateController` fusionne `configureFormOptions()` sous l'action `'modal_create'`, comme la modale CRUD ; la non-consommation par `ReactiveFormController` est documentée et figée par un test. Hors périmètre, ticketé en BKL-341 : la création inline n'exécute toujours pas `FieldPermissionValidationGuard` et ne désactive pas les champs `readOnlyWhen()`.

### BKL-329 - [debt/P4] Reliquats i18n de BKL-314 : `employee.field.is_active` désaligné et des littéraux anglais hors des 24 recensés

**Constat relevé le 2026-09-17**, à la livraison de BKL-314 (PR app #25), et laissé hors de son périmètre.

- `employee.field.is_active` vaut « Is active » là où `user.field.is_active` vaut « Active ». L'écart date de la PR app #17, où il était délibéré : `employee.spec.ts` assertait `/is active/i` sur le filtre. BKL-314 ne l'a pas aligné parce que deux autres livraisons modifiaient `employee.spec.ts` au même moment. Aligner sur « Active » demande une ligne de catalogue et un ajustement de spec.
- Des littéraux anglais subsistent hors des 24 que BKL-314 recensait : `#[AsAdminResource(label: …)]` sur `ArticleBuilderResource`, `QuoteResource` et `WeatherResource`, `#[AsDashboard(label: 'Weather')]`, les choix `Salary`/`Hourly` de `QuoteResource`, et le bloc « Text block » du builder.

**Correctif attendu.** Même convention que BKL-314 : des clés `<resource>.<…>` avec les valeurs `en` et `fr` en miroir, la valeur anglaise reproduisant le texte rendu à la casse près. Vérifier d'abord si les libellés passés par attribut traversent le traducteur — sinon, le manque est côté bundle et ce ticket change de nature.

**Portée :** app de démo (`src/Admin/`, `translations/messages.{en,fr}.yaml`, `e2e/tests/employee.spec.ts`), et bundle si les libellés d'attribut ne sont pas traduits. **Dépend de :** BKL-314 ✅ ; le « Text block » attend BKL-338. **Ouvert le** 2026-09-18 à la clôture de BKL-314.

**Statut :** ⏳ partie app mergée le 2026-09-21 — PR app #37, merge `c3f9471`, depuis la branche `fix/bkl-329-335-demo-i18n-leftovers` : `employee.field.is_active` et `employee.filter.is_active` lisent « Active », les libellés d'attribut de trois resources et de `WeatherDashboard` et les choix `Salary`/`Hourly` passent en clés de catalogue. **✅ clos le 2026-09-23**, à la revue des tickets ouverts : le « Text block » du builder passe dans le périmètre de BKL-338, dont le correctif attendu le nommait déjà. Ce ticket n'avait plus de reliquat propre.

### BKL-330 - [review-debt/P4] Sept assertions E2E déjà vraies avant l'action qu'elles suivent : onglets de `leaveRequest`, filtre prix de `product`, recherches `auditLog` et `globalSearch`, restauration de `note`

**Constat relevé le 2026-09-18**, au recensement de BKL-315 (PR app #26), et laissé hors de son périmètre. BKL-315 visait les assertions sur une ligne de fixture d'une liste non restreinte. Celles-ci ont une autre forme : elles sont déjà vraies dans l'état qui précède l'onglet, le filtre ou la recherche qu'elles suivent, si bien qu'un onglet, un filtre ou une recherche cassés les laisseraient vertes.

- `e2e/tests/leaveRequest.spec.ts:82`, `:99` et `:107` — « Pending tab filters list to pending records », « Approved tab filters list » et « Rejected tab filters list » cliquent l'onglet sans attendre le re-rendu et n'assertent que la visibilité de `table`, déjà vraie sur l'onglet All.
- `e2e/tests/product.spec.ts:98` — « NumberRange price filter with valid range shows filtered results » asserte que la première ligne est visible après `price_max = 100`, ce que la liste non filtrée satisfait déjà. Le commentaire de la ligne 97, « Every fixture product is cheaper than 100 », est faux : dix des vingt-quatre produits de fixtures dépassent 100, dont `Laptop Pro 15"` à 1299.99 (`src/DataFixtures/AppFixtures.php:100`).
- `e2e/tests/auditLog.spec.ts:178-185` — « list search filters rows by resource field » exige que chaque ligne contienne le terme cherché, les cinq premières lettres de la ressource de la première ligne. Dans la suite complète, le journal ne contient à ce moment que les écritures d'`article.spec.ts` et d'`articleBuilder.spec.ts` : mesuré le 2026-09-18, 6 lignes, toutes contenant « artic ». L'assertion est donc vraie avant la recherche. Sur une base de fixtures fraîche, le journal est vide et la spec échoue dès sa première assertion : elle dépend de l'ordre d'exécution des fichiers.
- `e2e/tests/globalSearch.spec.ts:54` — « shows User result for "alice" » cherche « Alice Dupont » dans toute la page, où le widget des commandes récentes du tableau de bord l'affiche déjà : mesuré, 2 occurrences avant toute saisie. Ses deux voisines, « shows Product result for "hub" » et « shows Article result for "hub" » (lignes 42 et 48), cherchent aussi dans toute la page. Elles ne sont pas vraies avant la saisie, « Hub USB-C » étant absent du tableau de bord, mais le même correctif leur revient. Seuls les tests des lignes 32-37 et 61 lisent `RESULTS_DROPDOWN`.
- `e2e/tests/note.spec.ts:143` — « restore note from "Show deleted" view brings it back to main list » : après le clic sur Restore, la vue « Show deleted » affiche encore la ligne supprimée ; `uncheck()` puis `toBeVisible()` peuvent passer sur cette ligne avant le re-rendu, que la restauration ait eu lieu ou non.

**Correctif attendu.** La règle de BKL-302, BKL-315 et BKL-321 : chaque assertion est fausse dans l'état qui précède son action. Pour les onglets et le filtre, épingler d'abord une ligne qui ne correspond pas, attendre l'arrivée du nouvel état, puis nommer des lignes connues ou exiger que chaque ligne corresponde ; pour `globalSearch`, lire le menu déroulant ; pour `note`, attendre que la ligne ne porte plus de bouton Restore ; pour `auditLog`, produire ses propres écritures au lieu de dépendre des specs précédentes.

**Portée :** app de démo (`e2e/tests/{auditLog,globalSearch,leaveRequest,note,product}.spec.ts`). **Dépend de :** aucune ; à coordonner avec BKL-327, qui veut mutualiser la copie de `switchTableTab()` que porte `leaveRequest.spec.ts`. **Ouvert le** 2026-09-18 à la clôture de BKL-315.

**Statut :** ✅ livré et mergé le 2026-09-21 — PR app #42, merge `6711fad`, depuis la branche `test/bkl-330-onto-main`. La PR #40, empilée sur BKL-327, avait fusionné 15 s après sa base dans la branche de celle-ci et non dans `main` ; #42 rejoue ses trois commits sur `main`. Les sept assertions épinglent désormais un état que l'action doit changer, et `auditLog.spec.ts` écrit ses propres entrées (PR app #38).

### BKL-331 - [bug/P2] Une resource `reorderable()` sans champ `position` déclaré s'affiche en `id DESC` : l'ordre enregistré par glisser-déposer n'est jamais relu

**Constat relevé le 2026-09-18 à la lecture du code, puis vérifié en exécutant l'application** : stack Compose dédiée de l'app sur `origin/main` (`999974e`), bundle monté sur `origin/main` (`84da9e4`), fixtures rechargées, `/admin/tag` piloté par Playwright sous `admin@example.com`.

- `ResourceListComponent::buildQueryBuilder()` et `buildGenericDataQuery()` (`src/Component/ResourceListComponent.php:1041` et `:1066`) remplacent un tri vide par `getReorderField()`, `position` par défaut, en `ASC`. Mais `AbstractResource::buildFilteredQueryBuilder()` (`src/Resource/AbstractResource.php:434-458`) n'honore un tri que sur un chemin de relation ou sur un champ de `configureFields()` à la fois `isSortable()` et non masqué ; tout autre nom retombe sur `orderBy(<id>, 'DESC')`. `buildGenericDataQuery()` (`:508-520`) fait de même avec `addSort('e.id', 'DESC')`.
- `TagResource`, dans la démo comme dans `tests/Application/`, appelle `$this->reorderable()` et ne déclare que `name`. Les fixtures créent Nouveau, Promo, Pro, Gaming et Bureautique, ids et positions de 1 à 5. La liste affiche Bureautique, Gaming, Pro, Promo, Nouveau : l'ordre `id DESC`, soit l'inverse exact des positions.
- Glisser Bureautique sur Pro envoie `{"ids":["4","3","5","2","1"]}`, la réponse est 200, et la base enregistre Gaming 1, Pro 2, Bureautique 3, Promo 4, Nouveau 5. Au rechargement, la liste revient à Bureautique, Gaming, Pro, Promo, Nouveau : le déplacement est persisté mais jamais relu. `?sort=position&dir=ASC` donne le même ordre, poignées affichées, puisque `templates/components/Table.html.twig:28` les rend aussi quand `sort == resource.reorderField`.
- Le premier geste réécrit de plus toutes les positions de la page dans l'ordre `id DESC` affiché : Nouveau passe de 1 à 5 sans avoir été touché. L'ordre enregistré jusque-là est perdu au premier déplacement.
- Chemin générique, vérifié en appelant `buildGenericDataQuery()` de la `TagResource` de la démo avec les critères que lui passe le composant (`sort` à `position`, `dir` à `ASC`) : il rend `[{"field":"e.id","direction":"DESC"}]`.

**Contournement vérifié**, sur une copie de la démo : déclarer `NumberField::make('position')->setSortable()->hideOnIndex()->hideOnForm()->hideOnDetail()`. Le champ reste triable, `hideOnIndex()` ne passant pas par `isHidden()`, qui ne lit que `hideWhen()` : la liste suit alors `position ASC`, un déplacement survit au rechargement et aucune colonne n'apparaît. Rien ne l'indique à qui écrit une resource.

**Ni documenté, ni testé.**

- `reorderable()` n'apparaît dans aucune page de `docs/` ni de `website/src/content/docs/`. Seules la ligne `admin_resource_reorder` du tableau des routes et la ligne `lumine-reorder` de `docs/stimulus-controllers.md` évoquent la fonctionnalité. Le badge « Drag-and-drop reordering » de la démo renvoie à `docs/resources.md`, qui ne contient pas le mot `reorder`. Le guide utilisateur (`docs/GUIDE-UTILISATEUR.md`, section 11) affirme que « le nouvel ordre est enregistré automatiquement » : c'est vrai en base, pas à l'écran.
- `tests/Unit/Resource/ReorderableResourceTest.php` ne couvre que les accesseurs, et `tests/Functional/AdminControllerReorderTest.php::testReorderSucceeds` relit les positions en base, jamais la liste. Aucun test ne lit l'ordre d'affichage d'une resource réordonnable, alors que `tests/Application/src/Admin/TagResource.php` a exactement la forme fautive.
- Côté app, `e2e/tests/tag.spec.ts` vérifie la poignée, l'attribut `draggable` et une réponse 200 au POST, pas l'ordre après rechargement. BKL-190 exigeait pourtant qu'un déplacement « persiste après rechargement », et BKL-113 annonçait un « auto-sort position » ; tous deux sont marqués ✅.

**Directions possibles.**

1. **Honorer le champ de réordonnancement, recommandé.** Dans les deux résolutions de tri d'`AbstractResource`, quand `$this->isReorderable()` et que `$sort === $this->getReorderField()`, trier sur ce champ même s'il n'est pas déclaré. Aucune surface d'injection nouvelle : le nom comparé vient de `reorderable()`, pas de la requête, et un tri inconnu sur une resource non réordonnable garde son repli. Le PHPDoc des deux méthodes, qui les dit « agnostic of reorderable defaults », reste vrai pour le *défaut*, que le composant continue de résoudre, mais doit dire qu'elles reconnaissent le champ.
2. **Échouer bruyamment**, par une `\LogicException` sur une resource `reorderable()` dont le champ n'est pas déclaré triable. Toute resource existante de cette forme casse, les deux `TagResource` en tête, pour une contrainte qu'on ne satisfait qu'en déclarant un champ masqué sans autre usage.
3. **Documenter l'exigence et le contournement.** Rien ne change pour qui ne lit pas la doc, et un contrat surprenant se retrouve figé.

La direction 1 n'exclut pas de documenter `reorderable()`, absent de la doc dans tous les cas.

**À trancher en écrivant.**

- Un tri secondaire sur l'identifiant. Le bundle n'attribue aucune position à la création : un enregistrement créé prend la valeur par défaut de l'entité, `0` pour `Tag::$position`, si bien que les ex-æquo sont la règle dès qu'on crée des lignes. Sans tri secondaire, leur ordre relatif dépend du moteur de base.
- Ce même défaut place tout nouvel enregistrement en tête de liste une fois le tri honoré. C'est une conséquence visible du correctif, à assumer ou à traiter, mais pas à découvrir après coup.

**Critères d'acceptation.**

- Sur des fixtures fraîches et sans champ `position` déclaré, `/admin/tag` affiche Nouveau, Promo, Pro, Gaming, Bureautique.
- Un glisser-déposer survit au rechargement. `tag.spec.ts` le vérifie en nommant l'ordre attendu avant et après le geste, et cette assertion échoue sur le `main` d'aujourd'hui.
- Un test bundle lit l'ordre de la liste d'une resource réordonnable sans champ déclaré, sur le chemin Doctrine et sur le chemin générique, et échoue sans le correctif.
- `?sort=position` trie par position sur une resource réordonnable ; sur une resource qui ne l'est pas, un tri sur un nom non déclaré retombe toujours sur `id DESC`.
- `reorderable()` est documenté dans `docs/resources.md`, avec le champ attendu sur l'entité et le comportement de tri.

**Portée :** bundle (`src/Resource/AbstractResource.php`, `tests/`, `docs/resources.md`, `CHANGELOG.md`) puis app de démo (`e2e/tests/tag.spec.ts`). **Dépend de :** aucune. **Ouvert le** 2026-09-18, relevé à la lecture du code et vérifié sur la démo.

**Statut :** ✅ livré et mergé le 2026-09-21 — PR #82, merge `6926db1`, depuis la branche `fix/bkl-331-reorderable-default-sort`, puis PR app #33, merge `2277b58`, depuis `test/bkl-331-tag-order-after-reload`. Option 1 retenue (DEC-029) : `AbstractResource` honore le champ de réordonnancement dans ses deux résolutions de tri, `reorderable()` est documenté dans `docs/resources.md`, et `tag.spec.ts` prouve qu'un glisser-déposer survit au rechargement. Les limites relevées sont BKL-343 et BKL-344.

### BKL-332 - [bug/P3] Le sélecteur de regroupement de la liste affiche les clés brutes des libellés de champ, et `TableGroup::withLabel()` n'a aucun effet

**Constat vérifié le 2026-09-18**, pendant la livraison de BKL-319, dans le navigateur (app `148da32`, bundle `dc832ef`) puis dans le code.

- `templates/components/ResourceList.html.twig:236` imprime `{{ field.label }}` sans le filtre `trans`, alors que les autres rendus d'un libellé de champ le traduisent (en-têtes de colonnes, `templates/resource/show.html.twig:200`, `templates/components/widgets/TableWidget.html.twig:20`). Sur `/admin/order` en anglais, le sélecteur propose « order.field.customer », « order.field.status » et « order.field.date », quand les en-têtes de colonnes lisent « Customer », « Status » et « Date ».
- Le sélecteur itère `getGroupableFields()`, c'est-à-dire les champs marqués `->groupable()`. `ResourceListComponent::getTableGroups()` (`src/Component/ResourceListComponent.php:205`) n'est lu par aucun template, si bien que le libellé de `TableGroup::withLabel()` ne s'affiche nulle part. La démo configure `TableGroup::make('createdAt')->withLabel('order.group.order_date')` et `TableGroup::make('status')->withLabel('order.group.status')` : leurs clés existent dans ses catalogues sans jamais apparaître, et la ligne « Table grouping » de son `docs/demo-coverage.md` présente cette surcharge comme démontrée.
- `docs/resources.md:409-410` montre `TableGroup::make('status')->setLabel('Status')`, mais `TableGroup` n'a pas de `setLabel()` : l'exemple copié tel quel échoue sur un appel de méthode inexistante. La ligne `:422` ajoute que « the `setLabel()` value is used as the group-selector label », ce qu'aucun code ne fait. La section suivante (`:466`) emploie bien `withLabel()`.
- `tests/Unit/Table/TableGroupTest.php` ne couvre que l'accesseur ; aucun test ne lit le texte des options du sélecteur.

**Correctif attendu.** Traduire le libellé des options du sélecteur, et décider du rôle de `TableGroup` : soit le sélecteur l'utilise (le libellé de `withLabel()`, sinon celui du champ), soit la classe et sa documentation sont ramenées à ce qu'elle fait. Corriger l'exemple de `docs/resources.md` et sa copie du site s'il en a une. Un test fonctionnel lit le texte des options, et échoue sur l'état actuel.

**Portée :** bundle (`templates/components/ResourceList.html.twig`, `src/Component/ResourceListComponent.php`, `src/Table/`, `docs/resources.md`, `tests/`), puis app de démo pour la ligne « Table grouping » de `docs/demo-coverage.md`. **Dépend de :** aucune. **Ouvert le** 2026-09-18 à la clôture de BKL-319.

**Statut :** ✅ livré et mergé le 2026-09-21 — PR #81, merge `c77eb2b`, depuis la branche `fix/bkl-332-group-selector-labels`. Le sélecteur et son annonce pour lecteur d'écran traduisent le libellé de l'entrée `configureTableGroups()`, sinon celui du champ (DEC-030). La démo n'avait rien à changer, et sa ligne « Table grouping » a été reprise par BKL-313. L'entrée sans `withLabel()` est BKL-345.

### BKL-333 - [bug/P3] Changer d'étape dans un `Wizard` lève les gardes de `lumine-dirty-form` et `lumine-form-guard` : le bouton Save redevient actif sur un formulaire intact

**Constat vérifié le 2026-09-18** dans le navigateur, pendant la partie 2 de BKL-321 (page d'édition d'une commande de la démo, assistant à trois étapes), puis dans le code.

- `lumine_wizard_controller.js` écrit `window.location.hash` à chaque changement d'étape (`#writeHash()`, `assets/controllers/lumine_wizard_controller.js:114-118`). Turbo émet alors `turbo:before-cache`, observé dans le navigateur sans aucun événement `input` ni `change`.
- `lumine_dirty_form_controller.js` (`:15`, `:22`, `:82`) et `lumine_form_guard_controller.js` (`:12`, `:17`, `:36`) écoutent `turbo:before-cache` et appellent `#retract()`, qui efface leur veto sur les boutons d'envoi. Ce retrait est prévu pour le clone que Turbo met en cache avant de quitter la page. Ici la page reste affichée, et rien ne repose le veto tant que l'utilisateur ne modifie aucun champ.
- Conséquence mesurée : sur le formulaire d'édition d'une commande, Save est désactivé à l'étape 1 et redevient actif au premier clic sur Next, sans aucune modification. Le garde de `lumine-dirty-form` (pas d'envoi d'un formulaire intact, BKL-212 puis BKL-293) ne tient donc sur aucun formulaire en assistant, et le code de `lumine-form-guard` (pas d'envoi d'un formulaire invalide) subit le même retrait. La validation serveur reste en place : aucune donnée n'est perdue.
- La partie 2 de BKL-321 modifie réellement le formulaire avant d'enregistrer, pour que `order.spec.ts` ne dépende pas de ce défaut.

**Correctif attendu.** Soit l'assistant change d'étape sans déclencher le cache de Turbo, soit les deux gardes ne se retirent que lorsque le formulaire quitte réellement la page. Un test prouve que Save reste désactivé après un changement d'étape sur un formulaire intact, et qu'il échoue sur l'état actuel.

**Portée :** bundle (`assets/controllers/lumine_wizard_controller.js`, `assets/controllers/lumine_dirty_form_controller.js`, `assets/controllers/lumine_form_guard_controller.js`, `tests/js/`), puis app de démo si une spec e2e couvre le cas. **Dépend de :** aucune. **Ouvert le** 2026-09-18 à la clôture de BKL-321.

**Statut :** ✅ livré et mergé le 2026-09-21 — PR #83, merge `76e3ba8`, depuis la branche `fix/bkl-333-wizard-keeps-form-guards`, puis PR app #34, merge `e0f480e`, depuis `test/bkl-333-wizard-keeps-save-disabled`. `lumine-dirty-form` et `lumine-form-guard` ne se retirent sur `turbo:before-cache` que pendant une visite Turbo, entre `turbo:visit` et `turbo:load` ; la spec app vérifie que Save reste désactivé sur un assistant intact. Les deux limites laissées sont BKL-346.

### BKL-334 - [review-debt/P4] La règle qui choisit le libellé d'un cas d'enum est copiée à quatre endroits

**Constat relevé le 2026-09-18** à la revue de BKL-319 (PR #75), et laissé hors de son périmètre.

Le libellé d'un cas d'enum se décide à quatre endroits, chacun avec sa copie de la règle : `EnumField::resolveLabel()`, `ResourceListComponent::resolveSelectChoices()`, `NavigationResolver::resolveFilterOptions()` et `GroupableFieldTrait::getGroupLabelFor()`. Les bras `label()` et de repli existaient déjà aux quatre endroits avant BKL-319 ; BKL-319 a ajouté un bras `TranslatableInterface` aux trois premiers, DEC-027 préférant une ligne répétée à une nouvelle classe, comme DEC-026. Les copies diffèrent déjà par leur dernier repli (`->value` ou `->name`) et par la garde contre un traducteur absent, légitime là où il est optionnel. Toute évolution de la règle devra être reportée à la main à chaque endroit.

**Correctif attendu.** Soit une fonction interne unique, hors du contrat de `docs/public-api.md`, qui reçoit le cas, le traducteur optionnel et le repli ; soit la décision explicite de garder les copies, consignée en complément de DEC-027. Aucun rendu ne change : les tests de précédence de BKL-319 (`EnumFieldTest`, `NavigationResolverTest`, `TranslatableEnumLabelTest`) servent de filet.

**Portée :** bundle (`src/Field/EnumField.php`, `src/Field/GroupableFieldTrait.php`, `src/Component/ResourceListComponent.php`, `src/Navigation/NavigationResolver.php`, `DECISIONS.md`). **Dépend de :** BKL-319 ✅. **Ouvert le** 2026-09-18 à la clôture de BKL-319.

**Statut :** ✅ livré et mergé le 2026-09-21 — PR #84, merge `7dfc2e3`, depuis la branche `fix/bkl-334-enum-label-rule`. La règle vit dans la classe interne `LumineAdmin\Field\EnumCaseLabel::resolve()`, chaque appelant gardant son traducteur et son repli. Les deux comportements préexistants relevés sont BKL-336 et BKL-337.

### BKL-335 - [debt/P4] Reliquats i18n de BKL-319 : l'infolist article affiche la valeur brute du statut, et deux camemberts du tableau de bord gardent des libellés codés en dur

**Constat relevé le 2026-09-18**, à la livraison de BKL-319 (PR app #28), et laissé hors de son périmètre.

- `src/Admin/ArticleResource.php:187-190` : le `BadgeEntry` du statut, dans l'infolist, formate l'état par `formatStateUsing(static fn (ArticleStatus $status): string => $status->value)`, et ce résultat sert aussi de clé à `colors(['draft' => 'gray', …])`. La page show d'un article lit donc « draft », « published » ou « archived » dans les deux langues, alors que la liste traduit ce statut depuis BKL-319. La ligne « Translatable enum labels » de `docs/demo-coverage.md` le consigne comme écart restant.
- `src/Admin/AppDashboard.php` : le camembert `dashboard.chart.products_in_stock` garde « En stock » et « Hors stock », et `dashboard.chart.user_roles` garde « Admin », « Editor » et « Viewer », dans les deux langues.

**Correctif attendu.** Même convention que BKL-314 et BKL-319 : des clés de catalogue en `en` et en `fr`, en miroir. Pour l'infolist, vérifier d'abord si `BadgeEntry` sait afficher un libellé distinct de sa clé de couleur ; sinon, le manque est côté bundle et ce ticket change de nature. BKL-339 a établi depuis qu'il ne le sait pas, ses couleurs étant indexées sur l'état affiché : le badge attend BKL-339.

**Portée :** app de démo (`src/Admin/ArticleResource.php`, `src/Admin/AppDashboard.php`, `translations/messages.{en,fr}.yaml`, `docs/demo-coverage.md`), et bundle si `BadgeEntry` ne sépare pas le libellé de la clé de couleur. **Dépend de :** BKL-319 ✅ ; le badge de l'infolist attend BKL-339, qui établit que `BadgeEntry` indexe ses couleurs sur l'état affiché. **Ouvert le** 2026-09-18 à la clôture de BKL-319.

**Statut :** ⏳ partie app mergée le 2026-09-21 — PR app #37, merge `c3f9471`, depuis la branche `fix/bkl-329-335-demo-i18n-leftovers` : les parts des camemberts `products_in_stock` et `user_roles` passent en clés de catalogue. **✅ clos le 2026-09-23**, à la revue des tickets ouverts : le badge de statut de l'infolist article passe dans le périmètre de BKL-339, dont le correctif attendu le nommait déjà. Ce ticket n'avait plus de reliquat propre.

### BKL-325 - [infra/P2] Le service `php` des deux dépôts tourne en root : les worktrees se remplissent de fichiers que seul `sudo` peut supprimer

**Constat vérifié le 2026-09-17**, au nettoyage des worktrees orphelines des deux dépôts, puis revérifié le 2026-09-21 sur le bundle `7dfc2e3` et l'app `c3f9471`. Rédigé le 2026-09-17 et resté hors de `BACKLOG.md` jusqu'au 2026-09-21.

Le service `php` tourne en root dans l'app comme dans le bundle, et seuls deux commentaires le disent :

- `docker/php/Dockerfile`, dans chacun des deux dépôts, ne déclare aucun `USER`. Il pose `COMPOSER_ALLOW_SUPERUSER=1` (`:34`) et `git config --global --add safe.directory '*'` (`:38`), avec un commentaire qui l'assume (`:36-37`) : « the container runs as root ».
- Ni `compose.yaml` (app) ni `docker-compose.yml` (bundle) ne fixent `user:`. Le `command:` (`compose.yaml:14`, `docker-compose.yml:10`) exécute un `chmod -R 0777` sur le répertoire d'upload, puis lance `php-fpm`, dont le maître tourne en root et les workers en `www-data` : le pool porte `user = www-data`, et `id www-data` répond UID 82 dans le conteneur Alpine du bundle, un UID sans équivalent sur l'hôte.
- Les deux `Makefile` (`PHP = $(COMPOSE) exec -T php`, `Makefile:5` côté app, `Makefile:6` côté bundle) et `bin/agent-check` côté bundle (`:32`, `:36`) passent par `docker compose exec` sans `-u`, et `docker compose exec -T php id` répond `uid=0(root)` dans le conteneur du bundle. Chaque `composer install`, `cache:clear`, `importmap:install` ou run PHPUnit écrit donc en root dans la worktree montée sur `/srv`.

Mesuré le 2026-09-17 sur une worktree de l'app après `composer install`, la séquence de `make install` et une suite Playwright complète : `vendor/` compte 9 039 fichiers root, `assets/vendor/` 65, `var/` 1 694 root et 568 à l'UID 82, `public/uploads/` 7 à l'UID 82. Aucun n'appartient à l'utilisateur de l'hôte.

**Conséquences observées.**

- `git worktree remove --force` désenregistre la worktree, puis échoue en `EACCES` : le répertoire reste sur le disque sans plus apparaître dans `git worktree list`. Le 2026-09-17, cinq répertoires de ce type totalisaient environ 650 Mo sous `app/.claude/worktrees/`, avec 8 975 à 10 124 fichiers root chacun ; une worktree du bundle en portait 20 202. Le 2026-09-14, 198 331 fichiers root avaient déjà bloqué le nettoyage de 8 des 17 worktrees du bundle, 3,6 Go au total.
- `/deliver-us` et `/orchestrate-us` créent une worktree et une stack par livraison, sans pouvoir les nettoyer jusqu'au bout. Supprimer ces fichiers depuis un conteneur root est refusé à l'agent en mode auto (« Irreversible Local Destruction ») : chaque nettoyage retombe sur un `sudo rm -rf` à la main.
- Le `chmod -R 0777` réécrit le mode de fichiers suivis : `public/uploads/.gitignore` et `public/uploads/images/.gitkeep` côté app, `tests/Application/public/uploads/images/.gitkeep` côté bundle, le seul fichier suivi sous ce répertoire. Chaque démarrage de la stack salit `git status`, et les livraisons du run du 2026-09-18 remettaient ce `.gitkeep` en `644` à la main avant chaque commit.

**Nouvel incident, le 2026-09-21 vers 08:52.** Les worktrees du bundle `bkl-328`, `bkl-332` et `bkl-333`, qui portaient toutes trois une PR ouverte, ont été trouvées à moitié supprimées par un `git worktree remove` : leur répertoire `.git/worktrees/<id>` était réduit à un `config.worktree` vide, et 322 fichiers suivis avaient disparu de chacune, la suppression s'arrêtant au premier élément appartenant à root, `vendor/` ou `var/`. Les branches étaient intactes sur `origin` ; les worktrees ont été réparées en réécrivant `HEAD`, `commondir` et `gitdir`, puis par `git reset -q` et `git restore .`. Le retrait n'est donc pas atomique : il a commencé par les métadonnées et s'est interrompu au milieu du checkout, sur le premier fichier root.

**Correctif attendu**, à arbitrer entre deux directions.

1. **Recommandée — faire tourner le service `php` sous l'UID de l'hôte.** Ajouter `user: "${HOST_UID:-1000}:${HOST_GID:-1000}"` aux deux fichiers Compose, alimenté par les `Makefile` à partir de `id -u` et `id -g` — `UID` n'est pas exporté par le shell, d'où un nom dédié. `docker compose exec` hérite de cet utilisateur sans qu'aucun appelant ait à y penser, humain ou script d'orchestration, et un php-fpm lancé sans root fait tourner ses workers sous ce même UID. Trois points à traiter : le volume nommé `composer_cache`, créé root à son premier montage puisque l'image ne crée pas `/composer` ; `safe.directory`, posé en `--global` pour root et inutile quand le processus a l'UID du dépôt ; le `chmod -R 0777`, qui n'a plus de raison d'être.
2. **Garder l'image root, passer `-u "$(id -u):$(id -g)"` à chaque `exec` et réaligner l'UID de `www-data` sur celui de l'hôte par un argument de build.** Plus fragile : tout appelant qui oublie `-u` recrée des fichiers root.

**Critères d'acceptation.**

- Sur une worktree neuve de chaque dépôt, après `make install` puis `make test` côté bundle ou la suite Playwright côté app, `find . -path ./.git -prune -o ! -user "$(id -u)" -print` ne rend rien.
- `git worktree remove` de cette worktree aboutit sans `sudo`.
- `bin/agent-check`, la suite Playwright et l'upload de médias fonctionnent comme avant.
- `git status` reste propre après un redémarrage de la stack.
- La migration des stacks existantes est documentée : volumes `composer_cache` à recréer, fichiers root déjà présents à supprimer une dernière fois avec `sudo`.

**Hors périmètre.** La régénération de `config/reference.php` par `cache:clear`, qui salit aussi `git status` mais pour une autre raison ; Dagger, qui n'écrit jamais dans la worktree ; le service `db`, dont les données vivent dans un volume nommé.

**Portée :** app de démo et bundle — `docker/php/Dockerfile`, `compose.yaml` ou `docker-compose.yml` et `Makefile` dans chacun des deux, plus `bin/agent-check` et `CONTRIBUTING.md` côté bundle et `README.md` côté app. Une PR par dépôt. **Dépend de :** aucune. **Ouvert le** 2026-09-17 au nettoyage des worktrees orphelines, inscrit le 2026-09-21.

**Statut :** ✅ livré et mergé le 2026-09-24 — bundle PR #108, squash `3a46c1e` (DEC-038) ; app PR #51, squash `91a8dbd`. Le service `php` des deux dépôts tourne sous `user: "${HOST_UID:-1000}:${HOST_GID:-1000}"`, exporté par les `Makefile` respectifs, avec `HOME=/tmp` et le volume `/composer` posé en `1777` ; le `chmod -R 0777` a disparu, comme l'étape `safe.directory` de `bin/agent-check`, et la CI de l'app exporte `HOST_UID`. Sur une worktree neuve, `find . -path ./.git -prune -o ! -user "$(id -u)" -print` ne rend rien, et `git worktree remove` aboutit sans `sudo`. La migration des stacks existantes est documentée dans `CONTRIBUTING.md` du bundle et le `README.md` de l'app.

### BKL-336 - [review-debt/P4] `NavigationResolver::resolveFilterOptions()` accepte une enum pure puis lit `$case->value` : un avertissement par cas et une seule option, sous la clé vide

**Constat relevé le 2026-09-21** à la revue de la PR #84 (BKL-334) — observation hors périmètre du reviewer, point 10(i) du `challenge` de son architecte — puis vérifié dans le code du bundle `7dfc2e3` et reproduit.

- `NavigationResolver::resolveFilterOptions()` (`src/Navigation/NavigationResolver.php:51-76`) développe une chaîne de classe par `is_string($options) && enum_exists($options)` (`:56`), test qu'une enum pure passe aussi, puis indexe chaque option par `$case->value` (`:60`), propriété qu'un cas d'enum pure n'a pas. L'annotation `@var class-string<\BackedEnum>` de la ligne `:57` ne contraint rien.
- Le contrat documenté exclut ce cas : `DashboardFilter::withOptions()` annonce `class-string<\BackedEnum>` (`src/Dashboard/Filter/DashboardFilter.php:39`), comme `docs/dashboard.md:268`, mais son type PHP est `array|\Closure|string` (`:41`) et rien ne rejette une enum pure. Pour les options d'enum de `SelectFilter`, `ResourceListComponent::resolveSelectChoices()` fait le bon test, `\is_a($raw, \BackedEnum::class, true)` (`src/Component/ResourceListComponent.php:888`).
- Reproduit le 2026-09-21 dans le conteneur `php` du bundle, par un script PHP passé à `docker compose exec -T php php` : une enum pure à trois cas passée à `withOptions()` produit trois `Warning: Undefined property: …::$value`, tous à la ligne 60, et la carte d'options se réduit à une seule entrée, `'' => 'Night'` — chaque cas écrase le précédent sous la clé vide, et le dernier reste. Le sélecteur du tableau de bord (`templates/dashboard.html.twig:41-44`) offre alors, sous « All », une seconde option de valeur vide. En `debug`, FrameworkBundle lève par défaut les erreurs PHP en `\ErrorException` (`framework.php_errors.throw`), et rien n'intercepte l'appel de `AdminController.php:169` : la page du tableau de bord échoue au premier cas.

**Correctif attendu — arbitré le 2026-09-24 : refuser.** `resolveFilterOptions()` teste `\is_a($options, \BackedEnum::class, true)` comme `ResourceListComponent::resolveSelectChoices()` (`src/Component/ResourceListComponent.php:888`), et une enum pure lève une `InvalidArgumentException` qui nomme la classe fautive et indique les deux issues : une enum adossée, ou un tableau d'options. `docs/dashboard.md` garde `class-string<BackedEnum>` et documente le rejet. Un test de `NavigationResolverTest` fixe le comportement et échoue sur l'état actuel.

**Motifs de l'arbitrage.**

1. **C'est le choix réversible.** La clé d'une option part dans la query string du tableau de bord : figer `$case->name` aujourd'hui casserait les URL mises en favori le jour où l'on en changerait. Passer plus tard de « refuse » à « accepte » élargit le contrat sans rien rompre ; l'inverse est une rupture.
2. **Une clé de filtre a besoin d'une identité stable, et c'est ce que `BackedEnum` garantit.** Le précédent de Symfony va dans ce sens sans être tout à fait celui qu'on croit : `EnumType` accepte une enum pure (`setAllowedValues('class', enum_exists(...))`), mais son `choice_value` ne renvoie une closure que pour une enum adossée (`vendor/symfony/form/Extension/Core/Type/EnumType.php:44-49`) ; une enum pure retombe sur la valeur fabriquée par `ChoiceType`, qui ne quitte pas le formulaire. Ici, la valeur est écrite dans une URL.
3. **YAGNI.** Aucun code du bundle ni de la démo ne passe d'enum pure à `withOptions()` : on écrirait une conversion, sa documentation et ses tests pour un cas que personne n'a.

Le gain immédiat est de remplacer un avertissement par cas suivi d'un filtre silencieusement cassé par une erreur lisible au premier chargement.

**Portée :** bundle (`src/Navigation/NavigationResolver.php`, `src/Dashboard/Filter/DashboardFilter.php` si l'on refuse, `docs/dashboard.md`, `tests/Unit/Navigation/NavigationResolverTest.php`). **Dépend de :** aucune. **Arbitré le 2026-09-24 en même temps que BKL-337**, et dans le sens opposé : les deux se livrent donc séparément, ce ticket n'amendant pas DEC-032. La cohérence tient à la nature des deux valeurs — une clé de filtre est sérialisée dans une URL et exige une identité stable, un en-tête de groupe n'est qu'un texte à afficher. Aucun code du bundle ni de la démo ne passe aujourd'hui d'enum pure à `withOptions()` : le défaut n'est atteignable que depuis une application tierce. **Ouvert le** 2026-09-21 à la revue de BKL-334.

**Statut :** ✅ livré et mergé le 2026-09-24 — PR #92, squash `f899995`. `NavigationResolver::resolveFilterOptions()` ne développe plus qu'une `BackedEnum` ; une enum pure passée à `DashboardFilter::withOptions()` lève une `InvalidArgumentException` qui nomme le filtre, l'enum et les deux remèdes, une enum adossée ou un tableau d'options. `docs/dashboard.md` documente le rejet, `NavigationResolverTest` le fixe.

### BKL-337 - [review-debt/P4] L'en-tête de groupe d'une enum pure affiche le nom du cas même quand l'enum définit `label()`

**Constat relevé le 2026-09-21** par l'architecte de BKL-334 (PR #84, point 10(ii) de son `challenge`) et consigné par DEC-032, puis vérifié dans le code du bundle `7dfc2e3`.

- `GroupableFieldTrait::getGroupLabelFor()` (`src/Field/GroupableFieldTrait.php:52-63`) fait passer un cas d'enum adossée par `EnumCaseLabel::resolve()`, donc par `label()` quand la méthode existe (`:57`), mais affiche un cas d'enum pure par son nom (`:58`), qu'il définisse `label()` ou non. `EnumCaseLabel::resolve()` accepte pourtant un `\UnitEnum` (`src/Field/EnumCaseLabel.php:18`).
- `EnumField` ne reçoit pas d'enum pure : `forEnum()` n'accepte qu'une `class-string<\BackedEnum>` (`src/Field/EnumField.php:19`) et son `renderValue()` échouerait sur un cas pur (`:55`) ; son `getGroupLabelFor()` ne traite lui-même que `\BackedEnum` et délègue le reste à ce bras (`:64`). En pratique, seuls les autres champs l'atteignent. Une enum pure y arrive par un fournisseur non Doctrine ou par une propriété calculée, Doctrine ne mappant que des enums adossées.
- L'asymétrie est figée par `GroupableFieldTraitTest::testGroupLabelOfAPureEnumKeepsItsNameEvenWithALabel()` (`tests/Unit/Field/GroupableFieldTraitTest.php:108`), ajouté par BKL-334 pour prouver qu'aucun rendu ne changeait. DEC-032 a écarté l'alignement pour cette raison, et le consigne dans ses conséquences.
- La documentation ne dit rien du cas : les règles de libellé de `docs/fields.md:116` ne citent que `\BackedEnum`, et leur « others → `(string) $value` » ne s'applique pas à une enum pure, qui n'est pas `Stringable`. Seule la clé de groupe d'un `\UnitEnum` est documentée (`:112`). Le site n'a pas de section sur le regroupement.

**Correctif attendu — arbitré le 2026-09-24 : aligner.** Le bras `:58` passe par `EnumCaseLabel::resolve($value, null, fallback: $value->name)`, et l'en-tête d'une enum pure qui définit `label()` affiche ce libellé. C'est un changement de rendu : note dans `CHANGELOG.md`, test de la ligne `:108` inversé, addendum à DEC-032 — dont la troisième alternative rejetée excluait précisément ce changement — et `docs/fields.md:116` qui dit ce qu'affiche une enum pure.

**Motif de l'arbitrage.** Un en-tête de groupe n'a besoin que d'un texte à afficher, jamais d'une identité à sérialiser : `getGroupSortValue()` garde `$value->name` comme clé de tri, seul le libellé change. Symfony donne ici le précédent dans le sens de l'alignement : pour une enum pure, `EnumType` retient `TranslatableInterface` si l'enum l'implémente et ne retombe sur `$case->name` qu'à défaut (`vendor/symfony/form/Extension/Core/Type/EnumType.php:36`). C'est exactement la règle que `EnumCaseLabel::resolve()` applique déjà pour les enums adossées, et dont les enums pures sont seules privées. Une enum pure peut atteindre le regroupement par un getter qui n'est pas une colonne Doctrine : le cas est réel, contrairement à celui de BKL-336.

**Portée :** bundle (`src/Field/GroupableFieldTrait.php`, `tests/Unit/Field/GroupableFieldTraitTest.php`, `docs/fields.md`, `DECISIONS.md` et `CHANGELOG.md` si l'on aligne). **Dépend de :** aucune ; BKL-334 est mergé par la PR #84. **Arbitré le 2026-09-24 en même temps que BKL-336**, et dans le sens opposé — refus côté options de filtre, alignement ici : les deux se livrent séparément, et seul ce ticket amende DEC-032. **Ouvert le** 2026-09-21 à la revue de BKL-334.

**Statut :** ✅ livré et mergé le 2026-09-24 — PR #97, squash `b7ebb96`. Le bras « enum pure » de `GroupableFieldTrait::getGroupLabelFor()` passe par `EnumCaseLabel::resolve()` avec le nom du cas pour repli : l'en-tête affiche `label()` quand l'enum le définit, et la clé de tri reste le nom, si bien que l'ordre et les limites des groupes ne changent pas. DEC-032 est amendé, `docs/fields.md` et `CHANGELOG.md` notent le changement de rendu.

### BKL-338 - [bug/P3] Le bundle ne traduit ni les libellés de blocs de `BuilderField` ni le texte d'aide des champs : la démo ne peut pas les localiser

**Constat relevé le 2026-09-21** à la livraison de BKL-329 et BKL-335 (PR app #37) : son architecte a établi que le bundle ne traduit pas les libellés de blocs, et la PR a laissé le « Text block » de BKL-329 hors de son périmètre, case non cochée. Le second volet, le texte d'aide, a été relevé en vérifiant BKL-340. Vérifié dans le code du bundle `7dfc2e3`.

- **Libellés de blocs.** Le libellé passé à `BuilderBlockDefinition::make($name, $label, $formType)` (`src/Field/BuilderBlockDefinition.php:20`) est imprimé sans filtre `trans` à chaque point de rendu : l'en-tête de chaque bloc (`templates/components/FieldRow.html.twig:201`, `:229`), le bouton d'ajout quand le champ n'a qu'un type de bloc, cas de la démo (`:289`), le menu des types (`:309`). `BuilderType::buildView()` le transmet tel quel au contrôleur Stimulus (`src/Form/Type/BuilderType.php:143-151`, sérialisé à `FieldRow.html.twig:210`), qui l'écrit dans les blocs ajoutés (`assets/controllers/lumine_builder_controller.js:86`, `:101`), et `BuilderField::renderValue()` le résume sans traducteur sur la liste et la page de détail (`src/Field/BuilderField.php:59-74`).
- **Texte d'aide.** `AbstractField::withHelp()` alimente l'option `help` du formulaire (`src/Field/AbstractField.php:197-199`), que `FieldRow.html.twig` imprime sans filtre `trans` à ses neuf points de rendu (`:36`, `:63`, `:87`, `:101`, `:191`, `:319`, `:376`, `:429`, `:466`), sans passer par le bloc `form_help` du thème (`templates/form_theme.html.twig:60-65`), qui le traduirait. Les libellés de champ, eux, passent par `form_label()` et sont traduits. `docs/fields.md:183-194` ne dit pas que l'aide échappe au traducteur.
- Une clé de catalogue s'afficherait donc telle quelle. Côté démo, le reliquat de BKL-329 en dépend — `BuilderBlockDefinition::make('text', 'Text block', …)` (`src/Admin/ArticleBuilderResource.php:40` sur l'app `c3f9471`) —, ainsi que les quatre textes `withHelp()` d'`ArticleResource` que recense BKL-340.

**Correctif attendu.** Traduire dans le domaine par défaut de l'application, comme les libellés de champ : les libellés de blocs aux quatre points du template et dans la carte sérialisée pour le contrôleur, afin que les blocs ajoutés en JS suivent, et dans `BuilderField::renderValue()` par un `withTranslator()` à la manière de `ChoiceField` ; le texte d'aide dans `FieldRow.html.twig`. Un libellé littéral continue de s'afficher, le traducteur renvoyant l'identifiant qu'il ne connaît pas. Des tests fonctionnels lisent un libellé de bloc et une aide traduits, et échouent sur l'état actuel. Côté démo ensuite, « Text block » passe en clé de catalogue, `en` et `fr` en miroir.

**Portée :** app de démo seulement depuis le 2026-09-24 (`src/Admin/ArticleBuilderResource.php`, `src/Admin/ArticleResource.php`, `translations/messages.{en,fr}.yaml`) ; la partie bundle (`templates/components/FieldRow.html.twig`, `src/Field/BuilderField.php`, câblage du traducteur, `docs/fields.md`, `tests/`) est mergée. **Dépend de :** aucune. Ce ticket a absorbé le 2026-09-23 le « Text block » de BKL-329 (clos) et les quatre `withHelp()` anglais d'`ArticleResource` que portait BKL-340. **Ouvert le** 2026-09-21 à la livraison de BKL-329 et BKL-335.

**Statut :** ✅ livré et mergé le 2026-09-24 — partie bundle PR #96, squash `08306db` ; partie démo app PR #47, squash `9af7ac9`. Les libellés de blocs de `BuilderField` — en-têtes, bouton d'ajout, menu des types, carte JSON du contrôleur `lumine-builder` et résumé de `renderValue()` par un nouveau `withTranslator()` — et le texte d'aide des neuf points de rendu de `FieldRow.html.twig` sont traduits dans le `translation_domain` du formulaire ; un littéral qui n'est pas une clé s'affiche inchangé. Côté démo, « Text block » d'`ArticleBuilderResource` et les quatre `withHelp()` d'`ArticleResource` passent en clés de catalogue, `en` et `fr` en miroir.

### BKL-339 - [bug/P3] L'infolist affiche l'état d'une entrée sans le traduire, et `BadgeEntry` comme `IconEntry` tirent couleur et icône de cet état affiché

**Constat relevé le 2026-09-21** à la livraison de BKL-329 et BKL-335 (PR app #37) : le badge de statut de l'infolist article, second volet de BKL-335, a été laissé hors de la PR pour cette raison, case non cochée. Vérifié dans le code du bundle `7dfc2e3`.

- `InfolistRenderer::normalizeState()` (`src/Infolist/InfolistRenderer.php:84-94`) aplatit un cas d'enum adossée en sa valeur (`:87`) et un cas d'enum pure en son nom (`:88`) avant toute traduction : un cas `TranslatableInterface`, comme les quatre enums de la démo depuis BKL-319, s'affiche par sa valeur brute. `templates/infolist/_entry.html.twig` imprime ensuite l'état sans filtre `trans` pour un badge (`:6`), une icône (`:22`) et le rendu par défaut (`:47`). L'infolist ne figure pas parmi les points de rendu que DEC-027 fait traduire.
- `BadgeEntry` tire sa couleur de l'état qu'il affiche (`src/Infolist/BadgeEntry.php:46-58`) : `colors()` est indexé par la clé de cet état après `formatStateUsing()` (`:36-43`, `:61-69`, et `src/Infolist/AbstractEntry.php:110-111`), et une fonction `color()` reçoit ce même état formaté (`:39`). Traduire le texte dans `formatStateUsing()` rendrait donc les couleurs dépendantes de la locale.
- `IconEntry` a la même cause : `icons()` est indexé par la clé de l'état formaté, et `color()` reçoit cet état (`src/Infolist/IconEntry.php:38-50`), affiché sans traduction (`_entry.html.twig:22`).
- Côté démo, sur l'app `c3f9471` : le reliquat de BKL-335, le `BadgeEntry` de statut qui formate l'état par `->value` et indexe ses couleurs sur `draft` ou `published` (`src/Admin/ArticleResource.php:187-190`), en dépend, ainsi que l'`IconEntry` « Featured »/« Standard » (`:191-195`) que recense BKL-340.

**Correctif attendu.** Afficher traduit un état `TranslatableInterface` dans l'infolist, comme BKL-319 l'a fait pour les champs de liste et de détail, en laissant `colors()`, `icons()` et leurs fonctions indexés sur la valeur brute : la démo retire alors son `formatStateUsing()` et garde ses couleurs. Pour un état qui n'est pas une enum, arbitrer une traduction explicite du texte affiché : un filtre `trans` systématique traiterait des données comme des clés de catalogue. `BadgeEntry` et `IconEntry` sont des builders stables (`docs/public-api.md:91-103`) : changer ce que reçoit une fonction `color()` existante est une rupture. Des tests fonctionnels lisent un badge traduit dont la couleur reste celle de sa valeur.

**Portée :** bundle (`src/Infolist/`, `templates/infolist/_entry.html.twig`, `docs/infolists.md`, `tests/`), puis app de démo (`src/Admin/ArticleResource.php`, `translations/messages.{en,fr}.yaml`, `docs/demo-coverage.md`). **Dépend de :** aucune. Ce ticket a absorbé le 2026-09-23 le badge de statut de BKL-335 (clos) et l'`IconEntry` de `featured` de BKL-340 ; ce dernier état est un **booléen**, que le correctif d'enum ne couvre pas et qui relève de la branche « arbitrer une traduction explicite ». **Ouvert le** 2026-09-21 à la livraison de BKL-329 et BKL-335.

**Statut :** ✅ livré et mergé le 2026-09-24 — bundle PR #103, squash `bd30ef5` (DEC-035) ; app PR #47, squash `9af7ac9`. L'infolist traduit un état `TranslatableInterface`, `colors()`, `icons()` et leurs fonctions `color()` restant indexés sur la valeur brute — la démo retire son `formatStateUsing()` et garde ses couleurs. Pour l'état booléen `featured`, un nouveau `AbstractEntry::displayStateUsing()` traduit explicitement le texte affiché sans toucher `icons()`/`color()` : le badge « Draft »/« Published » et l'icône « Featured »/« Standard » s'affichent traduits, couleur et icône inchangées.

### BKL-340 - [debt/P4] Littéraux anglais restants dans la démo après BKL-329 et BKL-335

**Constat relevé le 2026-09-21** : les quatre premiers points par l'architecte de BKL-329 et BKL-335, qui les a recensés hors des deux tickets (PR app #37), le cinquième à la revue de BKL-310 (PR app #35). Vérifié sur l'app `c3f9471` ; ni BKL-329 ni BKL-335 ne les nomment, le « Text block » de BKL-329 relevant de BKL-338.

- `src/Admin/WeatherDashboard.php:29` : `StatsCard::make('Cities monitored')`, alors que la carte voisine passe une clé (`:32`) et que le bundle traduit le libellé d'un widget (`templates/components/widgets/stats_card.html.twig:3`). Côté app seulement.
- ~~`src/Admin/ArticleResource.php:111`, `:144`, `:163` et `:176` : quatre phrases anglaises passées à `withHelp()`.~~ **Passé le 2026-09-23 dans le périmètre de BKL-338**, dont la portée couvre déjà `ArticleResource.php` : le bundle imprime l'aide sans la traduire, une clé s'afficherait telle quelle.
- ~~`src/Admin/ArticleResource.php:191-195` : l'`IconEntry` de `featured` formate l'état en « Featured » ou « Standard », puis indexe ses icônes et sa couleur sur ces deux textes.~~ **Passé le 2026-09-23 dans le périmètre de BKL-339.** Attention : cet état est un **booléen**, pas une enum ; le correctif d'enum de BKL-339 ne le couvre pas, il relève de sa branche « arbitrer une traduction explicite », avec des `icons()` indexées sur `'1'` et `''` (`src/Infolist/IconEntry.php:72`).
- `translations/messages.fr.yaml:12` : `resource.locked_product.label` vaut « Locked Products », comme en anglais (`messages.en.yaml:12`), là où ses voisines sont traduites. Côté app seulement.
- `src/EventSubscriber/OrderCancellationNotifier.php:57` : la notification pousse `sprintf('Order #%d was cancelled.', …)`, là où `LeaveRequestNotifier` traduit la sienne par `leave_request.notification.pending` (`src/EventSubscriber/LeaveRequestNotifier.php:39`). Côté app seulement.

**Correctif attendu.** Même convention que BKL-314 : des clés de catalogue, `en` et `fr` en miroir, la valeur anglaise reproduisant le texte rendu à la casse près. Une spec lit en français chacun des textes changés. **Réduit le 2026-09-23** à ses trois points « côté app », les deux autres ayant rejoint BKL-338 et BKL-339, qui les traitaient déjà dans leur propre étape démo : ce ticket ne dépend plus de rien et est livrable immédiatement.

**Portée :** app de démo (`src/Admin/WeatherDashboard.php`, `src/EventSubscriber/OrderCancellationNotifier.php`, `translations/messages.{en,fr}.yaml`, `e2e/tests/`). **Dépend de :** BKL-356 depuis le 2026-09-24, pour la preuve du message d'annulation ; de rien d'autre depuis la réduction du 2026-09-23. **Ouvert le** 2026-09-21 à la livraison de BKL-329 et BKL-335.

**Statut :** ✅ livré et mergé le 2026-09-24 — PR app #45, squash `e75da03`, complété par PR app #49, squash `847e4a2`. « Cities monitored » passe par la clé `dashboard.widget.weather_cities_monitored`, et `resource.locked_product.label` a sa valeur française, chacun avec une spec qui le lit en français ; `OrderCancellationNotifier` traduit son message par `order.notification.cancelled`, désormais prouvé en français sur la cloche depuis la correction de BKL-356. **Clos par report** pour son dernier point : le littéral `NavigationGroup::make('Forecasts')` de `src/Admin/WeatherDashboard.php:67` n'est jamais rendu, `WeatherDashboard` n'étant pas le tableau de bord par défaut — ce n'est donc pas un défaut de traduction mais celui, plus large, de BKL-358, qui absorbe ce point.

### BKL-341 - [review-debt/P3] La création inline n'exécute ni `FieldPermissionValidationGuard` ni la désactivation des champs `readOnlyWhen()` : un champ en lecture seule y est modifiable

**Constat relevé le 2026-09-21** à la revue de la PR #80 (BKL-328) — notes du relecteur junior et de l'audit de principes, section « Out of scope » de la PR — et consigné par DEC-028 ; vérifié dans le code du bundle `7dfc2e3`.

- `AdminController::buildEntityForm()` exécute `FieldPermissionValidationGuard` (`src/Controller/AdminController.php:1698`) et ajoute `disabled` aux champs dont `isReadOnly()` est vrai (`:1704-1706`). `InlineCreateController::buildInlineCreateForm()` n'ajoute que `$field->getFormOptions()` (`src/Controller/InlineCreateController.php:146-148`), et `AbstractField::getFormOptions()` ne désactive que les champs calculés (`src/Field/AbstractField.php:193-195`).
- **Lecture seule.** Un champ dont `readOnlyWhen()` est vrai pour l'utilisateur est désactivé sur la page de création, et Symfony ignore alors sa valeur soumise ; dans le dialogue de création inline, il est modifiable et sa valeur est enregistrée. `docs/security.md:445` promet pourtant que « read-only fields are rendered as disabled form controls ». Ce n'est pas une frontière de sécurité — `readOnlyWhen()` est documenté comme un comportement d'interface (`docs/security.md:442-447`) et `setPermission()` reste appliqué, `getFormFields()` filtrant les champs refusés (`InlineCreateController.php:49`, `:73`) —, mais c'est une incohérence visible.
- **Garde de permission.** `FieldPermissionValidationGuard` ne fait rien hors `debug` (`src/Field/FieldPermissionValidationGuard.php:21-23`). Son absence ne change donc rien en production : le cas de BKL-306, un champ masqué par `setPermission()` mais requis, rend l'entité incréable dans les deux formulaires, et le dialogue affiche la violation en tête (`templates/resource/inline_create_form.html.twig:3`). En `debug`, le dialogue montre cette violation au lieu de l'exception qui nomme le champ et ses trois remèdes. Limite déjà écrite dans `docs/security.md:374`.
- **Atteignabilité.** Dans la démo, les seuls `withAllowCreate()` visent `category` et `tag` (`src/Admin/ProductResource.php:129`, `:136` sur l'app `c3f9471`), dont les resources ne déclarent ni `readOnlyWhen()` ni `setPermission()` : rien n'est atteignable par l'interface. La route `/admin/inline-create/{resourceSlug}` répond toutefois pour toute resource qui a une action `create` (`InlineCreateController.php:114-135`) : sur `/admin/inline-create/user`, le `createdAt` que `UserResource` déclare `readOnlyWhen(fn () => true)` (`src/Admin/UserResource.php:87-90`) serait modifiable, sans être enregistré, `User` n'exposant pas de `setCreatedAt()`. Le test du correctif vise donc un champ en lecture seule inscriptible, comme le `createdAt` de l'`OrderResource` de `tests/Application/` (`OrderResource.php:103-106`, `Order.php:66`).

**Correctif attendu.** Désactiver dans le dialogue les champs en lecture seule, comme `buildEntityForm()`, et exécuter la garde de permission, ou consigner pourquoi elle reste propre aux formulaires pleine page ; `docs/security.md:374` et DEC-028 sont mis à jour en conséquence. DEC-028 a écarté une méthode commune de construction parce qu'elle entraînait ces deux comportements : c'est précisément ce que ce ticket demande, l'option se rouvre. Un test fonctionnel prouve qu'une valeur soumise pour un champ en lecture seule n'est pas enregistrée par la création inline, et échoue sur l'état actuel.

**Portée :** bundle (`src/Controller/InlineCreateController.php`, `docs/security.md`, `DECISIONS.md`, `tests/Functional/InlineCreateControllerTest.php`). **Dépend de :** aucune ; BKL-328 est mergé par la PR #80. **Ouvert le** 2026-09-21 à la revue de BKL-328.

**Statut :** ✅ livré et mergé le 2026-09-24 — PR #94, squash `0bb0a4e`. `InlineCreateController` désactive les champs en lecture seule et exécute `FieldPermissionValidationGuard` avec les options fusionnées de `'modal_create'`, avant de construire le formulaire. DEC-028 est amendé : la méthode commune de construction qu'il avait écartée est rouverte, puis écartée à nouveau, les deux constructeurs ne différant plus que par la provenance des options et l'URL de l'action. `docs/security.md` est à jour.

### BKL-342 - [doc/P4] Trois écarts de la documentation du bundle : table des routes des `ARCHITECTURE`, écritures sans événement CRUD, statut des classes d'événement

**Constat relevé le 2026-09-21** — le premier point à la revue finale de la PR #80 (BKL-328), qui l'a laissé en l'état ; les deux autres parmi les suites de la PR app #35 (BKL-310) — puis vérifié dans le code du bundle `7dfc2e3`.

1. **La table des routes d'`ARCHITECTURE.md` et d'`ARCHITECTURE.en.md` est fausse sur la moitié de ses lignes, pas seulement sur celle de la création inline.** Les deux fichiers portent la même table de 28 lignes (`:497-526`). Comparée à `AdminRouteLoader`, qui déclare 29 routes fixes : 14 lignes sont exactes, nom et chemin ; 11 nomment une route qui n'existe pas — `admin_page`, les quatre `admin_resource_relation_*`, `admin_modal_crud_form`, `admin_modal_crud_submit`, `admin_inline_create`, `admin_locale`, `admin_notifications` et `admin_reactive_form` ; 3 donnent un chemin faux — `admin_modal_action_form` et `admin_modal_action_submit` (`…/modal-action/{action}` au lieu de `/{resourceSlug}/{id}/modal/{action}`) et `admin_autocomplete` (`/_autocomplete/{resourceSlug}` au lieu de `/autocomplete/{resourceSlug}/{field}`). Douze routes du chargeur n'y figurent pas, dont les deux de la création inline, `admin_inline_create_form` et `admin_inline_create_submit`, sur `/admin/inline-create/{resourceSlug}` (`src/Routing/AdminRouteLoader.php:65-74`). La table exacte existe déjà, dans `docs/configuration.md` et sa copie du site, adossée au chargeur par `tests/Unit/Infra/DocumentedRoutesTest.php` ; celle d'`ARCHITECTURE` n'est gardée par rien.
2. **La liste des écritures qui n'émettent aucun événement CRUD est incomplète.** `docs/configuration.md:302-309` dit que les événements ne couvrent que les actions unitaires de création, d'édition, de suppression et de réplication, et ne cite comme exceptions que les actions groupées, la création inline, les relation managers et les écritures hors admin. Seuls `new()`, `edit()`, `delete()` et `replicate()` dispatchent (`src/Controller/AdminController.php:272-287`, `:476-500`, `:773-791`, `:922-933`) ; écrivent aussi sans événement le réordonnancement (`reorder()`, `:208-253`), l'import (`import()`, `:605`, qui écrit par `ImportService`), la restauration (`restore()`, `:800-828`), la suppression définitive unitaire (`forceDelete()`, `:834-869`), la création et l'édition du CRUD modal (`modalCrudSubmit()`, `:1463-1495`) et les `ModalAction` (`modalActionSubmit()`, `:1563`). Restauration et suppression définitive étant unitaires, la formule « single-record … only » induit en erreur. Les limites du journal d'audit reprennent la même liste courte (`:459-462`). Le site renvoie `events` et `audit_log` à cette page (`website/src/content/docs/configuration.md:43-46`) : rien à y corriger.
3. **`docs/public-api.md` ne classe pas `LumineAdmin\Event\*`.** Aucune de ses lignes ne cite un événement, et son préambule range une classe non classée parmi les détails internes (`:5`). `docs/configuration.md:287-350` invite pourtant les applications à écouter les huit classes de `src/Event/`, à lire `$event->entity`, `resource`, `original` et `clone`, et à arrêter la propagation d'un `Before*`. La démo en dépend depuis la PR app #35 : `LeaveRequestNotifier` écoute `AfterCreate`. Le site n'a pas de page d'API publique.

**Correctif attendu.** Pour le point 1, à arbitrer : régénérer la table depuis `AdminRouteLoader` et l'ajouter au garde, ou la remplacer dans les deux fichiers par un renvoi à `docs/configuration.md`, ce qui retire une copie à entretenir. Pour le point 2, compléter les deux listes et reformuler « single-record ». Pour le point 3, classer les huit classes dans `docs/public-api.md`, vraisemblablement comme objets stables puisque `docs/configuration.md` en fait un point d'extension.

**Portée :** bundle (`ARCHITECTURE.md`, `ARCHITECTURE.en.md`, `docs/configuration.md`, `docs/public-api.md`, `tests/Unit/Infra/` si la table est gardée). **Dépend de :** aucune ; son point 3 et le point 1 de BKL-350 modifient la même section de `docs/public-api.md` et gagnent à être livrés ensemble (noté le 2026-09-23). **Ouvert le** 2026-09-21 aux revues de BKL-328 et BKL-310.

**Statut :** ✅ livré et mergé le 2026-09-24 — PR #106, squash `09ed4d1` (DEC-037), livré avec BKL-350. La table des routes des deux `ARCHITECTURE` est régénérée depuis `AdminRouteLoader` et gardée par un test ; les deux listes d'écritures sans événement CRUD sont complétées (réordonnancement, import, restauration, suppression définitive unitaire, CRUD modal, `ModalAction`), et la formule « single-record … only » est reformulée ; les huit classes de `LumineAdmin\Event\*` sont classées dans `docs/public-api.md`, aux côtés de `ReplicateAction` et de la réplication (point 1 de BKL-350).

### BKL-343 - [bug/P3] Le glisser-déposer d'une liste réordonnable reste actif quand l'ordre affiché n'est pas l'ordre enregistré, et réécrit alors les positions

**Constat consigné par DEC-029** à la livraison de BKL-331 (PR #82) — dernière conséquence : « ils relèvent de tickets distincts » — et vérifié dans le code du bundle `7dfc2e3`.

- Un dépôt enregistre l'ordre affiché, quel qu'il soit : `lumine-reorder` envoie les identifiants dans l'ordre du DOM (`assets/controllers/lumine_reorder_controller.js:73`), et `AdminController::reorder()` leur attribue les positions 1 à n dans cet ordre (`src/Controller/AdminController.php:237-248`).
- **Sous `dir=DESC`** sur le champ de réordonnancement, les poignées restent affichées : `templates/components/Table.html.twig:28` et `:101` testent `sort`, jamais `dir`. La liste montre les positions décroissantes, le dépôt les renumérote croissantes dans l'ordre affiché, et au rechargement, toujours en `DESC`, la page revient inversée par rapport à ce que l'utilisateur vient d'arranger.
- **Triée sur une autre colonne**, la liste masque les poignées (`Table.html.twig:101`) mais ses lignes restent déplaçables : `Table.html.twig:92` pose la cible `row` sur chaque ligne d'une resource réordonnable, `rowTargetConnected()` rend chacune `draggable` sauf si `disabled` (`lumine_reorder_controller.js:15-19`), et `disabled` ne dépend que de la page, de la recherche et des filtres (`templates/components/ResourceList.html.twig:26`). Un dépôt renumérote alors la page dans l'ordre de l'autre colonne. Sur la démo, `TagResource` déclare `name` triable : un clic sur l'en-tête suffit.
- **Avec un regroupement actif**, `getRowGroups()` réordonne les lignes de la page par clé de groupe (`src/Component/ResourceListComponent.php:317-321`) et les poignées restent affichées. **Avec un onglet de tableau actif**, la liste est restreinte sans que le glisser-déposer soit désactivé, contrairement à la recherche et aux filtres : le dépôt numérote les lignes de l'onglet à partir de 1, en collision avec les positions des autres.

**Correctif attendu.** Une seule condition, partagée par les poignées et par la valeur `disabled` du contrôleur, n'autorise le glisser-déposer que lorsque l'ordre affiché est l'ordre enregistré : tri vide ou sur le champ de réordonnancement, en `ASC`, sans regroupement ni onglet, en plus des conditions actuelles. **Complété le 2026-09-23** par deux constats de la revue des tickets ouverts : la condition ne suffit pas seule, car `lumine_reorder_controller.js` ignore `disabledValue` au moment du dépôt — une ligne déjà liée reste déplaçable après un re-rendu Live, donc le contrôleur doit aussi relire la valeur à ce moment ; et un tri vide force déjà `ASC` (`ResourceListComponent.php:1053-1058`), si bien que le cas `DESC` n'est atteint que par une URL portant explicitement `sort=<champ>&dir=DESC`. Des tests Vitest et fonctionnels fixent la condition, et échouent sur l'état actuel.

**Portée :** bundle (`templates/components/Table.html.twig`, `templates/components/ResourceList.html.twig`, `assets/controllers/lumine_reorder_controller.js`, `tests/`), puis app de démo si `tag.spec.ts` couvre le cas. **Dépend de :** BKL-344 depuis le 2026-09-23 — les deux ont besoin de la même résolution du tri par défaut d'une resource réordonnable, qui existe déjà en deux copies ; à livrer après lui, ou dans la même PR. BKL-331 est mergé par la PR #82. **Ouvert le** 2026-09-21 à la revue de BKL-331.

**Statut :** ✅ livré et mergé le 2026-09-24 — PR #98, squash `54d37c3`. `ResourceListComponent::isReorderEnabled()` porte l'unique condition — tri vide ou sur le champ de réordonnancement, en `ASC`, page 1, sans recherche, filtre, regroupement ni onglet qui restreint la requête —, lue par les poignées et par la valeur `disabled` de `lumine-reorder`. Le contrôleur relit cette valeur au `dragstart` et au dépôt, resynchronise `draggable` quand elle change, et n'empêche pas le glisser natif d'un lien de ligne quand le réordonnancement est désactivé. Changement visible : les poignées sont aussi masquées en page 2, sous une recherche ou sous un filtre. `AdminController::reorder()` n'a pas reçu de garde côté serveur, hors du périmètre de ce ticket.

### BKL-344 - [bug/P3] Resource réordonnable : l'export et la navigation précédent/suivant restent en `id DESC` quand l'URL ne porte pas de tri

**Constat consigné par DEC-029** à la livraison de BKL-331 (PR #82) — quatrième conséquence — et vérifié dans le code du bundle `7dfc2e3`.

- Le tri par défaut d'une resource `reorderable()` n'est résolu que par `ResourceListComponent`, dans des variables locales (`src/Component/ResourceListComponent.php:1053-1058`, `:1078-1083`) : sa propriété `sort` reste vide. `buildFilteredQueryBuilder()` et `buildGenericDataQuery()` retombent sur `id DESC` pour un tri vide (`src/Resource/AbstractResource.php:466-468`, `:537-539`).
- **Export.** `AdminController::export()` lit `sort` et `dir` dans l'URL (`src/Controller/AdminController.php:565-572`), et les liens d'export passent la propriété `sort` du composant telle quelle (`templates/components/ResourceList.html.twig:78`, `:88` ; `templates/resource/list.html.twig:33`, `:40`). Le CSV ou le XLSX d'une liste ouverte sans tri sort donc en `id DESC`, alors que l'écran suit les positions. `TagResource` déclare une `ExportAction` dans la démo.
- **Précédent/suivant.** `findAdjacentRecords()` (`AdminController.php:1157-1207`) lit aussi `sort` dans l'URL (`:1171`), pour la page de détail (`:313`) comme pour l'édition (`:437`). Les liens de ligne ne portent aucun état de la liste (`templates/components/Table.html.twig:86`, `:381`) : arrivé depuis la liste, on navigue en `id DESC`.
- ~~**Constat voisin.**~~ **Scindé le 2026-09-23 en BKL-354** : faute de `sort` dans les liens de ligne, la navigation précédent/suivant ignore tout tri choisi sur la liste, pour **toute** resource, réordonnable ou non, et son correctif est différent — porter l'état de la liste dans les liens de ligne. Il ne doit pas bloquer le présent ticket.

**Correctif attendu.** Résoudre le tri par défaut d'une resource réordonnable aussi dans `export()` et `findAdjacentRecords()`, de préférence par une résolution partagée plutôt que par deux copies de plus. Des tests fonctionnels lisent l'ordre de l'export et les identifiants voisins d'une resource réordonnable ouverte sans tri, et échouent sur l'état actuel.

**Portée :** bundle (`src/Controller/AdminController.php`, `src/Component/ResourceListComponent.php` si la résolution est mise en commun, `tests/`). **Dépend de :** aucune ; BKL-331 est mergé par la PR #82. **Ouvert le** 2026-09-21 à la revue de BKL-331.

**Statut :** ✅ livré et mergé le 2026-09-24 — PR #95, squash `d97ef27`. `AbstractResource` résout une seule fois le tri par défaut d'une resource réordonnable — champ de réordonnancement ASC, puis id ASC — dans une méthode privée partagée par `buildFilteredQueryBuilder()` et `buildGenericDataQuery()`, et les deux copies de `ResourceListComponent` sont retirées : l'export et le précédent/suivant suivent la liste. DEC-034 amende DEC-029. La navigation précédent/suivant qui ignore un tri choisi sur la liste reste ouverte : c'est BKL-354.

### BKL-345 - [review-debt/P4] Une entrée `TableGroup::make()` sans `withLabel()` affiche le nom humanisé du champ dans le sélecteur de regroupement, pas son libellé configuré

**Constat relevé le 2026-09-21** à la revue finale de la PR #81 (BKL-332), qui le proposait comme dette de revue, et consigné comme réserve par DEC-030 ; vérifié dans le code du bundle `7dfc2e3`.

- `ResourceListComponent::getGroupSelectorLabels()` (`src/Component/ResourceListComponent.php:255-264`) prend le libellé de l'entrée de `configureTableGroups()` quand il en existe une pour le champ (`:260`), sinon le libellé du champ. Faute de `withLabel()`, `TableGroup::getLabel()` renvoie le nom humanisé du champ (`src/Table/TableGroup.php:31-40`) : `make('createdAt')` donne « Created At », qui remplace alors un libellé configuré comme `order.field.date`, traduit « Date ».
- `TableGroup` ne distingue pas une entrée nue d'un libellé explicite : `$label` est privé et rien ne dit s'il a été fixé (`TableGroup.php:9`). `docs/resources.md:453` en fait une réserve : ne déclarer une entrée que pour fixer un libellé. Le site n'a pas de copie de cette section.
- Aucune configuration connue n'a d'entrée nue : l'`OrderResource` de la démo et celle de `tests/Application/` appellent toutes deux `withLabel()`.
- DEC-030 nomme la sortie sans rupture : une méthode `hasLabelOverride()`. `docs/public-api.md:481` autorise une méthode optionnelle de plus sur une classe stable, `TableGroup` est `final` (`TableGroup.php:7`) et classé stable (`docs/public-api.md:83`), et `ExportAction::hasLabelOverride()` en est le précédent (`src/Action/ExportAction.php:44`).

**Correctif attendu.** Ajouter `TableGroup::hasLabelOverride()`, ne prendre le libellé de l'entrée que lorsqu'il a été fixé, retirer la réserve de `docs/resources.md:453` et compléter DEC-030, avec une note dans `CHANGELOG.md`. Un test lit, pour une entrée nue, le libellé traduit du champ, et échoue sur l'état actuel.

**Portée :** bundle (`src/Table/TableGroup.php`, `src/Component/ResourceListComponent.php`, `docs/resources.md`, `DECISIONS.md`, `CHANGELOG.md`, `tests/`). **Dépend de :** aucune ; BKL-332 est mergé par la PR #81. **Confirmé le 2026-09-23** à la revue des tickets ouverts : c'est exactement le reliquat du ternaire introduit par la PR #81 (`c77eb2b`, `ResourceListComponent.php:260`), aucune configuration connue ne le déclenche — les deux `OrderResource` appellent `withLabel()` — et `docs/resources.md` en avertit déjà. Gardé en P4 par décision du mainteneur, plutôt que clos au titre de YAGNI. Sans rapport avec BKL-337, qui porte sur l'en-tête de groupe et non sur le sélecteur. **Ouvert le** 2026-09-21 à la revue de BKL-332.

**Statut :** ✅ livré et mergé le 2026-09-24 — PR #93, squash `36a9b72`. `TableGroup::hasLabelOverride()` est ajouté, et `getGroupSelectorLabels()` ne prend le libellé d'une entrée que lorsque `withLabel()` l'a fixé : une entrée nue garde le libellé traduit du champ. `TableGroup::getLabel()` est inchangé, DEC-030 est complété, la réserve de `docs/resources.md` est retirée.

### BKL-346 - [review-debt/P4] `lumine-reactive-form` retire encore son marqueur d'hydratation à chaque `turbo:before-cache`, et une visite promue depuis un frame fait encore retomber les gardes de formulaire

**Constat relevé le 2026-09-21** à la livraison de BKL-333 (PR #83) : la première limite est consignée par DEC-031, dans sa dernière conséquence, et reprise par le reviewer ; la seconde par la description de la PR #83 et le plan de son architecte, pas par DEC-031. Vérifié dans le code du bundle `7dfc2e3`.

- **Marqueur d'hydratation.** `lumine_reactive_form_controller.js` retire `data-lumine-reactive-form-hydrated` sur chaque `turbo:before-cache`, sans condition (`assets/controllers/lumine_reactive_form_controller.js:18`, écouteur posé en `:24`). Depuis BKL-333, `lumine-dirty-form` et `lumine-form-guard` ne se retirent que pendant une visite Turbo, par `trackTurboVisit()` (`assets/submit_blocking.js:65-73` ; `lumine_dirty_form_controller.js:14`, `:18-20`, `:27-29` ; `lumine_form_guard_controller.js:11`, `:15-17`, `:22-24`). Un changement d'étape ou d'onglet, qui écrit `location.hash`, retire donc toujours le marqueur alors que la page reste. Effet aujourd'hui limité : `lumine-dirty-form` n'attend l'hydratation que dans `connect()` (`lumine_dirty_form_controller.js:32`), et seul un consommateur connecté après coup sur la même page trouverait le marqueur absent et attendrait `HYDRATION_TIMEOUT`, 1 500 ms (`assets/hydration.js:47`), avant de se fixer.
- **Visite promue depuis un frame.** Un lien ou formulaire visant un `<turbo-frame>` qui porte `data-turbo-action` fait émettre `turbo:visit` puis `turbo:before-cache` alors que la page reste, selon la lecture du Turbo embarqué par l'architecte de BKL-333 : la promotion construit une visite avec `willRender: false` et l'instantané de la page (`tests/Application/assets/vendor/@hotwired/turbo/turbo.index.js`). Les deux gardes y retirent donc leur veto comme avant BKL-333. Ni les templates du bundle ni ceux de la démo n'utilisent `data-turbo-action` : seule une application qui s'en sert est exposée.

**Correctif attendu.** Donner à `lumine-reactive-form` la même garde `trackTurboVisit()`, avec un test Vitest qui échoue sur l'état actuel. Pour les visites promues, à arbitrer : les distinguer d'une visite qui remplace la page, ou consigner la limite dans `docs/stimulus-controllers.md` et en complément de DEC-031.

**Portée :** bundle (`assets/controllers/lumine_reactive_form_controller.js`, `tests/js/`, `docs/stimulus-controllers.md`, `DECISIONS.md`). **Dépend de :** aucune ; BKL-333 est mergé par la PR #83. **Ouvert le** 2026-09-21 à la revue de BKL-333.

**Statut :** ✅ livré et mergé le 2026-09-24 — PR #101, squash `3dc1796`. `lumine-reactive-form` retire son marqueur d'hydratation sous la même garde `trackTurboVisit()` que `lumine-dirty-form` et `lumine-form-guard`, avec un test Vitest qui échouait sur l'état antérieur. Pour la visite promue depuis un `<turbo-frame>`, aucune distinction fiable n'a été trouvée dans les événements publics de Turbo 8.0.23 : la limite est documentée dans `docs/stimulus-controllers.md` et en complément de DEC-031.

### BKL-347 - [review-debt/P4] `tag.spec.ts` : le test d'erreur de validation se rabat sur `body`, toujours visible, et heurte par intermittence le mode strict de Playwright

**Constat relevé le 2026-09-21** à la revue app de BKL-331 (PR app #33), hors de son périmètre, puis vérifié sur l'app `c3f9471`.

- `e2e/tests/tag.spec.ts:57-67`, « create form shows validation error when name is empty » : l'assertion des lignes `:61-64` porte sur un locator d'erreur complété par `.or(page.locator('body'))`. `body` étant toujours visible, elle passe qu'une erreur s'affiche ou non. Quand un élément d'erreur est présent, le locator résout deux éléments et le mode strict fait échouer l'assertion : l'échec intermittent qu'a relevé la revue, selon que le rendu 422 arrive avant l'assertion ou après.
- `:66` asserte `toHaveURL(/\/admin\/tag\/new/)`, déjà vrai avant le clic sur Create.
- Le test ne mérite donc ni son vert ni son rouge. Aucune autre spec n'emploie `.or(page.locator('body'))`. Ni la PR app #39, mergée le 2026-09-21, ni la PR app #42 (BKL-330, ouverte) ne touchent `tag.spec.ts`.

**Correctif attendu.** La règle de BKL-302, BKL-315, BKL-321 et BKL-330 : chaque assertion est fausse dans l'état qui précède son action. Attendre la réponse 422 de l'envoi, puis lire l'erreur rendue sous le champ `name` — le thème du bundle la rend en liste juste après le champ (`templates/form_theme.html.twig:67-80`) — et vérifier qu'aucune étiquette n'a été créée.

**Portée :** app de démo (`e2e/tests/tag.spec.ts`). **Dépend de :** aucune. **Ouvert le** 2026-09-21 à la revue de BKL-331.

**Statut :** ✅ livré et mergé le 2026-09-24 — PR app #43, squash `f836331`. Le test attend la réponse 422 du POST et lit l'erreur `[data-form-error]` du champ `name`. La prémisse du ticket était fausse sur un point : ce balisage vient du thème de formulaire du bundle `templates/form/lumine_form_theme.html.twig`, et non de `templates/form_theme.html.twig`.

### BKL-348 - [debt/P4] Des summaries par groupe sont promises par `docs/fields.md` et par la démo, mais la dette que BKL-094 disait créer n'a jamais été ouverte

**Constat vérifié le 2026-09-21** sur le bundle `7dfc2e3` et l'app `c3f9471`.

- `docs/fields.md:125`, dans le tableau des interactions du regroupement : « Footer totals are page-wide, not per-group (per-group summaries are planned) ».
- La note de BKL-094 dans ce fichier : « les summaries par groupe sont hors périmètre — dette créée : voir BKL-094-debt-summaries ». Aucun titre ne porte cet identifiant : le renvoi ne mène nulle part.
- La démo reprend la promesse : ligne « Table grouping » de `docs/demo-coverage.md:27`, colonne des écarts, « Per-group summaries planned (BKL-094-debt-summaries) ».
- Le site n'a pas de section sur le regroupement : rien à y corriger.

**Correctif attendu, à arbitrer.** Soit implémenter des summaries par groupe, une ligne de totaux par groupe, calculée sur la page puisque le regroupement opère sur la tranche paginée (`docs/fields.md:104`) ; soit retirer la promesse de `docs/fields.md:125` et de la ligne de la démo. Dans les deux cas, la note de BKL-094 renvoie à ce ticket.

**Portée :** bundle (`docs/fields.md`, la note de BKL-094 dans `BACKLOG.md`, et `src/`, `templates/`, `tests/` si l'on implémente), app de démo (`docs/demo-coverage.md`). **Dépend de :** aucune. **Ouvert le** 2026-09-21.

**Statut :** **✅ clos le 2026-09-23**, à la revue des tickets ouverts, requalifié et absorbé par BKL-350. Ce n'est pas une fonctionnalité à livrer mais de la documentation fausse, dans les mêmes fichiers que BKL-350 : retirer « planned » de `docs/fields.md:125`, y corriger « page-wide » (`:285` décrit une summary qui montre la valeur de la page **et** celle de la requête filtrée), corriger la ligne de la tranche paginée (`:122`, et non `:104`) et repointer la note de BKL-094 de ce fichier, dont l'identifiant `BKL-094-debt-summaries` ne correspond à aucun titre. Le volet démo est sans objet depuis la PR app #41 (`ac5811d`) : `docs/demo-coverage.md:36` ne promet plus rien et ne cite plus l'identifiant mort. Des summaries par groupe, si elles sont voulues un jour, sont une demande de fonctionnalité à ouvrir à part.

### BKL-349 - [demo/P4] 21 des 65 capacités de `ShowcaseFeature` n'ont aucune ligne dans `docs/demo-coverage.md`, dont le polling d'`OrderResource`

**Constat vérifié le 2026-09-21** sur l'app `c3f9471`, en rapprochant chaque cas de `ShowcaseFeature` des lignes de `docs/demo-coverage.md`.

- `src/Admin/Showcase/ShowcaseFeature.php:18-96` déclare 65 cas, et chacun est déclaré par au moins une classe de `src/Admin/` dans `getShowcasedFeatures()`. Exemple : `OrderResource` déclare `ShowcaseFeature::Polling` (`src/Admin/OrderResource.php:68`) et appelle `$this->poll(30_000)` (`:52`), mais aucune ligne de la page ne mentionne le polling.
- 25 cas n'ont aucune ligne qui nomme la capacité sur l'app `c3f9471` : 19 champs ou options de champ — `CustomField` (`ProductPriceField`), `Copyable`, `ReactiveFields`, `OneToManyField`, `UrlField`, `TelephoneField`, `PercentField`, `HiddenField`, `IdField`, `CountryField`, `CurrencyField`, `LanguageField`, `LocaleField`, `TimezoneField`, `CodeEditorField`, `AvatarField`, `ArrayField`, `BuilderField` et `BadgeIcons`, les icônes de badge d'`OrderResource` ; `RepeaterField`, `Reorderable` et `Polling` ; `ForceDelete` ; `FieldPermissions`, soit `setPermission()` ; `ServiceWidget`. Deux autres ne sont cités qu'en passant, dans une ligne consacrée à autre chose : `DashboardFilters`, par « the dashboard order-status filter » de la ligne « Translatable enum labels », et `Notifications`, par la ligne des événements CRUD.
- Une déclaration est fausse : `MediaResource` déclare `ShowcaseFeature::MediaField` (`src/Admin/MediaResource.php:50`) sans aucun `MediaField`, alors que `ProductResource` en déclare un (`src/Admin/ProductResource.php:145`) sans le signaler.
- BKL-313 ne comble qu'une partie de ce manque. Sa PR app #41 (branche `feat/bkl-313-demo-coverage-guard`, ouverte) régénère la page et ajoute `tests/Unit/Infra/DocumentedAdminClassesTest.php`, qui exige que chaque classe de `src/Admin/` soit nommée sur la page : des noms de classe, pas des capacités. La page régénérée par la PR app #41 couvre quatre des 25 cas — `CustomField`, `ReactiveFields`, `BuilderField` et `Reorderable` (`docs/demo-coverage.md:49`, `:90`, `:46`, `:86` sur sa branche) — ; il en reste 21, dont le polling, `RepeaterField` et `setPermission()`.

**Correctif attendu.** Une ligne par capacité démontrée, avec sa preuve, ou un regroupement explicite qui la nomme, et la déclaration de `MediaField` portée par la bonne resource. Le garde de BKL-313 peut être étendu aux cas de `ShowcaseFeature`, dont la liste est fermée.

**Portée :** app de démo (`docs/demo-coverage.md`, `src/Admin/MediaResource.php`, `src/Admin/ProductResource.php`, `tests/Unit/Infra/` si le garde est étendu). **Dépend de :** BKL-313 ✅, mergé par la PR app #41. **Ouvert le** 2026-09-21.

**Rectifié le 2026-09-23**, la PR app #41 étant mergée : le compte à jour est **21**, et non 25 — sur l'app `main` `6711fad`, `docs/demo-coverage.md` couvre désormais `CustomField` (`:49`), `ReactiveFields` (`:90`), `BuilderField` (`:46`) et `Reorderable` (`:86`). Le titre et le premier décompte de ce ticket ont été ramenés à 21 ; les 21 restants, vérifiés un à un, sont absents de la page. Le libellé de bloc de `BuilderField` que suit `demo-coverage.md:141` relève de BKL-338 : ce ticket s'y réfère plutôt que de le traiter.

**Statut :** ✅ livré et mergé le 2026-09-24 — PR app #44, squash `55074c2`. `docs/demo-coverage.md` gagne les 21 capacités manquantes, chaque ligne porte un jeton `ShowcaseFeature::<Cas>`, et le garde `DocumentedShowcaseFeaturesTest` l'exige pour chaque cas. La déclaration de `MediaField` passe de `MediaResource` à `ProductResource`. Les prémisses du ticket étaient en partie fausses : `ServiceWidget`, `DashboardFilters` et `Notifications` avaient déjà leur ligne, et `MediaField`, que le ticket ne listait pas, en manquait.

### BKL-350 - [doc/P4] La documentation du bundle ne décrit ni `ReplicateAction` ni l'API des champs réactifs, et prête à `MoneyField` un `input=string` qu'il n'applique pas

**Constat relevé le 2026-09-21** à la revue de BKL-313 (branche app `feat/bkl-313-demo-coverage-guard`, point R1 de la revue) pour les deux premiers points, en vérifiant BKL-351 pour le troisième ; vérifié sur le bundle `7dfc2e3`.

1. **Réplication.** `ReplicateAction` (`src/Action/ReplicateAction.php`) et `AbstractResource::configureReplicateFields()` (`src/Resource/AbstractResource.php:228-237`), qui nomme les associations à copier, aucune par défaut, n'apparaissent dans aucune page de la documentation (`docs/` hors `docs/internal/`, ni `website/src/content/docs/`) : seulement dans l'arborescence de fichiers d'`ARCHITECTURE.md:164` et d'`ARCHITECTURE.en.md:164`. `docs/public-api.md` ne cite « Replicate » que parmi les limites hors Doctrine (`:238`), et ne range pas `ReplicateAction` parmi les actions stables (`:126-132`) ; `docs/configuration.md` ne couvre que les événements `replicate` et la route ; `docs/actions.md` n'en dit rien. La démo emploie les deux (`src/Admin/OrderResource.php:188`, `:300` sur l'app `c3f9471`).
2. **Champs réactifs.** `ReactiveFieldTrait`, que tout champ reçoit par `AbstractField` (`src/Field/AbstractField.php:15`), expose `withVisibleWhen()`, `withDisabledWhen()`, `withRequiredWhen()` et `withComputedFrom()` (`src/Field/ReactiveFieldTrait.php:16-40`) : aucune occurrence dans `docs/` ni sur le site. La documentation ne nomme que le contrôleur `lumine-reactive-form` (`docs/stimulus-controllers.md:43`, `:70`), la route `admin_reactive_compute` (`docs/configuration.md:506` et sa copie du site) et l'endpoint de calcul (`docs/resources.md:285`). Le `ShowcaseFeature::ReactiveFields` de la démo renvoie à `docs/fields.md` (`src/Admin/Showcase/ShowcaseFeature.php:183-187`), qui n'en parle pas. **Rectifié le 2026-09-23 :** la PR #88 (BKL-352) a documenté `withComputedFrom()` et le sort de sa valeur à l'envoi, dans `docs/fields.md:198-221` et dans la copie du site. Ce point se réduit donc à `withVisibleWhen()`, `withDisabledWhen()`, `withRequiredWhen()` et leurs opérateurs, qui n'ont toujours aucune occurrence dans `docs/` ni sur le site.
3. **`MoneyField`.** `docs/fields.md:265` et `website/src/content/docs/fields.md:96` affirment que le champ « Uses `input=string` internally to preserve decimal precision ». `MoneyField::getFormOptions()` ne passe que `currency` (`src/Field/MoneyField.php:107-112`), aucune version de la classe n'a passé d'option `input`, et `MoneyType` garde alors son `input` par défaut, `float` : le montant traverse le formulaire en flottant.

**Correctif attendu.** Documenter la réplication, avec ce qu'elle copie, et classer `ReplicateAction` dans `docs/public-api.md` — la même section que le point 3 de BKL-342, à livrer de préférence dans la même PR ; documenter les trois méthodes réactives restantes et leurs opérateurs, l'évaluation côté client et côté serveur ; pour `MoneyField`, corriger la phrase dans ses deux copies, ou faire passer `input=string` par le champ après avoir vérifié que toutes les versions de Symfony supportées l'acceptent. Chaque ajout a sa copie sur le site s'il y a sa place.

**Portée :** bundle (`docs/actions.md` ou `docs/resources.md`, `docs/fields.md`, `docs/public-api.md`, la note de BKL-094 dans `BACKLOG.md`, leurs copies de `website/src/content/docs/`, et `src/Field/MoneyField.php` si l'on passe `input=string`). **Dépend de :** aucune ; la dépendance à BKL-352 est levée, ce ticket ayant été mergé par la PR #88. **Ouvert le** 2026-09-21 à la revue de BKL-313.

**Point 4, absorbé de BKL-348 le 2026-09-23.** Les mêmes fichiers portent trois affirmations fausses sur les summaries : `docs/fields.md:125` annonce des summaries par groupe « planned », qu'aucun ticket ne porte ; la même ligne les dit « page-wide » alors que `:285` décrit une summary qui montre la valeur de la page **et** celle de la requête filtrée ; et la note de BKL-094 de ce fichier renvoie à `BKL-094-debt-summaries`, un identifiant qui ne correspond à aucun titre. Retirer la promesse et corriger les deux autres ; des summaries par groupe, si elles sont voulues, sont une demande de fonctionnalité à ouvrir à part.

**Ordonnancement.** Le point 3 conditionne BKL-351 : si `MoneyField` finit par passer `input=string`, les montants `string` de BKL-351 traversent le formulaire sans conversion en flottant. Livrer ce point avant BKL-351, ou le déplacer dans BKL-351.

**Statut :** ✅ livré et mergé le 2026-09-24 — PR #106, squash `09ed4d1` (DEC-037), livré avec BKL-342. La réplication est documentée avec ce qu'elle copie, et `ReplicateAction` est classé dans `docs/public-api.md` ; les trois méthodes réactives restantes (`withVisibleWhen()`, `withDisabledWhen()`, `withRequiredWhen()`) et leurs opérateurs sont documentés, évaluation client et serveur comprises. Pour `MoneyField` : la phrase « Uses `input=string` internally » est **fausse et retirée** de ses deux copies plutôt que rendue vraie — `MoneyType::input` n'existe que depuis Symfony 7.1 (`string` depuis 7.3 seulement), et le bundle supporte 6.4, donc `input=string` n'est pas passé ; BKL-351 calcule et stocke ses montants sans dépendre de cette option. Le point 4 corrige les trois affirmations fausses sur les summaries de `docs/fields.md`, et la note de BKL-094 de ce fichier renvoie désormais à ce ticket et à BKL-350 plutôt qu'à `BKL-094-debt-summaries`, un identifiant qui ne correspond à aucun titre ; des summaries par groupe restent une demande de fonctionnalité non ticketée.

### BKL-351 - [debt/P4] Le `Quote` de la démo, vitrine des champs réactifs, calcule et stocke ses montants en `float`

**Constat relevé le 2026-09-21** à la revue de BKL-313 (point R2 de la revue) ; vérifié sur le bundle `7dfc2e3` et l'app `c3f9471`. Le ticket portait aussi, en premier point, les valeurs de `withComputedFrom()` jamais enregistrées : c'est un défaut du bundle, qui touche toute application, scindé en BKL-352 à la revue des tickets ouverts le 2026-09-21. Reste ici la dette propre à la démo.

1. **Les montants de la démo sont des `float`.** `src/Entity/Quote.php` mappe `dailyRate` (`:22`), `monthlySalary` (`:25`), `amount` (`:31`) et `totalAmount` (`:37`) en `float`, comme `taxRate` (`:34`) ; `QuoteResource` les calcule en flottant, sans arrondi (`src/Admin/QuoteResource.php:68-92`). Pour un salaire mensuel de 2 999,99 sur 3 jours, la formule de `amount` donne 449.9984999999999 au lieu de 449,9985 (mesuré avec `php -r`). L'affichage arrondit à deux décimales (`src/Field/NumberField.php:75`), ce qui masque l'écart sans le supprimer. L'application de test du bundle porte la même entité (`tests/Application/src/Entity/Quote.php:22-37`).
2. **Ce que le bundle offre.** `MoneyField` est un champ de formulaire et d'affichage — le `MoneyType` de Symfony, une devise, un rendu à deux décimales selon la locale (`src/Field/MoneyField.php:102-137`) — et ne décide pas du stockage, qui revient au mapping de l'entité. La démo a déjà le bon modèle : `Product::$price` et `Employee::$salary` sont des `decimal` de précision 10 et d'échelle 2, portés par une propriété `string` (`src/Entity/Product.php:27-28`, `src/Entity/Employee.php:45-48`), et affichés par `MoneyField` (`src/Admin/ProductResource.php:109`, `src/Admin/EmployeeResource.php:83`). Réserve : contrairement à ce qu'écrit `docs/fields.md:265`, `MoneyField` ne passe pas `input=string`, et le montant traverse le formulaire en flottant (BKL-350). Aucun des deux `Dockerfile` n'installe `bcmath` (`docker/php/Dockerfile:17-23`).

**Correctif attendu.** Les montants de `Quote` en `decimal` d'échelle 2 portés par des `string`, comme `Product` et `Employee`, affichés par `MoneyField`, calculés en centimes entiers ou avec `bcmath` ajouté à l'image, et arrondis au centime ; même chose pour la copie de `tests/Application/`. Un test prouve qu'un devis créé par le formulaire enregistre, au centime près, les montants que le formulaire affichait, et échoue sur l'état actuel ; il attend l'issue de BKL-352, faute de quoi le formulaire n'enregistre aucun montant calculé.

**Portée :** app de démo (`src/Entity/Quote.php`, `src/Admin/QuoteResource.php`, `src/DataFixtures/AppFixtures.php`, `e2e/tests/quote.spec.ts`), sa copie dans le bundle (`tests/Application/src/Entity/Quote.php`, `tests/Application/src/Admin/QuoteResource.php`) et, **ajouté le 2026-09-23**, l'exemple de `docs/fields.md:205-220` et de sa copie du site, écrit par la PR #88 : il montre `MoneyField::make('amount')` avec une closure qui renvoie un flottant et présente le `QuoteResource` de `tests/Application/` comme exemple complet, ce qui propage le motif que ce ticket corrige. **Dépend de :** BKL-352 ✅, mergé par la PR #88 ; et du point 3 de BKL-350, qui décide si `MoneyField` passe `input=string` (noté le 2026-09-23). À noter : `Quote` emploie aujourd'hui `NumberField`, pas `MoneyField` — le correctif change aussi de champ. **Ouvert le** 2026-09-21 à la revue de BKL-313.

**Statut :** ✅ livré et mergé le 2026-09-24 — bundle PR #107, squash `1d1084a` ; app PR #48, squash `b694ef5`. `dailyRate`, `monthlySalary`, `amount` et `totalAmount` de `Quote` — démo et copie `tests/Application/` — sont des `decimal(10,2)` portés par des `string`, affichés par `MoneyField` ; `QuoteResource` calcule en centimes entiers et `taxRate` en dix-millièmes de pourcent, arrondis au centime. Ne dépend finalement pas de la décision de BKL-350 sur `MoneyField::input` : le calcul en entiers s'en passe.

### BKL-352 - [bug/P2] Les valeurs d'un champ `withComputedFrom()` ne sont jamais enregistrées : le formulaire affiche le résultat, l'entité garde l'ancienne valeur

**Constat relevé le 2026-09-21** en vérifiant la revue de BKL-313 (point R2 de la revue), d'abord consigné comme premier point de BKL-351, puis scindé à la revue des tickets ouverts le 2026-09-21 : le défaut est côté bundle et touche toute application qui déclare un champ calculé. Vérifié sur le bundle `7dfc2e3`.

- `AbstractField::getFormOptions()` désactive un champ calculé (`src/Field/AbstractField.php:193-195`), et Symfony n'écrit pas dans l'objet la donnée d'un champ désactivé : `DataMapper::mapFormsToData()` saute tout enfant désactivé (`vendor/symfony/form/Extension/Core/DataMapper/DataMapper.php:72`). `computeValue()` n'a qu'un appelant, l'endpoint d'aperçu (`src/Controller/ReactiveFormController.php:49-50`) : rien ne recalcule la valeur à l'envoi.
- Reproduit le 2026-09-21 dans le conteneur `php` du bundle avec le composant Form seul : un formulaire bâti depuis `NumberField::make('amount')->withComputedFrom(…)`, soumis avec `amount` à 1250, laisse `amount` à `null` sur l'objet, tandis que le champ voisin non calculé est écrit.
- Conséquence déduite du code, non observée sur la démo : un enregistrement créé par le formulaire garde ses champs calculés à `null`, et une édition leur laisse leur valeur précédente, alors que le formulaire affiche les valeurs calculées. Sur l'app `c3f9471`, c'est le cas d'`amount` et de `totalAmount` pour un devis : les specs de création de `e2e/tests/quote.spec.ts` lisent les champs du formulaire, jamais l'enregistrement (`:116-146`), et seules les fixtures remplissent ces colonnes (`src/DataFixtures/AppFixtures.php:754-770`).
- Aucun test du bundle ne soumet un formulaire qui porte un champ calculé : `tests/Functional/ReactiveFormControllerTest.php` interroge l'endpoint d'aperçu (`:41-104`), puis affiche les pages de création et d'édition du `Quote` de `tests/Application/` sans les soumettre (`:106-134`).
- BKL-105 [feature/P1] annonçait pourtant des champs calculés recalculés côté serveur.

**Correctif attendu, à arbitrer.** Soit le bundle recalcule chaque champ calculé à l'envoi, par `computeValue()` sur les valeurs soumises, et écrit le résultat dans l'objet, ce qu'annonçait BKL-105, sur chaque chemin qui construit un formulaire d'entité : pages de création et d'édition, modales, relations et création inline ; soit le champ calculé est documenté comme un aperçu que le bundle n'enregistre pas, et l'application calcule et stocke la valeur elle-même. Un test fonctionnel soumet le formulaire de création du `Quote` de `tests/Application/` puis relit l'enregistrement : si le bundle écrit la valeur, il y lit les montants calculés et échoue sur l'état actuel ; sinon, il fixe le comportement documenté.

**Portée :** bundle (`src/Field/`, `src/Controller/AdminController.php` et `src/Controller/InlineCreateController.php` ou un écouteur de formulaire selon l'arbitrage, `docs/fields.md`, `tests/Functional/`). **Dépend de :** aucune ; BKL-350 documentera l'issue retenue. **Ouvert le** 2026-09-21 à la revue de BKL-313.

**Statut :** ✅ livré et mergé le 2026-09-21 — PR #88, merge `e095e7d`, depuis la branche `fix/bkl-352-persist-computed-fields`. Option 1 retenue (DEC-033) : un écouteur `FormEvents::SUBMIT`, `LumineAdmin\Form\EventListener\ComputedFieldListener`, est attaché par `AdminController::buildEntityForm()` (création, édition, relations, modale CRUD) et `InlineCreateController::buildInlineCreateForm()`. Il relit sur l'objet les champs observés, après la copie des valeurs soumises et avant la validation, et écrit le résultat de `computeValue()`. Trois tests fonctionnels de `tests/Functional/ReactiveFormControllerTest.php` (création, édition, création inline du `Quote`) étaient rouges avant le correctif, et `tests/Unit/Form/EventListener/ComputedFieldListenerTest.php` fige l'ordre des événements, le champ observé absent du formulaire, un champ calculé absent de la liste transmise à l'écouteur (ce qui couvre par ricochet le masquage, puisque `getFormFields()` retire du formulaire — et donc de cette liste — tout champ caché ou dont la permission est refusée), la propriété sans mutateur et la passe unique. `withComputedFrom()` est désormais documenté dans `docs/fields.md` et sa copie du site ; BKL-350 reste ouvert pour les autres champs réactifs et `ReplicateAction`. Relevé en livrant : `InlineCreateController::inlineCreateSubmit()` convertit l'entité en chaîne après l'enregistrement, si bien qu'une création inline répond 500 sur une entité sans `__toString()` alors que l'enregistrement est fait ; le `Quote` de `tests/Application/` a reçu un `__toString()` pour que le test tourne, et le défaut est BKL-353, clos par la PR #87.

### BKL-353 - [bug/P2] La création inline répond 500 pour une entité sans `__toString()`, alors que l'enregistrement est déjà en base

**Constat relevé le 2026-09-21** à la livraison de BKL-352 : le test de création inline du `Quote` de `tests/Application/` ne passait qu'après l'ajout d'un `__toString()` à cette seule fixture. Vérifié sur le bundle `0afcd4a`.

- `InlineCreateController::inlineCreateSubmit()` persiste et flushe la nouvelle entité (`src/Controller/InlineCreateController.php:79-80`), puis construit sa réponse JSON avec `$label = (string) $entity;` (`:102`). Pour une entité sans `__toString()`, ce cast lève une `Error`, qu'aucun `catch` n'entoure : le client reçoit une 500.
- Reproduit le 2026-09-21 par un test fonctionnel sur la resource `note` de `tests/Application/`, dont l'entité `Note` n'a pas de `__toString()` : `Object of class LumineAdmin\Tests\Application\Entity\Note could not be converted to string`, en 500.
- Conséquence déduite du code : l'enregistrement est déjà en base, mais `lumine-inline-create` n'ajoute l'option qu'à une réponse 201 (`assets/controllers/lumine_inline_create_controller.js:53`) ; la modale reste ouverte et un nouvel envoi crée un doublon.
- Le bundle sait déjà libeller une entité sans `__toString()` : `AbstractResource::getEntityLabel()` essaie `__toString()`, puis les getters métier courants, puis `#` suivi de l'identifiant (`src/Resource/AbstractResource.php:275-300`), et l'autocomplete d'un `RelationField` l'emploie pour chaque résultat (`src/Controller/AutocompleteController.php:70`, `:145`).

**Correctif.** Libeller la réponse par `$resource->getEntityLabel($entity)`, ce qui aligne l'option créée sur les résultats de l'autocomplete et respecte une surcharge de la resource. Un test fonctionnel crée une `Note` par la création inline et attend une 201 portant son titre comme libellé ; il échoue en 500 sans le correctif. `docs/resources.md` cite la création inline et l'autocomplete parmi les consommateurs de `getEntityLabel()`.

**Statut :** ✅ livré et mergé le 2026-09-21 — PR #87, merge `357cd39`, depuis la branche `fix/bkl-353-inline-create-label`. Le `__toString()` ajouté au `Quote` de `tests/Application/` par BKL-352 est resté en place.

**Portée :** bundle (`src/Controller/InlineCreateController.php`, `tests/Functional/InlineCreateControllerTest.php`, `docs/resources.md`). **Dépend de :** aucune ; le `__toString()` ajouté au `Quote` de `tests/Application/` par BKL-352 (PR #88) n'est plus nécessaire après ce correctif. **Ouvert le** 2026-09-21 à la livraison de BKL-352.

### BKL-354 - [bug/P3] La navigation précédent/suivant ignore le tri choisi sur la liste : les liens de ligne ne portent aucun état

**Scindé de BKL-344 le 2026-09-23**, à la revue des tickets ouverts, où il figurait comme « constat voisin » avec la mention « à traiter ici ou à part ». Vérifié dans le code du bundle sur `origin/main`.

- Les liens de ligne d'une liste ne portent aucun état de la liste (`templates/components/Table.html.twig:86`, `:381`, et le lien d'édition `:396`) : ni `sort`, ni `dir`, ni page, ni filtres.
- `findAdjacentRecords()` (`src/Controller/AdminController.php:1158-1208`) lit `sort` dans l'URL (`:1172`), pour la page de détail (`:314`) comme pour l'édition (`:438`). Arrivé depuis une liste triée, on obtient donc les voisins de l'ordre par défaut de la resource, pas ceux de l'ordre qu'on regardait.
- Les liens précédent/suivant recopient, eux, la requête courante (`templates/resource/show.html.twig:55`, `:71`) : une URL ouverte à la main avec `sort` conserve l'ordre. Le défaut est bien dans les liens de ligne, pas dans la page de détail.

Le défaut touche **toute** resource, réordonnable ou non. BKL-344 ne traite que le cas particulier d'une resource `reorderable()` ouverte sans tri, et son correctif — résoudre le tri par défaut côté serveur — ne suffit pas ici.

**Correctif attendu.** Porter l'état de tri de la liste dans les liens de ligne, et le lire dans `findAdjacentRecords()`. Arbitrer ce qu'on y met : le seul tri, ou l'état complet de la liste, page et filtres compris, qui servirait aussi au retour à la liste. Des tests fonctionnels lisent les identifiants voisins depuis une liste triée sur un champ autre que celui par défaut, et échouent sur l'état actuel.

**Portée :** bundle (`templates/components/Table.html.twig`, `templates/resource/show.html.twig` si l'état s'élargit, `src/Controller/AdminController.php`, `tests/`). **Dépend de :** aucune ; recouvre BKL-344 sur `findAdjacentRecords()`, à livrer après lui ou avec lui. **Ouvert le** 2026-09-23, scindé de BKL-344.

**Statut :** ✅ livré et mergé le 2026-09-24 — bundle PR #105, squash `e87e274` (DEC-036) ; app PR #50, squash `684e756` (specs e2e adaptées). Les liens de ligne portent l'état complet de la liste bornée (`ResourceListUrlState`), lu par `findAdjacentRecords()` comme par le retour à la liste ; l'ancien détournement `?id=` et le `_redirect` vers `/_components` sont corrigés au passage, deux défauts latents révélés à la revue.

### BKL-355 - [bug/P2] La suppression définitive en masse efface aussi des enregistrements qui ne sont pas dans la corbeille

**Constat relevé le 2026-09-24** par la revue Fable de BKL-349, dans deux passes indépendantes, puis vérifié à la lecture du code du bundle `b7ebb96`.

- L'endpoint unitaire refuse ce cas : `AdminController::forceDelete()` répond 404 pour un enregistrement que `isEntityDeleted()` ne donne pas pour supprimé (`src/Controller/AdminController.php:863-865`).
- L'endpoint groupé ne le vérifie pas : pour une `BulkForceDeleteAction`, `bulkAction()` ne filtre les ids que par la permission `ForceDelete` (`:728-734`), et `BulkForceDeleteAction::execute()` supprime tout ce que `findOne()` renvoie (`src/Action/BulkForceDeleteAction.php:34-46`), sans tester l'état de l'enregistrement.
- Le menu d'actions de masse n'est conditionné que par `requiredRole` (`templates/components/ResourceList.html.twig:600-608`), donc proposé même hors de la vue `showDeleted`. Un utilisateur qui sélectionne des lignes vivantes et choisit la suppression définitive les supprime physiquement, sans passer par la corbeille.

**Correctif attendu.** Filtrer les ids sur `isEntityDeleted()` comme le fait l'endpoint unitaire, et/ou ne proposer l'action que sous `showDeleted`. Un test fonctionnel envoie la suppression définitive groupée sur un enregistrement vivant, constate qu'il reste en base, et échoue sur l'état actuel.

**Portée :** bundle (`src/Controller/AdminController.php` ou `src/Action/BulkForceDeleteAction.php`, `templates/components/ResourceList.html.twig` si l'action est masquée hors corbeille, `tests/Functional/`). **Dépend de :** aucune. **Ouvert le** 2026-09-24 à la revue de BKL-349.

**Statut :** ✅ livré et mergé le 2026-09-24 — PR #102, squash `03ba8f2`. `bulkAction()` ne garde plus, pour `BulkForceDeleteAction`, que les ids déjà soft-deleted ; `BulkForceDeleteAction::execute()` résout chaque id par `findDataItem()`, comme le contrôleur, et ignore tout enregistrement qui n'est pas `isEntityDeleted()` — au lieu du `findOne()` sur clé primaire d'avant, qui aurait pu faire collision avec un identifiant personnalisé. L'action n'est proposée que sous `showDeleted`, et la barre d'actions groupées se rafraîchit via l'id du wrapper et `barTargetConnected`.

### BKL-356 - [bug/P3] La notification poussée par `OrderCancellationNotifier` n'atteint jamais la cloche

**Constat relevé le 2026-09-24** par le dev de BKL-340, reproduit trois fois, y compris sur le code de l'app `origin/main` `55074c2`, après `cache:clear` et redémarrage du conteneur.

- L'annulation par la `ModalAction` `cancelOrder` écrit bien le statut `cancelled` en base ; `OrderCancellationNotifier::preUpdate()` est appelé et `NotificationService::push()` s'exécute sans exception.
- Pourtant la session, gérée par le gestionnaire natif en fichiers, ne contient aucune clé `lumine_admin.notifications`, et le panneau de la cloche reste vide, en anglais comme en français.
- En contraste, `LeaveRequestNotifier`, qui écoute l'événement `AfterCreate` du bundle après le `flush()`, affiche bien sa notification. La seule différence observée : le push d'`OrderCancellationNotifier` part d'un écouteur Doctrine `preUpdate`, pendant le `flush()`, dans la transaction d'`AdminController::executeInTransaction()`. **Aucune cause n'est établie.**

**Reproduire.** Se connecter en `admin@example.com`, ouvrir `/admin/order?tab=pending`, annuler une commande par sa modale, ouvrir la cloche.

**Conséquence documentaire.** La ligne « Notifications (header bell) » de `docs/demo-coverage.md` de l'app présente cet écouteur comme démontré, avec pour preuve le test unitaire de sa copie dans le bundle et un écart « None » : elle est à corriger avec le correctif.

**Portée :** app de démo, peut-être bundle (`NotificationService`) selon la cause. **Dépend de :** aucune. **Débloque :** BKL-340, dont le message d'annulation traduit attend cette preuve. **Ouvert le** 2026-09-24 à la livraison de BKL-340.

**Statut :** ✅ livré et mergé le 2026-09-24 — bundle PR #104, squash `988161a` (tests seulement) ; app PR #46, squash `2877a57`. **Cause différente de celle du constat** : la prémisse « `push()` s'exécute sans exception » était vraie mais trompeuse — Doctrine transmet la valeur de changeset d'un `enumType` sous sa forme brute (la chaîne du backing), si bien que `OrderStatus::Cancelled !== getNewValue('status')` était toujours vrai et que `push()` n'était en réalité jamais atteint. La comparaison utilise désormais la valeur brute, la notification atteint la cloche, et un test au changeset réel plus une preuve fonctionnelle couvrent le cas.

### BKL-357 - [bug/P4] `withHelp()` n'est jamais rendu sur un `BooleanField::withSwitch()`

**Constat relevé le 2026-09-24** par l'architecte de BKL-338, puis vérifié à la lecture du code du bundle `b7ebb96`.

- La branche « switch » de `templates/components/FieldRow.html.twig` (`:8-30`), choisie pour une case à cocher portant `data-lumine-switch` — ce que pose `BooleanField::withSwitch()` (`src/Field/BooleanField.php:41-43`) —, rend le widget, le libellé et les erreurs, mais n'imprime pas `_help`, que le template imprime à neuf autres points.
- Le texte d'aide d'un interrupteur disparaît donc sans avertissement ; BKL-338 l'a traduit aux neuf points existants sans en ajouter un dixième, hors de son périmètre.

**Correctif attendu.** Imprimer `_help` dans la branche « switch », comme dans les autres. Un test fonctionnel lit l'aide d'un `BooleanField::withSwitch()` et échoue sur l'état actuel.

**Portée :** bundle (`templates/components/FieldRow.html.twig`, `tests/Functional/`). **Dépend de :** aucune. **Ouvert le** 2026-09-24 à la livraison de BKL-338.

**Statut :** ✅ livré et mergé le 2026-09-24 — PR #100, squash `5e43bd3`. La branche « switch » de `FieldRow.html.twig` imprime désormais `_help`, comme les neuf autres points de rendu : le texte d'aide d'un `BooleanField::withSwitch()` s'affiche.

### BKL-358 - [bug/P3] `NavigationResolver::computeNavigation()` ignore le tableau de bord courant : la navigation d'un dashboard non par défaut ne s'affiche jamais

**Constat relevé le 2026-09-24** au report du dernier point de BKL-340, sur le `NavigationGroup::make('Forecasts')` de `WeatherDashboard` qui ne s'affichait jamais ; vérifié dans le code du bundle sur `origin/main`.

- `NavigationResolver::computeNavigation()` construit toute la sidebar à partir d'un seul tableau de bord, `$this->dashboardRegistry->get()` (`src/Navigation/NavigationResolver.php:98`), qui renvoie le tableau de bord par défaut — le premier `isDefault()`, sinon le premier enregistré (`src/Dashboard/DashboardRegistry.php:43-52`). Le `configureNavigation()` de tout autre tableau de bord n'est jamais lu.
- Sur l'app de démo, `WeatherDashboard::configureNavigation()` déclare un `NavigationGroup::make('Forecasts')` (`src/Admin/WeatherDashboard.php:67`) qui n'est donc jamais rendu tant que `WeatherDashboard` n'est pas le tableau de bord par défaut ; `HrDashboard` est dans le même cas pour toute navigation qu'il déclarerait.
- Ce n'était pas la lecture de BKL-340, qui traitait le littéral comme un défaut de traduction ; c'est un défaut plus large, indépendant de la langue.

**Correctif attendu, à arbitrer.** Soit retirer le code de démonstration mort — le `configureNavigation()` d'un tableau de bord non par défaut —, soit faire suivre la sidebar au tableau de bord courant plutôt qu'au seul tableau de bord par défaut.

**Portée :** bundle (`src/Navigation/NavigationResolver.php`, `tests/`), app de démo (`src/Admin/WeatherDashboard.php` ou `src/Admin/HrDashboard.php` selon l'arbitrage). **Dépend de :** aucune. Absorbe le dernier point de BKL-340 (clos). **Ouvert le** 2026-09-24, au report de BKL-340.

**Statut :** ✅ documenté le 2026-09-25 — bundle PR #116, squash `80075d1` : arbitrage du mainteneur en faveur de la documentation, sans changer le comportement — la limite (seul le tableau de bord par défaut alimente la sidebar) est désormais énoncée. Côté démo, app PR #52, squash `a4e9eef` : `WeatherDashboard::configureNavigation()` et `HrDashboard::configureNavigation()`, tous deux morts, sont retirés, ainsi que la clé de traduction `nav.link.ecommerce_dashboard` qu'ils étaient seuls à référencer.

### BKL-359 - [security/P1] `AdminController::getLocalRedirectPath()` laisse passer une redirection ouverte via un chemin en backslash ou à espace de contrôle

**Constat relevé le 2026-09-24** à la revue de BKL-354, qui touche aux mêmes paramètres de redirection ; vérifié dans le code du bundle sur `origin/main`.

- `getLocalRedirectPath()` (`src/Controller/AdminController.php:1821-1830`) n'interdit qu'un `_redirect` vide, qui ne commence pas par `/`, qui commence par `//`, ou qui porte un retour à la ligne. Un chemin comme `/\evil.com` passe ces quatre conditions : il commence par un seul `/`, pas par `//`, sans `\n` ni `\r`.
- Un navigateur normalise un backslash en slash dans une URL relative : `/\evil.com` devient `//evil.com`, une URL protocole-relative vers un domaine externe. Le filtre ne couvre pas ce cas, ni un chemin ouvert par un caractère de contrôle autre que `\n`/`\r` avant le second `/`.
- `getLocalRedirectPath()` alimente la redirection après enregistrement (`:493`, `:511`, `:527`) ; BKL-354 fait en plus réémettre `redirectPath` par la navigation précédent/suivant, qui élargit l'exposition sans changer le filtre.

**Correctif attendu.** Décoder les échappements de type navigateur avant de tester le préfixe, ou valider par une liste blanche de caractères après le premier `/` plutôt qu'une liste noire de préfixes. Un test fonctionnel envoie `_redirect=/\evil.com` et `/%09/evil.com`, et échoue sur l'état actuel.

**Portée :** bundle (`src/Controller/AdminController.php`, `tests/Functional/`). **Dépend de :** aucune. **Ouvert le** 2026-09-24, à la revue de BKL-354.

**Statut :** ✅ livré et mergé le 2026-09-25 — PR #110, squash `62eff21`. La résolution est déplacée dans `LumineAdmin\Security\LocalRedirectPath::sanitize()`, une liste blanche de caractères (un seul `/` en tête, suivi d'ASCII imprimable hors backslash) plutôt qu'une liste noire de préfixes ; `getLocalRedirectPath()` et `LocaleController` (qui portait le même défaut, en pire — voir BKL-374) l'appellent tous deux. Le lien Annuler, la redirection post-enregistrement et la ré-émission précédent/suivant sont couverts.

### BKL-360 - [bug/P2] `BulkDeleteAction::execute()` supprime par clé primaire alors que le contrôleur autorise par `findDataItem()` : une resource à identifiant personnalisé peut supprimer un autre enregistrement

**Constat relevé le 2026-09-24** à la revue de BKL-355, qui a corrigé la même faille dans `BulkForceDeleteAction` sans toucher `BulkDeleteAction` ; vérifié dans le code du bundle sur `origin/main`.

- `bulkAction()` filtre et autorise les ids par `findDataItem($id)` (`src/Controller/AdminController.php:722-732`), qui résout par `dataProvider->findOne($this->getEntityClass(), $id)` (`src/Resource/AbstractResource.php:265-268`) — la même méthode, avec le même `$id`, que `BulkDeleteAction::execute()` appelle directement (`src/Action/BulkDeleteAction.php`). Les deux résolutions sont donc identiques ici : le risque n'est pas entre elles.
- Le risque tient à `getEntityIdentifier()` (`AbstractResource.php:285-288`), qui rend l'identifiant affiché sur la case à cocher (`src/Component/ResourceListComponent.php:613`) et peut être surchargé pour renvoyer autre chose que la clé primaire — un `code`, par exemple. `findDataItem()` et `BulkDeleteAction::execute()` traitent alors tous deux cet identifiant surchargé comme une clé primaire à chercher par `findOne()`, ce qui peut renvoyer un enregistrement différent de celui coché si les deux espaces d'identifiants se recoupent.
- Le commentaire ajouté à `BulkForceDeleteAction::execute()` par BKL-355 nomme explicitement ce risque (`src/Action/BulkForceDeleteAction.php:39-42`) et le corrige en résolvant par `$resource->findDataItem($id)` au lieu d'un `findOne()` direct sur le `DataProviderInterface` — un changement sans effet ici puisque `findDataItem()` fait la même chose, mais qui prépare une resource qui déciderait un jour de résoudre différemment. `BulkDeleteAction::execute()` n'a pas reçu ce même traitement.

**Correctif attendu.** Aligner `BulkDeleteAction::execute()` sur `BulkForceDeleteAction::execute()` : résoudre chaque id par `$resource->findDataItem($id)` plutôt que par un appel direct à `findOne()` sur le `DataProviderInterface`, pour qu'une resource qui personnaliserait un jour cette résolution reste cohérente entre le contrôleur et l'action. Un test fonctionnel documente l'attente.

**Portée :** bundle (`src/Action/BulkDeleteAction.php`, `tests/Functional/`). **Dépend de :** aucune. **Ouvert le** 2026-09-24, à la revue de BKL-355.

**Statut :** ✅ livré et mergé le 2026-09-25 — PR #111, squash `73f60c7`. Le défaut était réel et non seulement théorique : sur `ArticleResource`, dont l'identifiant affiché est le slug, cocher une ligne pouvait en supprimer une autre, ou répondre 500 pour un slug non numérique. `BulkDeleteAction::execute()` résout désormais chaque id par `$resource->findDataItem($id)`, comme `BulkForceDeleteAction::execute()`.

### BKL-361 - [bug/P2] `AdminController::relationDelete()` supprime toujours définitivement, même quand l'enfant est soft-deletable

**Constat relevé le 2026-09-24** à la revue de BKL-355, qui a traité le même écart pour la suppression groupée sans toucher aux relation managers ; vérifié dans le code du bundle sur `origin/main`.

- `relationDelete()` (`src/Controller/AdminController.php:1125-1159`) résout l'enfant, vérifie qu'il appartient au parent, puis appelle inconditionnellement `dataProvider->remove($child)` (`:1149`), sans jamais consulter `isSoftDeletable()` ni appeler `softDelete()`.
- `delete()`, sur la resource principale, choisit entre `softDelete()` et `remove()` selon `resource->isSoftDeletable()` : le relation manager n'a pas cette même branche. Un enfant soft-deletable supprimé depuis un relation manager saute donc la corbeille, alors que le même enregistrement, supprimé depuis sa propre resource, irait dans la corbeille.

**Correctif attendu.** Faire suivre à `relationDelete()` la même règle que `delete()` : `softDelete()` si la resource de l'enfant est soft-deletable, `remove()` sinon. Un test fonctionnel supprime, par un relation manager, un enfant soft-deletable, et constate qu'il reste en base avec `deletedAt` renseigné ; il échoue sur l'état actuel.

**Portée :** bundle (`src/Controller/AdminController.php`, `tests/Functional/`). **Dépend de :** aucune. **Ouvert le** 2026-09-24, à la revue de BKL-355.

**Statut :** ✅ livré et mergé le 2026-09-25 — PR #115, squash `9346b6d`. `relationDelete()` suit désormais le soft delete de la resource de l'enfant, comme `delete()` ; les tableaux de relation et la liste de relation masquent les enfants soft-deleted.

### BKL-362 - [review-debt/P3] Le tri sur un sous-champ de relation échappe à la liste blanche des permissions, et `tab`/`groupBy`/`groupDir` se perdent entre l'en-tête de tri et la pagination

**Constat relevé le 2026-09-24** à la revue de BKL-354, qui a introduit `ResourceListUrlState` sans toucher à `buildFilteredQueryBuilder()` ni aux liens de tri et de pagination existants ; vérifié dans le code du bundle sur `origin/main`.

- `buildFilteredQueryBuilder()` (`src/Resource/AbstractResource.php:386-485`) ordonne par un tri classique seulement s'il passe deux gardes : le champ existe dans `configureFields()` et il est `isSortable()` et non masqué par permission (`:470-476`). Pour un tri `relation.champ`, ces gardes n'existent pas : seule l'existence de l'association `relation` est vérifiée (`:461-466`), et `$relField` rejoint directement `ORDER BY` sans passer par `configureFields()` ni par une vérification de permission.
- `Table.html.twig:44` construit le lien d'en-tête de tri avec `sort`, `dir`, `q`, `filters`, `showDeleted`, `groupBy` et `groupDir`, mais pas `tab` : changer de tri depuis un onglet actif le referme. `Pagination.html.twig` reçoit et transmet `sort`, `dir`, `q`, `filters`, `showDeleted` et `tab`, mais pas `groupBy` ni `groupDir` : changer de page depuis une liste groupée referme le groupement.

**Correctif attendu.** Valider un sous-champ de relation contre les mêmes permissions qu'un champ direct avant de l'utiliser en `ORDER BY` ; ajouter `tab` au lien d'en-tête de tri et `groupBy`/`groupDir` aux props et liens de `Pagination.html.twig`. Des tests fixent chaque cas et échouent sur l'état actuel.

**Portée :** bundle (`src/Resource/AbstractResource.php`, `templates/components/Table.html.twig`, `templates/components/Pagination.html.twig`, `tests/`). **Dépend de :** aucune. **Ouvert le** 2026-09-24, à la revue de BKL-354.

**Statut :** ✅ livré et mergé le 2026-09-25 — PR #113, squash `e8a7147`, DEC-040. Tout tri est désormais gardé — déclaré, `isSortable()`, non masqué et autorisé par permission —, y compris un champ direct, dont `setPermission()` était lui aussi ignoré, et un suffixe `ORDER BY` brut restait injectable. Le lien d'en-tête de tri porte `tab`, la pagination porte `groupBy`/`groupDir`.

### BKL-363 - [bug/P3] La réplication ne duplique aucun enregistrement d'une collection listée, et une relation `OneToOne` inverse non listée reçoit une `ArrayCollection`

**Constat relevé le 2026-09-24** à l'architecture de BKL-350, en vérifiant ce que documente la réplication ; vérifié dans le code du bundle sur `origin/main`.

- `replicate()` (`src/Controller/AdminController.php:885-954`) ne traite que les associations non-owning absentes de `configureReplicateFields()` : il leur assigne une `ArrayCollection` vide (`:924-926`). Pour une association non-owning **listée**, comme `OrderResource::configureReplicateFields(['items'])` sur la démo, rien n'est fait : le clone garde la référence à la collection de l'entité d'origine, qu'aucun code ne duplique — lister la relation ne copie donc aucun enregistrement.
- La même assignation d'`ArrayCollection` s'applique à **toute** association non-owning non listée, quelle que soit sa cardinalité : une relation `OneToOne` inverse non listée reçoit elle aussi une `ArrayCollection` (`:925`), une valeur du mauvais type pour une propriété typée `?Entité`, ce qui lève une `TypeError` dès que Doctrine ou le code applicatif la lit.

**Correctif attendu.** Dupliquer effectivement les enregistrements d'une collection *ToMany listée par `configureReplicateFields()`, plutôt que de ne rien faire ; distinguer la cardinalité de l'association non-owning non listée pour n'assigner une `ArrayCollection` qu'à une collection, `null` à une relation `*ToOne`. Des tests fonctionnels répliquent une resource avec une collection listée et une relation `OneToOne` inverse non listée, et échouent sur l'état actuel.

**Portée :** bundle (`src/Controller/AdminController.php`, `docs/actions.md`, `tests/Functional/`). **Dépend de :** aucune. **Ouvert le** 2026-09-24, à l'architecture de BKL-350.

**Statut :** ✅ livré et mergé le 2026-09-25 — PR #112, squash `c12e0f2`, DEC-039. Une association inverse listée à owning side simple (`OneToMany`, `OneToOne` inverse) est désormais copiée un niveau, identifiants réinitialisés, repointée sur le clone et persistée ; une `ManyToMany` inverse listée est liée aux mêmes enregistrements, sans duplication ; une association inverse non listée reste vidée en collection, et une `*ToOne` inverse non listée passe à `null` au lieu d'une `ArrayCollection` fautive. Les changements d'un écouteur `BeforeReplicate` sur une association listée sont honorés. Changement de comportement du contrat documenté par BKL-350 (DEC-039, rien n'étant encore publié). Le côté owning reste inchangé par référence — une `OneToOne` owning non listée viole donc toujours sa contrainte d'unicité à la réplication, gap documenté (voir BKL-373).

### BKL-364 - [doc/P4] `docs/public-api.md` ne classe pas les actions restantes ni `configureActionGroups()`

**Constat relevé le 2026-09-24** à la livraison de BKL-342, qui a classé les événements sans traiter les actions restantes ; vérifié dans le code du bundle sur `origin/main`.

- `docs/public-api.md` ne cite ni `ForceDeleteAction`, ni `BulkForceDeleteAction`, ni `LinkAction`, ni `ModalSecondaryAction`, ni `configureActionGroups()` : aucune occurrence de ces quatre classes ni de cette méthode dans le fichier.

**Correctif attendu.** Classer les quatre classes d'action et `configureActionGroups()` dans `docs/public-api.md`, dans la même section que les autres actions.

**Portée :** bundle (`docs/public-api.md`). **Dépend de :** aucune. **Ouvert le** 2026-09-24, à la livraison de BKL-342.

**Statut :** ✅ livré et mergé le 2026-09-25 — PR #114, squash `92fd1be`. `docs/public-api.md` classe désormais les quatre actions et `configureActionGroups()`, plus 7 interfaces de capacité, `ActionPlacement`, `canForceDelete*()` et `NavigationDashboard` ; `AbstractAction` et ses traits restent internes.

### BKL-365 - [demo/P4] Aucun test Playwright ne prouve que la barre d'actions groupées se rafraîchit quand `Show deleted` bascule

**Constat relevé le 2026-09-24** à la livraison de BKL-355, dont le rafraîchissement de la barre d'actions groupées repose sur un morph LiveComponent prouvé seulement côté serveur ; vérifié sur les specs Playwright de l'app `marilenaRM/lumine-admin-app`.

- BKL-355 fait reposer la disponibilité de l'action de suppression définitive groupée sur l'id du wrapper et `barTargetConnected`, pour qu'elle disparaisse ou apparaisse quand `showDeleted` bascule. Aucun fichier de `e2e/tests/` ne porte cette assertion : `product.spec.ts` teste l'apparition de la barre à la sélection, jamais son rafraîchissement au bascule de `Show deleted`.

**Correctif attendu.** Une spec Playwright bascule `Show deleted` avec une sélection active et lit que la barre d'actions groupées reflète le nouvel ensemble d'actions disponibles.

**Portée :** app de démo (`e2e/tests/`). **Dépend de :** aucune. **Ouvert le** 2026-09-24, à la livraison de BKL-355.

**Statut :** ✅ livré et mergé le 2026-09-25 — app PR #53, squash `97a34c3`. `e2e/tests/articleBulkBar.spec.ts` sélectionne un article vivant (barre sans `bulk_force_delete`), bascule `Show deleted` par le `data-model` Live sans rechargement (barre avec `bulk_force_delete`), et vérifie que la sélection reste active ; vérifié non-vacant en revue (retirer le suffixe `showDeleted` de l'id du wrapper fait rougir la spec). Les boutons sont localisés par l'id du formulaire, pas par le libellé — voir BKL-376 pour le libellé non traduit que ce choix contourne.

### BKL-366 - [bug/P4] Les conditions réactives (`withVisibleWhen`, …) ne sont pas honorées sur les formulaires de relation manager ni de création inline

**Constat relevé le 2026-09-24** à la revue de BKL-350, qui documente les conditions réactives sans noter cette limite ; vérifié dans le code du bundle sur `origin/main`.

- `lumine-reactive-form` n'est monté que dans `templates/resource/edit.html.twig`, `templates/resource/new.html.twig` et `templates/resource/modal_crud_form.html.twig`. Ni `templates/relation/form.html.twig` ni `templates/resource/inline_create_form.html.twig` ne le montent : `withVisibleWhen()`, `withDisabledWhen()`, `withRequiredWhen()` et `withComputedFrom()` n'y ont donc aucun effet côté client, et leur évaluation côté serveur à l'envoi (BKL-352) reste, elle, active.

**Correctif attendu, à arbitrer.** Monter `lumine-reactive-form` sur ces deux formulaires, ou documenter la limite dans `docs/fields.md` à côté des méthodes qu'elle concerne.

**Portée :** bundle (`templates/relation/form.html.twig`, `templates/resource/inline_create_form.html.twig` si l'on monte le contrôleur, `docs/fields.md` sinon). **Dépend de :** aucune. **Ouvert le** 2026-09-24, à la revue de BKL-350.

**Statut :** ✅ livré et mergé le 2026-09-25 — PR #117, squash `344683c`, DEC-041. `lumine-reactive-form` est monté sur les formulaires new/edit de relation et de création inline (arbitrage mainteneur : monter, pas documenter) ; l'endpoint de calcul accepte un `relationship` optionnel pour résoudre les champs réactifs d'un relation manager.

### BKL-367 - [bug/P2] La cellule Dagger Symfony 6.4 / PHP 8.3 / ORM ^2.17 est rouge sur `main`

**Constat relevé le 2026-09-25** en rejouant la matrice Dagger sur le train de fusion de ce run ; vérifié sur `main` `73f60c7` et sur la pointe du train `92fd1be`.

- `dagger call test --php-version 8.3 --symfony-version '6.4.*' --doctrine-orm '^2.17' --doctrine-bundle '^2.11' phpunit` répond `2915/2933 tests, 1 failure` : `AdminControllerReorderTest::testEditPrevNextWithoutSortFollowsReorderField` reçoit une 404, `NotFoundHttpException` levée par un `createNotFoundException()` dans l'action d'édition (`vendor/symfony/http-foundation` non en cause — la pile pointe `Symfony\Bundle\FrameworkBundle\Controller\AbstractController.php:318`).
- Le test vient de BKL-344. La même cellule est verte sur la stack Compose, qui résout Symfony 8.1 et Doctrine ORM 3 — un écart de version masqué depuis que la CI GitHub Actions est suspendue (personne ne l'a vu).
- Bloque **BKL-270** : c'est un prérequis de gate de release, la matrice devant être verte avant tag.

**Correctif attendu.** Diagnostiquer pourquoi la route de réordonnancement précédent/suivant répond 404 sous Symfony 6.4 / ORM 2.17 spécifiquement (paramètre de route non résolu ? repository différent ?), puis corriger sans casser les autres cellules.

**Portée :** bundle (`tests/Functional/AdminControllerReorderTest.php`, code visé par le test). **Dépend de :** aucune. Prérequis de **BKL-270**. **Ouvert le** 2026-09-25, au rejeu de la matrice Dagger de ce run.

**Statut :** ✅ livré et mergé le 2026-09-25 — PR #119, squash `58acb31`. La cause est dans le test, pas dans le bundle : sous ORM 2 sur PostgreSQL, AUTO → SEQUENCE est une séquence autonome que `TRUNCATE … RESTART IDENTITY` ne réinitialise pas, si bien que les identifiants figés 1-3 de `testEditPrevNextWithoutSortFollowsReorderField` pointaient des tags déjà supprimés (404). Le test lit désormais les identifiants sur les entités persistées. Avant fusion, la cellule Dagger 8.3/6.4/ORM ^2.17 passe la suite complète au vert (2944 tests, 0 échec). Les hypothèses du ticket étaient fausses : ni spécifique à Symfony 6.4 (la cellule 7.3/ORM 2.17 partage le même chemin), ni un problème de route ou de repository. Ce correctif lève le prérequis de BKL-270 sur cette cellule ; BKL-270 n'est pas clos pour autant.

### BKL-368 - [bug/P2] Le formulaire d'édition d'une relation répond 500 dès qu'un `RelationField` cible une entité sans `choice_label` explicite

**Constat relevé le 2026-09-25** en vérifiant, à la revue de BKL-366, le formulaire d'édition d'un item de commande ; vérifié dans le code du bundle sur `origin/main` et reproduit isolément avec `symfony/property-access`.

- `RelationField::forEntity()` (`src/Field/RelationField.php:26`) donne par défaut `choiceLabel = '__toString'`, transmis tel quel à l'option Symfony `choice_label` de `EntityType` (`:114`). Symfony Form résout une option `choice_label` de type chaîne via `PropertyAccessor::getValue($entity, $label)`, qui traite `'__toString'` comme un chemin de propriété — pas comme un appel de la méthode magique.
- Reproduit hors du bundle : `PropertyAccess::createPropertyAccessor()->getValue(new class { public function __toString(): string { return 'x'; } }, '__toString')` lève `NoSuchPropertyException: Can't get a way to read the property "__toString"`, **y compris quand la classe cible implémente `__toString()`** — le nom de la classe importe peu, PropertyAccessor ne reconnaît pas ce nom de méthode comme un accesseur.
- `OrderItemRelationManager::configureFields()` (`tests/Application/src/Admin/OrderItemRelationManager.php:32-33`) déclare `RelationField::forEntity('product', Product::class)` sans `choiceLabel` explicite, alors que `tests/Application/src/Entity/Product.php:61` implémente pourtant `__toString()`. `AdminController::relationEdit()` (`src/Controller/AdminController.php:1187`) construit ce formulaire et hérite du même défaut.

**Correctif attendu.** Ne pas transmettre `'__toString'` comme chemin de propriété : soit un `\Closure` par défaut (`static fn ($e) => (string) $e`), soit `null`/`false` pour laisser `ChoiceType` retomber sur son cast `(string)` natif. Un test fonctionnel édite un item de commande avec un produit assigné et échoue sur l'état actuel.

**Portée :** bundle (`src/Field/RelationField.php`, `tests/Functional/`). **Dépend de :** aucune. **Ouvert le** 2026-09-25, à la revue de BKL-366.

**Statut :** ✅ livré et mergé le 2026-09-25 — PR #120, squash `25b3cfd`. `RelationField::getFormOptions()` omet désormais `choice_label` pour la sentinelle `'__toString'`, si bien que le défaut de `DoctrineType` (cast `(string)`) s'applique. La suggestion du ticket, `null`, était fausse : elle écrase le défaut de `DoctrineType` et affiche l'index de liste (0, 1…) — la revue l'a relevé. Le test fonctionnel vérifie le nom du produit dans l'option sélectionnée.

### BKL-369 - [security/P3] `ReactiveFormController::compute()` ne vérifie que `guard_role`, pas la permission de la resource ou de la relation ciblée

**Constat relevé le 2026-09-25** à la revue de BKL-366, qui ajoute un paramètre `relationship` au même endpoint sans en étendre la garde ; vérifié dans le code du bundle sur `origin/main`.

- `compute()` (`src/Controller/ReactiveFormController.php:26-28`) vérifie uniquement `$this->security['guard_role']` : n'importe quel utilisateur du back-office peut évaluer les fermetures de champ calculé de n'importe quelle resource enregistrée, et depuis BKL-366 de n'importe quel relation manager, avec une entrée arbitraire.
- **Correction à l'énoncé initial du run** : la garde de permission par champ (`setPermission()`) est en réalité déjà appliquée — `getFormFields($this->sfSecurity)` (`:57` et `:59`, qui délègue à `FieldCollection::getFormFields()`, `src/Field/FieldCollection.php:86-94`) filtre déjà les champs masqués ou non autorisés avant de les exposer au calcul. La faille réelle est plus étroite : aucune vérification de la permission de création/édition de la resource elle-même (ni de la relation), seulement du rôle global `guard_role`, ce qui laisse évaluer les champs calculés **autorisés** d'une resource que l'appelant n'a pas le droit de créer ni d'éditer.

**Correctif attendu.** Vérifier la permission de création/édition de la resource (ou du relation manager visé) avant de calculer, en plus de `guard_role` déjà en place et du filtrage par champ déjà correct.

**Portée :** bundle (`src/Controller/ReactiveFormController.php`, `tests/Functional/`). **Dépend de :** aucune. **Ouvert le** 2026-09-25, à la revue de BKL-366.

**Statut :** ✅ livré et mergé le 2026-09-25 — PR #121, squash `4c00632`. `POST /admin/reactive/compute` exige désormais, en plus de `guard_role`, la permission de création OU d'édition de la resource (action configurée, voter `LUMINE_ADMIN_CREATE`/`EDIT`, `requireRole`, création conditionnelle). Avec un `relationship`, il exige l'édition du parent, vérifiée avant la résolution (403 pour tout nom), plus l'action de création ou d'édition du relation manager. La vérification s'exécute avant toute évaluation de fermeture. DEC-042 amende DEC-041. `docs/security.md` et `docs/relations.md` sont corrigés. La lacune côté création inline est BKL-377 (nouveau).

### BKL-370 - [bug/P3] Un `TableEntry` d'infolist lit la collection brute et montre un enfant soft-deleted

**Constat relevé le 2026-09-25** à la revue de BKL-361, qui masque les enfants soft-deleted des tableaux et de la liste de relation sans toucher aux infolists ; vérifié dans le code du bundle et de l'app sur `origin/main`.

- `TableEntry` (`src/Infolist/TableEntry.php:7`) rend directement la collection issue de l'accesseur Doctrine, sans filtrer un enfant marqué `deletedAt`.
- Sur l'app de démo, l'infolist « Comments » de la page show d'`Article` (`tests/Application/src/Admin/ArticleResource.php:221-227`) liste ainsi un commentaire soft-deleted via `ArticleCommentsRelationManager`, alors que BKL-361 le masque déjà dans les tableaux de relation et la liste de relation dédiée — l'infolist reste le seul point de rendu qui l'affiche encore.

**Correctif attendu.** Filtrer un enregistrement soft-deleted dans `TableEntry`, comme `getListFields()`/les tableaux de relation le font déjà après BKL-361. Un test fonctionnel montre un `Article` avec un commentaire soft-deleted et échoue sur l'état actuel.

**Portée :** bundle (`src/Infolist/TableEntry.php`, `tests/`). **Dépend de :** aucune. **Ouvert le** 2026-09-25, à la revue de BKL-361.

**Statut :** ✅ livré et mergé le 2026-09-25 — PR #125, squash `ebad7fa`. `InfolistRenderer` filtre désormais un enfant soft-deleted d'un `TableEntry`, en réutilisant le critère de BKL-361 via un nouveau `ResourceRegistry::findByEntityClass()` que partage `AdminController`. Une ligne qui n'est pas une entité est laissée intacte (`MappingException` capturée). `AbstractResource::isEntityDeleted()` reflète désormais la classe d'entité de la resource : un proxy classique ORM 2 n'a pas de `deletedAt`. Ceci corrige au passage les tableaux de relation de BKL-361 sur un proxy. Une sous-classe fille renvoie `false` au lieu de lever. Le test sur proxy a été prouvé sur la cellule Dagger ORM 2.17.

### BKL-371 - [design/P3] Le handler d'un `BulkAction` personnalisé ne reçoit pas la resource et ne peut pas résoudre ses ids par `findDataItem()`

**Constat relevé le 2026-09-25** à la revue de BKL-360, qui corrige la même faille dans les actions groupées intégrées sans toucher à la signature du handler personnalisé ; vérifié dans le code du bundle et de l'app sur `origin/main`.

- `BulkAction::execute()` reçoit bien `$resource` (`src/Action/BulkAction.php:68`), mais n'en transmet que `$ids` et `$dataProvider` au handler (`:70` : `fn () => ($this->handler)($ids, $dataProvider)`) : le handler personnalisé n'a jamais accès à la resource et ne peut donc pas appeler `$resource->findDataItem($id)` comme le contrôleur et les actions intégrées le font depuis BKL-360.
- Le handler `publish` de démonstration (`tests/Application/src/Admin/ArticleResource.php:341-353`) illustre le risque : il résout chaque id par `$dataProvider->findOne(Article::class, $id)`, une clé primaire, alors que l'identifiant affiché sur la case à cocher d'`ArticleResource` est un slug — le même défaut que BKL-355/BKL-360 corrigeaient dans les actions intégrées, laissé ouvert ici.

**Correctif attendu, à arbitrer.** Étendre la signature du handler (BC : `docs/public-api.md` documente la signature actuelle à deux arguments) — par exemple une nouvelle forme de handler à trois arguments ou une interface dédiée détectée par `is_callable`/arity — et corriger le handler de démonstration en conséquence.

**Portée :** bundle (`src/Action/BulkAction.php`, `docs/public-api.md`), app de démo (`tests/Application/src/Admin/ArticleResource.php`). **Dépend de :** aucune. **Ouvert le** 2026-09-25, à la revue de BKL-360.

**Statut :** ✅ livré et mergé le 2026-09-30 — PR #133, squash `095a8fd`, DEC-046. Le handler d'un `BulkAction` reçoit `AbstractResource` en troisième argument positionnel, toujours passé, sans réflexion ; un handler à deux paramètres continue de fonctionner. Les cas limites résiduels sont listés dans `docs/public-api.md` et DEC-046, dont le cas silencieux d'un troisième paramètre optionnel non typé, `mixed` ou `object`, qui reçoit désormais la resource. Le handler `publish` de la démo résout par slug et non plus par clé primaire. Prémisse du ticket fausse : `docs/public-api.md` ne documentait pas la signature à deux arguments ; elle l'était, mal, dans `docs/actions.md`, avec un type `EntityManagerInterface` erroné, corrigé.

### BKL-372 - [bug/P4] Un lien `NavigationDashboard` n'est filtré que par sa propre permission, jamais par le `requiredRole` du tableau de bord ciblé

**Constat relevé le 2026-09-25** à la documentation de BKL-358, qui classe `NavigationDashboard` sans relever cet écart ; vérifié dans le code du bundle sur `origin/main`.

- `NavigationResolver::computeNavigation()` ne teste, pour un item `NavigationDashboard`, que sa propre permission `$item->getPermission()` (`src/Navigation/NavigationResolver.php:154-157`), jamais `getRequiredRole()` du tableau de bord ciblé.
- `AdminController::dashboard()` applique pourtant cette garde à l'affichage du tableau de bord lui-même : `$dashboard->getRequiredRole()` déclenche un `denyAccessUnlessGranted()` (`src/Controller/AdminController.php:142-145`).
- Conséquence : un utilisateur sans le rôle du tableau de bord ciblé voit un lien qui répond 403 au clic, alors que la section automatique « Dashboards » (qui parcourt tous les tableaux de bord enregistrés, ligne `:231-232`) le masque déjà correctement par le même `getRequiredRole()`.

**Correctif attendu.** Faire vérifier `getRequiredRole()` du tableau de bord ciblé par `NavigationResolver` avant de résoudre un item `NavigationDashboard`, en plus de la permission propre au lien.

**Portée :** bundle (`src/Navigation/NavigationResolver.php`, `tests/`). **Dépend de :** aucune. **Ouvert le** 2026-09-25, à la documentation de BKL-358.

**Statut :** ✅ livré et mergé le 2026-09-25 — PR #122, squash `fe61ee5`. `NavigationResolver` vérifie désormais le `requiredRole` du tableau de bord ciblé pour un item `NavigationDashboard`, en plus de la permission propre de l'item, via un helper partagé avec la section automatique. Les trois passages de `docs/dashboard.md` qui documentaient la lacune sont corrigés.

### BKL-373 - [bug/P4] Répliquer un enregistrement avec une `OneToOne` owning garde la référence et viole la contrainte d'unicité

**Constat relevé le 2026-09-25**, gap documenté par PR #112 (BKL-363/DEC-039) ; vérifié dans le code du bundle sur `origin/main`.

- `createReplicateCopy()` (`src/Controller/AdminController.php:1041-1051`) ne traite que les associations **inverses** (`$meta->isAssociationInverseSide($fieldName)`, `:1042`) : une association owning, y compris une `OneToOne` owning, n'est jamais touchée et le clone garde la même valeur de colonne de jointure que l'original.
- À la persistance, un `OneToOne` owning porte presque toujours une contrainte d'unicité sur cette colonne : le `flush()` du clone échoue en violation de contrainte (500). Le même défaut s'applique à un enfant copié dont l'association owning `OneToOne` n'est pas listée.

**Correctif attendu.** Réinitialiser (ou dupliquer, selon `configureReplicateFields()`) une association `OneToOne` owning avant persistance, symétriquement au traitement déjà appliqué au côté inverse.

**Portée :** bundle (`src/Controller/AdminController.php`, `tests/Functional/`). **Dépend de :** aucune. **Ouvert le** 2026-09-25, documenté comme limite connue à la livraison de BKL-363.

**Statut :** ✅ livré et mergé le 2026-09-25 — PR #127, squash `7b1c07b`. Quand la jointure d'une `OneToOne` owning est unique selon le mapping (un `unique` sur une seule colonne, ou la contrainte `<field>_uniq` pour une jointure composite), la réplication applique une seule règle : nullable → `null`, listée dans `configureReplicateFields()` → copiée un niveau, non listée NOT NULL → `LogicException` avant tout événement ou écriture. La même règle s'applique aux enfants copiés, dont la référence retour est exclue. Une jointure non unique garde sa référence ; c'est le défaut STI. DEC-043.

### BKL-374 - [bug/P4] Le repli sur le Referer de `LocaleController` n'accepte jamais un vrai Referer de navigateur

**Constat relevé le 2026-09-25** à la livraison de BKL-359, qui déplace la validation dans `LocalRedirectPath::sanitize()` sans changer ce que `LocaleController` lui soumet ; vérifié dans le code du bundle sur `origin/main`.

- `LocaleController::resolveRedirectTarget()` (`src/Controller/LocaleController.php:49-62`) retombe, si `target` échoue, sur `$request->headers->get('referer', '')` (`:56`) passé à `LocalRedirectPath::sanitize()` (`:57`).
- `sanitize()` (`src/Security/LocalRedirectPath.php:26-30`) n'accepte qu'une chaîne commençant par un seul `/` suivi d'ASCII imprimable — une liste blanche de chemin **relatif**. Un en-tête `Referer` de navigateur est toujours une URL absolue (`https://hôte/chemin`), qui ne commence jamais par `/` : elle échoue systématiquement à `sanitize()`, avant même BKL-359.
- Le repli sur `admin_dashboard` (`:61`) est donc **toujours** celui réellement pris en pratique : le repli Referer est du code mort, indépendamment du correctif de BKL-359.

**Correctif attendu.** Soit retirer le repli Referer, mort en pratique, soit en extraire le chemin (`parse_url($referer, PHP_URL_PATH)` + query) avant de le soumettre à `sanitize()`, si l'intention était de rester sur la même page après un changement de locale hors formulaire `target`.

**Portée :** bundle (`src/Controller/LocaleController.php`, `tests/Functional/`). **Dépend de :** aucune. **Ouvert le** 2026-09-25, à la livraison de BKL-359.

**Statut :** ✅ livré et mergé le 2026-09-25 — PR #123, squash `0c664e4`. Le repli sur le Referer de `LocaleController` est retiré. Il était mort pour tout navigateur (un Referer absolu est toujours rejeté), et le seul formulaire envoie `target`. Le test qui passait sans rien prouver est retiré. Un client non-navigateur sans `target` est désormais redirigé vers le tableau de bord.

### BKL-375 - [doc/P4] Trois lacunes de documentation relevées aux revues du run : actions non classées, « Three item types » et `ReactiveFormController` décrit comme un rechargement Turbo Frame

**Constat relevé le 2026-09-25** aux revues de BKL-364, BKL-358 et BKL-366 ; vérifié dans le code et la documentation du bundle sur `origin/main`.

- `docs/actions.md` ne mentionne ni `ForceDeleteAction`, ni `ModalSecondaryAction`/`ModalAction::addSecondaryAction()` (`src/Action/ModalSecondaryAction.php:9`, `src/Action/ModalAction.php:130`), ni `withPlacement()`/`ActionPlacement` (`src/Action/AbstractAction.php:45`, `src/Action/PlaceableActionInterface.php:9`), ni `withColor()` (`src/Action/AbstractAction.php:56`, `src/Action/ColorableActionInterface.php:12`).
- `docs/configuration.md:589` et `website/src/content/docs/navigation.md:12` disent tous deux « Three item types are available » (`NavigationGroup`, `NavigationLink`, `NavigationSeparator`) sans mentionner `NavigationDashboard`, la section automatique « Dashboards », ni ce que « tableau de bord par défaut » signifie pour la sidebar (BKL-358).
- `ARCHITECTURE.md`/`ARCHITECTURE.en.md` (lignes ~60, ~90 et ~604) décrivent `lumine_reactive_form`/`ReactiveFormController` comme un « rechargement partiel de formulaire via Turbo Frame » — faux : c'est un endpoint JSON de calcul (`POST /admin/reactive/compute`, `src/Controller/ReactiveFormController.php:26`) évalué côté client par des conditions Stimulus, sans Turbo Frame.

**Correctif attendu.** Documenter les quatre classes/méthodes d'action manquantes dans `docs/actions.md` ; ajouter `NavigationDashboard` et la section automatique à `docs/configuration.md` et à sa copie website ; corriger la description de `lumine_reactive_form`/`ReactiveFormController` dans les deux `ARCHITECTURE.md`.

**Portée :** bundle docs (`docs/actions.md`, `docs/configuration.md`, `website/src/content/docs/navigation.md`, `ARCHITECTURE.md`, `ARCHITECTURE.en.md`). **Dépend de :** aucune. **Ouvert le** 2026-09-25, aux revues de BKL-364, BKL-358 et BKL-366.

**Statut :** ✅ livré et mergé le 2026-09-25 — PR #124, squash `907b0eb`. `docs/actions.md` documente `ForceDeleteAction` (ordre des vérifications), `ModalSecondaryAction` (cycle de vie non exécuté, nom inconnu → handler primaire), et `withPlacement()`/`withColor()` (quelles classes les portent, et seuls export/import les rendent). Corrige aussi le type des handlers de modale (`DataProviderInterface`, pas `EntityManagerInterface` : les anciens exemples levaient une `TypeError`). `configuration.md` et le site `navigation.md` ajoutent `NavigationDashboard`. Les deux `ARCHITECTURE.md` décrivent l'endpoint JSON et sa garde.

### BKL-376 - [bug/P4] Les libellés des actions groupées intégrées s'affichent bruts, hors du domaine de traduction du bundle

**Constat relevé le 2026-09-25** en écrivant la spec de BKL-365, dont les localisateurs contournent le défaut en ciblant l'id du formulaire plutôt que le libellé ; vérifié dans le code du bundle sur `origin/main`.

- `templates/components/ResourceList.html.twig:626` et `:629` filtrent `bulkAction.label` par `|trans` sans domaine, alors que les clés des actions intégrées (`bulk.delete_selection`, `bulk.force_delete_selection`, `translations/LumineAdminBundle.fr.yaml:160-161`) vivent dans le domaine `LumineAdminBundle` — le bouton voisin `'bulk.clear'|trans({}, 'LumineAdminBundle')` (même template) le passe correctement.
- Conséquence : la clé brute (`bulk.delete_selection` au lieu de « Supprimer la sélection ») s'affiche sur la barre d'actions groupées de toute liste, et dans le bouton de confirmation de la modale.
- BKL-314 a posé la règle inverse pour un libellé personnalisé (`withLabel()`), traduit dans le domaine par défaut de l'**application** : le correctif doit traduire les clés **intégrées** dans le domaine du bundle sans casser cette règle pour un libellé personnalisé — même approche que les libellés d'export/import de BKL-314, à vérifier avant d'appliquer.

**Correctif attendu.** Traduire un libellé d'action groupée intégrée dans le domaine `LumineAdminBundle`, en conservant le domaine par défaut de l'application pour un libellé personnalisé. Une assertion e2e côté app lit le libellé rendu (pas seulement l'id du formulaire).

**Portée :** bundle (`templates/components/ResourceList.html.twig`), app de démo (une assertion e2e sur le libellé). **Dépend de :** aucune. **Ouvert le** 2026-09-25, à l'écriture de la spec de BKL-365.

**Statut :** ✅ livré et mergé le 2026-09-25 — PR #126, squash `7baef79`. **Livraison partielle côté bundle ; volet app reporté en BKL-381.** Côté bundle, les libellés des actions groupées intégrées sont traduits dans le domaine `LumineAdminBundle` via une interface marqueur `BuiltInBulkActionInterface` (DEC-044). Un libellé personnalisé reste inchangé. Le dernier volet du ticket (une assertion e2e côté app sur le libellé rendu) n'est pas livré et devient BKL-381.


### BKL-377 - [security/P3] `InlineCreateController::denyInlineCreateAccess()` ne vérifie ni `CreateAction::requireRole()` ni la création conditionnelle

**Constat relevé le 2026-09-25** à la revue de BKL-369 ; vérifié dans le code du bundle sur `origin/main`.

- `denyInlineCreateAccess()` (`src/Controller/InlineCreateController.php:122-143`) vérifie `LUMINE_ADMIN_CREATE`, `canCreate()` et qu'une action `create` est configurée.
- Elle ne vérifie ni `CreateAction::requireRole()` ni la création conditionnelle (`ConditionalActionInterface` `visibleWhen`/`disabledWhen`), que `AdminController::denyUnauthorizedAction()` applique toutes deux (`src/Controller/AdminController.php:1496-1521`).
- Conséquence : un utilisateur sans le rôle de l'action de création peut tout de même créer via le formulaire inline. `docs/fields.md` et DEC-042 citent déjà cet identifiant (PR #121).

**Correctif attendu.** Appliquer les deux mêmes vérifications que `denyUnauthorizedAction()` dans `denyInlineCreateAccess()`.

**Portée :** bundle (`src/Controller/InlineCreateController.php`, `tests/Functional/`). **Dépend de :** aucune. **Ouvert le** 2026-09-25, à la revue de BKL-369.

**Statut :** ✅ livré et mergé le 2026-09-30 — PR #134, squash `07fda42`. `InlineCreateController::denyInlineCreateAccess()` applique `CreateAction::requireRole()` et `visibleWhen()`/`disabledWhen()` avec un sujet `null`, en GET comme en POST. Un test de parité couvre `/new`, `/inline-modal/create` et `/admin/inline-create/{slug}`. L'écart accepté est retiré de `docs/fields.md`. Reliquats relevés à la revue : BKL-383 à BKL-386.

### BKL-378 - [security/P3] `NavigationResolver::$cache` n'est jamais réinitialisé entre requêtes sous un runtime worker

**Constat relevé le 2026-09-25** à la revue de BKL-372 ; vérifié dans le code du bundle sur `origin/main`.

- `NavigationResolver::$cache` (`src/Navigation/NavigationResolver.php:26`, rempli à `:41`) vit sur le service partagé (`#[Lazy]`, pas de scope particulier).
- La classe n'implémente pas `ResetInterface` et ne porte aucun tag `kernel.reset` (`config/services.yaml:57-62`).
- Sous un runtime worker (FrankenPHP, RoadRunner), la sidebar du premier utilisateur, déjà filtrée par ses permissions et ses rôles, est servie aux requêtes suivantes sur le même worker. PHP-FPM n'est pas concerné.

**Correctif attendu.** Implémenter `ResetInterface` (ou ajouter le tag `kernel.reset`), ou calculer la navigation par requête.

**Portée :** bundle (`src/Navigation/NavigationResolver.php`, `config/services.yaml`). **Dépend de :** aucune. **Ouvert le** 2026-09-25, à la revue de BKL-372.

**Statut :** ✅ livré et mergé le 2026-09-30 — PR #135, squash `377f080`. `NavigationResolver` implémente `ResetInterface` et porte un tag `kernel.reset` explicite : `src/Navigation/` est exclu du glob autoconfiguré, l'interface seule ne ferait rien. Un test fonctionnel avec `disableReboot()` et deux utilisateurs prouve que la sidebar du premier n'est plus servie au second ; il est aussi vert sur la cellule 6.4/ORM 2. Reliquat relevé à l'architecture : BKL-387.

### BKL-379 - [bug/P4] Avant flush, le clone et l'original d'une réplication partagent la même `PersistentCollection` owning `ManyToMany`

**Constat relevé le 2026-09-25** à l'architecture de BKL-373 ; vérifié dans le code du bundle sur `origin/main`.

- `createReplicateCopy()` (`src/Controller/AdminController.php:1070-1072`) crée le clone par `clone $original` (clone superficiel PHP) ; une association `ManyToMany` owning n'est traitée par aucune des deux branches qui suivent (inverse, ou `OneToOne` owning unique) et garde donc sa référence d'objet.
- Jusqu'au `flush()`, le clone et l'original partagent donc la même instance `PersistentCollection`. Un écouteur `BeforeReplicate` qui mute la collection du clone (par exemple `$clone->getTags()->clear()`) mute aussi celle de l'original, dont les lignes de jointure sont perdues au flush.

**Correctif attendu.** Réenvelopper les associations valorisées en collection du côté owning du clone dans `createReplicateCopy()`.

**Portée :** bundle (`src/Controller/AdminController.php`, `tests/Functional/`). **Dépend de :** aucune. **Ouvert le** 2026-09-25, à l'architecture de BKL-373.

**Statut :** ✅ livré et mergé le 2026-09-30 — PR #132, squash `1165bb2`, DEC-045. Le clone d'une réplication reçoit sa propre collection pour une `ManyToMany` owning, avec les mêmes enregistrements liés ; le cas couvre les enfants copiés (DEC-039) et les cibles `OneToOne` copiées (DEC-043). Le test est prouvé aussi sur la cellule Symfony 6.4/ORM ^2.17.

### BKL-380 - [bug/P4] Un `CreateAction` en `ActionPlacement::Header` reste rendu inline, `visibleWhen()`/`disabledWhen()` ignorés

**Constat relevé le 2026-09-25** à la revue de BKL-375 ; vérifié dans le code et les templates du bundle sur `origin/main`.

- Un `CreateAction` placé en `ActionPlacement::Header` est exclu de `ResourceListComponent::getPageActionStates()` (`src/Component/ResourceListComponent.php:429-431`).
- `templates/components/ResourceList.html.twig:109` retombe alors sur `{visible: true, disabled: false}` : le bouton « New » reste rendu inline, et son `visibleWhen()`/`disabledWhen()` sont ignorés.
- Le bloc d'en-tête (`templates/resource/list.html.twig`) ne rend que export/import : le placement `Header` d'un `CreateAction` n'y prend donc pas non plus effet.

**Correctif attendu.** Soit rendre un `CreateAction` en placement `Header` dans le bloc d'en-tête de `list.html.twig`, soit documenter que `ActionPlacement::Header` n'est pas supporté par `CreateAction`.

**Portée :** bundle (`src/Component/ResourceListComponent.php`, `templates/components/ResourceList.html.twig`, `templates/resource/list.html.twig`). **Dépend de :** aucune. **Ouvert le** 2026-09-25, à la revue de BKL-375.

**Statut :** ✅ livré et mergé le 2026-09-30 — PR #131, squash `ac218ea`. Décision B : `ActionPlacement::Header` reste sans effet sur `CreateAction`, dont le bouton « New » reste inline, ce que `docs/actions.md` documente. Le défaut réel est corrigé : `getPageActionStates()` ne saute plus `create`, donc `visibleWhen()` et `disabledWhen()` sont honorés. Changement de comportement : un `create` en Header avec `visibleWhen(false)` est maintenant masqué. Reliquat relevé à la revue : BKL-385.

### BKL-381 - [demo/P4] Aucune spec Playwright ne lit le libellé rendu des actions groupées intégrées

**Constat relevé le 2026-09-25**, volet restant de BKL-376 ; vérifié sur les specs Playwright de l'app `marilenaRM/lumine-admin-app`.

- Côté app de démo, aucune spec Playwright ne lit le libellé rendu des actions groupées intégrées. La spec de BKL-365 cible l'id du formulaire, pas le libellé.
- BKL-376 a corrigé le bundle et l'a couvert par un test fonctionnel bundle ; ce ticket est le volet app restant, non livré par la PR #126.

**Correctif attendu.** Une assertion e2e sur le libellé (« Supprimer la sélection ») de la barre et de la modale de confirmation.

**Portée :** app de démo (`lumine-admin-app`). **Dépend de :** BKL-376 (mergé). **Ouvert le** 2026-09-25, volet restant de BKL-376.

**Mise à jour 2026-09-30.** Non livré : le plan est prêt (architecte) mais le run était épinglé sur le dépôt bundle et n'a pas pu écrire dans `lumine-admin-app`. Plan vérifié :

- Une nouvelle spec `e2e/tests/bulkActionLabels.spec.ts`, en anglais puis en français (`switchToFrench`), qui lit les libellés exacts « Delete selection », « Force delete selection », « Supprimer la sélection » et « Suppression définitive de la sélection ». Chaque assertion est fausse sur la clé brute `bulk.delete_selection`.
- Prémisse corrigée : la spec de BKL-365 ne cible pas l'id du formulaire. `e2e/tests/media.spec.ts` (~:198) utilise `/bulk\.delete_selection|delete.?selection/i`, dont la première alternative accepte la clé brute : voilà pourquoi elle est restée verte malgré BKL-376.
- Prémisse corrigée : aucune action groupée intégrée n'ouvre de modale dans la démo, `requiresConfirmation()` étant absent. Couvrir la modale demande d'ajouter `->requiresConfirmation()` à `BulkForceDeleteAction` d'`ArticleResource`, un changement de démo à arbitrer.
- Exécution : monter le `main` du bundle (export) et partir de `origin/main` de l'app, dont le `main` local est périmé.

### BKL-382 - [bug/P4] `RepeatableEntry` ne filtre pas un enfant soft-deleted, contrairement à `TableEntry`

**Constat relevé le 2026-09-25** à l'architecture de BKL-370 ; vérifié dans le code du bundle et de l'app sur `origin/main`.

- `InfolistRenderer::buildEntry()` (`src/Infolist/InfolistRenderer.php:59-68`) ne filtre les enfants soft-deleted que sur la branche `_raw_rows`/`_columns` d'un `TableEntry` (`'table' === $data['type']`) ; la branche `_raw_items`/`_schema` d'un `RepeatableEntry` n'appelle jamais `filterSoftDeletedRows()`.
- La démo n'a aujourd'hui aucun cas concret (son seul `RepeatableEntry`, `takeaways` sur `ArticleResource`, est un tableau de chaînes, pas une collection d'entités) : un `RepeatableEntry` mappé sur une collection d'entités montrerait donc un enfant soft-deleted.

**Correctif attendu.** Étendre le filtrage soft-deleted de BKL-370 à la branche `RepeatableEntry` d'`InfolistRenderer::buildEntry()`.

**Portée :** bundle (`src/Infolist/InfolistRenderer.php`, `tests/`). **Dépend de :** aucune. **Ouvert le** 2026-09-25, à l'architecture de BKL-370.

**Statut :** ✅ livré et mergé le 2026-09-27 — PR #129, squash `5f95f83`. Les deux branches de lignes de `InfolistRenderer::buildEntry()` partagent un seul chemin, filtré pour les types `table` et `repeatable`. Prémisse du ticket élargie à la revue : `filterSoftDeletedRows()` ne regardait que la première ligne, de sorte qu'une liste commençant par un scalaire ou un objet non-entité n'était pas filtrée du tout ; chaque ligne objet est désormais résolue à part (resource mémoïsée par classe), ce qui change aussi le comportement de `TableEntry` livré par BKL-370, encore sous `[Unreleased]`. Quand le filtrage vide une liste non vide, l'entrée passe `empty` et rend son placeholder ; une ligne non-objet après une entité est conservée au lieu de lever une `TypeError` (atteignable sur `TableEntry` depuis BKL-370). Tests : 2976 → 2987 sur la stack Compose ; le test du proxy Doctrine, sauté sous ORM 3, passe non sauté sur la cellule Dagger Symfony 6.4/PHP 8.3/ORM ^2.17.

### BKL-383 - [security/P3] La réplication crée un enregistrement sans jamais évaluer `CreateAction::requireRole()`, ses conditions ni `canCreate()`

**Constat relevé le 2026-09-30** à la revue de BKL-377 ; vérifié dans le code du bundle sur `origin/main`.

- `AdminController::replicate()` (`src/Controller/AdminController.php:886-1046`) est gardé par le rôle de l'action `replicate` (`:897-900`), par sa condition (`denyConditionalAction()`, `:907`) et par `denyResourcePermission(AdminPermission::Replicate, …)` (`:908`) ; il persiste ensuite un nouvel enregistrement (`:1030-1031`).
- `ResourcePermissionVoter` rattache `AdminPermission::Replicate` à `canEdit()` / `canEditRecord()` (`src/Security/Voter/ResourcePermissionVoter.php:42` et `:57`), non à `canCreate()` : la réplication n'évalue ni `CreateAction::requireRole()`, ni `visibleWhen()`/`disabledWhen()` du `CreateAction`, ni `canCreate()`, que `denyUnauthorizedAction($resource, 'create')` (`:1510-1536`) et, depuis BKL-377, `InlineCreateController::denyInlineCreateAccess()` appliquent à toute autre voie de création.
- Conséquence : un utilisateur qui peut éditer et répliquer, mais qui n'a pas le rôle de l'action de création ou dont `canCreate()` répond faux, crée tout de même un enregistrement par réplication.

**À arbitrer : par conception ou faille.** Une réplication est peut-être une variante de l'édition, gardée par sa propre action, auquel cas le ticket se referme par une phrase de `docs/actions.md` et `docs/security.md` qui le dit. Sinon, faire vérifier aussi la permission `Create` (et, à décider, le rôle et la condition de l'action `create`) avant la copie.

**Portée :** bundle (`src/Controller/AdminController.php`, `docs/actions.md`, `docs/security.md`, `tests/Functional/`). **Dépend de :** aucune. **Ouvert le** 2026-09-30, à la revue de BKL-377.

**Statut :** ✅ livré et mergé le 2026-09-30 — PR #137, squash `d5d3ba8`, DEC-047. Tranché comme une faille, non comme une conception : `replicate()` exécute désormais aussi `denyUnauthorizedAction($resource, 'create')`, si bien que le rôle, les conditions et `canCreate()` de la création s'appliquent avant la copie, et le bouton de duplication des pages d'édition et de détail suit les mêmes vérifications. Changement de comportement, consigné au `CHANGELOG` : le contrôle est strict, une resource qui déclare `ReplicateAction` sans `CreateAction` ne peut plus répliquer.

### BKL-384 - [security/P4] La création dans un relation manager n'évalue pas `visibleWhen()`/`disabledWhen()` de son `CreateAction`

**Constat relevé le 2026-09-30** à la revue de BKL-377 ; vérifié dans le code du bundle sur `origin/main`.

- `AdminController::relationNew()` (`src/Controller/AdminController.php:1278`) appelle `denyUnauthorizedRelationAction($rm, 'create', …)` (`:1285`).
- `denyUnauthorizedRelationAction()` (`:1551-1572`) vérifie la permission `Edit` sur le parent, la présence de l'action et son `getRequiredRole()`, mais n'appelle jamais `denyConditionalAction()` : un `CreateAction` de relation manager déclaré `visibleWhen(false)` ou `disabledWhen(true)` reste créable par une requête directe. `denyUnauthorizedAction()` (`:1533-1535`) l'applique pourtant au `create` d'une resource.

**Correctif attendu.** Appeler `denyConditionalAction()` sur l'action du relation manager dans `denyUnauthorizedRelationAction()` (sujet `null` pour `create`, l'enregistrement pour edit/delete si ces actions sont conditionnelles), avec un test fonctionnel qui échoue sur l'état actuel.

**Portée :** bundle (`src/Controller/AdminController.php`, `tests/Functional/`). **Dépend de :** aucune. **Ouvert le** 2026-09-30, à la revue de BKL-377.

**Statut :** ✅ livré et mergé le 2026-09-30 — PR #140, squash `d51d99b`. `denyUnauthorizedRelationAction()` applique `denyConditionalAction()`, avec le sujet `null` pour `create`. Le correctif couvre aussi l'édition et la suppression d'un relation manager et le miroir de `ReactiveFormController`, ce que le ticket ne listait pas. L'interface n'est pas corrigée : les boutons restent rendus, voir BKL-389.

### BKL-385 - [bug/P4] Le bloc d'en-tête de la liste ne teste que `requiredRole` avant d'afficher un export ou un import : `visibleWhen()`/`disabledWhen()` sont ignorés

**Constat relevé le 2026-09-30** à la revue de BKL-380 ; vérifié dans le code et les templates du bundle sur `origin/main`.

- `templates/resource/list.html.twig:27-29` parcourt `actions.all()`, retient les actions dont le placement est `header` et ne teste que `action.requiredRole is null or is_granted(action.requiredRole)` avant de rendre un export ou un import : `visibleWhen()` et `disabledWhen()` n'y sont pas lus.
- Effet limité à l'interface : `AdminController::export()` (`src/Controller/AdminController.php:563`) et `import()` (`:637`) refusent en 403 par `denyConditionalAction()`. Un export ou un import masqué par `visibleWhen(false)` reste pourtant affiché, et un `disabledWhen(true)` n'est pas grisé.

**Correctif attendu.** Faire lire au bloc d'en-tête l'état visible/désactivé de chaque action, comme `getPageActionStates()` le fait pour les actions en ligne depuis BKL-380 ; un test fonctionnel rend une liste avec un export `visibleWhen(false)` placé en en-tête.

**Portée :** bundle (`templates/resource/list.html.twig`, `src/Component/ResourceListComponent.php`, `tests/Functional/`). **Dépend de :** aucune. **Ouvert le** 2026-09-30, à la revue de BKL-380.

**Statut :** ✅ livré et mergé le 2026-09-30 — PR #141, squash `0cbd33c`. Le bloc `header_actions` de `templates/resource/list.html.twig` lit désormais l'état `ConditionalActionInterface` de chaque action d'en-tête, comme la liste inline : un export ou un import masqué par `visibleWhen(false)` n'est plus rendu, et un `disabledWhen(true)` est grisé.

### BKL-386 - [ux/P4] Le bouton « + » de création inline s'affiche sans test de permission et mène à un 403 dans la modale

**Constat relevé le 2026-09-30** à la revue de BKL-377 ; vérifié dans le code et les templates du bundle sur `origin/main`.

- `templates/components/FieldRow.html.twig:442` et `:463` rendent le bouton « + » (`lumine-inline-create#open`) dès que l'attribut `data-lumine-inline-create` est posé, c'est-à-dire dès que `RelationField::withAllowCreate()` l'est, sans aucun test de permission.
- Depuis BKL-377, `InlineCreateController::denyInlineCreateAccess()` refuse en 403 l'utilisateur sans le rôle de l'action de création ou dont la création est conditionnellement masquée : il voit donc le bouton, l'ouvre, et reçoit un 403 dans la modale au lieu de ne pas voir le bouton.

**Correctif attendu.** Ne poser l'attribut qu'à l'utilisateur autorisé à créer la resource cible, en réutilisant la même vérification que le contrôleur, côté construction du formulaire (`AdminController::buildEntityForm()` et `InlineCreateController::buildInlineCreateForm()`) plutôt que dans le template.

**Portée :** bundle (`templates/components/FieldRow.html.twig`, `src/Controller/AdminController.php`, `src/Controller/InlineCreateController.php`, `tests/Functional/`). **Dépend de :** aucune. **Ouvert le** 2026-09-30, à la revue de BKL-377.

**Statut :** ✅ livré et mergé le 2026-09-30 — PR #142, squash `e5483df`, DEC-048. Un service `InlineCreateAccess` porte la vérification que `InlineCreateController::denyInlineCreateAccess()` partage désormais avec les formulaires, et les trois sites de construction de formulaire (`AdminController::buildEntityForm()`, `InlineCreateController::buildInlineCreateForm()` et `buildModalActionForm()`) ne posent l'attribut `data-lumine-inline-create` qu'à l'utilisateur autorisé à créer la resource cible. Reliquat relevé à la revue : BKL-391.

### BKL-387 - [bug/P4] `DataProviderRegistry::$dirty` n'est vidé que par `flush()` : une requête qui lève avant le flush le laisse à la requête suivante d'un runtime worker

**Constat relevé le 2026-09-30** à l'architecture de BKL-378 ; vérifié dans le code du bundle sur `origin/main`.

- `DataProviderRegistry::$dirty` (`src/DataProvider/DataProviderRegistry.php:23`) reçoit le provider à chaque `persist()` (`:49`) et `remove()` (`:56`), et n'est vidé que par `flush()` (`:77-78`).
- Si une requête appelle `persist()` ou `remove()` puis lève avant `flush()`, l'état reste sur le service partagé : sous un runtime worker (FrankenPHP, RoadRunner), la requête suivante du même worker flushe aussi ce provider, avec l'état en attente d'un provider tagué non-Doctrine. PHP-FPM n'est pas concerné.
- La classe n'implémente pas `ResetInterface` et ne porte aucun tag `kernel.reset` (voir BKL-378, qui a posé ce tag sur `NavigationResolver`).

**Correctif attendu.** Implémenter `ResetInterface` sur `DataProviderRegistry` (vider `$dirty`) et lui poser le tag `kernel.reset` dans `config/services.yaml`, avec un test fonctionnel `disableReboot()` à deux requêtes.

**Portée :** bundle (`src/DataProvider/DataProviderRegistry.php`, `config/services.yaml`, `tests/`). **Dépend de :** aucune. **Ouvert le** 2026-09-30, à l'architecture de BKL-378.

**Statut :** ✅ livré et mergé le 2026-09-30 — PR #138, squash `7024a97`. `DataProviderRegistry` implémente `ResetInterface` et vide `$dirty` entre deux requêtes d'un runtime worker. Le tag `kernel.reset` est posé dans `DataProviderRegistryPass` et non dans `config/services.yaml` comme le ticket le prévoyait.

### BKL-388 - [doc/P4 review-debt] Des exemples de la documentation typent encore un argument `EntityManagerInterface` que le bundle ne passe pas

**Constat relevé le 2026-09-30**, hors du périmètre de BKL-371 (dont la revue a corrigé `docs/actions.md`) ; vérifié dans le code et la documentation du bundle sur `origin/main`.

- `website/src/content/docs/extending.md:16` et `:32` montrent `findDataCollection(EntityManagerInterface $em)` et `findDataItem(EntityManagerInterface $em, int|string $id)` ; les signatures sont `findDataCollection()` et `findDataItem(int|string $id)` (`src/Resource/AbstractResource.php:274` et `:279`) : un développeur qui recopie l'exemple obtient une erreur de signature.
- Les exemples de handler de modale typent le troisième paramètre `EntityManagerInterface $em`, alors que `ModalAction` passe le `DataProviderInterface` (`src/Action/ModalAction.php:211`, `ModalSecondaryAction.php:51`) : `docs/resources.md:554`, `docs/security.md:306`, `ARCHITECTURE.md:812` et `ARCHITECTURE.en.md:812`.
- Relevés au passage, même défaut : l'exemple de handler d'`ImportAction` de `docs/actions.md:221` reçoit aussi le `DataProviderInterface` (`src/Service/ImportService.php:82`, `docs/public-api.md:252`), et `docs/relations.md:146` décrit `getRelatedEntityClass(EntityManagerInterface $em, object $parentEntity)` alors que la signature est `getRelatedEntityClass(ResourceMetadataInterface $metadata)` (`src/Relation/AbstractRelationManager.php:49`).

**Correctif attendu.** Corriger chaque exemple et chaque signature ci-dessus ; ajouter au garde-fou documentaire existant, ou à une passe unique, une vérification qu'aucun exemple ne type un argument que le bundle ne passe pas.

**Portée :** bundle docs (`website/src/content/docs/extending.md`, `docs/resources.md`, `docs/security.md`, `docs/actions.md`, `docs/relations.md`, `ARCHITECTURE.md`, `ARCHITECTURE.en.md`). **Dépend de :** aucune. **Ouvert le** 2026-09-30, hors périmètre de BKL-371.

**Statut :** ✅ livré et mergé le 2026-09-30 — PR #139, squash `2066fc2`. Le ticket sous-comptait : le correctif touche aussi le callable de badge, le handler d'`ImportAction`, `ARCHITECTURE.md` et `ARCHITECTURE.en.md` (arbre, flux de liste et de création) et `docs/filters.md`, en plus des fichiers listés. Un nouveau garde-fou, `DocumentedCallableSignaturesTest`, vérifie ces signatures contre la réflexion dans `docs/`, la copie du site et les documents racine.

### BKL-389 - [ux/P4] Les relation managers ne masquent aucune action dont `visibleWhen()`/`disabledWhen()` refuse : les boutons restent rendus

**Constat relevé le 2026-09-30** à la revue de BKL-384 ; vérifié dans les templates du bundle sur `origin/main`.

- `templates/relation/list.html.twig` (~:41, :66 et :69) et les panneaux de relation embarqués de `templates/resource/show.html.twig` (~:304, :325 et :328) et de `templates/resource/edit.html.twig` (~:214, :235 et :238) ne testent que `actions.has(...)` avant de rendre les boutons de création, d'édition et de suppression.
- Depuis BKL-384, les requêtes directes répondent 403 quand `visibleWhen()` ou `disabledWhen()` refuse ; l'utilisateur voit pourtant le bouton, l'ouvre et reçoit un 403.

**Correctif attendu.** Évaluer l'état visible/désactivé de chaque action comme `ResourceListComponent::getPageActionStates()` le fait pour les actions de liste : edit et delete avec l'enregistrement de la ligne, create avec `null`.

**Portée :** bundle (les trois gabarits ci-dessus, `tests/Functional/`, et la phrase de `docs/relations.md` à retirer). **Dépend de :** aucune. **Ouvert le** 2026-09-30, à la revue de BKL-384.

**Statut :** ✅ livré et mergé le 2026-09-30 — PR #146, squash `c3b3f35`. Un `AdminController::buildRelationActionStates()` privé, qui réutilise `isConditionalActionAvailable()`, alimente la page de liste d'un relation manager et les panneaux de relation des pages show et edit du parent par la variable `actionStates` (`relationManagers[].actionStates` sur show et edit), `actions` étant conservée : un contrôle n'est rendu que si la garde de sa route le laisserait passer. La portée dépasse celle du ticket : `requireRole()` et `LUMINE_ADMIN_EDIT` sur le parent sont aussi appliqués, car ils causaient le même 403 au clic. Une création désactivée par `disabledWhen()` est grisée (`aria-disabled`, sans `href`) ; une édition ou une suppression désactivée n'est pas rendue, comme dans la liste de la resource. Sur la page d'édition, les états ne sont calculés que sur les chemins de rendu, non sur une sauvegarde qui redirige. Changement de comportement consigné au `CHANGELOG` ; `docs/relations.md` et `docs/security.md` mis à jour ; 34 nouveaux tests fonctionnels.

### BKL-390 - [doc/P4] `docs/internal/maintainer-audit.md` affirme encore que `findDataCollection()` exige l'alias `e`

**Constat relevé le 2026-09-30** à la revue du delta de BKL-388 ; vérifié dans le code du bundle sur `origin/main`.

- `docs/internal/maintainer-audit.md:106` dit que `findDataCollection()` exige l'alias `e` et que le code de liste, de recherche, de tri et de filtre le suppose. C'est faux : l'alias racine est détecté (`AbstractResource::resolveRootAlias()`, `ResourceListComponent`).

**Correctif attendu.** Corriger la phrase. Le sujet du ticket étant une assertion fausse, le texte de remplacement est le risque : re-mesurer les autres affirmations de ce document interne avant de l'éditer.

**Portée :** bundle docs (`docs/internal/maintainer-audit.md`). **Dépend de :** aucune. **Ouvert le** 2026-09-30, à la revue du delta de BKL-388.

**Statut :** ✅ livré et mergé le 2026-09-30 — PR #144, squash `42ccfe5`. `docs/internal/maintainer-audit.md` n'affirme plus que l'alias `e` est requis : l'alias racine est détecté par `AbstractResource::resolveRootAlias()`. Les affirmations voisines ont été re-mesurées et quatre autres corrigées : l'identifiant composite n'est pris en charge ni par la liste, ni par l'export, ni par les pages d'enregistrement (et non « partiellement traité par `findDataItem()` ») ; le comptage est `COUNT(<alias racine>)`, résolu par Doctrine sur le premier champ d'identifiant ; les routes `{id}` sont `[^/]+` et non `\d+` (la puce `\d+` de la priorité moyenne est retirée), mais un objet identifiant tel qu'un `Uuid` est refusé par `getEntityIdentifier()`, voir BKL-393 ; l'échappement du `LIKE` dépend de la plateforme, sans clause `ESCAPE`, voir BKL-394 ; `softDelete()` et `restore()` réfléchissent la classe d'exécution, contrairement à `isEntityDeleted()`, voir BKL-392. Les autres affirmations périmées de ce document sont BKL-396.

### BKL-391 - [test/P4 review-debt] La branche de `InlineCreateAccess::denialReason()` qui refuse sur un rôle de `canCreate()` que l'utilisateur n'a pas n'est jamais atteinte par la matrice fonctionnelle

**Constat relevé le 2026-09-30** à la revue du delta de BKL-386 ; vérifié dans le code et les tests du bundle sur `origin/main`.

- La branche de `InlineCreateAccess::denialReason()` qui refuse quand `canCreate()` renvoie une chaîne de rôle que l'utilisateur n'a pas (`src/Security/InlineCreateAccess.php` ~:51-53) n'est jamais atteinte par la matrice fonctionnelle.
- La ligne « canCreate role string without the role » de `tests/Functional/InlineCreateButtonTest.php` est refusée plus tôt, par le votant : `ResourcePermissionVoter` résout la chaîne de rôle de `canCreate()`.
- Supprimer la branche garde la suite verte ; un votant personnalisé qui accorderait `Create` afficherait alors le « + » à un utilisateur sans le rôle.

**Correctif attendu.** Un test unitaire dans `tests/Unit/Security/InlineCreateAccessTest.php` qui simule `Security` (accorde `LUMINE_ADMIN_CREATE`, refuse le rôle) avec une `AbstractResource` anonyme dont `canCreate()` renvoie ce rôle ; renommer la ligne trompeuse de la matrice fonctionnelle.

**Portée :** bundle (`tests/Unit/Security/InlineCreateAccessTest.php`, `tests/Functional/InlineCreateButtonTest.php`). **Dépend de :** aucune. **Ouvert le** 2026-09-30, à la revue du delta de BKL-386.

**Statut :** ✅ livré et mergé le 2026-09-30 — PR #145, squash `7922636`. Deux tests unitaires de `tests/Unit/Security/InlineCreateAccessTest.php` épinglent la branche de rôle de `canCreate()` : la raison exacte, les attributs d'`isGranted()` enregistrés et un jumeau positif ; ils sont prouvés rouges en supprimant la branche, puis en retirant son `!`. La ligne fonctionnelle devient « voter denies: canCreate role string without the role ». La revue a relevé BKL-395.

### BKL-392 - [bug/P4] `AbstractResource::softDelete()` et `restore()` réfléchissent la classe d'exécution : un proxy Doctrine ne voit pas un `deletedAt` privé du parent

**Constat relevé le 2026-09-30** à la revue de BKL-390 ; vérifié en lisant le code du bundle sur `origin/main` et par une sonde PHP de la sémantique de la réflexion, sans reproduction de bout en bout.

- `softDelete()` et `restore()` réfléchissent la classe d'exécution de l'entité (`new \ReflectionClass($entity)`), alors que `isEntityDeleted()` réfléchit `getEntityClass()`, sûr face aux proxies depuis BKL-370.
- Avec le repli sur `deletedAt` (entité sans `SoftDeletableInterface`) et un `deletedAt` **privé**, un proxy Doctrine (proxy classique de l'ORM 2, sous-classe lazy-ghost de l'ORM 3) ne voit pas la propriété privée du parent : `ReflectionException`.
- Chemin plausible : une suppression groupée sur une entité auto-référencée, où `findDataItem()` renvoie un proxy enregistré par une ligne précédente.

**Correctif attendu.** Réfléchir `getEntityClass()`, comme `isEntityDeleted()`. Un test de non-régression, prouvé sur la cellule Dagger Symfony 6.4/ORM ^2.17.

**Portée :** bundle (`src/Resource/AbstractResource.php`, `tests/`). **Dépend de :** aucune. **Ouvert le** 2026-09-30, à la revue de BKL-390.

**Statut :** ✅ livré et mergé le 2026-10-01 — PR #151, squash `3f877ae`. `softDelete()` et `restore()` passent par un helper privé qui réfléchit `getEntityClass()` ; il charge aussi un proxy Doctrine non initialisé avant l'écriture, car sur la cellule ORM 2 l'écriture sur un proxy non initialisé était perdue : l'UnitOfWork ignore les objets non initialisés. **Changement de comportement :** un `SELECT` de plus dans ce cas, et un proxy dont la ligne n'existe plus lève `EntityNotFoundException`. Tests fonctionnels prouvés sur les cellules ORM 2 (Symfony 6.4/PHP 8.3/ORM ^2.17) et ORM 3 lazy-ghost (Symfony 6.4/PHP 8.3/ORM ^3.0), 0 test ignoré ; ils s'ignorent sur Compose, dont les objets paresseux sont natifs.

### BKL-393 - [bug/P4] `AbstractResource::getEntityIdentifier()` renvoie `getId()` sans conversion : un identifiant `Uuid`/`Ulid` lève une `TypeError`

**Constat relevé le 2026-09-30** à la revue de BKL-390 ; vérifié en lisant le code du bundle sur `origin/main`, avec une sonde de même forme.

- `getEntityIdentifier()` est typé `string|int` et renvoie `getId()` sans le convertir : une entité dont `getId()` renvoie un objet `Uuid` ou `Ulid` de Symfony provoque une `TypeError` sur show, edit, l'autocomplétion, le journal d'audit et le précédent/suivant.
- Les routes `{id}` (`[^/]+`) acceptent pourtant sa forme chaîne, et rien dans `src/` ne convertit une valeur Uid.

**Correctif attendu.** À trancher dans le ticket : convertir un identifiant `Stringable`, ou documenter que seuls les identifiants scalaires sont pris en charge.

**Portée :** bundle (`src/Resource/AbstractResource.php`, `docs/`, `tests/`). **Dépend de :** aucune. **Ouvert le** 2026-09-30, à la revue de BKL-390.

**Statut :** ✅ livré et mergé le 2026-10-01 — PR #149, squash `60eb3cf`. Arbitrage tranché par l'utilisateur : convertir. `getEntityIdentifier()` renvoie `(string) $id` pour un identifiant `\Stringable` (`Uuid`, `Ulid`) ; `int` et `string` sont inchangés, la signature aussi, et le bundle ne dépend pas de `symfony/uid`. DEC-050. `docs/resources.md`, `docs/public-api.md`, `docs/configuration.md` et la copie du site mis à jour.

### BKL-394 - [bug/P4] La recherche de liste ne pose aucune clause `ESCAPE` : l'échappement de `LikePattern` ne tient que là où le défaut est l'antislash

**Constat relevé le 2026-09-30** à la revue de BKL-390 ; vérifié dans le code du bundle sur `origin/main`, et par une sonde du relecteur avec sqlite3.

- La recherche de liste construit `LOWER(alias.field) LIKE LOWER(:q)` sans clause `ESCAPE` ; le bundle n'en pose jamais.
- L'échappement fait par `LikePattern::contains()` ne tient donc que sur les plateformes dont l'échappement par défaut est l'antislash (PostgreSQL, MySQL). Sur SQLite et SQL Server, une recherche contenant `%`, `_` ou `\` ne trouve rien.

**Correctif attendu.** Poser un `ESCAPE` explicite dans chaque `LIKE` construit à partir de `LikePattern` : recherche de liste, recherche globale, autocomplétion, en listant les sites d'appel par `grep`.

**Portée :** bundle (`src/`, là où `LikePattern` est appelé, et `tests/`). **Dépend de :** aucune. **Ouvert le** 2026-09-30, à la revue de BKL-390.

**Statut :** ✅ livré et mergé le 2026-10-01 — PR #150, squash `f36ab71`. `LikePattern` échappe désormais par `!` (`%`, `_` et `!` ; l'antislash devient littéral) et expose `LikePattern::ESCAPE_CLAUSE` (`ESCAPE '!'`), ajouté aux cinq fragments `LIKE` : recherche de liste, autocomplétion, recherche globale, `Contains`/`NotContains` et `StartsWith`/`EndsWith` de `DoctrineDataQuery`. Preuve sur SQLite en mémoire (`DoctrineDataQuerySqliteLikeTest`) et sur la cellule ORM 2. Limite documentée : la classe `[...]` de SQL Server n'est pas échappée. DEC-051.

### BKL-395 - [review-debt/P4] `InlineCreateAccess::denialReason()` contrôle le rôle de `canCreate()`, la page de création ne le fait pas

**Constat relevé le 2026-09-30** à la revue de BKL-391 ; vérifié dans le code du bundle sur `origin/main`.

- `InlineCreateAccess::denialReason()` contrôle lui-même une chaîne de rôle renvoyée par `canCreate()` (branche épinglée par BKL-391), alors que la page de création (`AdminController::denyUnauthorizedAction()` / `isCreateActionGranted()`) n'a pas cette étape et ne s'appuie que sur le votant.
- Avec un votant personnalisé qui accorde `LUMINE_ADMIN_CREATE` sur une resource dont `canCreate()` renvoie un rôle, un utilisateur sans ce rôle peut ouvrir `/new` et créer, alors que le « + » inline est masqué et que `/admin/inline-create/{slug}` répond 403.
- C'est contraire à la docblock d'`InlineCreateAccess` et à DEC-048 (« les vérifications sont celles de la page de création, dans le même ordre »). Rien ne fuit aujourd'hui : le chemin inline est le plus strict.

**Arbitrage requis.** Ajouter l'étape à la page de création (et à ses pages sœurs), ou la retirer d'`InlineCreateAccess` (et les tests de BKL-391 avec elle).

**Portée :** bundle (`src/Controller/AdminController.php`, `src/Security/InlineCreateAccess.php`, `tests/`). **Dépend de :** aucune. **Ouvert le** 2026-09-30, à la revue de BKL-391.

**Statut :** ✅ livré et mergé le 2026-10-01 — PR #148, squash `67d364d`. Arbitrage tranché par l'utilisateur le 2026-10-01 : retirer l'étape plutôt que l'ajouter à la page de création. `InlineCreateAccess::denialReason()` n'évalue plus `canCreate()` lui-même : les deux branches (`false` et chaîne de rôle) sont retirées, la seconde à la demande de l'utilisateur, la première par l'architecte pour la même divergence. Le votant (`ResourcePermissionVoter` par défaut, ou un votant d'application) est le seul juge, comme sur la page de création. Avec le votant par défaut, ni le statut ni le message ne changent, les branches retirées étant inatteignables. **Changement de comportement :** un votant d'application qui accorde `LUMINE_ADMIN_CREATE` ouvre désormais aussi le dialogue inline et affiche le « + ». DEC-049. Les deux tests unitaires de BKL-391 qui épinglaient la branche sont remplacés ; nouvelles fixtures `VoterGrantedCreateTagResource`/`VoterGrantedCreateTagVoter`.

### BKL-396 - [doc/P4] D'autres affirmations périmées de `docs/internal/maintainer-audit.md`, laissées hors du périmètre de BKL-390

**Constat relevé le 2026-09-30** à l'architecture de BKL-390 ; vérifié dans le code et le dépôt sur `origin/main`.

- `bin/agent-check` est décrit comme vide : il ne l'est pas.
- La matrice CI est décrite comme Symfony 6.4/7.0/7.1 sur PHP 8.3 : voir `.dagger/src/matrix-versions.json`.
- « `GlobalSearchComponent` ne valide pas les champs » est faux : il lève une `InvalidArgumentException` sur un champ invalide.
- « `ResourceRegistry` écrase silencieusement les slugs en double » est faux : il lève une `\LogicException`.
- Le nombre de fichiers de test.

**Correctif attendu.** Un ticket d'exactitude : re-mesurer chaque affirmation du document avant de l'éditer, le texte de remplacement étant le risque.

**Portée :** bundle docs (`docs/internal/maintainer-audit.md`). **Dépend de :** aucune. **Ouvert le** 2026-09-30, à l'architecture de BKL-390.

**Statut :** ✅ livré et mergé le 2026-10-01 — PR #152, squash `8468b31`. `docs/internal/maintainer-audit.md` est re-mesuré phrase par phrase au commit `ce6ac4e` : environ trente affirmations périmées sont corrigées au-delà des cinq du ticket (`bin/agent-check`, matrice CI renvoyée à `.dagger/src/matrix-versions.json`, PHPStan, démo, 20 locales, Alpine, slugs en double, champs de recherche globale, fabriques, 276 fichiers PHPUnit et 36 Vitest avec la commande). Les phrases sur l'échappement du `LIKE`, la réflexion du soft delete et l'identifiant `Stringable` décrivent l'état corrigé par BKL-394, BKL-392 et BKL-393. Les écarts relevés hors du document sont BKL-397 à BKL-401.

### BKL-397 - [doc/P3] Les pages publiques annoncent une pile et une compatibilité périmées

**Constat relevé le 2026-10-01** à la revue et à l'architecture de BKL-396 ; vérifié dans le dépôt sur `origin/main`.

- `README.md:5` (badge) et `README.md:193` annoncent « Symfony 6.4 | 7.x », alors que `composer.json` exige `^6.4|^7.0|^8.0`.
- `README.md:181` annonce « EN + FR translations bundled », alors que `translations/` livre 20 fichiers.
- `website/src/content/docs/index.mdx:6` (accroche) et `website/src/content/docs/fields.md:217` (`CollectionField`) citent encore Alpine.js, retiré (BKL-005, DEC-006).

**Correctif attendu.** Aligner ces phrases sur `composer.json`, `translations/` et l'absence d'Alpine. Ticket d'exactitude : re-mesurer chaque affirmation avant de l'éditer, le texte de remplacement étant le risque.

**Portée :** bundle docs (`README.md`, `website/src/content/docs/index.mdx`, `website/src/content/docs/fields.md`). **Dépend de :** aucune. **Ouvert le** 2026-10-01, à la revue et à l'architecture de BKL-396.

**Statut :** ✅ livré et mergé le 2026-10-02 — PR #156, squash `407b262`. Le badge et les prérequis de `README.md`, `docs/configuration.md` et la page de démarrage du site annoncent Symfony 6.4 | 7.x | 8.x ; Doctrine ORM est marqué optionnel (il n'est que dans `require-dev` et `suggest`, 2.17 étant le plancher testé) dans `docs/configuration.md`, la page de démarrage du site et les lignes de pile des `ARCHITECTURE*.md` ; la ligne i18n du `README.md` annonce 20 locales dont l'arabe de droite à gauche ; l'accroche du site et le crédit de `CollectionField` citent Stimulus au lieu d'Alpine.js. Au-delà du ticket, trouvés à la revue : `website/src/content/docs/getting-started.mdx:11-12`, `docs/configuration.md:13` et `:497`, et `ARCHITECTURE*.md:4`.

### BKL-398 - [doc/P4] `docs/configuration.md` affirme qu'aucune locale livrée n'est de droite à gauche, or `ar` est livrée

**Constat relevé le 2026-10-01** à l'architecture de BKL-396 ; vérifié dans le dépôt sur `origin/main`.

- `docs/configuration.md:195` affirme « None of the shipped locales are right-to-left ».
- `translations/LumineAdminBundle.ar.yaml` est livré, et `ar` figure dans la valeur par défaut de `rtl_locales` (`docs/configuration.md:76` et `:201`).

**Correctif attendu.** Corriger la phrase, et sa copie du site si elle existe.

**Portée :** bundle docs (`docs/configuration.md`, copie du site éventuelle). **Dépend de :** aucune. **Ouvert le** 2026-10-01, à l'architecture de BKL-396.

**Statut :** ✅ livré et mergé le 2026-10-01 — PR #154, squash `9d31d77`. `docs/configuration.md` dit que `ar` est la seule locale livrée de droite à gauche (la choisir dans le sélecteur rend `dir="rtl"`, `he`, `fa` et `ur` demandant un catalogue fourni) ; son tableau « Locales shipped with the bundle » liste les 20 catalogues au lieu de 8 ; `AdminLocaleListener` n'est plus présenté comme un moyen d'activer une locale hors de `lumine_admin.locales`, ici comme dans `docs/rtl.md` ; l'exemple de « Contributing a locale » utilise `sv` au lieu de `ja`, qui est livrée.

### BKL-399 - [doc/P4] `ImportAction::withColumnMapping()` et `AbstractResource::getFilterLayout()` ne figurent dans aucune page de référence

**Constat relevé le 2026-10-01** à l'architecture de BKL-396 ; vérifié dans le dépôt sur `origin/main`.

- `ImportAction::withColumnMapping()` (`src/Action/ImportAction.php:59`) n'apparaît dans aucune page de référence de `docs/`, ni sur le site ; seul `docs/internal/maintainer-audit.md` la mentionne.
- `AbstractResource::getFilterLayout()` et `FilterLayout` (`src/Resource/AbstractResource.php:188`) n'apparaissent dans aucun fichier de `docs/`, de `website/src/content/docs/` ni dans `README.md`.

**Correctif attendu.** Les documenter (`docs/actions.md`, `docs/filters.md` ou `docs/resources.md`, et la copie du site) et vérifier leur statut dans `docs/public-api.md`.

**Portée :** bundle docs (`docs/`, `website/src/content/docs/`). **Dépend de :** aucune. **Ouvert le** 2026-10-01, à l'architecture de BKL-396.

**Statut :** ✅ livré et mergé le 2026-10-01 — PR #155, squash `73a2ca1`. `docs/actions.md` gagne « Mapping columns by CSV header » (priorité sur `withColumns()`, correspondance exacte de l'en-tête y compris avec un BOM UTF-8, en-têtes ignorés ou absents, lignes courtes, clés en double, indication) ; `docs/filters.md` gagne « Filter Layout » (`Inline` par défaut, `CollapsiblePanel`, `AboveContent`), lié depuis `docs/resources.md` et recopié sur la page des champs du site ; `docs/public-api.md` classe `getFilterLayout()`, `FilterLayout` (noms des cas et défaut `Inline`, pas les valeurs de stockage ni le balisage) et le mapping de colonnes comme stables, par décision de l'orchestrateur (précédent de BKL-364 et BKL-342) ; les arborescences `ARCHITECTURE*.md` nomment les vrais cas de `FilterLayout`. Les écarts relevés à l'architecture et à la revue sont BKL-402 à BKL-406.

### BKL-400 - [doc/P4] `RELEASE_CHECKLIST.md` renvoie à un `AGENTS.md` absent du dépôt

**Constat relevé le 2026-10-01** à l'architecture de BKL-396 ; vérifié dans le dépôt sur `origin/main`.

- `RELEASE_CHECKLIST.md:5` demande d'exécuter les commandes PHP, Composer, Symfony et PHPUnit via Docker « conformément à `AGENTS.md` », et ce fichier n'existe pas dans le dépôt.

**Correctif attendu.** Pointer vers le fichier qui porte réellement les règles Docker (`CONTRIBUTING.md` ou `CLAUDE.md`), à vérifier avant d'éditer.

**Portée :** bundle docs (`RELEASE_CHECKLIST.md`). **Dépend de :** aucune. **Ouvert le** 2026-10-01, à l'architecture de BKL-396.

**Statut :** ✅ livré et mergé le 2026-10-02 — PR #157, squash `aabd3de`. Décision de l'utilisateur le 2026-10-01 : renvoyer à `CONTRIBUTING.md`. `RELEASE_CHECKLIST.md:5` renvoie à `CONTRIBUTING.md#requirements` ; deux autres références pendantes sont corrigées (`.codex/roadmap.md` devient un contrôle conditionnel des instructions d'agent versionnées, renvoyant à `ROADMAP.md`, et `app/composer.json` devient le `composer.json` du dépôt `lumine-admin-app`), et `ROADMAP.md:30` est aligné.

### BKL-401 - [doc/P4] Les exemples de fragment `LIKE` de la documentation ne correspondent pas au SQL généré

**Constat relevé le 2026-10-01** à l'architecture de BKL-394 ; vérifié dans le dépôt sur `origin/main`.

- `docs/fields.md:812` et `website/src/content/docs/fields.md:282` écrivent `WHERE e.field LIKE :val`, alors que le bundle génère `LOWER(<champ>) LIKE LOWER(:<param>) ESCAPE '!'` depuis BKL-394.
- `docs/filters.md:76` montre le paramètre `:filter_name`, alors que son vrai nom est `criteria_<hash>_<n>`.

**Correctif attendu.** Aligner les exemples sur `DoctrineDataQuery`, ou les marquer comme schématiques.

**Portée :** bundle docs (`docs/fields.md`, `docs/filters.md`, `website/src/content/docs/fields.md`). **Dépend de :** aucune. **Ouvert le** 2026-10-01, à l'architecture de BKL-394.

**Statut :** ✅ livré et mergé le 2026-10-02 — PR #158, squash `4a162f8`. `docs/fields.md` et le site montrent `LOWER(e.field) LIKE LOWER(:param) ESCAPE '!'` (correspondance « contient », `%`, `_` et `!` échappés) ; `docs/filters.md` montre `:criteria_<hash>_<n>` et explique le nom généré ainsi que la réécriture de l'alias `e`.

### BKL-402 - [bug/P3] `ImportService` ne retire pas le BOM UTF-8 que l'export CSV du bundle écrit : avec `withColumnMapping()`, la première colonne mappée ne correspond jamais

**Constat relevé le 2026-10-02** à la revue de BKL-399 ; vérifié dans le code du bundle sur `origin/main`, et prouvé par un script jetable lancé dans la stack (fichier préfixé du BOM : le handler reçoit `{"email":"a@x"}`, `name` absent).

- `src/Service/ExportService.php:30` écrit `"\xEF\xBB\xBF"` avant la ligne d'en-tête.
- `src/Service/ImportService.php:66` lit l'en-tête par `fgetcsv` sans retirer ce BOM, et `:161` compare par `isset($columnMapping[$header])`, une correspondance exacte : le premier en-tête vaut `"\u{FEFF}Nom"`, la clé mappée est absente de chaque `$row`, silencieusement.
- Excel, en « CSV UTF-8 », écrit aussi ce BOM. Le mode positionnel (`withColumns()`) n'est pas touché : la ligne d'en-tête y est ignorée.
- `docs/actions.md:299` (section « Mapping columns by CSV header ») décrit ce comportement comme acquis (« is not stripped »).

**Correctif attendu.** Retirer un BOM UTF-8 en tête du premier en-tête à l'import ; un test aller-retour export → import avec mapping ; mettre à jour la phrase « is not stripped » de `docs/actions.md` et ajouter une entrée au `CHANGELOG`.

**Portée :** bundle (`src/Service/ImportService.php`, `tests/`, `docs/actions.md`). **Dépend de :** aucune. **Ouvert le** 2026-10-02, à la revue de BKL-399.

### BKL-403 - [review-debt/P4] La docblock de `ImportAction::withColumnMapping()` promet un « auto mapping » que `ImportService` refuse ; la branche Auto de `buildRowResolver()` est morte

**Constat relevé le 2026-10-02** à l'architecture de BKL-399 ; vérifié dans le code du bundle sur `origin/main`.

- `src/Action/ImportAction.php:54-56` : « When omitted, headers are passed as-is (auto mapping) ».
- `src/Service/ImportService.php:37` rejette `$columns === [] && $columnMapping === []` (`import.error.invalid_configuration`) avant d'atteindre la branche « 3. Auto » de `buildRowResolver()` (`:147` pour sa docblock, `:183` pour le code) : sans colonnes ni mapping, l'import n'a jamais lieu.
- `translations/LumineAdminBundle.en.yaml:177` dit « (missing columns or handler) » alors qu'un mapping seul suffit.

**Correctif attendu.** **Arbitrage** : supprimer la branche morte et corriger la docblock, ou rendre l'auto mapping atteignable (changement de comportement public). Dans les deux cas, aligner le message d'erreur dans les 20 catalogues.

**Portée :** bundle (`src/Action/ImportAction.php`, `src/Service/ImportService.php`, `translations/`). **Dépend de :** aucune. **Ouvert le** 2026-10-02, à l'architecture de BKL-399.

### BKL-404 - [doc/P4] `ImportAction::withSeparator()`, `withDryRun()` et `getChunkSize()` ne sont documentés nulle part, et le site n'a aucune page d'import

**Constat relevé le 2026-10-02** à l'architecture de BKL-399 ; vérifié dans le dépôt sur `origin/main`.

- `withSeparator()` (`src/Action/ImportAction.php:48`), `withDryRun()` (`:65`) et `getChunkSize()` (`:81`) ne figurent ni dans `docs/` ni dans `website/src/content/docs/` ni dans `README.md` : `grep -rn 'withSeparator\|withDryRun' docs website/src/content/docs README.md` ne trouve rien hors `docs/internal`. Seul `withChunkSize()` est documenté (`docs/actions.md:220`, `:245`).
- Le site n'a aucune page d'import : `website/src/content/docs/` ne contient que `export.md`.

**Correctif attendu.** Les documenter dans `docs/actions.md` (section `ImportAction`) ; décider si le site doit avoir une page d'import.

**Portée :** bundle docs (`docs/actions.md`, site éventuel). **Dépend de :** aucune. **Ouvert le** 2026-10-02, à l'architecture de BKL-399.

### BKL-405 - [doc/P4] `docs/public-api.md` ne classe pas `TernaryFilter`, pourtant documenté dans `docs/filters.md`

**Constat relevé le 2026-10-02** à l'architecture de BKL-399 ; vérifié dans le dépôt sur `origin/main`.

- La liste des classes de filtres stables (`docs/public-api.md:113-119`) cite `TextFilter`, `BooleanFilter`, `DateRangeFilter`, `NumberRangeFilter`, `EntityFilter`, `SelectFilter` et `QueryBuilderFilter`, pas `TernaryFilter`.
- `src/Filter/TernaryFilter.php` existe, et `docs/filters.md:96-109` le documente et le recommande quand les libellés « Yes » / « No » ne conviennent pas.

**Correctif attendu.** Le classer (stable, comme ses voisins) ou le déclarer interne.

**Portée :** bundle docs (`docs/public-api.md`). **Dépend de :** aucune. **Ouvert le** 2026-10-02, à l'architecture de BKL-399.

### BKL-406 - [doc/P4] Les arborescences `ARCHITECTURE.md` et `ARCHITECTURE.en.md` décrivent encore `FilterInterface` par `applyTo(QueryBuilder, …)` et `ImportAction` sans le mapping

**Constat relevé le 2026-10-02** à l'architecture et au développement de BKL-399 ; vérifié dans le dépôt sur `origin/main`.

- `ARCHITECTURE.md` et `ARCHITECTURE.en.md` écrivent « `applyTo(QueryBuilder, value): void` » (`:135`) et « `applyTo(QueryBuilder $qb, mixed $value, string $alias): void` » (`:404`), alors que `src/Filter/FilterInterface.php:17` déclare `apply(DataQueryInterface $query, mixed $value): void`.
- Les mêmes fichiers (`:163`) décrivent `ImportAction` par « `withColumns([…]) + withHandler(callable)` », sans `withColumnMapping()`.

**Correctif attendu.** Aligner les deux fichiers ; ticket d'exactitude : re-mesurer tout le bloc avant de l'éditer, le texte de remplacement étant le risque.

**Portée :** bundle docs (`ARCHITECTURE.md`, `ARCHITECTURE.en.md`). **Dépend de :** aucune. **Ouvert le** 2026-10-02, à l'architecture et au développement de BKL-399.

### BKL-407 - [bug/P3] Un filtre sur un chemin pointé est ignoré sans erreur quand son premier segment n'est pas une association, et un chemin à deux relations produit un DQL invalide

**Constat relevé le 2026-10-02** à la revue de BKL-401 ; vérifié par lecture du code sur `origin/main` (`1674bb6`), **pas encore reproduit par un test**.

- `AbstractResource::buildFilteredQueryBuilder()` (`src/Resource/AbstractResource.php:485-497`) découpe le champ d'un `AbstractFilter` contenant un point par `explode('.', $filterField, 2)`. Si le premier segment est une association de l'entité racine, le filtre est réécrit en `withAlias('rel_<relation>')->withField('<reste>')` après un `leftJoin` ; sinon, la boucle fait `continue`.
- **Premier segment qui n'est pas une association** : le filtre est sauté sans exception ni journal, alors que l'utilisateur a saisi une valeur et que la liste se présente comme filtrée. Cas visés : un champ d'embeddable (`address.city`, que DQL accepte tel quel sous la forme `e.address.city`) et une faute de frappe dans `withField()`, qui devrait échouer bruyamment.
- **Chemin à deux relations** (`author.company.name`) : `explode(..., 2)` donne `author` et `company.name`, et le filtre devient `rel_author.company.name`. DQL n'admet pas la navigation d'une association dans une expression de chemin sans jointure : la requête devrait lever une `QueryException` (à confirmer par le test).
- Seuls les chemins à une relation sont exercés aujourd'hui (`tests/Application/src/Admin/OrderResource.php:128` et `OrderByCustomerResource.php:34`, `withField('customer.name')`). `docs/filters.md:58` documente `withField()` sans dire si un chemin pointé est accepté.

**Correctif attendu.** Écrire d'abord deux tests rouges (embeddable ou champ inconnu ; chemin à deux relations), puis : appliquer un chemin d'embeddable sur l'alias racine ; lever une exception explicite pour un premier segment qui n'est ni une association ni un embeddable ; joindre chaque association du chemin (`rel_author`, puis une jointure sur `company`) ou refuser explicitement les chemins à plus d'une relation. Documenter la règle retenue dans `docs/filters.md` (`withField()`). Vérifier sur la cellule ORM 2 (`LOW_CELL_TEST`) comme sur la stack.

**Portée :** bundle (`src/Resource/AbstractResource.php`, tests, `docs/filters.md`, CHANGELOG). **Dépend de :** aucune. **Ouvert le** 2026-10-02, à la revue de BKL-401.
