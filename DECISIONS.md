# LumineAdminBundle Decisions

Derniere mise a jour : 2026-09-02

Ce fichier consigne les decisions mainteneur durables. Les taches issues de ces decisions vivent dans `BACKLOG.md`.

## Format

Chaque decision contient :

- statut : accepted, proposed, superseded;
- contexte;
- decision;
- consequences.

## DEC-001 - Utiliser `AbstractBundle` pour la configuration du bundle

Statut : accepted

Contexte : le bundle cible Symfony 6.4 et 7.x. `AbstractBundle` permet de centraliser `configure()`, `prependExtension()` et `loadExtension()` sans ajouter une arborescence `DependencyInjection/` prematuree.

Decision : conserver `Sensiolabs\LumineAdminBundle\LumineAdminBundle` comme point de configuration principal.

Consequences :

- configuration compacte et idiomatique Symfony moderne;
- pas de classe Extension separee pour l'instant;
- toute complexite future devra justifier une extraction.

## DEC-002 - Decouvrir les resources et dashboards par autoconfiguration

Statut : accepted

Contexte : les applications doivent pouvoir declarer des classes resource/dashboard avec autowire/autoconfigure.

Decision : tagger automatiquement `AbstractResource` avec `lumine_admin.resource` et `AbstractDashboard` avec `lumine_admin.dashboard`.

Consequences :

- DX simple pour l'application consommatrice;
- les registries restent le point central d'acces;
- duplicate slugs doivent echouer explicitement pour eviter les collisions silencieuses.

## DEC-003 - Utiliser un route loader service

Statut : accepted

Contexte : les routes admin dependent de `lumine_admin.route_prefix`.

Decision : generer les routes via `Sensiolabs\LumineAdminBundle\Routing\AdminRouteLoader`.

Consequences :

- configuration utilisateur minimale;
- route table doit rester documentee;
- les route names deviennent une API publique de fait.

## DEC-004 - Utiliser LiveComponent pour les listes reactives

Statut : accepted

Contexte : les listes ont besoin de recherche, filtres, tri, pagination et URL state sans construire une SPA.

Decision : utiliser `ResourceListComponent` avec LiveProps URL et `GlobalSearchComponent` pour la recherche globale.

Consequences :

- approche Symfony UX coherente;
- tests LiveComponent requis pour les comportements reactifs;
- les templates LiveComponent doivent rendre `{{ attributes }}` sur leur root element.

## DEC-005 - Utiliser Stimulus pour les comportements client locaux

Statut : accepted

Contexte : plusieurs interactions n'ont pas besoin d'aller-retour serveur : tabs, wizard, slug, tags, rich text, modal dialog, bulk selection, charts.

Decision : fournir des controllers Stimulus sous `assets/controllers`.

Consequences :

- comportement distribue avec le bundle;
- les controllers doivent nettoyer listeners/resources en `disconnect()`;
- les dependances JS importees doivent etre documentees.

## DEC-006 - Supprimer Alpine.js et migrer vers Stimulus

Statut : accepted (2026-06-08)

Contexte : `templates/layout.html.twig` utilise des attributs Alpine (`x-data`, `x-show`, `@click`) pour dark mode/sidebar/delete modal, tandis que le bundle fournit deja Stimulus. Alpine.js est philosophiquement incompatible avec Symfony UX : double paradigme (x-data vs data-controller), dependance non extensible pour les consommateurs du bundle, surface d'API incoherente.

Decision : supprimer completement Alpine.js. Migrer les comportements restants vers des controllers Stimulus dedies. Alpine.js ne sera pas declare comme dependance publique.

Comportements a migrer (US planifiees dans BACKLOG.md) :

- BKL-005-1 toasts flash (`flash_messages.html.twig`) — DONE (lumine-toast, commit sur feat/b5-01).
- BKL-005-2 modal de confirmation delete (`confirm_delete_modal.html.twig` + dispatchers edit/show/table) — lumine-confirm-modal.
- BKL-005-3 dark mode + sidebar mobile (`layout.html.twig`, `sidebar.html.twig`) — lumine-layout.
- BKL-005-4 section collapsible (`_section.html.twig`) — lumine-collapsible.

Consequences :

- `docs/assets.md` documente uniquement Stimulus comme couche JS comportementale;
- les consommateurs du bundle peuvent etendre ou surcharger les controllers Stimulus;
- suppression de la balise `<script src="..." defer>` Alpine dans `layout.html.twig` apres B5-04.

## DEC-007 - Les anciens backlogs deviennent historiques

Statut : accepted

Contexte : `BACKLOG.md`, `docs/internal/archive/BACKLOG-BUNDLE.md`, `docs/internal/archive/BACKLOG-DEMO.md` et `docs/internal/archive/Backlog.html` melangeaient historique, roadmap et etat courant, avec des contradictions.

Decision : utiliser les fichiers racine suivants comme sources courantes :

- `BACKLOG.md` pour les taches actionnables;
- `ROADMAP.md` pour les jalons;
- `DECISIONS.md` pour les decisions;
- `RELEASE_CHECKLIST.md` pour les gates release.

Consequences :

- les anciens fichiers doivent etre marques comme archives;
- les agents et contributeurs doivent lire les nouveaux fichiers avant implementation.

## DEC-008 - La demo app est un contrat d'integration

Statut : accepted

Contexte : l'app `app/` utilise la majorite des features avancees et sert deja de banc de test fonctionnel.

Decision : traiter la demo app comme reference d'integration maintenue, pas comme code jetable.

Consequences :

- les features majeures doivent etre montrees dans la demo quand c'est pertinent;
- les regressions demo doivent etre couvertes par tests ou checklist;
- les raccourcis pedagogiques doivent etre documentes.

## DEC-009 - L'API publique doit etre explicitement classee avant stabilisation

Statut : accepted

Contexte : `AbstractResource`, fields, filters, actions, dashboards, navigation, relation managers, route names et templates sont deja utilisables par les applications.

Decision : documenter ce qui est stable, extensible, experimental ou interne avant une release stabilisee.

Consequences :

- pas de promesse BC implicite sur des classes non classees;
- la documentation API devient bloquante pour release;
- les changements de signatures publiques doivent etre evalues comme BC breaks.

## DEC-010 - `findDataCollection()` utilise l'alias Doctrine `e`

Statut : accepted

Contexte : le tri, la recherche, les filtres, le count et l'export superposent leur logique sur le `QueryBuilder` retourne par la resource.

Decision : `findDataCollection()` doit retourner un `QueryBuilder` dont l'alias racine exploitable est `e`.

Consequences :

- API simple et previsible;
- obligation fragile si elle n'est pas documentee;
- des tests doivent couvrir le cas d'une resource custom.

## DEC-011 - Les IDs string/UUID ne sont pas encore supportes par les routes generees

Statut : proposed

Contexte : `findDataItem()` accepte `int|string`, mais les routes show/edit/delete/restore/relation/modal imposent actuellement `\d+`.

Decision proposee : documenter la limite numerique pour la prochaine release, ou ouvrir explicitement les requirements aux IDs string avec tests.

Consequences :

- tant que non tranche, la promesse d'API sur les IDs est ambigue;
- le choix impacte routes, tests, docs et compatibilite.

## DEC-012 - XLSX export reste optionnel

Statut : accepted

Contexte : le code detecte `PhpOffice\PhpSpreadsheet\Spreadsheet` a runtime et expose `lumine_xlsx_available`.

Decision : conserver XLSX comme fonctionnalite optionnelle, avec `phpoffice/phpspreadsheet` declare en `suggest` et documente.

Consequences :

- le bundle reste plus leger par defaut;
- l'UI doit masquer ou refuser proprement XLSX si la dependance manque;
- tests requis pour le comportement sans dependance.

## DEC-013 - L'autorisation export reutilise `canShow()`

Statut : accepted

Contexte : l'export reutilise actuellement `canShow()` comme permission resource-level.

Decision : documenter `canShow()` comme permission de lecture resource-level reutilisee par l'export pour la prochaine release courte. Evaluer un hook dedie `canExport()` seulement si un besoin concret apparait.

Consequences :

- `docs/security.md`, `docs/resources.md` et `docs/actions.md` documentent cette equivalence;
- les tests d'autorisation export doivent rester couverts;
- les applications qui doivent filtrer des lignes exportees par utilisateur doivent le faire dans `findDataCollection()` ou dans une restriction Doctrine.

## DEC-014 - Les modal actions ont une autorisation autonome

Statut : accepted

Contexte : les modal actions ont leur propre role requis, mais ne reutilisent pas automatiquement les hooks record-level.

Decision : traiter les modal actions comme permissions autonomes tant qu'une API d'intention n'existe pas.

Consequences :

- `docs/security.md`, `docs/resources.md` et `docs/actions.md` doivent rester explicites sur l'absence d'appel automatique a `canEditRecord()` ou aux autres hooks record-level CRUD;
- les utilisateurs doivent proteger chaque modal action sensible par role, logique dans le handler ou methode de domaine;
- une API future pourra introduire des modal actions `read`/`write`/`delete`.

## DEC-015 - Supporter Doctrine ORM 2.17+ et 3.x pour l'adoption Symfony 6.4

Statut : accepted

Contexte : Symfony 6.4 est encore largement utilise dans des applications existantes, dont beaucoup sont restees sur Doctrine ORM 2. Le bundle doit viser l'adoption large Symfony 6.4, pas seulement les applications Symfony 6.4 deja migrees vers ORM 3.

Decision : declarer `doctrine/orm:^2.17 || ^3.0` dans le bundle et dans l'app de demo. `^2.17` est le plancher coherent avec DoctrineBundle recent, qui exclut ORM `<2.17`.

Consequences :

- README et docs doivent annoncer Doctrine ORM 2.17+ ou 3.x;
- CI doit tester les deux lignes Doctrine ORM;
- les nouveaux changements Doctrine doivent rester compatibles ORM 2.17+ et ORM 3.x ou annoncer explicitement un BC break.

## DEC-016 - Detecter l'alias racine Doctrine au lieu d'imposer `e`

Statut : proposed

Contexte : `findDataCollection()` impose aujourd'hui l'alias racine `e` parce que le bundle ajoute ensuite recherche, tri, filtres, soft delete, count et export sur le `QueryBuilder`. Cette contrainte est simple mais pas idiomatique pour les applications Doctrine, qui utilisent souvent des alias metier.

Decision proposee : remplacer l'obligation publique d'alias `e` par une detection de l'alias racine via `QueryBuilder::getRootAliases()`. Comme le bundle n'a pas encore de base utilisateur stabilisee, aucune compatibilite specifique avec l'ancien contrat `e` n'est necessaire au-dela du fait que `e` reste naturellement accepte comme n'importe quel alias racine Doctrine valide.

Consequences :

- les resources custom pourront retourner `createQueryBuilder('product')` sans casser les comportements de liste/export;
- les filtres integres devront recevoir ou resoudre l'alias racine detecte;
- une exception claire devra couvrir les query builders sans alias racine exploitable;
- `docs/public-api.md` devra etre mise a jour quand BKL-027 sera implementee.

## DEC-017 - Rendre le bundle agnostique de l'ORM (DataProvider abstraction)

Statut : accepted

Contexte : le bundle est aujourd'hui couplé à Doctrine ORM via `EntityManagerInterface`, `QueryBuilder` et `ClassMetadata` dans ~33 fichiers (filtres, `AbstractResource`, `ResourceListComponent`, `AdminController`, widgets, bulk/modal actions, relation managers). Ce couplage empêche toute application utilisant Doctrine ODM, MongoDB natif, un event stream ou tout autre source de données de consommer le bundle.

Decision :

1. Introduire `DataProviderInterface` — remplace `EntityManagerInterface` pour lire, écrire et supprimer des records. Le bundle livrera une implémentation `DoctrineOrmDataProvider` par défaut, conditionnelle à `class_exists(EntityManagerInterface::class)`.
2. Introduire `DataQueryInterface` — objet critères neutre (champs, opérateurs, valeurs, tri, pagination) transmis aux filtres et à la couche de récupération. Remplace `QueryBuilder` comme monnaie d'échange public. Les filtres passent de `apply(QueryBuilder $qb)` à `apply(DataQueryInterface $query)`. L'implémentation Doctrine wrappera un vrai `QueryBuilder`.
3. Introduire `ResourceMetadataInterface` — abstrait les 19 appels `getClassMetadata()` (noms de champs, nullable, associations, identifiants). L'implémentation Doctrine délèguera à `ClassMetadata`.
4. Déplacer `doctrine/orm` et `doctrine/doctrine-bundle` de `require` vers `suggest` dans `composer.json`. L'implémentation Doctrine reste livrée dans le bundle mais chargée conditionnellement.

Sequence de livraison : BKL-213 (ADR + interfaces) → BKL-214 (filtres) → BKL-215 (AbstractResource + ResourceListComponent + AdminController) → BKL-216 (widgets/BulkAction/ModalAction) → BKL-217 (composer + loadExtension conditionnel) → BKL-218 (tests + doc).

Consequences :

- les applications Doctrine ORM existantes ne changent rien — `DoctrineOrmDataProvider` est l'implémentation par défaut et le comportement est préservé à l'identique;
- les applications avec une autre source de données fournissent leurs propres implémentations des trois interfaces via l'autoconfiguration Symfony;
- le bundle n'étant pas encore releasé, la nouvelle signature `FilterInterface::apply(DataQueryInterface $query)` est directement le contrat public stable — aucune période de dépréciation requise;
- les tests existants restent sur Doctrine (implémentation de référence) et couvrent implicitement `DoctrineOrmDataProvider`.

## DEC-018 - Rendre les widgets du dashboard extensibles via `getTemplate()`

Statut : accepted

Contexte : aujourd'hui `dashboard.html.twig` résout le template d'un widget par convention de nommage hardcodée (`@LumineAdmin/components/widgets/{{ widget.type }}.html.twig`). Implémenter un widget custom oblige l'application à surcharger un template du bundle. De plus, la résolution des données se fait via `method_exists($widget, 'resolveCallable')` (duck typing), ce qui est fragile et non documenté.

Decision :

1. Ajouter `getTemplate(): string` à `WidgetInterface` — chaque widget déclare son propre chemin de template Twig. Les widgets built-in retournent `@LumineAdmin/components/widgets/<type>.html.twig`. Un widget applicatif retourne n'importe quel chemin valide.
2. Modifier `dashboard.html.twig` pour utiliser `{{ include(widget.template) }}` au lieu de la convention de nommage actuelle.
3. Introduire `ResolvableWidgetInterface extends WidgetInterface` avec `resolve(EntityManagerInterface $em, ?DashboardFilters $filters): void` — remplace le duck typing `method_exists()` dans `AdminController`.

Note (scope BKL-220) : l'injection de services dans les widgets via le container est intentionnellement exclue de BKL-219 — les widgets restent des plain objects instanciés dans `configureWidgets()`. L'injection de services (class-string + factory) est traitée séparément en BKL-220.

Consequences :

- BKL-219 est un breaking change mineur : toute implémentation de `WidgetInterface` hors du bundle devra ajouter `getTemplate()`. Le bundle n'étant pas encore releasé publiquement, aucune dépréciation n'est requise.
- Les widgets built-in (`StatsCard`, `BarChart`, `LineChart`, `PieChart`, `AbstractTableWidget`) gagnent `getTemplate()` et restent rétrocompatibles en comportement.
- Un widget applicatif peut pointer vers `templates/widgets/my_custom.html.twig` sans surcharge de template bundle.
- `ResolvableWidgetInterface` remplace `method_exists` et rend le contrat d'extension explicite dans la PHPDoc.

## DEC-019 - `symfony/ux-turbo` reste en `suggest`, jamais en `require`

Statut : accepted

Contexte : le bundle rend des `<turbo-frame>` dans `templates/resource/inline_create_form.html.twig`, `templates/resource/modal_crud_form.html.twig`, `templates/resource/modal_action_form.html.twig` et les modales correspondantes de `templates/components/`, mais `composer.json` ne declarait `symfony/ux-turbo` nulle part (BKL-280). Grep complet du bundle : aucun usage de `TurboStreamResponse`, `#[Broadcast]` ou `TurboBundle::STREAM_FORMAT`. `MercureResourceSubscriber` utilise `Symfony\Component\Mercure\HubInterface` (composant Mercure natif), sans rapport avec le package Turbo.

Decision : declarer `symfony/ux-turbo` en `suggest` dans `composer.json`, pas en `require`. Le bundle ne consomme que le custom element HTML `<turbo-frame>`, jamais l'API PHP du package. La seule dependance reelle est l'asset JavaScript `@hotwired/turbo`, que le PHP ne peut pas verifier a runtime — documente dans `docs/assets.md` et `README.md` (section Requirements).

Consequences :

- pas de garde DI a ajouter (rien n'est charge conditionnellement cote PHP, contrairement a DEC-017/DEC-012) ;
- si une fonctionnalite PHP du package Turbo (Stream, Broadcast, Mercure via Turbo) est introduite plus tard, cette decision doit etre revisee et `symfony/ux-turbo` passera en `require` ;
- les consommateurs du bundle doivent ajouter `@hotwired/turbo` a leur importmap eux-memes ; sans cet asset, les modales et le formulaire de creation inline restent bloques en etat de chargement sans erreur serveur.

## DEC-020 - Contrôleur `lumine-inline-create` déclaré sur `<body>` avec routage vers l'autocomplete du champ ouvreur

Statut : accepted

Contexte : une seule modale partagée sert N champs inline-create par formulaire. Le contrôleur était déclaré sur l'élément wrapper du composant (un enfant direct de `<body>`), ce qui plaçait les boutons déclencheurs rendus à l'intérieur du `<form>` en dehors du scope Stimulus du contrôleur. Stimulus ne lie `data-action` que dans le scope du contrôleur : les clics étaient silencieusement ignorés et la feature était morte en navigateur (BKL-285). Une outlet `lumine-autocomplete` était déclarée dans le controller mais jamais wirée dans un template, rendant l'auto-sélection post-création non fonctionnelle depuis l'arrivée du feature.

Decision :

1. Déclarer le contrôleur sur `<body>` dans `layout.html.twig` comme les trois autres contrôleurs modaux (`lumine-modal-action`, `lumine-confirm-modal`, `lumine-modal-crud`), en y déplaçant ses `data-lumine-inline-create-*-value` et `-class`. Le composant `InlineCreateModal` se réduit à un élément `<dialog>` racine.
2. Remplacer l'outlet par du routage basé sur l'ouvreur : le bouton déclencheur enregistre le champ propriétaire via `event.currentTarget.closest('[data-reactive-wrapper]').querySelector('[data-controller~="lumine-autocomplete"]')`, et l'handler `handleSuccess` résout ce contrôleur avec `this.application.getControllerForElementAndIdentifier()` avant d'appeler `selectFromInlineCreate`. L'outlet est supprimé du contrôleur — c'est une API qui n'a jamais fonctionné.

Consequences :

- `static outlets` retiré du contrôleur : un changement d'API, sur une API qui n'a jamais fonctionné ;
- le marqueur `/* stimulusFetch: 'lazy' */` est retiré, le contrôleur devient eager : déclaré sur `<body>`, son chunk se télécharge déjà sur chaque page, donc le marqueur ne différait plus aucun octet ; le garder aurait laissé une fenêtre entre le premier rendu et la résolution du chunk pendant laquelle le `data-action` du déclencheur n'est pas encore lié, et un clic dans cette fenêtre est silencieusement perdu — la même classe de défaut que BKL-285 ;
- le routage par l'ouvreur évite le défaut structurel de l'outlet singulier : sur un formulaire à deux champs inline-create, l'outlet renvoie le premier match du DOM et l'auto-sélection atterrit dans le mauvais champ.

## DEC-021 - Tout contrôleur Stimulus déclaré sur un point de montage global est eager

Statut : accepted

Contexte : `lumine-modal-action`, `lumine-modal-crud` et `lumine-toast` portaient `/* stimulusFetch: 'lazy' */` tout en étant déclarés sur des éléments présents dans le DOM initial de toute page — `<body>` pour les deux contrôleurs modaux, la racine de `templates/components/FlashMessages.html.twig` (rendue inconditionnellement par le layout) pour le toast (BKL-296). C'est la même classe de défaut que BKL-285 : le loader stimulus-bundle n'enregistre rien avant la résolution de l'import dynamique — il n'existe pas de contrôleur façade — donc entre le premier rendu et la résolution du chunk, l'identifiant est absent du routeur et les `data-action` correspondants ne sont pas liés ; un clic ou un toast survenant dans cette fenêtre est silencieusement perdu. Le marqueur ne différait par ailleurs aucun octet : le `data-controller` étant présent sur `<body>`/`FlashMessages.html.twig`, le chunk se télécharge déjà sur chaque page.

Decision : tout contrôleur Stimulus déclaré dans un template rendu inconditionnellement sur chaque page — aujourd'hui `templates/layout.html.twig` et `templates/components/FlashMessages.html.twig` — est eager. Le marqueur lazy ne diffère jamais le transfert sur un point de montage global, seulement l'enregistrement, ce qui n'ouvre qu'une fenêtre de non-liaison sans aucun bénéfice en poids transféré.

Alternatives envisagées et rejetées :

- conserver le marqueur lazy et accepter la fenêtre de non-liaison — déjà à l'origine de BKL-285 et BKL-296, rejeté car le coût (interaction perdue silencieusement) est récurrent et sans contrepartie ;
- introduire un contrôleur façade intermédiaire qui s'enregistrerait immédiatement et déléguerait au contrôleur réel une fois le chunk résolu — n'existe pas dans stimulus-bundle et aurait été une architecture inventée pour ce ticket, contraire à YAGNI.

Consequences :

- la règle est appliquée par le test de garde `testControllersOnGlobalMountPointsAreEager` (`tests/Unit/Stimulus/StimulusLazyLoadingTest.php`), qui échoue si un contrôleur listé dans le `data-controller` d'un template de `GLOBAL_TEMPLATES` porte encore le marqueur lazy ;
- `lumine-notifications` (`templates/components/NotificationsPanel.html.twig`, également rendu inconditionnellement par le layout) présente la même forme de défaut et constitue une dette connue, traitée dans un ticket séparé ; son template rejoindra `GLOBAL_TEMPLATES` à cette occasion ;
- référence DEC-020, qui a établi le même raisonnement pour `lumine-inline-create`.

## DEC-022 - Licence MIT en nom propre, et renommage du vendor `sensiolabs/` qui en découle

Statut : accepted

Contexte : BKL-269 spécifiait initialement « copyright SensioLabs » pour le fichier `LICENSE` du dépôt. Interrogée le 2026-09-02 sur le contenu à y mettre, la mainteneure a répondu « ce ne sera pas maintenu par Sensiolabs, donc c'est une licence en nom propre » — cette réponse supersède le texte initial du ticket. Le paquet Composer reste néanmoins nommé `sensiolabs/lumine-admin-bundle` (`composer.json`) et le namespace PHP est `Sensiolabs\LumineAdminBundle` : 626 fichiers sous `src/` et `tests/` déclarent ou importent ce namespace, pour 2639 occurrences au total (`git grep -oE "Sensiolabs\\\\LumineAdminBundle" -- src/ tests/`). `composer.json` (`autoload.psr-4`) mappe ce namespace vers `src/`, et `recipe/manifest.json` (clé `bundles`) porte la chaîne littérale `Sensiolabs\LumineAdminBundle\LumineAdminBundle`, que Symfony Flex lit pour enregistrer le bundle — renommer le vendor n'est donc pas une simple édition de métadonnées Packagist, ça touche l'autoload et l'enregistrement du bundle par Flex dans toute application consommatrice.

Decision : livrer `LICENSE` maintenant avec une licence MIT en nom propre (copyright la mainteneure), sans renommer le vendor ni le namespace dans le périmètre de BKL-269 — celui-ci s'interdit tout changement de `src/`.

**Suite, tranchée le 2026-09-03 :** le vendor **est** renommé, avant le tag `v0.1.0`. Paquet `marilenarm/lumine-admin-bundle`, namespace racine `LumineAdmin` (namespace *produit* et non *personne* : un futur transfert vers une organisation ne changera que le vendor Composer, pas une ligne de PHP). Le renommage est porté par **BKL-299**.

Ce qui a emporté la décision : vérifié le 2026-09-03, `git tag -l` est vide en local **et** sur `origin`, et `repo.packagist.org` répond 404 pour ce paquet. Il n'existe donc aucun consommateur. Renommer aujourd'hui ne casse rien ; renommer après le tag casse le `composer.json`, les `use` et le `config/bundles.php` de chaque application consommatrice. La fenêtre où cette décision est gratuite se referme au premier tag — d'où l'arbitrage rendu maintenant plutôt que reporté avec BKL-270.

Consequences :

- publier sur Packagist sous le vendor `sensiolabs/` avec une licence à copyright personnel n'est pas cohérent — cette incohérence n'est pas créée par ce ticket (`composer.json` portait déjà `sensiolabs/lumine-admin-bundle` avant BKL-269) mais elle est désormais rendue explicite ;
- BKL-299 devient **bloquant pour BKL-270** : le renommage doit précéder le tag, jamais le suivre ;
- BKL-298 (remise à niveau d'`INTEGRATION.md`) est **ordonnancé après BKL-299**, sous peine d'écrire un namespace que le renommage remplacera aussitôt ;
- le namespace Twig `@LumineAdmin` et le chemin de ressource `@LumineAdminBundle` dérivent du **nom de la classe de bundle**, qui ne change pas : ils survivent au renommage tels quels. La clé de configuration `lumine_admin` et les tags DI `lumine_admin.*` sont également inchangés ;
- `recipe/manifest.json` porte la classe de bundle en chaîne littérale : un renommage qui l'oublie casse l'installation par recipe **sans échec à la compilation**. C'est le point de vérification qui ne peut pas être délégué aux tests.

## DEC-023 - Détecte les champs masqués par permission si leurs contraintes rejettent leur défaut (diagnostic dev-time)

Statut : accepted

Contexte : un champ retiré du formulaire par `setPermission()` conserve sa valeur par défaut, que les contraintes Symfony Validator portées par la propriété continuent d'évaluer. Si ces contraintes rejettent ce défaut, le formulaire se réaffiche avec une erreur **sans aucun champ visible permettant de la corriger** — ce n'est pas un refus de permission, c'est une impasse. Le bundle ne dispose d'aucun mécanisme pour réconcilier les deux.

Arbitrage : neutraliser silencieusement la validation d'un champ masqué serait dangereux — cela contournerait silencieusement des contraintes réelles. Détecter la contradiction en dev et **échouer bruyamment** plutôt que de piéger l'utilisateur en silence est la défense préférable. La production reste inchangée.

Alternative rejetée : passer les permissions effectives à `AbstractResource::configureFormOptions()`, pour qu'une resource conditionne elle-même ses `validation_groups`. Séduisante, mais irréalisable sans rompre la compatibilité ascendante : ajouter un second paramètre, **même avec une valeur par défaut**, est une erreur fatale PHP pour toute sous-classe qui redéfinit la signature documentée `configureFormOptions(string $operation): array` — `Declaration of C::f(string $op): array must be compatible with P::f(string $op, array $denied = []): array`, vérifié en exécutant le cas sur le PHP 8.3 du projet. Or `docs/public-api.md` désigne `AbstractResource` comme le point d'extension stable principal et n'autorise l'ajout d'un argument que « when PHP compatibility allows existing subclasses and callers to continue working ». `AbstractResource` reste donc intouchée. Si ce besoin ressurgit, la voie ouverte est une **nouvelle méthode** dotée d'une implémentation par défaut, jamais un paramètre ajouté à celle-ci.

Decision :

1. Introduire `LumineAdmin\Field\FieldPermissionValidationGuard` — appelé une seule fois depuis `AdminController::buildEntityForm()` après le calcul de `$formOptions` et avant la création du form builder. Pour chaque champ masqué pour une raison de permission, il valide la propriété de l'entité avec sa valeur courante et les `validation_groups` effectives du formulaire ; si une contrainte est violée, il lève `LumineAdmin\Field\FieldPermissionValidationConflictException` (une `\LogicException`) en nommant le champ, la classe entité, la propriété, les messages de violation, et trois remèdes.
2. Rendre la détection **inoffensive en production** : gater sur `kernel.debug`, avec un no-op si le service `validator` est absent. Le comportement production ne change jamais.
3. Rendre la détection **robuste face aux cas limites** : la garde honore les `validation_groups` effectives et retourne silencieusement quand elle ne peut pas les résoudre statiquement (Closure, Callable, GroupSequence). Elle capture aussi les `Symfony\Component\Validator\Exception\ValidatorException` et saute le champ : un nom de champ ne correspond pas toujours à une propriété mappée.
4. Dédupliquer la règle de permission : elle était implémentée deux fois (`FieldCollection::isFieldPermissionGranted()` privée et `FormSectionBuilder::isFieldPermissionGranted()` privée). Rendre `FieldCollection::isFieldPermissionGranted()` public et supprimer la copie privée de `FormSectionBuilder`, dont `buildFormSections()` et `buildDetailSections()` délèguent à `FieldCollection`.
5. Ajouter `FieldCollection::getPermissionDeniedFormFields(Security $security): array`, qui énumère exactement ce que `getFormFields()` retire pour une raison de permission — c'est l'entrée de la garde.

Consequences :

- le comportement production est inchangé : la garde est un no-op si `kernel.debug` est faux ou si le validator est absent ;
- les contraintes portées seulement dans une custom validation group ne sont **pas** détectées si le formulaire n'active pas ce groupe — c'est une limite délibérée, acceptée à l'arbitrage du ticket (BKL-306) ;
- la garde couvre uniquement les formulaires construits via `AdminController::buildEntityForm()` — les routes `InlineCreateController` et `ReactiveFormController` qui construisent les formulaires par d'autres chemins ne sont **pas** couvertes ;
- une ressource exposant son propre chemin de création/édition en dehors de l'admin peut doubler la contradiction : la ressource reste responsable de la réconciliation dans son propre contexte.

## DEC-024 - `Tabs::tab()` accepte la description et les colonnes du `Tab` qu'il construit

Statut : accepted

Contexte : BKL-292 a doté `Tab` de `withDescription()` et `withColumns()`, en miroir de `Section`, et ajouté `Tabs::addTab(Tab $tab)` pour attacher un `Tab` préconstruit. Le raccourci `Tabs::tab(string $label, array $fields = [])` construit pourtant son `Tab` en interne et retourne `$this` : aucune des deux options n'est atteignable par cette voie, alors que c'est celle qu'empruntent les trois ressources à onglets de l'app de démo (BKL-312).

Alternatives écartées :

- faire retourner le `Tab` par `tab()` : casse le chaînage `->tab(...)->tab(...)` de tout appelant existant, donc rupture de compatibilité ;
- documenter `addTab()` comme la seule voie complète et assumer le raccourci : laisse le piège en place, le raccourci que tout le monde prend continuant de fermer l'accès à la moitié des options.

Decision : la signature devient `tab(string $label, array $fields = [], ?string $description = null, ?int $columns = null): self`. Un paramètre non nul est appliqué par `Tab::withDescription()` ou `Tab::withColumns()` ; la normalisation des colonnes (`max(1, $n)`) reste dans `Tab`. `tab()` retourne toujours `$this`, le défaut `$fields = []` est conservé (le retirer casserait `->tab('Libellé')`), et `addTab()` reste la voie pour un `Tab` construit ailleurs.

Consequences :

- aucune rupture : `Tabs` est `final`, son constructeur est privé, et `docs/public-api.md` la classe « Stable value object or builder », sous-classement non supporté. Aucune redéfinition de `tab()` ne peut exister, contrairement au cas d'`AbstractResource` écarté par DEC-023 ;
- les noms `$description` et `$columns` font désormais partie de l'API : un appel par argument nommé (`columns: 2`) casse si on les renomme ;
- si `Tab` gagne une nouvelle option, `tab()` reçoit le paramètre correspondant dans le même changement, faute de quoi l'asymétrie corrigée ici réapparaît ;
- `Wizard::step()` n'est pas concerné : `Step` n'expose aucune option de ce type.

## DEC-025 - La sidebar lit le paramètre `switch_user` sur le pare-feu courant, sans option du bundle

Statut : accepted

Contexte : `templates/components/Sidebar.html.twig` écrivait `_switch_user` en dur dans le champ du formulaire d'impersonation et dans le lien de sortie. Symfony permet de changer ce nom (`security.firewalls.<nom>.switch_user.parameter`, défaut `_switch_user`). Une application qui le changeait obtenait un formulaire ignoré par son pare-feu et un lien de sortie sans effet (BKL-320). Le Twig bridge fournit `impersonation_exit_path()` pour le lien. En revanche, aucune de ses fonctions ne renvoie le nom du paramètre seul.

Alternatives écartées :

- une option du bundle `impersonation.parameter` (défaut `_switch_user`). L'application déclare déjà cette valeur dans `security.yaml` : l'option créerait une seconde source de vérité, qui divergerait dès que l'une des deux change. Elle ajouterait aussi une clé publique à documenter dans les deux arbres de documentation ;
- appeler `impersonation_exit_path()` sans garde. La fonction lève une `LogicException` quand le pare-feu de la requête courante n'a pas de `switch_user`. Or des pare-feux qui partagent un même `context` partagent aussi le jeton : un `SwitchUserToken` créé sur l'un est chargé sur l'autre, où `is_granted('IS_IMPERSONATOR')` est vrai. Chaque page d'administration y répondrait alors en 500, alors que l'ancien lien statique était seulement inerte ;
- ajouter la fonction à `AdminExtension`. Cette classe expose la configuration du bundle sous forme de variables globales Twig, que Twig met en cache. Une valeur qui dépend de la requête y serait un jour déplacée dans `getGlobals()`, où elle resterait figée.

Decision : une extension interne `LumineAdmin\Twig\ImpersonationExtension`, construite sur le modèle de `NotificationExtension`, expose la fonction Twig `lumine_switch_user_parameter()`. Pour la requête courante, cette fonction renvoie le paramètre `switch_user` configuré sur le pare-feu. Elle renvoie `null` dans trois cas : pas de requête, pas de pare-feu correspondant, ou pas de `switch_user` sur ce pare-feu. Pendant une impersonation, ce sont exactement les cas où `impersonation_exit_path()` ne peut pas produire de lien. La sidebar n'affiche le lien de sortie que si la fonction renvoie une valeur. Elle nomme aussi le champ avec cette valeur, ou `_switch_user` à défaut.

Consequences :

- aucune clé de configuration n'est ajoutée : `LumineAdminBundle::configure()` et `DocumentedConfigKeysTest` restent inchangés ;
- le nom du paramètre suit la configuration du pare-feu, sans rien à régler côté bundle ;
- quand le pare-feu courant n'a pas de `switch_user`, la bannière d'impersonation reste affichée, mais sans lien de sortie. Le champ garde alors le nom `_switch_user`, que ce pare-feu ignore, comme avant ce changement ;
- `lumine_switch_user_parameter()` ne fait pas partie de l'API publique : `docs/public-api.md` classe les extensions de `LumineAdmin\Twig` comme internes ;
- une application qui surcharge `@LumineAdmin/components/Sidebar.html.twig` garde le nom en dur tant qu'elle ne reporte pas le changement. `docs/public-api.md` classe les templates de `@LumineAdmin/components/**` comme des surfaces de personnalisation dont le balisage interne peut changer entre versions mineures, pas comme un contrat de compatibilité complet.

## DEC-026 - Un libellé personnalisé d'`ExportAction` ou d'`ImportAction` se traduit dans le domaine par défaut de l'application

Statut : accepted

Contexte : `ExportAction::withLabel()` et `ImportAction::withLabel()` remplacent le libellé du bouton, mais les templates le traduisaient toujours dans le domaine `LumineAdminBundle`. Une clé applicative passée à `withLabel()` s'affichait donc brute, alors que les autres libellés fournis par l'application (colonnes, `RowAction`, `BulkAction`, `LinkAction`) passent par `|trans` sans domaine forcé. Le bouton d'export CSV de l'en-tête `Admin:ResourceList` ignorait en outre tout libellé personnalisé (BKL-314).

Alternatives écartées :

- garder le domaine `LumineAdminBundle` et documenter qu'une application déclare ses clés dans son propre catalogue `LumineAdminBundle.<locale>.yaml` : aucun code à changer, mais les clés applicatives se mêlent au domaine du bundle et ces deux actions restent la seule exception parmi les libellés applicatifs ;
- laisser l'application choisir le domaine (paramètre `$domain` sur `withLabel()` ou méthode `withLabelDomain()`) : explicite et sans changement de comportement, mais chaque application devrait le préciser à chaque appel pour obtenir ce que tous les autres libellés applicatifs font par défaut ;
- faire retourner une `TranslatableMessage` par `getLabel()` : élargit le type de retour de `ActionInterface::getLabel(): string`, ce que `docs/public-api.md` range parmi les ruptures de compatibilité, et touche toutes les actions.

Decision : un libellé passé à `withLabel()` est traduit dans le domaine par défaut de l'application ; le libellé par défaut du bundle (`action.export`, `action.export_csv`, `action.import`) reste dans `LumineAdminBundle`. `ExportAction` et `ImportAction` exposent `hasLabelOverride(): bool`, que les templates consultent pour choisir le domaine. Le choix du domaine reste dans la vue, comme les autres usages du domaine `LumineAdminBundle`, et aucune interface ne change. Arbitrage utilisateur du 2026-09-17.

Consequences :

- une application qui traduisait un libellé personnalisé en l'ajoutant à son propre catalogue `LumineAdminBundle` voit désormais la clé brute et doit déplacer cette traduction dans son domaine par défaut (note dans `CHANGELOG.md`) ;
- une `ExportAction` qui n'est pas placée dans l'en-tête affiche désormais son libellé personnalisé sur le bouton CSV, au lieu de « Export CSV » ;
- le bouton d'export Excel garde `action.export_xlsx`, que `withLabel()` soit appelé ou non ;
- un template qui surcharge `@LumineAdmin/resource/list.html.twig` ou `@LumineAdmin/components/ResourceList.html.twig` doit faire le même choix de domaine via `hasLabelOverride()`.

## DEC-027 - Un cas d'enum qui implémente `TranslatableInterface` est affiché traduit, avant `label()`

Statut : accepted

Contexte : le bundle affichait un cas d'enum par `label()` quand la méthode existe, sinon par sa valeur (`EnumField`, en-têtes de groupe) ou par son nom (options d'enum de `SelectFilter` et de `DashboardFilter`), sans jamais passer par le traducteur. Une application multilingue ne pouvait donc pas traduire ces libellés : l'interface anglaise de la démo affichait « En attente » (BKL-319).

Alternatives écartées :

- traduire la valeur renvoyée par `label()` comme une clé : `label()` renvoie aujourd'hui un texte déjà résolu, et toutes les applications existantes verraient leurs libellés passer par le catalogue, un changement de sens silencieux ;
- une interface propre au bundle pour les enums traduisibles : elle doublerait le contrat `Symfony\Contracts\Translation\TranslatableInterface`, que `EnumType` honore déjà dans les formulaires, et une interface existante (`FieldInterface`, `GroupableFieldInterface`) ne peut pas recevoir de méthode (DEC-023) ;
- traduire dans les templates : deux des quatre points de rendu produisent leur texte en PHP (le badge d'`EnumField`, imprimé `|raw`, et l'en-tête de groupe) ;
- une classe utilitaire partagée portant la règle : la partie commune tient en une ligne, alors que les replis existants diffèrent (valeur d'un côté, nom du cas de l'autre) et doivent rester identiques ; comme pour DEC-026, la répétition d'une ligne à trois endroits a été préférée à une abstraction. DEC-032 revient sur ce choix (BKL-334).

Decision : un cas qui implémente `TranslatableInterface` est affiché par `$case->trans($translator)` dans la locale courante dès qu'un traducteur est disponible ; sinon le comportement existant s'applique tel quel (`label()`, puis valeur ou nom du cas). Un cas qui implémente les deux est affiché traduit. `EnumField` reçoit `withTranslator()`, comme `ChoiceField`, `BooleanField` et `RepeaterField`, et il est câblé aux mêmes endroits (`AdminController::wireFieldTranslator()`, `ResourceListComponent::getRows()`, `AbstractTableWidget::resolveRows()`) ainsi que dans `ResourceListComponent::getRowGroups()`, dont les champs sont reconstruits par `configureFields()`. `NavigationResolver` reçoit le traducteur en dernier argument, optionnel, de son constructeur. Aucune interface ni signature documentée ne change. Arbitrage utilisateur du 2026-09-17.

Consequences :

- une enum qui ne définit que `label()` s'affiche exactement comme avant ;
- une enum qui implémentait déjà `TranslatableInterface` en plus de `label()` s'affiche désormais traduite (note dans `CHANGELOG.md`) ;
- l'export CSV/XLSX suit sans changement d'`ExportService`, parce que `AdminController::export()` câble ses champs avant de les lui passer ;
- les tableaux des relation managers (page de détail, page d'édition, page dédiée) ne câblent aucun traducteur de champ, comme pour `ChoiceField` et `BooleanField`, et se replient toujours sur `label()`, ou sur `->value` pour une enum qui n'en a pas ;
- le formulaire d'édition reste celui d'`EnumType`, qui affiche déjà un cas `TranslatableInterface` traduit (et le nom du cas sinon) sur toute la plage Symfony supportée ;
- les libellés que l'application calcule elle-même, comme les données d'un graphique, restent à sa charge.

## DEC-028 - La création inline reçoit les options de formulaire de `'modal_create'`

Statut : accepted

Contexte : `InlineCreateController` construisait son formulaire sans appeler `AbstractResource::configureFormOptions()`. La création inline ne validait donc que le groupe `Default`, et un groupe de validation qu'une resource active sous condition (le salaire de l'`EmployeeResource` de la démo, BKL-317) y était ignoré en silence (BKL-328). Pour appeler le hook, le contrôleur doit choisir une valeur de `$operation`. `AdminController` passe déjà `'create'` et `'edit'` pour les pages pleines, `'modal_create'` et `'modal_edit'` pour les dialogues du CRUD modal (`modalCrudForm()`, `modalCrudSubmit()`).

Alternatives écartées :

- une nouvelle valeur `'inline_create'` : une resource qui traite déjà `'modal_create'` dans un `match` tomberait sur son bras `default` en création inline, et le défaut corrigé ici réapparaîtrait resource par resource, jusqu'à ce que chaque auteur découvre la nouvelle valeur. Aucun besoin connu ne distingue les deux dialogues de création : ils créent la même entité à partir des mêmes champs (`configureFields()->getFormFields()`), chacun dans un `<dialog>` modal ;
- la valeur `'create'` : elle désigne le formulaire pleine page, que le hook distingue déjà des dialogues ;
- une méthode commune de construction des options, partagée avec `AdminController::buildEntityForm()` : la raison écartant cette option ne tient plus depuis BKL-341 (2026-09-24), qui fait exécuter à la création inline le même `FieldPermissionValidationGuard` et la même désactivation des champs en lecture seule que `buildEntityForm()`. L'option se rouvre donc, mais reste écartée : les deux constructeurs ne diffèrent plus que par l'origine des options (`configureFormOptions($operation)` quand une resource et une opération sont fournies, aucune pour les relation managers) et l'URL d'`action`, pour environ quatre lignes dupliquées. Extraire un constructeur commun changerait le constructeur d'`AdminController`, les trois tests qui le construisent à la main, et les fichiers d'un ticket livré en parallèle (BKL-344). Trois comportements par formulaire ont déjà dû être posés deux fois (`BKL-328`, `BKL-352`, `BKL-341`), dont deux étaient des divergences ; ce sera le bon moment lorsqu'un quatrième apparaîtra ;
- appliquer aussi le hook dans `ReactiveFormController` : ce contrôleur ne construit aucun formulaire et ne valide rien, il évalue les champs calculés sur les valeurs brutes reçues.

Decision : `InlineCreateController::buildInlineCreateForm()` fusionne `$resource->configureFormOptions('modal_create')` avant ses propres options (`attr`, `action`), qui l'emportent en cas de collision, dans le même ordre que `AdminController::buildEntityForm()`. La liste documentée des valeurs de `$operation` ne change pas, ni aucune signature.

Consequences :

- une resource qui renvoie des options pour `'modal_create'`, ou qui ignore `$operation`, les voit désormais appliquées à la création inline (note dans `CHANGELOG.md`) ;
- une resource ne peut pas distinguer le dialogue de création inline de celui du CRUD modal. Introduire plus tard une valeur propre changerait le comportement de ces resources, et demanderait une nouvelle décision ;
- la création inline désactive désormais les champs en lecture seule comme `buildEntityForm()` ; en debug, elle exécute `FieldPermissionValidationGuard` avec les options `'modal_create'` fusionnées, si bien que le développeur reçoit l'exception nommant le champ au lieu de la violation de formulaire dans le dialogue. Le comportement en production ne change pas (BKL-341, note dans `CHANGELOG.md`) ;
- `ReactiveFormController` ne lit aucune option de formulaire : un test fonctionnel fige ce comportement, et un autre fige la valeur `'modal_create'` passée par le CRUD modal.

## DEC-029 - Une resource `reorderable()` trie sa liste sur son champ de réordonnancement, déclaré ou non

Statut : accepted

Contexte : `ResourceListComponent` remplace un tri vide par `getReorderField()` (`position` par défaut) en `ASC`. Mais `AbstractResource::buildFilteredQueryBuilder()` et `buildGenericDataQuery()` n'honoraient un tri que sur un chemin de relation ou sur un champ de `configureFields()` à la fois `isSortable()` et non masqué par `hideWhen()`, et retombaient sinon sur `id DESC`. Une resource `reorderable()` qui ne déclare pas ce champ, comme les deux `TagResource` (démo et `tests/Application/`), affichait donc ses lignes en `id DESC` : l'ordre enregistré par glisser-déposer n'était jamais relu, et le premier déplacement réécrivait les positions de toute la page dans cet ordre (BKL-331).

Alternatives écartées :

- lever une `\LogicException` sur une resource `reorderable()` dont le champ n'est pas déclaré triable : toute resource existante de cette forme casse, les deux `TagResource` en tête, pour une contrainte qu'on ne satisfait qu'en déclarant un champ masqué sans autre usage ;
- documenter l'exigence et le contournement (déclarer `NumberField::make('position')->setSortable()` masqué sur toutes les pages) : rien ne change pour qui ne lit pas la documentation, et un contrat surprenant se fige ;
- ne reconnaître le champ que lorsque `configureFields()` ne le déclare pas : un champ déclaré mais non triable, ou masqué par `hideWhen()` pour l'utilisateur courant, retomberait sur `id DESC` alors que `Table.html.twig` affiche toujours les poignées, soit le même défaut ;
- attribuer une position à la création (le maximum plus un, par exemple) : c'est une fonctionnalité distincte, qui demande un point d'accroche à la persistance et une règle pour les créations concurrentes, et aucun critère du ticket ne la demande.

Decision : dans les deux méthodes, avant toute autre règle de tri, une resource `reorderable()` dont le `sort` demandé est égal à `getReorderField()` est triée sur ce champ dans le sens demandé, puis sur l'identifiant ascendant, quel que soit ce sens. Le nom comparé vient de `reorderable()`, jamais de la requête. Sur une resource qui n'est pas réordonnable, un tri sur un nom non déclaré garde son repli `id DESC`. La résolution du tri par défaut (un `sort` vide) reste dans `ResourceListComponent`, et aucune signature ne change. C'est la direction que recommandait le ticket.

Consequences :

- une resource `reorderable()` dont le champ n'était pas déclaré triable s'affiche désormais par position au lieu de `id DESC` (note dans `CHANGELOG.md`) ;
- le bundle n'attribue aucune position à la création : un nouvel enregistrement garde la valeur par défaut de l'entité et, avec un défaut à `0`, s'affiche en tête jusqu'à ce qu'on le déplace ;
- sur une entité Doctrine, le champ de réordonnancement doit être mappé : sinon la requête de liste échoue, là où seule la requête de réordonnancement échouait auparavant ;
- l'export CSV/XLSX et la navigation précédent/suivant de la page de détail suivent le paramètre `sort` de l'URL ; sans lui, ils gardent `id DESC` alors que la liste suit le champ de réordonnancement ;
- conséquence levée par DEC-034 (BKL-344) : l'export et la navigation précédent/suivant suivent désormais le champ de réordonnancement sans `sort` ;
- un glisser-déposer enregistre le rang des lignes telles qu'affichées : sous `dir=DESC`, où les poignées restent affichées, l'ordre revient donc inversé au rechargement, et les lignes restent déplaçables quand la liste est triée sur une autre colonne. Ces défauts préexistaient mais restaient invisibles, puisque l'ordre enregistré n'était jamais relu ; ils relèvent de tickets distincts.

## DEC-030 - Le sélecteur de regroupement affiche le libellé de `TableGroup::withLabel()`, sinon celui du champ, traduit

Statut : accepted

Contexte : le sélecteur « Group by » d'`Admin:ResourceList` imprimait le libellé de chaque champ `->groupable()` sans `|trans` : une clé de traduction s'y affichait brute, et l'annonce `aria-live` « Grouped by » faisait de même. `ResourceListComponent::getTableGroups()` n'était lu par aucun template, si bien que le libellé passé à `TableGroup::withLabel()` ne s'affichait nulle part, alors que `docs/resources.md`, l'application de test du bundle et l'app de démo le configuraient comme libellé du sélecteur (BKL-332). `docs/public-api.md` range `Table\TableGroup` et `Table\TableGroupCollection` dans l'API stable.

Alternatives écartées :

- ramener `TableGroup` à ce qu'il fait, en dépréciant `withLabel()` et en le retirant de la documentation : on retirerait une API classée stable, que l'application de test et l'app de démo configurent, pour économiser une seule méthode de lecture, et le défaut de traduction du sélecteur resterait à corriger ;
- garder le libellé du champ tant que `withLabel()` n'a pas été appelé : `TableGroup` n'expose pas cette information aujourd'hui. Une méthode `hasLabelOverride()`, comme celle que BKL-314 a ajoutée à `ExportAction`, le permettrait sans rupture, `docs/public-api.md` autorisant une méthode optionnelle de plus sur une classe stable, et `TableGroup` étant `final`. Elle n'est pas ajoutée ici : aucune configuration connue ne déclare d'entrée sans `withLabel()`, et ce ticket ne modifie pas `src/Table/`. Comparer `getLabel()` au nom humanisé par défaut est écarté pour de bon : cette heuristique ignorerait aussi un `withLabel()` explicite égal à ce nom. BKL-345 a ensuite ajouté `TableGroup::hasLabelOverride()` et adopté cette règle ;
- écrire la règle « entrée, sinon champ » dans le template : elle y serait dupliquée entre l'option et l'annonce `aria-live`.

Decision : `ResourceListComponent::getGroupSelectorLabels()` renvoie, pour chaque champ `->groupable()`, le libellé fixé par `withLabel()` sur l'entrée de `configureTableGroups()` qui porte son nom (`TableGroup::hasLabelOverride()`, BKL-345), sinon le `getLabel()` du champ. Le template traduit ce libellé avec `|trans` dans le domaine par défaut de l'application, comme les en-têtes de colonnes, dans l'option du sélecteur et dans l'annonce. `configureTableGroups()` reste une surcharge de libellé : il ne rend aucun champ groupable, et un champ `->groupable()` absent de la collection reste proposé. Aucune signature ne change.

Consequences :

- le libellé passé à `withLabel()` remplace désormais celui du champ dans le sélecteur (note dans `CHANGELOG.md`) ;
- une entrée `TableGroup::make('createdAt')` sans `withLabel()` laisse désormais en place le libellé traduit du champ, et `docs/resources.md` ne met plus en garde contre ce cas (BKL-345) ;
- les libellés de valeur des en-têtes de groupe (`getGroupLabelFor()`) ne changent pas, et leur règle d'enum reste celle de DEC-027 ;
- un template qui surcharge `@LumineAdmin/components/ResourceList.html.twig` garde l'ancien rendu tant qu'il ne reporte pas le changement ;
- `getGroupSelectorLabels()` ne fait pas partie de l'API publique : `docs/public-api.md` classe les classes de `LumineAdmin\Component` comme internes.

## DEC-031 - `lumine-dirty-form` et `lumine-form-guard` ne se retirent sur `turbo:before-cache` que pendant une visite Turbo

Statut : accepted

Contexte : les deux contrôleurs retiraient leur veto sur les boutons d'envoi et leur marqueur `data-lumine-<identifiant>-ready` à chaque `turbo:before-cache`, pour que la copie de la page que Turbo met en cache avant de la quitter n'en garde aucune trace. Turbo émet aussi cet événement sur une page qu'il ne quitte pas : écrire `location.hash`, comme le fait `lumine-wizard` à chaque changement d'étape et `lumine-tabs` à chaque changement d'onglet, crée une entrée d'historique que Turbo n'a pas créée, et Turbo met alors en cache la page toujours affichée, sans aucune visite. Save redevenait actif sur un formulaire intact dès le premier clic sur Next, et rien ne reposait le veto tant qu'aucun champ ne changeait (BKL-333).

Alternatives écartées :

- changer d'étape sans écrire `location.hash`, par `history.pushState()` : les entrées ainsi créées ne portent pas l'état que Turbo attend, donc un retour arrière du navigateur entre deux étapes redéclenche le même cache sans visite, et `lumine-tabs` reste exposé ; `history.replaceState()` supprime en plus le retour à l'étape précédente par l'historique ;
- retirer le veto comme avant, puis le reposer à la tâche suivante (`setTimeout(0)`) si le formulaire est toujours dans le document : Turbo ne clone la page qu'après son propre `setTimeout(0)`, programmé après celui du contrôleur, donc le veto reposé entre dans la copie mise en cache chaque fois que la nouvelle page met plus d'une tâche à s'afficher (rendu suspendu par un écouteur de `turbo:before-render`, transition de vue, feuille de style à charger) ; le marqueur restait retiré, et Save restait actif pendant une tâche ;
- un module partagé qui retient le dernier `turbo:visit` et l'oublie au `turbo:before-cache` suivant : une visite qui ne met aucune page en cache, comme celle qui suit l'envoi réussi d'un formulaire en POST, le laisse armé, et le premier changement d'étape de la page d'arrivée (la page d'édition, après un enregistrement avec `_redirect=edit`) retire de nouveau le veto ; ce module aurait aussi été le premier d'`assets/` à enregistrer des écouteurs dès son import.

Decision : chaque contrôleur note qu'une visite Turbo est en cours entre `turbo:visit` et `turbo:load`, et ne retire son veto et son marqueur sur `turbo:before-cache` que dans cet intervalle. Turbo émet `turbo:visit` au début de chaque visite, avant de mettre la page en cache, et `turbo:load` à la fin, qu'elle réussisse ou échoue ; le cache déclenché par une entrée d'historique inconnue ne passe par aucune visite. `disconnect()` retire toujours sans condition. L'état appartient à chaque instance de contrôleur : chacune crée le sien par `trackTurboVisit()` (`assets/submit_blocking.js`), et branche ses écouteurs dans `connect()` comme les autres.

Consequences :

- Save reste désactivé sur un formulaire intact après un changement d'étape ou d'onglet, et le veto de `lumine-form-guard` sur un formulaire invalide tient de même ;
- le correctif dépend de l'ordre des événements de Turbo Drive, lu dans le code embarqué et non garanti par sa documentation ; les tests Vitest ne font que rejouer ces événements, et la spec `order.spec.ts` de l'application de démo, qui passe par le vrai Turbo, sert de garde-fou lors d'une mise à jour de Turbo ;
- la copie mise en cache lors d'un changement d'étape garde désormais marqueur et veto ; la clé du cache ignore le fragment de l'URL, donc la copie propre prise quand la page est réellement quittée la remplace, et un envoi en POST vide le cache ; seul un retour arrière entre deux étapes, qui est une vraie visite, peut la réafficher, et `connect()` recalcule alors les deux ;
- `lumine-reactive-form` retire encore son marqueur d'hydratation à chaque `turbo:before-cache` ; il n'est pas modifié ici.

Amendement (2026-09-24, BKL-346) : `lumine-reactive-form` porte désormais le même garde `trackTurboVisit()` que les deux autres contrôleurs — corrigeant la dernière conséquence ci-dessus, qui le disait non modifié. Par ailleurs, aucun des trois contrôleurs ne peut distinguer une visite de frame promue par `data-turbo-action` d'une visite qui remplace réellement la page, sur Turbo `8.0.23` (`tests/Application/importmap.php`) : Turbo émet la même paire `turbo:visit`/`turbo:before-cache` dans les deux cas, et le marqueur de promotion (`willRender:false`) ne vit que sur l'objet `Visit` interne, jamais exposé sur ces événements publics. Les trois contrôleurs se retirent donc encore sur une telle visite promue — et ce retrait ne protège rien : `proposeVisitIfNavigatedWithAction()` prend un instantané de toute la page avant que le frame ne s'affiche, et `Visit.cacheSnapshot()` met en cache cet instantané, pas la page réellement affichée — un `turbo:before-cache` sur une visite promue ne retire donc le marqueur ou le veto que sur la page toujours à l'écran, ce qui réactive Save sur un formulaire que personne n'a touché. Une limite documentée, pas un défaut que ce ticket corrige.

## DEC-032 - La règle qui choisit le libellé d'un cas d'enum vit dans `Field\EnumCaseLabel`, et chaque appelant garde son repli

Statut : accepted

Contexte : le libellé d'un cas d'enum se décide à quatre endroits : `EnumField::resolveLabel()` (valeurs de liste et de détail, badge, exports, en-têtes de groupe d'un `EnumField`), `GroupableFieldTrait::getGroupLabelFor()` (en-têtes de groupe des autres champs), `ResourceListComponent::resolveSelectChoices()` (options d'enum de `SelectFilter`) et `NavigationResolver::resolveFilterOptions()` (options d'enum de `DashboardFilter`). DEC-027 avait écarté une classe partagée : la partie commune tenait en une ligne, et les replis diffèrent. Depuis BKL-319, trois des quatre copies portent deux bras communs, `TranslatableInterface` puis `label()`, et les copies divergeaient déjà : seul `EnumField` convertissait le retour de `label()` en chaîne, la garde contre un traducteur absent n'existait que là où il est optionnel, et l'en-tête de groupe n'a pas de bras `TranslatableInterface`, faute de traducteur. Chaque évolution de la règle devait être reportée à la main aux quatre endroits (BKL-334).

Alternatives écartées :

- garder les quatre copies et le consigner en complément de DEC-027 : aucun code ne change, mais les copies ne sont déjà plus identiques, et la prochaine évolution de la règle devrait encore être reportée à quatre endroits ;
- laisser la classe choisir le repli, par un booléen ou une enum « valeur ou nom du cas » : elle porterait une décision qui appartient à chaque point de rendu, pour épargner à l'appelant la lecture d'une propriété ;
- faire passer aussi par la classe le bras des enums pures de `getGroupLabelFor()` : l'en-tête de groupe d'une enum pure qui définit `label()` afficherait ce libellé au lieu du nom du cas, un changement de rendu que ce ticket exclut. BKL-337 revient sur ce choix (voir l'amendement ci-dessous).

Decision : la classe interne `LumineAdmin\Field\EnumCaseLabel`, marquée `@internal` et absente de `docs/public-api.md`, expose `resolve(\UnitEnum $case, ?TranslatorInterface $translator, string $fallback): string`. Un cas qui implémente `TranslatableInterface` est traduit quand un traducteur est fourni ; sinon `label()` s'applique quand la méthode existe ; sinon le repli reçu. Chaque appelant passe son traducteur (`null` dans `GroupableFieldTrait`, qui n'en reçoit pas) et son repli : la valeur du cas pour `EnumField` et les en-têtes de groupe, le nom du cas pour les options de `SelectFilter` et de `DashboardFilter` (le nom du cas pour une enum pure depuis BKL-337, voir l'amendement). La précédence fixée par DEC-027 ne change pas, ni aucune signature publique.

Consequences :

- aucun libellé affiché ne change, pour aucune forme d'enum (traduisible, avec `label()`, adossée, pure), avec ou sans traducteur ; des tests fixent le repli de chaque appelant ;
- le retour de `label()` est désormais converti en chaîne aux quatre endroits. Les templates impriment les options de filtre telles quelles, donc leur rendu ne change pas ; un `label()` qui ne renvoie pas une chaîne ne lève plus de `TypeError` dans l'en-tête de groupe d'un champ autre qu'`EnumField` ;
- l'en-tête de groupe d'un champ autre qu'`EnumField` ne traduit toujours pas un cas `TranslatableInterface` : aucun traducteur n'atteint ces champs, comme le décrit `docs/fields.md` ;
- le bras des enums pures de `getGroupLabelFor()` reste hors de la classe et affiche toujours le nom du cas (revu par BKL-337, voir l'amendement) ;
- DEC-027 reste en vigueur ; seule son alternative « une classe utilitaire partagée » est revue ici.

Amendement (2026-09-24, BKL-337) : le bras des enums pures de `getGroupLabelFor()` passe désormais lui aussi par `EnumCaseLabel::resolve()`, avec `null` comme traducteur et le nom du cas comme repli : l'en-tête de groupe d'une enum pure qui définit `label()` affiche ce libellé. La clé de tri `getGroupSortValue()` reste `$value->name` : l'ordre et les frontières des groupes ne changent pas. Un cas pur qui implémente `TranslatableInterface` n'est toujours pas traduit sur un champ autre qu'`EnumField` (aucun traducteur ne l'atteint) et reçoit `label()` ou son nom. Raison : un en-tête de groupe a besoin d'un texte à afficher, pas d'une identité à sérialiser, et le `EnumType` de Symfony applique la même précédence aux enums pures (`TranslatableInterface`, sinon `$case->name`). C'est un changement de rendu, consigné dans `CHANGELOG.md`.

## DEC-033 - Un champ calculé est recalculé à l'envoi par un écouteur `FormEvents::SUBMIT`, à partir des valeurs de l'objet

Statut : accepted

Contexte : `AbstractField::getFormOptions()` désactive un champ calculé, et `DataMapper::mapFormsToData()` de Symfony saute tout enfant désactivé. `computeValue()` n'avait qu'un appelant, l'endpoint d'aperçu (`ReactiveFormController::compute()`) : rien ne recalculait la valeur à l'envoi. Une création enregistrait `null` dans chaque champ calculé, et une édition lui laissait sa valeur précédente, alors que le formulaire affichait le résultat. BKL-105 annonçait pourtant des champs calculés recalculés côté serveur. Le mainteneur a tranché le 2026-09-21 pour un recalcul à l'envoi (BKL-352).

Alternatives écartées :

- documenter le champ calculé comme un simple aperçu, que l'application calcule et stocke elle-même : écartée par l'arbitrage du mainteneur, elle transformait une fonctionnalité annoncée en affichage ;
- appeler un service après `isValid()` à chaque point d'enregistrement (création, édition, deux actions de relation, modale CRUD, création inline) : six à sept appels dont l'oubli d'un seul serait un défaut silencieux, et une validation qui lirait l'ancienne valeur du champ calculé ;
- alimenter `computeValue()` avec les chaînes brutes de la requête, comme l'aperçu : la requête n'est pas filtrée par le formulaire, si bien qu'un utilisateur pourrait y forger la valeur d'un champ que `hideOnForm()` ou `setPermission()` lui retire, et le résultat calculé à partir d'elle serait enregistré.

Decision : la classe interne `LumineAdmin\Form\EventListener\ComputedFieldListener` (`@internal`) est attachée par `AdminController::buildEntityForm()`, qui sert la création, l'édition, les actions de relation et la modale CRUD, et par `InlineCreateController::buildInlineCreateForm()`. Elle reçoit la liste des champs à partir de laquelle le formulaire a été construit. Sur `FormEvents::SUBMIT`, que `Form::submit()` émet après avoir copié les valeurs soumises dans l'objet et avant `FormEvents::POST_SUBMIT`, où tourne la validation, elle lit une seule fois sur l'objet les champs observés par chaque champ calculé, puis écrit dans l'objet le résultat de `computeValue()` pour chaque champ calculé de la liste. La classe est construite par `new` pour chaque formulaire ; son argument `array` n'étant fourni par aucun service, `src/Form/EventListener/` est exclu de l'enregistrement automatique dans `config/services.yaml`.

Consequences :

- une création et une édition enregistrent la valeur calculée, et les contraintes posées sur la propriété calculée valident cette nouvelle valeur ;
- à l'envoi, la closure reçoit les valeurs typées de l'objet (`float`, `int`, `string`, cas d'enum, `DateTimeInterface`, ou, pour un `RelationField`, l'entité liée — une `Collection` d'entités avec `multiple()`), alors que l'aperçu lui passe les chaînes du formulaire, l'identifiant pour une relation simple et rien sous son propre nom pour une relation `multiple()`, dont le contrôleur d'aperçu ne normalise pas la clé à crochets : elle doit accepter les deux, en convertissant ses entrées ; une relation observée ne doit pas être castée vers un scalaire, il faut comparer sur l'identifiant de l'entité, ou ne pas l'observer ;
- un champ observé absent du formulaire contribue la valeur déjà stockée sur l'objet ;
- un champ calculé retiré du formulaire par `hideOnForm()` ou par un `setPermission()` refusé n'est ni prévisualisé ni écrit ;
- une propriété calculée sans mutateur est ignorée et garde sa valeur ;
- le calcul se fait en une passe : un champ calculé qui en observe un autre lit la valeur stockée de ce dernier avant l'envoi, ce que fige un test unitaire ;
- les formulaires de `ModalAction` et `BulkAction`, qui ne sont pas liés à une entité par une `FieldCollection`, ne reçoivent pas l'écouteur ;
- la décision repose sur l'ordre des événements de `Form::submit()`, identique sur Symfony 6.4 et 8.1, et un test unitaire vérifie que la valeur recalculée est déjà sur l'objet à `POST_SUBMIT`.

## DEC-034 - Le tri par défaut d'une resource `reorderable()` est résolu dans `AbstractResource`, pour la liste, l'export et la navigation précédent/suivant

Statut : accepted

Contexte : DEC-029 laissait la résolution du `sort` vide dans `ResourceListComponent` (deux copies : `buildQueryBuilder()` et `buildGenericDataQuery()`). `AdminController::export()` et `findAdjacentRecords()` appellent directement `AbstractResource::buildFilteredQueryBuilder()`/`buildGenericDataQuery()` sans passer par le composant, et restaient donc en `id DESC` sur une resource `reorderable()` sans `sort` dans l'URL, alors que la liste affichait l'ordre du champ de réordonnancement (BKL-344).

Alternatives écartées :

- une nouvelle méthode publique appelée aux quatre sites : nouvelle API sur un point d'extension stable, et une sous-classe qui définirait une méthode de même nom avec une autre signature serait une erreur fatale PHP ; chaque nouvel appelant devrait en outre se souvenir de l'appeler ;
- un assistant privé dans `AdminController` : la règle vivrait alors dans deux classes ;
- un service résolveur dédié : une interface et un câblage DI pour une règle de trois lignes.

Decision : une méthode privée d'`AbstractResource`, `resolveSort(array $criteria): array`, appelée par `buildFilteredQueryBuilder()` et `buildGenericDataQuery()`, transforme un `sort` vide sur une resource `reorderable()` en le champ de réordonnancement ascendant, quel que soit `dir`. `ResourceListComponent` ne résout plus rien : il passe directement `$this->sort`/`$this->dir`. Ceci amende la phrase de DEC-029 « La résolution du tri par défaut (un `sort` vide) reste dans `ResourceListComponent` ». Aucune signature ne change.

Consequences :

- l'export et la navigation précédent/suivant suivent désormais le champ de réordonnancement sans `sort`, comme la liste ;
- tout appelant des deux méthodes sans `sort` sur une resource réordonnable obtient désormais cet ordre au lieu d'`id DESC` (changement de comportement, `CHANGELOG.md`) ;
- le champ de réordonnancement doit être mappé pour ces requêtes aussi ;
- la navigation précédent/suivant ignore toujours un tri choisi sur la liste, car les liens de ligne ne transportent aucun état de liste (BKL-354).

## DEC-035 - Un état d'infolist qui implémente `TranslatableInterface` est traduit par `InfolistRenderer`, via une clé privée `_display_state`, pas par les entrées elles-mêmes

Statut : accepted

Contexte : `InfolistRenderer::normalizeState()` transforme une `BackedEnum` en `->value` et une `UnitEnum` en `->name`. Rien dans `src/Infolist` ne traduisait avant ce ticket, et `templates/infolist/_entry.html.twig` affiche `item.state` sans filtre `trans`, aux trois endroits où un état est imprimé (badge, icône, texte). Un état qui est un cas d'enum implémentant `Symfony\Contracts\Translation\TranslatableInterface` s'affichait donc dans sa valeur brute, quelle que soit la locale. `BadgeEntry::resolveColor()` et `IconEntry::resolveIcon()`/`resolveColor()` reçoivent l'état après `formatStateUsing()`, et `colors()`/`icons()` le indexent via `stateKey()`, qui mappe un cas d'enum sur sa valeur : traduire dans `formatStateUsing()` rendrait la couleur dépendante de la locale, et sur Symfony 8 une `TranslatableMessage` renvoyée par `formatStateUsing()` n'est plus `Stringable` du tout (BKL-339).

Alternatives écartées :

- un filtre `|trans` systématique dans `templates/infolist/_entry.html.twig` : traiterait toute donnée comme une clé de catalogue, un texte libre matchant une clé existante serait traduit par erreur, et le `trans()` propre à l'enum ne serait jamais appelé ;
- une méthode publique `withTranslator()` sur chaque entrée, comme le fait déjà `EnumField` : mute les builders applicatifs et ajoute une méthode publique à `BadgeEntry`, `IconEntry` et `TextEntry` pour un besoin qui ne concerne que le rendu ;
- traduire dans `formatStateUsing()` : rendrait la couleur et l'icône dépendantes de la locale via `stateKey()`, et une `TranslatableMessage` n'est pas `Stringable` sur Symfony 8 ;
- changer ce que reçoivent `color()`/`icon()`/`colors()`/`icons()` pour qu'ils voient l'état traduit : rupture de compatibilité sur des builders stables, documentée comme recevant l'état brut.

Decision : `InfolistRenderer::buildEntry()` traduit après coup, à partir d'une clé privée `_display_state` que chaque `buildRenderedData()` peut ajouter à côté de `state` (déjà normalisé sur l'état brut) et d'une clé privée `_display_from_callback` (bool) indiquant si `_display_state` vient de `displayStateUsing()` ; les deux clés sont retirées avant que le tableau ne quitte `buildEntry()`, et la traduction n'est appliquée que si `state` vaut encore exactement `normalizeState(_display_state)` — sinon une classe custom a déjà modifié `state` après avoir appelé `parent::buildRenderedData()` (point d'extension stable, `docs/public-api.md`) et cette modification est conservée telle quelle. `AbstractEntry`, `BadgeEntry` et `IconEntry` calculent `_display_state` à partir du nouveau hook `displayStateUsing()` (repli : l'état lui-même) et `_display_from_callback` à partir de sa seule présence. `InfolistRenderer::displayState()` traduit ce `_display_state` : un `\UnitEnum` passe par `LumineAdmin\Field\EnumCaseLabel::resolve()` (déjà utilisé par `EnumField`, DEC-027, DEC-032) quel que soit `_display_from_callback`, avec l'état déjà normalisé comme repli ; une autre valeur `TranslatableInterface` n'est traduite que si `_display_from_callback` est vrai et qu'un traducteur est présent ; sinon la valeur normalisée est gardée telle quelle. Le constructeur d'`InfolistRenderer` gagne un second argument optionnel, `?TranslatorInterface $translator = null`, auto-câblé par le glob de `config/services.yaml` ; les trois instances construites à la main dans les tests et `InfolistRendererTest` continuent de fonctionner sans lui.

Consequences :

- un état qui est un cas d'enum `TranslatableInterface` s'affiche traduit dans `TextEntry`, `BadgeEntry` et `IconEntry`, y compris dans une colonne `TableEntry` ou un schéma `RepeatableEntry`, car ceux-ci passent par `buildEntry()` pour chaque cellule — que l'entrée porte ou non un `displayStateUsing()` ;
- une valeur `TranslatableInterface` qui n'est pas une enum (un value object par exemple) n'est traduite que si elle a été produite par `displayStateUsing()` ; utilisée comme état brut sans ce hook, elle s'affiche via `normalizeState()` comme n'importe quel autre état, jamais traduite implicitement (AC4) ;
- `colors()`, `icons()` et les fermetures `color()`/`icon()` continuent de recevoir l'état d'avant traduction : la couleur et l'icône d'un état traduit restent celles de sa valeur brute, dans toutes les locales ; la bizarrerie connue de `stateKey(true)` valant `'1'` n'est pas touchée ;
- un état qui n'est ni une enum ni une autre valeur `TranslatableInterface` (chaîne, scalaire) n'est jamais traduit implicitement, même s'il coïncide avec une clé de catalogue existante ;
- une classe qui étend `AbstractEntry` (ou une classe `final` du bundle re-déclarée en interne) et modifie `state` après avoir appelé `parent::buildRenderedData()` n'est jamais écrasée par la traduction : celle-ci ne s'applique que quand `state` est encore la sortie brute de `normalizeState(_display_state)` ;
- **changement de comportement :** un état qui est une enum définissant seulement `label()` (sans `TranslatableInterface`) s'affiche désormais avec `label()` au lieu de sa valeur brute, comme le fait déjà `EnumField` (DEC-027) ;
- `displayStateUsing()` ne change que le texte affiché : `resolveState()`, la décision `empty`/placeholder et les couleurs/icônes restent calculés sur l'état avant ce hook ;
- sans traducteur (un `InfolistRenderer` construit à la main), la traduction est simplement sautée : l'enum suit alors les branches non-traducteur d'`EnumCaseLabel::resolve()` (`label()`, puis la valeur ou le nom) ;
- `InfolistRenderer` devient le cinquième appelant d'`EnumCaseLabel::resolve()`, ce qui amend la liste des appelants de DEC-032 et prolonge les points de rendu listés par DEC-027 et `docs/fields.md`.

## DEC-036 - Les liens de ligne transportent l'état de liste via un value object interne `ResourceListUrlState`

Statut : accepted

Contexte : DEC-034 laissait ouverte la dernière conséquence : « la navigation précédent/suivant ignore toujours un tri choisi sur la liste, car les liens de ligne ne transportent aucun état de liste » (BKL-354). Les liens de ligne (clic sur la ligne, Voir, Modifier) ne portaient aucun paramètre de requête, si bien que la page de détail et la page d'édition retombaient sur l'ordre et le sous-ensemble par défaut de la resource, et « retour à la liste » perdait le tri, les filtres, la recherche, l'onglet et la page. De plus, `app.request.query.all()` était fusionné tel quel dans les liens précédent/suivant : un paramètre `id` dans l'URL pouvait donc rediriger vers un autre enregistrement, et le lien Modifier de chaque ligne construisait son `_redirect` à partir de `app.request.requestUri`, qui pointe vers l'URL interne `/_components/...` après un re-rendu LiveComponent.

Alternatives écartées :

- ne transporter que le tri : n'aurait pas couvert les filtres, l'onglet et la suppression logicielle, pourtant nécessaires pour que précédent/suivant restent sur le même sous-ensemble que la liste ;
- stocker l'état de liste en session : état caché et partagé entre onglets du navigateur, alors que l'URL suffit et reste partageable ;
- une nouvelle méthode sur `AbstractResource` pour construire ces critères : nouvelle API sur un point d'extension stable, donc un risque de rupture BC (un paramètre ajouté, même avec valeur par défaut, est une erreur fatale PHP pour une sous-classe qui la redéfinit) ;
- étendre le value object stable `ResourceListState` (documenté comme API publique) : son contrat ne concerne que les callbacks de widgets, pas la construction d'URL ni le filtrage de critères ;
- un assistant privé dupliqué dans `ResourceListComponent` et `AdminController` : la règle de validation (quel tri, quel onglet, quels filtres sont légitimes) aurait vécu deux fois.

Decision : un nouveau value object `@internal` `LumineAdmin\Resource\ResourceListUrlState` (readonly, constructeur entièrement à valeurs par défaut, donc autowirable) lit un tableau de requête brut et le borne : `q`, `sort`, `dir`, `page`, `filters`, `showDeleted`, `tab`, `groupBy`, `groupDir`, et rien d'autre. `sort` n'est conservé que s'il est le champ de réordonnancement d'une resource `reorderable()` ou un champ déclaré dans `configureFields()`, triable et non masqué (un chemin de relation non déclaré comme `customer.name` est rejeté) ; `tab` seulement s'il est déclaré dans `configureTableTabs()` ; `groupBy` seulement s'il désigne un champ `GroupableFieldInterface` et `isGroupable()` ; `filters` ne garde que les clés des filtres déclarés dont la valeur extraite n'est pas vide. `toCriteria()` produit le tableau attendu par `AbstractResource::buildFilteredQueryBuilder()` ; `toQuery()` produit l'URL courte (uniquement les valeurs non par défaut), sans jamais émettre `id`, `resourceSlug` ni `_redirect`. `ResourceListComponent::getListUrlQuery()` l'expose au template `Table.html.twig` via un nouveau prop `listQuery`, à partir des props du composant (jamais de la Request), pour rester correct au premier rendu comme après un re-rendu Live. `AdminController::show()` et `edit()` construisent l'état une fois par requête et le passent à `findAdjacentRecords()` (dont la signature passe de `Request` à `ResourceListUrlState`) et aux templates ; les templates `show.html.twig`/`edit.html.twig` l'utilisent pour le fil d'Ariane, la flèche retour, précédent/suivant et le lien Annuler de l'édition, à la place d'`app.request.query.all()`.

Consequences :

- ceci complète la dernière conséquence ouverte de DEC-034 (« la navigation précédent/suivant ignore toujours un tri choisi sur la liste ») ; DEC-034 n'est pas modifié ;
- précédent/suivant et retour à la liste suivent désormais la recherche, le tri, les filtres, la suppression logicielle et l'onglet choisis sur la liste ;
- un paramètre de requête `id` ne peut plus détourner précédent/suivant vers un autre enregistrement, et un paramètre inconnu n'est plus jamais propagé (changement de comportement corrigeant un defaut latent, `CHANGELOG.md`) ;
- le lien Modifier d'une ligne ne pointe plus jamais vers l'URL `/_components/...` d'un LiveComponent après un re-rendu ;
- précédent/suivant ignorent volontairement le regroupement et la page : le regroupement ne fait que réordonner les lignes d'une page en PHP, il ne modifie pas la requête ; la page et le regroupement restent en revanche transportés vers les liens de retour à la liste ;
- une application qui surcharge `@LumineAdmin/components/ResourceList.html.twig` doit désormais passer `:listQuery="this.listUrlQuery"` à `LumineAdmin:Table`, sous peine de liens de ligne sans état.

## DEC-037 - `MoneyField` ne passe pas `input: 'string'` à `MoneyType` tant que le bundle supporte Symfony 6.4 à 7.2

Statut : accepted

Contexte : `docs/fields.md` affirmait que `MoneyField` « Uses `input=string` internally to preserve decimal precision on Doctrine `decimal` columns », ce qui est faux : `MoneyField::getFormOptions()` ne passe que `currency` à `MoneyType`, dont l'option `input` reste à sa valeur par défaut `float` (BKL-350). L'option `input` n'existe (`float`/`integer`) que depuis Symfony 7.1, et la valeur `string` que depuis Symfony 7.3 (`vendor/symfony/form/CHANGELOG.md`), alors que `composer.json` accepte `symfony/form ^6.4|^7.0|^8.0` et que la matrice Dagger teste 6.4 et 7.0 : le bundle ne peut donc pas la passer aujourd'hui.

Alternatives écartées :

- passer systématiquement `input: 'string'` : lève une `UndefinedOptionsException` sur 6.4/7.0, une valeur d'option invalide sur 7.1/7.2, et à partir de 7.3 fait échouer `StringToFloatTransformer::transform()` avec « Expected a numeric string. » sur toute entité dont la propriété est `float` (l'entité `Quote` de l'application de test, par exemple) dès que son formulaire d'édition se rend : rupture de compatibilité ;
- une méthode d'opt-in `withStringInput()` : une API dont le comportement — fonctionner ou lever une exception — dépendrait de la version de Symfony installée ;
- un transformateur de modèle propre au bundle : le montant transiterait toujours par un `float` via `MoneyToLocalizedStringTransformer`, sans gain de précision réel.

Decision : `MoneyField` continue de ne passer que `currency` à `MoneyType` ; la documentation (`docs/fields.md`, `website/src/content/docs/fields.md`) décrit ce comportement au lieu de l'ancienne affirmation fausse.

Consequences :

- le montant soumis transite par un `float` arrondi à deux décimales, quelle que soit la version de Symfony installée ;
- une propriété `string` (colonne Doctrine `decimal`) continue de fonctionner par la conversion implicite `float → string` de PHP, avec la précision d'un `float` (environ 15 chiffres significatifs), pas celle de la colonne ;
- à reconsidérer quand le plancher de compatibilité du bundle atteindra Symfony 7.3 ;
- les montants `string` de BKL-351 n'ont pas besoin d'`input: 'string'` pour fonctionner.

## DEC-038 - Le service `php` de Docker Compose tourne sous l'UID de l'hôte, pas en root

Statut : accepted

Contexte : le service `php` de `docker-compose.yml` tournait en root, donc chaque `composer install`, `importmap:install`, `cache:clear` et exécution de PHPUnit écrivait des fichiers appartenant à root dans le checkout monté en bind (`/srv`). `git worktree remove` s'est arrêté à mi-chemin sur le premier fichier root, détruisant des fichiers suivis. Le `chmod -R 0777` de la commande du service inversait aussi le bit d'exécution du `.gitkeep` suivi de `tests/Application/public/uploads/images`, salissant `git status` à chaque démarrage de la stack (BKL-325).

Alternatives écartées :

- garder l'image root et passer `-u "$(id -u):$(id -g)"` à chaque `exec` en réalignant l'UID de `www-data` par argument de build : tout appelant qui oublie `-u` recrée des fichiers root.

Decision : le service `php` déclare `user: "${HOST_UID:-1000}:${HOST_GID:-1000}"`, le Makefile exporte `HOST_UID`/`HOST_GID` depuis `id -u`/`id -g` pour toutes ses recettes, `HOME` vaut `/tmp` (l'UID n'a pas d'entrée `passwd`, `HOME` vaudrait `/` sinon, non inscriptible), le `chmod -R 0777` disparaît de la commande du service (l'image utilise son `CMD` par défaut `php-fpm`), et l'image pré-crée `/composer` en mode `1777` pour qu'un volume `composer_cache` neuf soit inscriptible par n'importe quel UID.

Consequences :

- les fichiers écrits dans la worktree appartiennent à l'hôte, plus à root ;
- repli `1000:1000` pour qui démarre la stack sans le Makefile (`docker compose up`) ;
- les volumes `composer_cache` existants doivent être recréés (migration documentée dans CONTRIBUTING.md) ;
- Dagger et la CI ne sont pas concernés : ils ne lisent ni `docker/php/Dockerfile` ni `docker-compose.yml` ;
- php-fpm ignore la directive `user = www-data` de son pool (NOTICE) quand il ne tourne pas en root ; ses workers tournent sous l'UID de l'hôte, sans changement de configuration du pool.

## DEC-039 - La réplication copie ou lie une association inverse listée selon la cardinalité du côté propriétaire

Statut : accepted

Contexte : `AdminController::replicate()` vidait toute association côté inverse non listée dans `configureReplicateFields()` en lui assignant une `ArrayCollection`, y compris une `OneToOne` inverse typée comme la classe liée (ou nullable) — une `TypeError`, donc une erreur HTTP 500, pas un no-op silencieux. Une association inverse *listée* n'était pas mieux traitée : `clone` étant une copie superficielle, le clone gardait par référence la `PersistentCollection` ou l'objet lié de l'ORIGINAL ; Doctrine n'écrit rien pour un côté inverse, donc après rechargement le clone n'avait aucun de ces enregistrements alors que l'original les gardait tous. C'est le cas de l'exemple documenté dans `docs/actions.md#replicateaction` : lister `items` (une `OneToMany` de `Order`) ne dupliquait aucun `OrderItem` (BKL-363).

Alternatives écartées :

- conserver le contrat de BKL-350 et ne corriger que la `TypeError` : laisse la duplication annoncée par la documentation totalement non implémentée ;
- dupliquer aussi les enregistrements liés d'une `ManyToMany` inverse : romprait la sémantique d'une relation de classification partagée (une étiquette, une catégorie) en créant des doublons que rien ne distingue des originaux ;
- étendre `ResourceMetadataInterface` pour exposer cette logique aux implémentations non-Doctrine : romprait la compatibilité (un paramètre ajouté, même par défaut, est une erreur fatale PHP pour une sous-classe qui la redéfinit) et le réplicat reste, depuis BKL-264, une fonctionnalité Doctrine uniquement.

Decision : pour chaque association du côté propriétaire, rien ne change (gardée par référence). Pour une association côté inverse non listée, le contrôleur fixe désormais explicitement `null` pour une association à valeur unique (`OneToOne` inverse) et une `ArrayCollection` vide pour une association à valeurs multiples. Pour une association côté inverse LISTÉE, la règle dépend de la cardinalité du côté PROPRIÉTAIRE (résolue via `$meta->getAssociationMappedByTargetField()` puis `$targetMeta->isCollectionValuedAssociation($mappedBy)`) : si le côté propriétaire est à valeurs multiples (`ManyToMany` inverse), le clone est LIÉ aux mêmes enregistrements liés (ajout à leur collection propriétaire, aucune duplication) ; sinon (`OneToMany`, ou `OneToOne` inverse — le côté propriétaire est `ManyToOne` ou `OneToOne`), chaque enregistrement lié est COPIÉ par un unique helper privé partagé avec la racine (`clone`, identifiants réinitialisés, ses propres associations inverses non gardées réinitialisées de la même façon, un seul niveau de profondeur, pas de récursion dans les petits-enfants), repointé vers le clone via son champ `$mappedBy`, et persisté aux côtés du clone, sans dépendre d'un cascade Doctrine. Le clone complet (copies enfants et collections côté clone comprises) est construit AVANT le `BeforeReplicate` ; l'ajout aux collections propriétaires `ManyToMany` et les `persist()` des copies n'ont lieu qu'après le contrôle `isPropagationStopped()`.

Consequences :

- l'exemple `items` de la démo (BKL-363) est désormais réellement dupliqué : chaque `OrderItem` du clone est un nouvel enregistrement pointant vers le clone, l'original conservant les siens inchangés ;
- les copies sont profondes sur un seul niveau : une association inverse d'un enfant copié est toujours réinitialisée, jamais copiée à son tour ;
- une `OneToOne` du côté propriétaire reste gardée par référence, jamais détachée : répliquer un enregistrement dont une `OneToOne` propriétaire pointe vers un enregistrement déjà lié viole donc l'éventuelle contrainte d'unicité de la colonne de jointure — lacune connue, hors périmètre de BKL-363 ;
- aucune dépréciation : rien n'est encore publié.
## DEC-040 - Un tri, chemin de relation compris, n'est honoré que pour un champ déclaré, triable, visible et autorisé

Statut : accepted

Contexte : `AbstractResource::buildFilteredQueryBuilder()` n'appliquait la garde « déclaré dans `configureFields()`, `isSortable()`, non masqué par `hideWhen()` » qu'au tri sur un champ direct ; un tri `sort=relation.champ` ne vérifiait que l'existence de l'association Doctrine `relation` et joignait `$relField` directement dans `ORDER BY`, sans passer par `configureFields()` ni par `setPermission()`. Le même défaut existait dans `buildGenericDataQuery()` pour le tri direct, qui vérifiait `isSortable()`/`hideWhen()` mais pas `setPermission()`. Un `sort=customer.name, e.email` traversait tel quel jusqu'à `QueryBuilder::orderBy()`. `ResourceListComponent::buildQueryBuilder()` transmet son LiveProp `sort` réinscriptible et `AdminController::export()` transmet `?sort=` brut ; les deux ne passent par aucune autre validation (BKL-362).

Alternatives écartées :

- autoriser tout `relation.*` dès qu'une `RelationField` nommée `relation` est déclarée : exposerait en tri toutes les colonnes de l'entité liée, y compris des colonnes jamais destinées à l'index ;
- faire correspondre `relation.<nameField>` à partir de `RelationField::forEntity()` : introduirait une fonctionnalité que l'interface n'émet jamais, pour un gain nul ;
- valider dans `ResourceListComponent` et `AdminController` : duplique la règle à deux endroits, et laisse la construction de requête elle-même ouverte à tout appelant direct.

Decision : un nouvel assistant privé `AbstractResource::isSortAllowed(FieldCollection $fields, string $sort): bool` applique la même règle que `FieldCollection::getSortableFields(?Security)` — déclaré, `isSortable()`, non masqué, autorisé par `setPermission()` — au `sort` complet, chemin de relation compris. `buildFilteredQueryBuilder()` ne joint et ne trie sur `rel_<relation>.<sous-champ>` que si `isSortAllowed()` accepte le `sort` dans son intégralité et que `<relation>` est une association Doctrine ; sinon l'ordre retombe sur `<alias racine>.<identifiant> DESC` et aucune jointure n'est ajoutée pour le tri. Le même assistant remplace la vérification inline de `buildGenericDataQuery()` pour le tri direct. La branche de réordonnancement (BKL-331/DEC-029) reste inchangée et prioritaire.

Consequences :

- un `sort=customer.name` non déclaré, ou déclaré sans `setSortable()`, masqué, ou refusé par `setPermission()`, retombe désormais sur l'ordre par défaut au lieu d'être honoré ;
- pour trier sur une propriété d'une entité liée, il faut désormais déclarer un champ pointé, par exemple `TextField::make('customer.name')->setSortable()->hideOnForm()` ;
- la correction s'applique à la fois à la liste, à son LiveComponent et à l'export CSV/XLSX, puisque les trois passent par `buildFilteredQueryBuilder()`/`buildGenericDataQuery()` ;
- le lien d'en-tête de tri de `Table.html.twig` transporte désormais `tab`, et les liens de `Pagination.html.twig` transportent `groupBy`/`groupDir`.
## DEC-041 - Le endpoint de calcul réactif reçoit une clé `relationship` optionnelle pour évaluer les champs d'un relation manager

Statut : accepted

Contexte : `lumine-reactive-form` n'était monté que sur les formulaires create/edit/modal CRUD de la ressource. Ni le formulaire de relation (`templates/relation/form.html.twig`) ni le formulaire d'inline create (`templates/resource/inline_create_form.html.twig`) ne le montaient, donc `withVisibleWhen()`, `withDisabledWhen()`, `withRequiredWhen()` et l'aperçu de `withComputedFrom()` n'y avaient aucun effet côté client. Pour le formulaire de relation, le simple montage du contrôleur ne suffit pas : le champ calculé appartient au `configureFields()` du relation manager, pas à celui de la ressource parente, donc `ReactiveFormController::compute()` doit pouvoir évaluer le bon jeu de champs (BKL-366).

Alternatives écartées :

- ne pas prévisualiser sur les formulaires de relation et documenter la limitation : rejeté par décision du mainteneur — le ticket demande explicitement de monter le contrôleur, pas de documenter une limite ;
- passer `relationship` dans la query string de `/admin/reactive/compute` plutôt que dans le corps JSON : rejeté, la requête est un POST JSON et toutes les autres clés (`resourceSlug`, `formValues`) sont déjà dans le corps — mélanger les deux conventions n'apporte rien ;
- un résolveur public partagé sur `AbstractResource` (ex. `resolveRelationManager()`) au lieu de dupliquer la boucle de résolution : rejeté, ce serait une nouvelle méthode d'extension publique pour un besoin interne à deux contrôleurs, alors que la duplication d'une boucle de 6 lignes est moins coûteuse qu'une nouvelle surface d'API publique à maintenir (voir `docs/public-api.md`).

Decision : le corps JSON de `POST /admin/reactive/compute` accepte une clé optionnelle `relationship` (string). Quand elle est présente, `ReactiveFormController` résout le relation manager de la ressource dont `getRelationship()` correspond, via une méthode privée qui duplique volontairement la boucle de `AdminController::resolveRelationManager()`, et évalue les champs calculés de `$rm->configureFields()` au lieu de ceux de `$resource->configureFields()`. `lumine-reactive-form` gagne une valeur Stimulus `relationship` (défaut `''`), envoyée dans le corps de la requête de calcul uniquement si elle est non vide, pour ne pas changer la charge utile des formulaires existants. `templates/relation/form.html.twig` et `templates/resource/inline_create_form.html.twig` montent désormais le contrôleur comme les autres formulaires d'entité.

Consequences :

- une relation non trouvée répond 404 JSON, un `relationship` non-string répond 400 JSON, exactement comme pour `resourceSlug` ;
- l'autorisation reste inchangée : seul `guard_role` protège l'endpoint, comme pour `resourceSlug` — aucune vérification supplémentaire liée à la relation elle-même n'est ajoutée ;
- la boucle de résolution du relation manager est dupliquée entre `AdminController` et `ReactiveFormController` ; c'est assumé tant qu'aucune troisième consommation n'apparaît ;
- un appelant existant de l'endpoint (sans `relationship`) n'est pas affecté : le comportement est octet pour octet identique.

## DEC-042 - Le endpoint de calcul réactif n'évalue que pour un appelant autorisé à créer ou éditer la ressource (ou la relation)

Statut : accepted

Contexte : `ReactiveFormController::compute()` (route `admin_reactive_compute`, `POST /admin/reactive/compute`) ne vérifiait que `guard_role`. Tout utilisateur back-office pouvait donc évaluer les closures `withComputedFrom()` de n'importe quelle ressource enregistrée, et depuis BKL-366 de n'importe quel relation manager, sur une entrée arbitraire (BKL-369). Le filtrage par champ (`getFormFields()`) est déjà en place et reste inchangé. La charge utile ne transporte ni id d'enregistrement, ni id parent, ni opération : seulement `resourceSlug`, `formValues` et, optionnellement, `relationship`.

Alternatives écartées :

- ajouter `recordId`/`operation` à la charge utile pour affiner la décision : rejeté, la charge est non fiable côté client et la closure calculée ne lit jamais l'enregistrement — un id fourni par le client n'apporterait aucune garantie ;
- exiger la permission de création ET d'édition : rejeté, cela ferait régresser un utilisateur autorisé à créer seulement, ou à éditer seulement, qui doit rester à 200 (AC3) ;
- extraire un service d'autorisation partagé avec `AdminController` : rejeté, surface plus grande pour un besoin ponctuel, avec risque d'édition parallèle sur `AdminController` (des tickets parallèles le touchent) ; la ré-application locale des primitives existantes (`AdminPermission`, `AdminAuthorizationSubject`, `Security::isGranted()`) est déjà le patron suivi par `AutocompleteController` et `InlineCreateController`.

Decision : sans `relationship`, l'accès est autorisé si `isResourceActionGranted($resource, 'create', AdminPermission::Create)` OU `isResourceActionGranted($resource, 'edit', AdminPermission::Edit)` — miroir booléen, au niveau ressource (sans enregistrement), de `AdminController::denyUnauthorizedAction()`. Avec `relationship`, l'appelant doit d'abord détenir `LUMINE_ADMIN_EDIT` sur la ressource PARENTE (sinon 403, pour tout nom de relation, connu ou non — le relation manager n'est résolu qu'après, pour empêcher l'énumération des noms), puis passer `isRelationActionGranted($rm, 'create')` OU `isRelationActionGranted($rm, 'edit')` — miroir booléen de `AdminController::denyUnauthorizedRelationAction()`, moins la vérification du parent déjà faite. `guard_role` reste la première vérification ; le filtrage par champ est inchangé. Ce refus amende la conséquence de DEC-041 « l'autorisation reste inchangée : seul `guard_role` protège l'endpoint ».

Consequences :

- un utilisateur qui détient `guard_role` mais ni la création ni l'édition de la ressource reçoit 403, et aucune closure calculée de cette ressource ne s'exécute ;
- un utilisateur autorisé à créer seulement, ou à éditer seulement, reste à 200 — le filtrage par champ existant est la seule autre restriction ;
- la vérification a lieu avant tout appel à `configureFields()`/`getFormFields()`/`computeValue()` ;
- aucun nouveau service, voter, attribut de permission, méthode publique ou clé de configuration n'est ajouté ;
- écart accepté : `InlineCreateController::denyInlineCreateAccess()` vérifie la permission `Create` du voter et qu'une action `create` est configurée, mais ni `CreateAction::requireRole()` ni sa visibilité/désactivation conditionnelle — les deux vérifications que `isResourceActionGranted()` ajoute ici. Un utilisateur qui échoue à la fois le chemin de création (p. ex. `CreateAction::requireRole()`) et le chemin d'édition au niveau ressource atteint quand même le formulaire d'inline create, simplement sans aperçu en direct : l'endpoint répond 403 et le navigateur l'ignore silencieusement. Un utilisateur qui passe les vérifications d'édition obtient l'aperçu normalement. Suivi par BKL-377.
## DEC-044 - Le libellé d'une action groupée intégrée se traduit via une interface marqueur, pas via BulkActionInterface

Statut : accepted

Contexte : `BulkDeleteAction` et `BulkForceDeleteAction` retournent une clé du domaine `LumineAdminBundle` (`bulk.delete_selection`, `bulk.force_delete_selection`), mais `templates/components/ResourceList.html.twig` traduisait tout libellé d'action groupée sans domaine forcé, comme pour un `BulkAction` personnalisé — la clé brute s'affichait donc pour les deux actions intégrées (BKL-376).

Alternatives écartées :

- ajouter une méthode (`isBuiltIn()` ou similaire) à `BulkActionInterface` : rupture de compatibilité, `docs/public-api.md` classe `BulkActionInterface` comme point d'extension stable qu'une application peut implémenter directement, et précise déjà qu'aucune méthode n'y est ajoutée pour cette raison ;
- une méthode concrète (`hasLabelOverride()` ou équivalent), directement sur `BulkDeleteAction` et `BulkForceDeleteAction` — le patron effectivement suivi par BKL-314 sur `ExportAction`/`ImportAction`, deux classes `final` sans interface correspondante qu'une application pourrait implémenter — vérifiée en Twig avec `is defined`, comme la même boucle le fait déjà à `ResourceList.html.twig:618` pour `bulkAction.requiresConfirmationPrompt`. Ne casse aucune compatibilité et n'ajoute aucun type public ;
- vérifier `bulkAction is instanceof('...BulkDeleteAction') or bulkAction is instanceof('...BulkForceDeleteAction')` directement dans le template, aux deux endroits où le libellé est rendu : évite toute nouvelle interface, mais duplique la liste des deux classes à chaque site de rendu et oublie silencieusement toute future action groupée intégrée qui ne s'y ajouterait pas explicitement.

Decision : une nouvelle interface marqueur additive, `LumineAdmin\Action\BuiltInBulkActionInterface` (aucune méthode), implémentée uniquement par `BulkDeleteAction` et `BulkForceDeleteAction`. Le template la consulte via le test Twig `instanceof` déjà utilisé pour les autres interfaces de capacité (`TooltipActionInterface`, `ShortcutCapableInterface`, etc.) pour choisir le domaine `LumineAdminBundle` ; sans cette interface, le libellé reste traduit sans domaine forcé, comme avant ce correctif pour un `BulkAction` personnalisé. Contrepartie assumée : contrairement à la méthode concrète écartée ci-dessus, cette interface élargit la surface d'API publique stable — une application peut désormais l'implémenter elle-même pour faire traduire son propre libellé dans le domaine du bundle, et elle ne pourra plus être retirée sans rupture de compatibilité. Choisie malgré tout pour suivre le patron `is instanceof(...)` déjà établi pour les autres interfaces de capacité, plutôt que d'introduire une troisième convention (`is defined`) au même endroit du template.

Consequences :

- une future action groupée intégrée du bundle doit implémenter `BuiltInBulkActionInterface` pour voir son libellé traduit dans le domaine `LumineAdminBundle` ;
- une application implémentant `BulkActionInterface` directement n'est pas affectée : aucune méthode n'a été ajoutée à cette interface.
## DEC-043 - Une `OneToOne` propriétaire répliquée est vidée, copiée ou refusée selon `configureReplicateFields()`

Statut : accepted

Contexte : `AdminController::createReplicateCopy()` laissait toute association côté propriétaire, y compris une `OneToOne`, exactement telle que le `clone` PHP superficiel l'avait produite : le clone gardait la même valeur de colonne de jointure que l'original. Doctrine pose un index unique sur la colonne de jointure d'une `OneToOne` propriétaire à une seule colonne, non identifiante — sauf sous héritage `SINGLE_TABLE` ("STI"), où ni `ToOneOwningSideMapping::__construct()` (ORM 3) ni `ClassMetadataInfo::_validateAndCompleteOneToOneMapping()` (ORM 2.17) ne posent cet index, précisément parce que `! $isInheritanceTypeSingleTable` conditionne son ajout dans les deux versions. Là où l'index existe, le `flush()` du clone échouait par une violation d'unicité — une erreur HTTP 500, pas le no-op annoncé par DEC-039 pour le côté propriétaire. Le même défaut touchait un enregistrement enfant copié sous DEC-039 (une `OneToMany` ou une `OneToOne` inverse listée) dès que cet enfant portait lui-même une `OneToOne` propriétaire autre que sa référence retour. C'était la lacune connue documentée dans `docs/actions.md#replicateaction` (BKL-363).

Alternatives écartées :

- mettre systématiquement `null`, quelle que soit la nullabilité de la colonne : lève une `TypeError` sur une propriété typée non nullable et échoue de toute façon sur une colonne `NOT NULL` ;
- copier automatiquement en profondeur sans exiger de liste explicite : créerait des enregistrements liés que le développeur de la ressource n'a pas demandés, à l'encontre de la sémantique jusqu'ici opt-in de `configureReplicateFields()` ;
- mettre `null` provisoirement et laisser un listener `BeforeReplicate` réassigner la valeur : lève la même `TypeError` sur une propriété typée non nullable avant même que le listener s'exécute, et ajoute une indirection que rien ne justifie (YAGNI) ;
- remplacer l'exception par un message flash et continuer sans écrire l'association : masque une erreur de configuration statique du développeur de la ressource derrière un comportement runtime silencieux, alors qu'elle est détectable par construction.

Decision : un nouvel assistant privé `isUniqueOwningOneToOne()` décide à partir du mapping lui-même, jamais d'une hypothèse : pour une jointure à une seule colonne, il lit `joinColumns[0]->unique` (ORM 3) / `joinColumns[0]['unique']` (ORM 2.17) ; pour une jointure composite (plusieurs colonnes), Doctrine ne pose aucun drapeau `unique` par colonne — les deux versions ajoutent à la place une contrainte de table nommée `<nomChamp>_uniq` à `$meta->table['uniqueConstraints']` (même structure de tableau, même clé, sur les deux versions), et c'est la présence de cette clé que l'assistant vérifie dans ce cas. Une association n'est donc concernée par la règle que si son mapping la marque effectivement unique, d'une façon ou de l'autre — jamais parce qu'elle est une `OneToOne` propriétaire tout court. `createReplicateCopy()` reçoit un paramètre `$backReferenceField` supplémentaire (la référence retour `$mappedBy` d'un enfant copié sous DEC-039, à ne jamais toucher) et applique, pour chaque association côté propriétaire de type `OneToOne` qui n'est ni dans `$keptFields` ni la référence retour ni un identifiant ni jugée non unique par `isUniqueOwningOneToOne()` (auquel cas elle est laissée intacte, gardée par référence comme une `ManyToOne`) : si la valeur courante du clone est `null`, rien ne change ; sinon, si la colonne de jointure est nullable, elle est mise à `null` ; sinon, une `\LogicException` est levée, nommant l'entité, l'association et `configureReplicateFields()`. `configureReplicateFields()` accepte désormais aussi le nom d'une `OneToOne` propriétaire dont le mapping la marque unique : listée, la valeur courante est copiée en profondeur sur un seul niveau par le même `createReplicateCopy()` (nouvelle instance, identifiant régénéré, ses propres associations inverses non listées réinitialisées, ses propres `OneToOne` propriétaires soumises à la même règle), avant `BeforeReplicate`, et la copie n'est persistée qu'après le contrôle `isPropagationStopped()`, en relisant la valeur courante du clone (un listener a pu la remplacer). Le refus étant levé à l'intérieur de `createReplicateCopy()`, qui s'exécute avant tout persist/flush et avant `BeforeReplicate`, rien n'est jamais écrit dans le cas refusé. Lister une `ManyToOne` ou une `ManyToMany` propriétaire reste sans effet ; lister une `OneToOne` propriétaire dont le mapping ne la marque pas unique reste également sans effet, l'association restant gardée par référence. Le cas `SINGLE_TABLE` (STI) n'est qu'un exemple courant de mapping non unique — Doctrine omettant le drapeau par défaut là — pas la règle elle-même : une `OneToOne` sous STI déclarée avec `#[JoinColumn(unique: true)]` explicite reste, elle, soumise à la règle du null/copie/refus.

Consequences :

- remplace la conséquence de DEC-039 qui qualifiait ce cas de « lacune connue, hors périmètre de BKL-363 », à l'exception d'une association dont le mapping ne la marque pas unique (dont le cas STI par défaut), qui n'a jamais connu ce bug puisque son flush n'a jamais violé de contrainte d'unicité ;
- le refus reste une erreur HTTP 500 en production, mais déterministe et levée avant toute écriture, contrairement à la violation de contrainte SQL qu'il remplace ;
- la référence retour en mémoire d'une cible copiée (son côté inverse, si l'association est bidirectionnelle) reste `null` jusqu'au rechargement, comme toute association inverse non listée d'un enregistrement copié ;
- la `ManyToMany` propriétaire n'est pas affectée : elle reste liée par référence comme avant ;
- une `OneToOne` propriétaire dont le mapping ne la marque pas unique (typiquement, mais pas exclusivement, sous héritage `SINGLE_TABLE`) reste, elle aussi, liée par référence, listée ou non : la duplication ne peut alors jamais provoquer la violation que cette décision corrige par ailleurs ;
- une jointure composite (plusieurs colonnes) unique via la contrainte de table `<nomChamp>_uniq` suit désormais la même règle qu'une jointure à une seule colonne, au lieu d'être traitée comme non unique et de régresser vers le 500 de contrainte SQL que cette décision corrige.

## DEC-045 - Une `ManyToMany` propriétaire répliquée reçoit sa propre collection, liée aux mêmes enregistrements

Statut : accepted

Contexte : `AdminController::createReplicateCopy()` produit le clone par un `clone` PHP superficiel. Une `ManyToMany` propriétaire (par exemple `Product::$tags`) gardait donc la même instance de `Collection` que l’original jusqu’au `flush()` : un listener `BeforeReplicate` qui vidait ou modifiait la collection du clone (`$event->clone->getTags()->clear()`) vidait aussi celle de l’original, dont les lignes de jointure étaient supprimées au flush. DEC-043 qualifiait cette association de « liée par référence », ce qui masquait le partage du conteneur.

Alternatives écartées :

- implémenter `__clone()` sur les entités, ou demander aux applications de cloner la collection dans leurs listeners : reporte sur chaque consommateur un défaut du framework, et irait à l’encontre de l’esprit de `docs/actions.md`, qui précise déjà, pour la copie des enregistrements listés (`OneToMany`), qu’aucun `__clone()` n’est nécessaire ;
- reporter la copie du conteneur dans `replicate()` : `createReplicateCopy()` est le point de passage unique des copies racine, enfant (DEC-039) et `OneToOne` copiée (DEC-043), et le listener ne voit le clone qu’après lui.

Decision : dans `createReplicateCopy()`, toute association côté propriétaire à valeur de collection (donc une `ManyToMany`) reçoit, quel que soit le contenu de `$keptFields`, une nouvelle `ArrayCollection` construite à partir de `toArray()` de la collection courante lorsque celle-ci est une `Collection`. Les éléments restent partagés par référence : aucun enregistrement lié n’est dupliqué, seul le conteneur est nouveau. La valeur est lue et écrite via `ClassMetadata::getFieldValue()`/`setFieldValue()`, sans réflexion sur la classe runtime (un proxy classique de l’ORM 2 masque les propriétés). Aucune API publique n’est modifiée ; `createReplicateCopy()` reste privée.

Consequences :

- précise la conséquence de DEC-043 selon laquelle la `ManyToMany` propriétaire « reste liée par référence » : les enregistrements liés restent partagés, mais le conteneur ne l’est plus ;
- aucun changement observable sans listener ou code d’entité modifiant la collection du clone avant le flush ;
- s’applique aussi aux enregistrements enfants copiés (DEC-039) et aux cibles `OneToOne` copiées (DEC-043), qui passent par la même méthode.
## DEC-046 - Un handler de `BulkAction` reçoit la ressource en troisième argument positionnel

Statut : accepted

Contexte : `BulkAction::execute()` reçoit déjà l'`AbstractResource`, mais appelait le handler avec `($ids, $dataProvider)` seulement. Les identifiants soumis sont ceux que rend `getEntityIdentifier()` de la ressource (un slug, par exemple), et non forcément des clés primaires ; un handler ne disposant que du fournisseur de données ne pouvait les résoudre que par clé primaire (`findOne()`), alors que le contrôleur et les actions groupées intégrées passent par `findDataItem()` de la ressource. Le handler de démonstration `publish` d'`ArticleResource` agissait ainsi sur un autre enregistrement que celui autorisé par le contrôleur lorsque le slug d'un article était égal à l'id d'un autre (BKL-371). Les hooks `validateUsing()`/`before()`/`after()` de la même action reçoivent déjà `($ids, $dataProvider, $resource)` via `executeWithLifecycle()`, et des fermetures à deux paramètres y fonctionnent sans problème.

Alternatives écartées :

- détecter l'arité du handler par réflexion (`ReflectionFunction`) et ne passer la ressource qu'aux handlers à trois paramètres : même surface de rupture (un troisième paramètre optionnel d'un autre type ou un handler variadique seraient comptés « 3 ou plus » et recevraient la ressource quand même), pour plus de code et un coût de réflexion à chaque appel ;
- une méthode dédiée `handleWithResource()` : une seconde API de handler parallèle, et la forme constructeur `BulkAction::make($name, $handler)`, celle de la démonstration, resterait sans accès à la ressource (YAGNI/KISS) ;
- un paramètre par défaut ou une nouvelle méthode sur `BulkActionInterface` : rupture de compatibilité pour toute application qui implémente l'interface directement, contraire à `docs/public-api.md`.

Decision : `BulkAction::execute()` appelle toujours le handler avec la ressource en troisième argument positionnel : `($this->handler)($ids, $dataProvider, $resource)`. PHP ignore silencieusement les arguments en trop passés à une fonction, fermeture ou méthode utilisateur, donc un handler qui ne déclare que `$ids` et `$dataProvider` continue de fonctionner sans changement. Le précédent est le même mécanisme que `LifecycleActionTrait::executeWithLifecycle()`, qui passe déjà ces trois arguments aux hooks documentés comme stables. Ni `BulkActionInterface`, ni la signature de `execute()`, ni le contrôleur ne changent. Le contrat `(array $ids, DataProviderInterface $dataProvider, AbstractResource $resource)` est documenté dans `docs/actions.md` et `docs/public-api.md` ; le handler de démonstration `publish` résout désormais ses ids par `$resource->findDataItem($id)`.

Consequences :

- les handlers touchés sont des exemples, pas une liste exhaustive : une fonction interne PHP acceptant moins de trois arguments, utilisée directement comme handler, lève une `ArgumentCountError` ; un handler dont le troisième paramètre optionnel a un type incompatible (`?array`, `bool`) lève une `TypeError` ;
- cas silencieux : un handler dont le troisième paramètre optionnel est sans type, ou typé `mixed`, `object` ou un type parent de la ressource, reçoit la ressource à la place de sa valeur par défaut (par exemple `function (array $ids, DataProviderInterface $dp, $dryRun = false)` voit un `$dryRun` truthy) ;
- un handler variadique ou lisant `func_get_args()` voit un élément de plus ;
- aucun de ces cas n'est un handler d'action groupée réaliste : certains sont une erreur franche, d'autres un changement silencieux ;
- `ModalAction` reste inchangée : son handler ne reçoit toujours pas la ressource.

## DEC-047 - La réplication applique aussi les contrôles de création

Statut : accepted

Contexte : `AdminController::replicate()` persiste un nouvel enregistrement mais ne vérifiait que le rôle de garde, la configuration de `ReplicateAction`, son `requireRole()`, le jeton CSRF, l'existence de l'enregistrement, ses `visibleWhen()`/`disabledWhen()` et la permission `LUMINE_ADMIN_REPLICATE`. Le votant associe cette permission à `canEdit()`/`canEditRecord()`, jamais à `canCreate()`. Un utilisateur autorisé à modifier et à répliquer créait donc des enregistrements alors que `canCreate()` le refusait, ou que la `CreateAction` était réservée à un rôle, masquée ou désactivée. Tous les autres points d'entrée de création (page de création, modale CRUD, création en ligne) appliquent ces contrôles (BKL-383).

Alternatives écartées :

- (a) comportement voulu, clos par la seule documentation : rejeté par l'utilisateur le 2026-09-30 ;
- (b) version souple, n'exigeant que `canCreate()` et n'appliquant le rôle et les conditions de la `CreateAction` que si elle est configurée : rejetée, car retirer la `CreateAction` est la manière habituelle de désactiver la création et les autres points d'entrée traitent déjà une action non configurée comme un refus ;
- (c) un service d'autorisation partagé : rejeté conformément à DEC-042.

Decision : `replicate()` appelle `denyUnauthorizedAction($resource, 'create')` après ses propres contrôles (permission `LUMINE_ADMIN_REPLICATE` comprise). Le bouton de duplication des pages d'édition et de détail applique les mêmes contrôles via `isCreateActionGranted()`, avec un sujet `null` pour les conditions de la `CreateAction`.

Consequences :

- rupture de compatibilité pour une ressource déclarant `ReplicateAction` sans `CreateAction` : elle ne peut plus répliquer tant qu'elle ne déclare pas une `CreateAction` que l'utilisateur satisfait ;
- les 10 fixtures de test de `tests/Fixtures/Admin/Replicate/` déclarant `ReplicateAction` ont reçu une `CreateAction` ;
- sans `doctrine/orm`, la réponse 403 précède la 501.
## DEC-048 - Le bouton « + » de `withAllowCreate()` est décidé à la construction du formulaire par un service partagé avec l'endpoint

Statut : accepted

Contexte : depuis BKL-377, `InlineCreateController::denyInlineCreateAccess()` répond 403 à un utilisateur privé de `CreateAction::requireRole()` de la ressource cible, ou dont l'action `create` est masquée/désactivée par `visibleWhen()`/`disabledWhen()`. Le bouton « + » de `RelationField::withAllowCreate()`, lui, était posé sans condition par `getFormOptions()` : l'utilisateur voyait un bouton, l'ouvrait et obtenait un 403 dans la modale (BKL-386).

Alternatives écartées :

- une vérification côté template (`FieldRow.html.twig`, deux branches) : la logique d'autorisation sortirait des services, serait dupliquée sur les branches autocomplétion et sélection simple, et le template n'a pas accès aux vérifications de l'action ;
- une quatrième copie privée des vérifications dans `AdminController` : c'est la dérive que DEC-042 acceptait à trois exemplaires, et un bouton qui diverge de son endpoint est précisément le défaut à corriger ;
- une nouvelle méthode sur `FieldInterface` : rupture de compatibilité pour toute implémentation tierce, alors que seul `RelationField` est concerné.

Decision : un service sans état, `LumineAdmin\Security\InlineCreateAccess` (dépendances `Security` et `ResourceRegistry`), porte les vérifications de création dans l'ordre historique de `denyInlineCreateAccess()` (permission `Create` du voter, `canCreate()`, action `create` configurée, son rôle, sa visibilité/désactivation avec un sujet `null`). `denialReason()` renvoie `null` ou le motif du refus ; `InlineCreateController` le transforme en 403, donc l'endpoint et le bouton partagent une seule source. `withoutUnauthorizedInlineCreate()` retire les attributs `data-lumine-inline-create*` des options d'un `RelationField` dont la cible est inconnue ou refusée ; il est appelé dans les trois constructions de formulaire qui rendent un champ : `AdminController::buildEntityForm()`, `AdminController::buildModalActionForm()` et `InlineCreateController::buildInlineCreateForm()`. Rien n'est mémorisé : rien à réinitialiser sous un runtime à workers.

Consequences :

- précise DEC-042 (« pas de service d'autorisation partagé ») pour le seul chemin de création inline : les copies de `AdminController::denyUnauthorizedAction()` et de `ReactiveFormController::isResourceActionGranted()` restent ; `InlineCreateControllerTest::testCreateEntryPointsAgreeOnAccess` garde la page de création, la modale CRUD et l'endpoint inline, mais pas la copie réactive, qui n'est couverte que par ses propres tests (`ReactiveFormControllerTest`), sans garde d'accord avec les autres ;
- `AdminController` et `InlineCreateController` reçoivent `InlineCreateAccess` en argument de constructeur : un code qui les instancie à la main doit le fournir ;
- le bouton est absent des trois constructions de formulaire qui rendent un `RelationField` (`AdminController::buildEntityForm()` : création, édition, relation, modale CRUD ; `AdminController::buildModalActionForm()` : formulaire d'une `ModalAction`, dont `getFields()` accepte n'importe quel `FieldInterface` ; `InlineCreateController::buildInlineCreateForm()` : dialogue inline) pour un utilisateur qui recevrait un 403 de l'endpoint ; un slug cible inconnu masque le bouton (l'endpoint répondrait 404) ;
- le message de l'exception 403 de l'endpoint est désormais celui de `denialReason()` pour les rôles manquants (statut inchangé).

## DEC-049 - Le votant est le seul juge de `canCreate()`, création inline comprise

Statut : accepted

Contexte : `InlineCreateAccess::denialReason()`, source unique de l'endpoint `/admin/inline-create/{resourceSlug}` et du bouton « + » de `RelationField::withAllowCreate()`, évaluait `canCreate()` lui-même (refus si `false`, refus si le rôle renvoyé n'est pas accordé), en plus de la permission `LUMINE_ADMIN_CREATE`. La page de création (`AdminController::denyUnauthorizedAction()`) et le bouton `isCreateActionGranted()` n'ont pas cette étape : ils s'en remettent au votant, et `ResourcePermissionVoter` associe `LUMINE_ADMIN_CREATE` à `canCreate()`. Avec le votant par défaut, l'étape inline est donc inatteignable. Avec un votant d'application qui accorde `LUMINE_ADMIN_CREATE` sur une ressource dont `canCreate()` renvoie un rôle (ou `false`), un utilisateur sans ce rôle ouvrait `/new` et créait, alors que le « + » était masqué et que l'endpoint inline répondait 403. Cela contredisait la docstring de `InlineCreateAccess` (« les contrôles sont ceux de la page de création »), qui renvoyait à DEC-048. Défaut relevé à la revue de BKL-391 (BKL-395).

Alternatives écartées :

- (a) ajouter l'étape `canCreate()` à la page de création et à ses points d'entrée voisins (modale CRUD de création inline, réplication via `denyUnauthorizedAction()`, boutons « Nouveau » et de duplication via `isCreateActionGranted()`) : rejeté par l'utilisateur le 2026-10-01, car le hook deviendrait une seconde autorité qu'un votant d'application ne pourrait plus lever, contrairement à `docs/security.md` (les votants d'application remplacent les hooks de ressource du votant de repli) ;
- (b) ne retirer que la branche du rôle et garder `canCreate() === false` : rejeté, même divergence pour un votant qui accorde sur `false`.

Decision : `InlineCreateAccess::denialReason()` n'évalue `canCreate()` que par la décision `LUMINE_ADMIN_CREATE` du votant. Les autres vérifications (action `create` configurée, son `requireRole()`, ses `visibleWhen()`/`disabledWhen()` avec un sujet `null`) et leur ordre sont inchangés.

Consequences :

- avec le votant par défaut, ni le statut ni le message ne changent (403 pour `false` ou un rôle manquant, bouton masqué) : le votant refusait déjà ces cas avant l'étape retirée, qui n'était donc jamais atteinte ;
- avec un votant d'application qui accorde, le dialogue inline et le bouton suivent désormais `/new` ;
- amende DEC-048 : son ordre historique perd l'étape `canCreate()`, et l'affirmation de la docstring de `InlineCreateAccess` selon laquelle les contrôles sont ceux de la page de création vaut désormais pour l'ensemble des contrôles, seul leur ordre différant, ce qui touche le message et jamais l'issue ;
- les tests unitaires de BKL-391 qui épinglaient la branche retirée sont remplacés ;
- `grep -rn "canCreate()" src` ne trouve plus l'appel que dans `AbstractResource` et `ResourcePermissionVoter`.
## DEC-050 - `getEntityIdentifier()` renvoie la forme chaîne d'un identifiant `Stringable`

Statut : accepted

Contexte : `getEntityIdentifier()` (typé `string|int`, fichier en `strict_types`) renvoyait `getId()` tel quel ; un identifiant `Uuid`/`Ulid` de Symfony levait une `TypeError` sur tout chemin qui construit une URL ou un identifiant d'enregistrement : la liste, show, edit, la redirection après création, la réplication, la création inline, l'autocomplétion, le journal d'audit et le précédent/suivant, alors que les routes `{id}` (`[^/]+`) acceptent sa forme chaîne (BKL-393).

Alternatives écartées :

- (a) documenter que seuls les identifiants scalaires sont pris en charge : rejeté par l'utilisateur le 2026-10-01 ;
- (b) tout convertir en chaîne : changerait le type JSON de l'`id` des réponses d'autocomplétion et de création inline pour les identifiants entiers ;
- (c) dépendre de `symfony/uid` et tester `AbstractUid` : nouvelle dépendance pour un test que `\Stringable` couvre sans elle.

Decision : la méthode convertit un identifiant `\Stringable` avec `(string)` ; `int` et `string` passent inchangés ; la signature ne change pas.

Consequences :

- la forme chaîne doit être acceptée par `findDataItem()` (vrai pour `find()` de Doctrine sur une clé mappée avec les types `uuid`/`ulid` de Symfony ; un fournisseur de données non Doctrine doit l'accepter dans `findOne()`) ;
- un identifiant `BackedEnum` ou un autre objet non `Stringable` lève toujours une `TypeError` ;
- le précédent/suivant compare déjà par `strval` et les identifiants voisins, des objets `Uid` hydratés par Doctrine, sont convertis par le générateur d'URL.
## DEC-051 - Les `LIKE` construits par `LikePattern` déclarent `ESCAPE '!'`

Statut : accepted

Contexte : toutes les recherches insensibles à la casse du bundle (recherche de liste, filtre texte, recherche globale, autocomplétion de relation) sont de la forme `LOWER(x) LIKE LOWER(:p)`, avec une valeur produite par `LikePattern`, qui échappait `%`, `_` et l'antislash par un antislash. Aucune requête ne déclarait de clause `ESCAPE` : l'échappement ne tenait que là où l'antislash est le caractère d'échappement par défaut (PostgreSQL, MySQL). Sur SQLite et SQL Server, une recherche contenant `%`, `_` ou un antislash ne trouvait rien (BKL-394).

Alternatives écartées :

- l'antislash comme caractère d'échappement explicite : il s'écrit différemment dans un littéral SQL selon la plateforme (échappement par antislash de MySQL, `standard_conforming_strings` de PostgreSQL, `quote()` du pilote), et la suite PostgreSQL ne verrait pas une clause oubliée, puisque PostgreSQL retombe sur l'antislash par défaut ;
- `AbstractPlatform::escapeStringForLike()` de DBAL : il exige la plateforme à chaque point d'appel, alors que `LikePattern` est une classe statique sans dépendance, appelée depuis cinq sites.

Decision : `LikePattern` échappe `%`, `_` et `!` par `!` (un `!` devient `!!`, l'antislash reste littéral) et expose `LikePattern::ESCAPE_CLAUSE` (`ESCAPE '!'`). Chaque `LIKE` construit à partir de `LikePattern` se termine par cette constante : recherche de liste (`AbstractResource`), autocomplétion (`AutocompleteController`), recherche globale (`GlobalSearchComponent`), `Contains`/`NotContains`/`StartsWith`/`EndsWith` de `DoctrineDataQuery`. Le caractère `!` ne s'écrit que dans `LikePattern`. La suite PostgreSQL prouve la recherche de liste, le filtre texte (`Contains`), la recherche globale et l'autocomplétion : sans la clause, PostgreSQL retombe sur l'antislash et les tests de `!` et d'antislash échouent. Aucun test PostgreSQL n'atteint le fragment `StartsWith`/`EndsWith` de `DoctrineDataQuery` ; il est gardé par les assertions de chaîne exacte de `DoctrineDataQueryTest` (`testStartsWithPattern`, `testEndsWithPattern`) et par les cas `%` et `_` de `DoctrineDataQuerySqliteLikeTest`.

Consequences :

- un `!` saisi est doublé dans le motif ; l'antislash n'est plus échappé ;
- la classe de caractères `[` de SQL Server n'est pas échappée : Oracle rejette un caractère d'échappement suivi d'autre chose que `%`, `_` ou lui-même ; limite documentée et acceptée ;
- rupture de compatibilité pour un DQL d'application qui réutilise la sortie de `LikePattern` : il doit ajouter `LikePattern::ESCAPE_CLAUSE`, sinon `!` n'est plus interprété comme échappement sous PostgreSQL et MySQL ;
- `DoctrineDataQuery::addCriteria()` avec les opérateurs bruts `LIKE`/`NOT LIKE` est inchangé : l'appelant construit son motif.
