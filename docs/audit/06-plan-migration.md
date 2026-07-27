# Phase 5 — Plan de migration détaillé

> Découpage en étapes courtes, chacune testable indépendamment, pour migrer progressivement sans casser la plateforme en production. S'appuie sur [01](01-audit-existant.md)-[05](05-architecture-cible.md). Le développement effectif (Phase 6) ne commence qu'après l'étape 0 ci-dessous, prérequis technique incontournable, indépendant de toute validation fonctionnelle.

## Étape 0 — Mettre le projet sous contrôle de version ✅ Fait (commit `0b5d02a`)

**Constat initial** : le répertoire `e:\Projets_CREC\cooperation-universitaire` n'était **pas un dépôt Git**. Migrer un projet de cette taille sans versionnement interdit tout retour en arrière sûr en cas d'erreur.

**Réalisé** : `git init`, `.gitignore` (vendor/, node_modules/, .env, storage runtime), commit initial `0b5d02a`. Pour ne jamais faire entrer de secret dans l'historique, les Étapes 1 et 2 (nettoyage du code mort et des fichiers de config avec secrets en clair) ont été exécutées **avant** ce premier commit plutôt qu'après — vérifié par grep qu'aucun code ne référençait les fichiers supprimés avant suppression.

- **Fichiers concernés** : l'ensemble du projet (`git init`, `.gitignore` couvrant `vendor/`, `node_modules/`, `.env`, `storage/`).
- **Risques** : aucun si fait avant toute modification — action strictement additive.
- **Dépendances** : aucune, c'est le préalable à tout le reste.
- **Tests** : `git status` propre après le commit initial ; vérifier qu'aucun secret (`.env`, `config/mailold.php` avec mot de passe SMTP en clair) n'est committé — à exclure explicitement ou nettoyer avant le premier commit (cf. Étape 2).

---

## Étape 1 — Nettoyage du code mort (aucun changement fonctionnel) ✅ Fait

Purement soustractif : réduit le volume à migrer sans toucher au comportement de l'application. Vérifié par grep avant suppression qu'aucun fichier n'était réellement référencé ailleurs dans le code (0 résultat pour chacun).

- **Fichiers supprimés** :
  - Contrôleurs doublons morts : `AccordCooperationControllerold.php`, `olds/AccordCooperationControllerold.php`, `olds/AccordCooperationControllerNewOld.php` (+ dossier `olds/` supprimé), `ProjetControllerold.php`, `RequeteAjaxAdminControllerld.php`, `GererUtilisateurControllerOldNow.php`, `GenerateurPDFController copy.php`, `FrontendController1.php` (confirmé non routé nulle part), `app/AccordCooperationController.php` (racine, doublon égaré), `app/Http/Controllers/AccordCooperation.php` (modèle égaré, doublon de `app/AccordCooperation.php`).
  - Routes mortes : `web1.php`, `web2023.php`, `webNew.php`, `webold.php`, `webOld17092023.php`.
  - Modèles morts : `app/User_7.php`, `app/Univers.php`, `app/create_newsletter_table.php`.
  - Fichiers racine parasites : `env.txt`, `htaccess` (sans le point), `index.html` (page d'hébergeur).
- **Tests** : à faire dès que l'environnement d'exécution est disponible (Étape 3) — lancer l'application, parcourir les principales pages publiques et `/admin` pour confirmer l'absence de régression visible. Non bloquant pour la suite du nettoyage car purement soustractif et vérifié par recherche de références.

---

## Étape 2 — Assainir la configuration et les secrets ⚠️ Partiellement fait

- **Fait** : suppression de `config/appold.php` (contenait un `APP_KEY` en clair) et `config/mailold.php` (mot de passe SMTP en clair) — aucune référence à ces fichiers de config (`config('appold...')`/`config('mailold...')`) trouvée ailleurs dans le code, suppression sans risque fonctionnel. Fait **avant** le commit Git initial pour que ces secrets n'entrent jamais dans l'historique.
- **Reste à faire, hors périmètre de ce que je peux exécuter moi-même** : la **rotation effective** de l'`APP_KEY` de production et du mot de passe SMTP exposé. Ce sont des identifiants d'infrastructure réelle (accès au compte de messagerie, `APP_KEY` de l'environnement de production) — à faire par la DCUS/l'hébergeur, pas par une modification de fichier. Tant que ce n'est pas fait, considérer ces deux secrets comme compromis puisqu'ils ont circulé en clair dans le code source.
- **Risques** : la rotation de l'`APP_KEY`, une fois faite, invalide les sessions actives et les données chiffrées existantes (`Crypt::encrypt`) — à planifier hors heures d'affluence, avec communication aux utilisateurs connectés.
- **Tests** (après rotation) : connexion utilisateur, vérification que l'envoi d'e-mail fonctionne toujours avec les nouveaux identifiants SMTP.

---

## Étape 3 — Préparer l'environnement Laravel 12 / PHP 8.3 en parallèle

- **Fichiers concernés** : nouvel environnement (local/staging) avec PHP 8.3, sans toucher à la production existante.
- **Risques** : aucun sur la prod, c'est un environnement miroir.
- **Dépendances** : Étapes 0-2 faites sur la branche de travail.
- **Tests** : `php -v`, `composer check-platform-reqs` une fois les dépendances de l'étape 4 posées.

---

## Étape 4 — Monter les dépendances Composer ✅ Fait (branche `laravel-12-migration`)

- **Fait** : les 5 paliers réalisés et vérifiés un par un (boot, `route:list`, lecture de la base de dev via `migrate:status`), chacun commité séparément pour pouvoir revenir en arrière palier par palier :
  1. **Laravel 7 → 8** (commit `2477fd1`) : `laravel/framework ^8.54`, `laravel/ui ^3.0`, `fakerphp/faker` en remplacement de `fzaninotto/faker`. Correctif trouvé au passage : `config/app.php` avait `'timezone' => 'UTC+1'` (identifiant invalide, pas un fuseau IANA), faisait planter tout `artisan` sous PHP 8.2 — corrigé en `'Africa/Porto-Novo'`.
  2. **Laravel 8 → 9** (commit `eb54a90`) : `laravel/framework ^9.52`, `spatie/laravel-ignition` en remplacement de `facade/ignition`.
  3. **Laravel 9 → 10** (commit `679b190`) : `laravel/framework ^10.0`. `fideloper/proxy` et `fruitcake/laravel-cors` ne résolvaient plus contre L10 (abandonnés) — retirés plus tôt que prévu (initialement planifié en Phase 4 §10, avancé ici par nécessité), remplacés par les équivalents natifs `Illuminate\Http\Middleware\TrustProxies` et `Illuminate\Http\Middleware\HandleCors` (`config/cors.php` déjà compatible, mêmes clés).
  4. **Laravel 10 → 11** (commit `e91699b`) : `laravel/framework ^11.0`. **Constat qui révise le risque initialement estimé** : contrairement à l'hypothèse de la Phase 1 (`Kernel.php` "supprimé" en L11), l'ancien style `app/Http/Kernel.php` + `bootstrap/app.php` + `RouteServiceProvider` continue de fonctionner tel quel — seul le squelette par défaut d'un *nouveau* projet a changé, le mécanisme de binding sous-jacent n'a pas été retiré du framework. La réécriture vers `bootstrap/app.php` (déplacée en fin de cette étape ci-dessous) n'est donc plus bloquante pour la montée de version, seulement recommandée pour adopter pleinement les idiomes L12.
  5. **Laravel 11 → 12** (commit `4957d21`) : `laravel/framework ^12.0`, `phpunit ^11.0`. **Cible atteinte.** `composer audit` ne remonte plus aucune vulnérabilité (3 avant la montée).
- **Vérifié à chaque palier** : `php artisan --version`, `php artisan route:list` (stable à 349 routes du palier 2 au palier 5), `php artisan migrate:status` en lecture seule sur la base de dev réelle (confirmée par l'utilisateur comme environnement de travail légitime, non modifiée à ce stade — quelques migrations "Pending" pré-existantes constatées, sans lien avec cette montée de version, signalées mais non touchées).
- **Reste à faire** : réécriture de `app/Http/Kernel.php` vers `bootstrap/app.php` (cf. Étape 5 ci-dessous, désormais non bloquante mais toujours recommandée), réorganisation des dossiers (Étape 6), et le socle de tests Feature de non-régression mentionné ci-dessous — l'absence de suite de tests reste un risque réel malgré la réussite empirique de la montée de version : les vérifications faites ici (boot, routing, lecture BDD) ne couvrent pas la logique métier des ~60 contrôleurs.

> **Note toujours valable** : l'existant n'a aucun test métier (Phase 1 §6). La montée de version elle-même s'est faite sans casse détectable aux vérifications effectuées, mais un socle minimal de tests Feature « de non-régression » sur les parcours critiques (connexion, CRUD accord, CRUD projet, recherche publique) reste nécessaire avant l'Étape 9 (extraction des Services), pour détecter des régressions plus fines que le simple boot de l'application.

---

## Étape 5 — Migrer `Kernel.php` vers `bootstrap/app.php` ✅ Fait (commit `d37a851`)

- **Fait** : `bootstrap/app.php` réécrit en `Application::configure()->withRouting()->withMiddleware()->withExceptions()->create()`. Le routage reproduit à l'identique l'ancien `RouteServiceProvider::map()` via une closure `using` (le `Route::namespace('App\Http\Controllers')` est conservé tel quel) — **aucune des ~350 routes n'a été réécrite**, seule la structure de bootstrap a changé. `app/Http/Kernel.php`, `app/Console/Kernel.php`, `app/Exceptions/Handler.php` supprimés (tous redondants avec les défauts natifs de L12 ou vides de logique custom). `app/Providers/RouteServiceProvider.php` allégé à la seule constante `HOME` (encore référencée par 6 fichiers). Alias `auth`/`guest`/`cors` réassignés explicitement pour préserver leur comportement personnalisé (redirection vers `route('login')`, vers `RouteServiceProvider::HOME`).
- **Découverte annexe, sans lien avec cette étape** : `public/index.php`, `public/.htaccess`, `public/favicon.ico`, `public/robots.txt` étaient absents de la copie de travail depuis le tout premier commit Git (vérifié : jamais présents dans l'historique, donc pas une suppression accidentelle de ma part) — probablement un oubli lors de la copie du projet vers cet environnement de travail. `index.php` et `.htaccess` recréés avec le contenu standard Laravel 12 (fichiers génériques, jamais personnalisés par projet) car indispensables à toute requête HTTP réelle.
- **Tests faits** : `php artisan serve` + `curl` en conditions réelles (pas seulement `route:list`) — `GET /` renvoie 200 avec le HTML réel du site DCUS ; `GET /admin/dashboard` (protégée par `auth`/`verified`) redirige bien en 302 vers `/login` pour un visiteur non authentifié, confirmant que la protection fonctionne de bout en bout à travers tout le pipeline de middleware.

---

## Étape 6 — Réorganiser les dossiers (déplacement, pas de logique) 🔄 Partie 1 faite (commit à suivre)

- **Fait — modèles** : 51 modèles Eloquent déplacés vers `app/Models/` (`git mv`, historique préservé), `PDFGenerator.php` (pas un modèle) vers `app/Services/`. Toutes les références corrigées dans tout le projet (`use`, FQCN, cibles de relation en chaîne dans `hasMany`/`belongsTo`/`belongsToMany`) — deux passages nécessaires, le premier script manquait les références avec antislash de tête explicite (`\App\User::factory()`) ; vérifié 0 référence résiduelle après coup avec un script de vérification dédié plutôt qu'une simple relecture.
- **Vérifié en conditions réelles** : chargement Eloquent réel avec relations sur la vraie base de dev (`Partenaire::with('pays')->first()->pays->nom_pays` = "Bénin", 397 partenaires/395 accords/25 users), et test HTTP complet (accueil, `/contact`, `/actualites`, `/cartographie`, `/accords` en 200 ; `/admin/dashboard` en 302 vers `/login`).
- **Découverte annexe importante** (à traiter en Phase 4/5, pas corrigée ici) : la route publique `/partenaires` est **masquée par le dossier `public/partenaires/`** (stockage des logos/documents des partenaires) — confirmé par test réel : `/partenaires` renvoie le 404 générique du serveur (PHP ou Apache), pas celui de Laravel, alors que toutes les autres pages publiques testées fonctionnent. Tout serveur web standard sert d'abord un dossier existant sur le disque avant de router vers `index.php`. Solution standard Laravel identifiée (déplacer les uploads vers `storage/app/public` + lien symbolique `public/storage`) mais **non appliquée** : implique de migrer les chemins déjà enregistrés en base (`partenaires.logo`, `document`...), donc à valider avant toute action sur les données réelles.
- **Fait — contrôleurs** (commit `1cd7284`) : 52 contrôleurs de back-office déplacés vers `app/Http/Controllers/Admin/` (partition public/admin vérifiée par grep exhaustif sur les 3 fichiers de routes, aucun chevauchement). Import explicite `use App\Http\Controllers\Controller;` ajouté (nécessaire, la classe de base était avant dans le même namespace donc jamais importée). 5 fichiers confirmés morts supprimés au passage (`GererUtilisateur.php`, `UniversController.php`, `HomeController.php`, `MigrationDocumentAccordController.php`, `RoleController.php` — 0 référence trouvée nulle part). 190 références `"Controller@méthode"` corrigées dans `web.php`/`routes_supplementaires.php`, plus 17 références dans le tableau `Route::resources([...])` (motif sans `@`, repéré après une `ReflectionException` sur `PartenaireController` au premier `route:list` — corrigé et revérifié).
- **Contrôleurs API/Epes** : non créés pour l'instant — n'existent pas encore dans l'existant (Phase 2 : API et espace EPES sont des fonctionnalités à construire, pas à réorganiser). Seront ajoutés directement dans leur structure cible lors du développement des nouvelles fonctionnalités (Étape 12).
- **Dépendances** : Étape 5.
- **Tests faits** : `composer dump-autoload` (6971-6976 classes selon le commit, 0 erreur), `php artisan route:list` (350 routes), `php artisan tinker` (chargement modèle réel avec relations), `php artisan serve` + `curl` sur plusieurs pages publiques et admin (redirections `auth` vérifiées).

## Correction hors plan — collision route `/partenaires` ↔ dossier `public/partenaires/` ✅ Fait (commit `8cef228`)

Découverte lors des tests HTTP réels de l'Étape 6 (pas via `route:list`, qui ne l'aurait jamais révélée). Tout serveur web standard (Apache avec le `.htaccess` Laravel classique restauré en Étape 5, ou le serveur intégré PHP) sert d'abord un fichier/dossier existant sur le disque avant de router vers `index.php` — or `public/partenaires/` existe (stockage des logos/documents des partenaires), donc la route publique `/partenaires` ne recevait jamais la requête.

**Correctif appliqué** : renommage de l'URI en `/nos-partenaires` (le nom de route `getListPartenaires` reste inchangé, donc `resources/views/index.blade.php` et `partenaires.blade.php`, qui utilisent tous deux `route("getListPartenaires")` plutôt qu'un chemin en dur, n'ont nécessité aucune modification — vérifié par grep avant coup). Vérifié en conditions réelles : `/partenaires` renvoie toujours 404 (dossier réel, sans impact car plus aucun lien n'y pointe), `/nos-partenaires` renvoie 200 avec le contenu réel, liens de pagination générés automatiquement vers la nouvelle URL.

**Non appliqué, à valider avant toute action** : la solution alternative « propre » consisterait à déplacer les uploads vers `storage/app/public` + lien symbolique (convention Laravel standard, éliminerait cette classe de collision pour de bon), mais implique de migrer les chemins déjà enregistrés en base (`partenaires.logo`, documents des structures affiliées) — reporté à la Phase 3/5 (refonte BDD), qui nécessite une validation explicite avant toute action sur des données réelles.

---

## Étape 7 — Nouvelles migrations DB + ETL des données existantes ✅ Fait

**Décision de méthode (demandée explicitement par le porteur de mission) : bascule vers une base séparée plutôt qu'en place.** La base existante `base_dcus_cooperation` n'a jamais été modifiée. Une nouvelle base `base_dcus_cooperation_v2` a été créée à côté, avec le schéma cible de la Phase 3 (`database/migrations_v2/`, 11 fichiers, 53 tables), et une commande Artisan dédiée (`php artisan legacy:migrate-data`, `app/Console/Commands/MigrateLegacyDataCommand.php`) copie et transforme les données de l'une vers l'autre. Deux connexions nommées explicites dans `config/database.php` (`legacy` en lecture, `new` en écriture) éliminent tout risque de confusion avec la connexion par défaut.

**Résultat vérifié** (comptages ligne par ligne comparés entre les deux bases, plus échantillons ciblés) :

| Domaine | Constat |
|---|---|
| Référentiels, géographie | Copie identité intégrale (mêmes IDs), 0 perte. |
| Partenaires (399 lignes) | Copie intégrale + `categorie_institution` dérivée (`partenaire_etranger`=229, `universite_publique_beninoise`=112, `epes`=10, `autre`=48 pour les partenaires dont le champ `statut` était resté vide en base — limitation acceptée, corrigible plus tard via l'interface). Hiérarchie `partenaire_parent_id` (98 liens) vérifiée exacte. |
| Utilisateurs + RBAC | 25 utilisateurs migrés. RBAC legacy (`role_permissions`, non normalisé) transformé en `permissions`/`role_permission` normalisées (144 permissions distinctes, 604 liens rôle↔permission après dédoublonnage de doublons déjà présents en base). Le mécanisme parallèle `user_type` (Phase 1 §5.8) traduit en 3 rôles synthétiques plutôt que perdu. `user_partenaire_scopes` reconstruit depuis `users.universite_id` (14 liens) ; `structure_affiliee_id` volontairement non repris (interrogeait une table vide, donc sans effet réel en production). |
| Accords (406 lignes) | `accord_cadres` s'est révélé vide (0 ligne) en production : la fusion prévue en Phase 3 n'a eu aucune donnée à fusionner, seule `accord_cooperations` contenait des données réelles. `accord_partenaires` fusionne 813 lignes de `accord_cooperation_partenaire_relationships` + les 438 lignes de `etabl_cibles_accords` (92 avec une structure bénéficiaire précise + 346 en "Tous les établissements" via `partenaire_id` NULL + `appellation` — cf. Phase 3 §3, `partenaire_id` rendu nullable après clarification du porteur de mission : plus aucune perte de fidélité sur ce cluster). |
| Projets et cascade | Très peu de données réelles (2 projets). `beneficiaires_projets` reconstruit depuis le champ CSV `projets.partenaires_impliques`, la table du même nom n'ayant jamais eu de FK `projet_id` réelle dans l'existant. |
| Contenu | `contacts` : 144 138 lignes migrées par lots de 1000. `newsletters` : 53/57 (4 doublons d'email dédupliqués, contrainte unique absente de l'ancienne table). `bourses`/`actualites`/`services_dcus` : copie intégrale, y compris les 3 tables sans fichier de migration dans l'existant (schéma reconstitué depuis la base réelle). |

**Problèmes réels rencontrés et corrigés en cours d'exécution** (tous avant la validation finale, aucun n'a affecté la base `legacy`) :
1. Moteur MySQL par défaut de ce serveur = MyISAM, pas InnoDB → clés étrangères silencieusement impossibles et clés uniques longues en échec (erreur 1071). Corrigé par `$table->engine = 'InnoDB'` explicite sur les 53 tables.
2. Une erreur de script (regex `preg_replace` ayant échoué silencieusement) a vidé les 11 fichiers de migration en cours de correction — détecté immédiatement (`wc -l` à 0) et corrigé en les réécrivant.
3. FK auto-référencée (`partenaires.partenaire_parent_id`) cassée par l'ordre d'insertion en lots → insertion en deux temps (NULL puis mise à jour).
4. Transactions par domaine inopérantes : `ALTER TABLE` (resynchronisation de l'auto-increment) provoque un commit implicite en MySQL, rendant tout rollback englobant sans effet → remplacé par une reprise systématique via `migrate:fresh --database=new` avant chaque nouvel essai.
5. Slugs d'accords dupliqués dans les données réelles (jamais contraints côté legacy) → désambiguïsation par suffixe d'id.
6. FK historiquement non contraintes dans l'existant (cluster projets/objectifs/actions/activités/tâches, cf. Phase 1 §5.6) → références orphelines réelles trouvées en données ; colonnes rendues nullables plutôt que de perdre les lignes.
7. Bug de dérivation `categorie_institution` : `str_contains($statut, 'public')` ne matchait jamais "publique" (français, avec un q) — corrigé en cherchant `'publi'`. Repéré uniquement grâce à la vérification de distribution après coup, pas par relecture de code.
8. **(Trouvé le 2026-07-27, en travaillant sur l'Étape 9 module 3)** La colonne texte legacy `accord_cooperations.nature_accord` (6 valeurs distinctes : "Accord Cadre de Coopération", "Accord Spécifique", "Accord de Thèse de Doctorat", "Avenant", "Mémorandum d'entente", "Conventions de coopération") n'était **jamais migrée** vers le pivot `accord_natures` prévu à cet effet (Phase 3 §3) : l'ETL ne vérifiait que l'ancien pivot `pivot_accord_nature_accords` (vide, 0 ligne) et concluait à tort qu'il n'y avait rien à migrer, ignorant que le vrai mécanisme legacy était cette colonne texte séparée. Résultat : la nature de la totalité des 406 accords était silencieusement perdue, sans colonne de repli (contrairement à `partenaire_createur_raw`, ajoutée pour un cas similaire). Confirmé par comparaison des distributions legacy vs new (406 vs 0), corrigé en rattachant chaque accord à la ligne `nature_accords` correspondante par intitulé exact (les 6 valeurs legacy correspondent 1:1 aux 6 lignes déjà migrées de ce référentiel) — `migrate:fresh` + réexécution complète de l'ETL, distribution vérifiée identique à l'originale (237/69/27/26/24/23), non-régression vérifiée sur les modules 1 et 2 déjà livrés.

**Fichiers concernés** : `config/database.php` (connexions `legacy`/`new`), `database/migrations_v2/*.php` (11 fichiers), `app/Console/Commands/MigrateLegacyDataCommand.php`.
**Tests faits** : comptages ligne par ligne pour chaque table (script de vérification dédié), échantillons ciblés (hiérarchie partenaires, contenu d'un accord, périmètres utilisateur), re-exécution complète de l'ETL après chaque correctif (`migrate:fresh` + `legacy:migrate-data`) pour repartir d'un état propre plutôt que de corriger en place.
**Reste à faire avant la Phase 6 (développement)** : mettre à jour les modèles Eloquent et les contrôleurs pour pointer vers le nouveau schéma (Étapes 8-9 du plan) — la base `new` est prête mais l'application ne l'utilise pas encore.

---

**L'étape la plus sensible du plan** — bascule vers le schéma cible de la [Phase 3](04-refonte-bdd.md).

- **Fichiers concernés** : nouvelles migrations (`accords`, `accord_partenaires`, `accord_natures`, `accord_etapes`, `partenaires` modifiée, `individus_mobilite`, `besoins`, `user_partenaire_scopes`, `user_structure_scopes`, `roles`/`permissions`/`role_permission`/`user_roles` corrigées) + scripts de migration de données (commandes Artisan dédiées, une par domaine : `MigrerAccordsCommand`, `MigrerPartenairesCommand`, `MigrerUtilisateursCommand`...).
- **Risques** :
  - Perte de données si l'ETL est mal testé → **toujours exécuté sur une copie de la base de production**, jamais directement dessus.
  - Fusion `accord_cadres` + `accord_cooperations` : vérifier qu'aucun accord n'a de collision d'ID après fusion (réindexation).
  - Fusion `structure_affiliee_partenaires` → `partenaires` : vérifier la cohérence du nouveau `partenaire_parent_id` par rapport à l'ancien mécanisme déjà partiellement utilisé (`Partenaire.partenaire_parent`).
- **Dépendances** : Étape 6 (les modèles doivent déjà être dans `app/Models/` avec les bonnes relations pour que les commandes ETL s'appuient dessus).
- **Tests** :
  - Comptage de lignes avant/après par table source → table cible (aucune perte).
  - Échantillonnage manuel : prendre 10 accords, 10 partenaires, 10 utilisateurs au hasard et vérifier champ par champ que la donnée migrée correspond à l'originale.
  - Test d'intégrité référentielle : toutes les FK nouvellement posées doivent passer sans erreur de contrainte (signe que les données orphelines ont été traitées, pas ignorées).

---

## Étape 8 — Mettre à jour les modèles Eloquent ✅ Fait

39 modèles réécrits pour le nouveau schéma (connexion `new`), 12 modèles obsolètes supprimés (fusions Phase 3), 3 remplacés par des relations pivot directes (RolePermission, UserRole, PartenaireBesoin). Fondations RBAC (Role, Permission, `User::hasPermission()`, trait `HasPartenaireScope`) et 9 Enums PHP créés. Fortify + Sanctum installés et partiellement activés (actions câblées, vues de connexion encore désactivées le temps que les Blade views soient migrées). Deux bugs préexistants corrigés (`Village::arrondissement()` FK mal orthographiée, `TacheActivite` traitant des colonnes texte comme des FK). Détail complet et vérifications dans l'historique Git (commit "Étape 8 : réécriture complète des modèles Eloquent...").

**Incident évité** : `vendor:publish --force` a écrasé deux fichiers de l'ancien dossier `database/migrations/` (historique de l'ancien schéma) — détecté immédiatement et restauré via `git checkout --`.

---

## Étape 9 — Extraire les Services et Form Requests (module par module)

Fait module par module, dans l'ordre de risque croissant, chaque module livrable indépendamment :

1. **Référentiels** (axes, piliers, ODD, PND...) — le plus simple, sert de gabarit. **✅ Fait.**
2. **Partenaires (incluant EPES). ✅ Fait.**
3. **Accords (le plus gros contrôleur : `AccordCooperationController`, 1228 lignes → `AccordService` + Form Requests + Policy). ✅ Fait.**
4. **Projets et activités. ✅ Fait.**
5. **Utilisateurs et droits (RBAC → Policies/Gates). ✅ Fait.**
6. **Frontend public (élimination des N+1 identifiés en Phase 1). ✅ Fait.**

### Module 1/6 : Référentiels ✅ Fait (corrigé le 2026-07-27)

`ReferentielService` (CRUD commun) + `ReferentielPolicy` (une seule Policy pour 9 modèles) + 9 Form Requests + 8 contrôleurs réécrits (le 9e, TypeBesoin, reste à faire — cf. note de gap ci-dessous).

Trois bugs réels trouvés uniquement grâce à des tests de bout en bout avec un utilisateur authentifié réel (pas une relecture de code) :
- `authorize()` plantait (erreur fatale) sans utilisateur connecté — corrigé pour renvoyer `false` proprement.
- Signature incorrecte de `Policy::create()` : Laravel n'appelle cette méthode qu'avec l'utilisateur (pas de modèle existant à ce stade) — corrigé via `can('create', [$modelClass, $modelClass])`.
- **Découverte la plus importante, valable pour tous les modules suivants** : le RBAC existant utilise `"edit"` comme nom d'opération, pas `"update"` (convention Laravel) — un décalage qui aurait silencieusement bloqué toutes les autorisations de modification si non détecté à ce stade.

**Quatre bugs supplémentaires trouvés en travaillant sur le module 2**, en testant plus largement (rendu réel des vues, pas seulement les contrôleurs) — corrigés le 2026-07-27 :
- `Rule::unique('table', 'colonne')` et `Rule::exists(...)` ne résolvent la connexion `new` que si on leur passe la **classe du modèle**, pas une chaîne de table brute (`Unique::resolveTableName()`/`DatabaseRule`). Avec une chaîne brute, la validation s'exécutait sur la connexion par défaut (`mysql`, l'ancienne base) — qui contient une table de même nom pour chaque référentiel. Conséquence concrète : un intitulé déjà présent dans l'ancienne base était refusé à tort, et un vrai doublon créé uniquement dans la nouvelle base n'était pas détecté. Confirmé par un test réel (insertion ciblée côté legacy), corrigé partout (Référentiels et Partenaires) en passant la classe du modèle à `Rule::unique()`/`Rule::exists()`.
- Le layout partagé `admin/includes/sidebar.blade.php` (inclus par **toutes** les pages admin) appelait encore `Auth::user()->isAuthorized(...)`, méthode supprimée du modèle `User` à l'Étape 8 — cassait donc l'intégralité du panneau admin en conditions réelles, pas seulement les modules non convertis. Corrigé (`hasPermission`).
- 4 des 9 référentiels (`ArrimageOdd`, `ArrimagePnd`, `ObjectifPlanStrategiqueStructure`, `SecteurActiviteProjet`) utilisent en base RBAC (vérifié sur legacy **et** new) un nom d'objet permission plus court que leur nom de classe (`"odd"`, `"pnd"`, `"plan_strategique"`, `"secteur_activite"`), alors que `ReferentielPolicy` dérivait automatiquement le nom via `Str::snake(class_basename(...))` (donnant par exemple `"arrimage_odd"`). Aucune permission RBAC ne portant ce nom dérivé, create/edit/delete échouaient silencieusement pour tout le monde sur ces 4 référentiels, y compris pour un utilisateur ayant par ailleurs tous les droits. Corrigé par une table de correspondance explicite dans `ReferentielPolicy::OBJECT_NAMES`. Les 8 vues Blade `index-*` correspondantes (+ `secteur-activite`) utilisaient encore `isAuthorized()` et ont aussi été corrigées.
- **Gap non corrigé, à faire séparément** : `TypeBesoinController` n'a jamais été converti au gabarit (ni Policy, ni Service, ni Form Request — utilise encore les anciennes colonnes `libelle_besoin`/`active_besoin` en `"oui"/"non"`) et sa table `type_besoins` n'a ni colonne `active` ni soft-deletes dans le nouveau schéma, contrairement aux 8 autres référentiels. Une petite décision de schéma est nécessaire avant de le convertir (ajouter `active`+soft-deletes à la migration `type_besoins`, ou accepter un gabarit allégé pour ce seul référentiel) — laissé en l'état, l'objet de permission `"type_besoin"` existe déjà côté RBAC et est correct dans `ReferentielPolicy` par dérivation automatique.

- **Fichiers concernés** : un contrôleur + son nouveau Service + ses Form Requests + sa Policy par module.
- **Risques** : régression fonctionnelle si un cas particulier du contrôleur d'origine (souvent non documenté) est oublié lors de l'extraction — **relire le contrôleur d'origine ligne à ligne avant suppression**, pas seulement s'appuyer sur son nom de méthode.
- **Dépendances** : Étape 8 (faite).
- **Tests faits** : cycle complet (création → bascule actif/inactif → suppression soft-delete → nettoyage) exécuté avec un vrai utilisateur et ses vraies permissions via tinker, pas de mock. Complété ensuite par un rendu réel des vues Blade (pas seulement l'appel contrôleur), ce qui a permis de trouver les 4 bugs supplémentaires ci-dessus — **leçon retenue et appliquée au module 2** : tester aussi le rendu des vues, pas seulement la logique contrôleur/service.

### Module 2/6 : Partenaires (incluant EPES) ✅ Fait

`PartenaireService` (create/update avec upload logo + variantes `createStructureAffiliee`/`updateStructureAffiliee`) + `PartenairePolicy` + Form Requests dédiées (`EnregistrerPartenaireRequest`, `ModifierPartenaireRequest`, `StructureAffilieePartenaireRequest`) + `PartenaireController` et `StructureAffilieePartenaireController` réécrits + 7 vues Blade mises à jour (`partenaire/*`, `structure-partenaire/*`).

Points de conception propres à ce module :
- **Structures affiliées** : la table `structure_affiliee_partenaires` legacy était **vide (0 ligne)** — aucune donnée réelle à migrer. Le mécanisme reste néanmoins nécessaire pour l'usage décrit par le porteur de mission (structure bénéficiaire d'un accord). `StructureAffilieePartenaireController` opère sur le même modèle `Partenaire` (colonne `partenaire_parent_id`), avec sa propre permission RBAC `structure_affiliee_partenaire` (routes/URLs et droits déjà attribués conservés à l'identique).
- `pays_id` et `categorie_institution` sont `NOT NULL` sur `partenaires`, mais l'ancien formulaire de structure affiliée ne les demandait pas à l'utilisateur : ils sont désormais **hérités automatiquement du partenaire parent** à la création/modification (`PartenaireService::createStructureAffiliee/updateStructureAffiliee`).
- La portée de gestion (qui peut modifier/supprimer un partenaire précis, au-delà du simple RBAC objet/opération) reprend la logique legacy (`user_creator`/`user_type`/`id_universites_couvertes_array`) posée sur le schéma normalisé : `User::peutGererPartenaire()` (portée globale, créateur, ou scope explicite via `user_partenaire_scopes`) — exposée à la fois à la Policy et directement aux vues Blade.
- Le formulaire de création/modification utilise désormais un unique champ `categorie_institution` (avec EPES comme option à part entière) à la place de l'ancien couple `statut`/`type_partenaire` (table `types_partenaires`, supprimée à l'Étape 7).

- **Tests faits** : cycle complet avec un vrai utilisateur (création d'un partenaire EPES → vérification Policy update/delete → modification → création d'une structure affiliée avec héritage pays/catégorie vérifié → comptage de la relation `structuresAffiliees()` → vérification du cas négatif avec un second utilisateur réel sans scope), puis rendu réel de chacune des 7 vues Blade concernées (avec `$errors` partagé manuellement, comme en conditions HTTP réelles).
- **Hors de portée, attendu** : les liens vers `accord-cooperation.show` (accords impliquant un partenaire) resteront non fonctionnels jusqu'au module 3 ; le partiel partagé `admin/includes/criteres-recherche-accords.blade.php` référence encore d'anciennes colonnes (`nom_structure`) — module 3 également.

### Module 3/6 : Accords ✅ Fait

Le plus gros module : 6 contrôleurs legacy (4136 lignes cumulées : `AccordCooperationController` 1230, `AccordCadreController` 271, `RequeteAjaxAdminController` 1669, `RequeteAjaxAdmin3Controller` 442, `RequeteAjaxAccordCadreController` 72, `RequeteAjaxInterrogationAccordController` 452), cartographiés en détail avant réécriture (exploration dédiée) pour ne perdre aucune règle métier réelle.

**Refonte architecturale, pas juste une traduction de schéma** : l'ancien système faisait persister l'état du formulaire "en construction" (partenaires/établissements cibles sélectionnés) dans **~15 clés de session** réparties sur 2 contrôleurs, avec des allers-retours AJAX à chaque ajout/suppression avant la sauvegarde finale — et un `update()` qui **remplaçait tout depuis la session** (toute donnée non re-primée à l'ouverture du formulaire d'édition était silencieusement perdue). Remplacé par une **soumission unique et structurée** : le formulaire construit `partenaires[]`/`natures[]`/`etapes[]` en tableaux imbriqués côté client (JS vanilla, lignes dynamiques ajout/retrait), soumis en un seul POST, traité de façon transactionnelle par `AccordService` (remplacement complet des pivots à chaque sauvegarde, dans une transaction DB — plus de session, plus de perte silencieuse).

- `AccordService` : `create()`/`update()` transactionnels (`DB::connection('new')->transaction()`), gèrent l'upload du document, la génération de slug unique, et la synchronisation complète des 3 pivots (`accord_partenaires`, `accord_natures`, `accord_etapes`). Le partenaire principal reçoit automatiquement sa propre ligne de pivot (`role=partie_beninoise`), cohérence avec les données migrées à l'Étape 7 — le formulaire ne soumet que les partenaires *additionnels*.
- `AccordPolicy` : un seul modèle `Accord` (discriminant `type` cadre/cooperation, Phase 3 §3) mais deux objets RBAC distincts déjà attribués dans les données migrées (`accord_cooperation`/`accord_cadre`) — l'objet est dérivé du type, pas de la classe. La portée de gestion (`peutGerer`) reprend la même logique que `PartenairePolicy` : portée globale, créateur (`created_by_user_id`), ou l'un des partenaires liés dans le scope visible de l'utilisateur.
- `AccordCooperationController` / `AccordCadreController` : même Service/Policy/modèle (comme `Partenaire`/`StructureAffilieePartenaire` au module 2). `index()` remplace l'ancienne logique (~250 lignes de requêtes `union()` basées sur des paramètres d'URL et `Auth::user()->universite_id`, une colonne qui n'existe plus) par un simple filtre `visiblePartenaireIds()` — la portée est désormais intrinsèque à l'utilisateur, plus besoin de sélectionner manuellement "pour quelle université" dans un formulaire de recherche.
- **Simplification actée par le schéma (déjà décidée à l'Étape 7, pas une nouvelle décision)** : `accord_etapes` ne porte plus de `partenaire_id` — une étape de suivi concerne l'accord entier, pas un partenaire précis. Le formulaire d'accord de coopération gère donc les étapes au niveau de l'accord, pas par partenaire.
- Le polymorphisme legacy `accord_cadres.identifiant_partie`/`type_partie` (pays OU partenaire) disparaît : un pays partenaire est simplement un `Partenaire` de `categorie_institution=partenaire_etranger` (Phase 3 §3) — même sélecteur que pour un accord de coopération.

**Bug de fidélité trouvé dans l'ETL de l'Étape 7 (déjà livrée), corrigé avant de commencer ce module** : `accord_cooperations.nature_accord` (colonne texte legacy) n'était jamais migrée — voir le détail dans la section Étape 7 ci-dessus. Corrigé, `migrate:fresh` + ETL réexécutés, non-régression vérifiée sur les modules 1 et 2 avant de continuer.

**Bug trouvé en testant le rendu réel des vues (pas seulement les contrôleurs)** : `Accord::partenaires()` ne déclarait pas `->using(AccordPartenaire::class)` — sans cela, Eloquent utilise un `Pivot` générique et les casts de `AccordPartenaire::$casts` (`role` → enum `AccordPartenaireRole`) ne s'appliquent jamais réellement ; `$pivot->role` restait une simple chaîne, faisant planter tout `->label()` appelé dessus dans les vues. Corrigé par l'ajout de `->using(AccordPartenaire::class)`.

**Nettoyage de sécurité** : les ~20 routes AJAX de staging session (aucune, dans tout `RequeteAjaxAdminController`/`RequeteAjaxAdmin3Controller`/`RequeteAjaxAccordCadreController`, ne vérifiait la moindre permission — y compris la suppression d'accords) retirées de `routes/web.php`, désormais couvertes par les vraies routes resource (`Policy`-protégées). `RequeteAjaxAccordCadreController` supprimé entièrement (plus aucune route ne le référence). Les méthodes correspondantes dans `RequeteAjaxAdminController`/`RequeteAjaxAdmin3Controller` restent présentes mais **inertes** (aucune route ne pointe plus dessus) — nettoyage du code mort proprement dit laissé en gap explicite (fichiers volumineux mêlant Accords/Partenaires/Projets, risque de casse trop élevé pour un retrait chirurgical dans ce même passage). Les boutons "Supprimer" (JS `javascript_admin.js`/`javascript_accord_cadre.js`) mis à jour pour appeler les nouvelles routes resource `DELETE` au lieu des anciens endpoints AJAX supprimés ; les deux contrôleurs renvoient désormais du JSON (pas une redirection) puisqu'ils sont appelés en AJAX.

**Gap trouvé et corrigé en marge de ce module (complète le module 2)** : les boutons de suppression de `Partenaire`/structure affiliée (`RequeteAjaxAdminController::softDeletePartenaire`/`softDeleteStructureAffiliee`) n'avaient **aucune vérification de permission ni de portée** — n'importe quel utilisateur authentifié pouvait supprimer n'importe quel partenaire en appelant directement la route. Corrigé (vérification `can('delete', ...)`/`peutGererPartenaire()`), testé avec un cas positif (créateur) et un cas négatif (utilisateur sans droit, 403 confirmé).

- **Fichiers concernés** : `AccordService`, `AccordPolicy`, `app/Http/Requests/Admin/Accords/*` (`BaseAccordRequest`, `AccordCooperationRequest`, `AccordCadreRequest`), `AccordCooperationController`, `AccordCadreController`, 6 vues Blade (`accord-cooperation/*`, `accord-cadre/*`), `Accord::partenaires()` (fix pivot), `routes/web.php` (nettoyage), `RequeteAjaxAdminController` (fix delete partenaire).
- **Hors de portée, différé explicitement** : `RequeteAjaxInterrogationAccordController` (recherche avancée/statistiques — contient des bugs réels documentés lors de l'exploration : 3 méthodes bar/pie/line dupliquées à l'identique, regroupement par `domaine` non fiable car colonne texte non éclatée, taxonomie de régions codée en dur) laissé tel quel — candidat naturel pour l'Étape 12 (rapports dynamiques) plutôt qu'une correction isolée ici. Le détail nested des projets/actions/activités/tâches liés à un accord (`pourcentage_execution`, `etat_execution` de l'ancien `show()`) simplifié en une simple liste de projets liés — le calcul détaillé revient logiquement au module 4 (Projets), pas dupliqué ici avec des jointures SQL fragiles sur la mauvaise connexion (bug identifié dans l'ancien code).
- **Tests faits** : cycle complet avec un vrai utilisateur (création d'un accord de coopération avec partenaire étranger + établissement cible "Tous les établissements" + 2 natures + 1 étape → vérification du rôle `partie_beninoise` auto-assigné → Policy update/delete → modification avec remplacement complet des partenaires/natures → vérification du cas négatif avec un utilisateur sans scope → suppression), rendu réel des 6 vues Blade (y compris le mode édition avec pré-remplissage des tableaux imbriqués, et un accord-cadre de test puisque la production n'en contient aucun), puis non-régression complète des modules 1 et 2 dans la même session.

### Module 4/6 : Projets et activités ✅ Fait

Module le plus large en nombre de fichiers : 9 contrôleurs legacy (~2900 lignes cumulées : `ProjetController` 1115, plus `ObjectifSepcifiqueController`, `ActionProjetController`, `ActiviteActionProjetController`, `TacheActiviteController`, `ActiviteHorsProjetController`, `ParticipantsController`, `EtudiantsInternationauxController`, `EnseignantsInternationauxController`), plus les méthodes Projet du volumineux `RequeteAjaxAdminController`. Cartographié en détail avant réécriture (exploration dédiée), avec vérification systématique des noms d'objet RBAC réels contre les contrôleurs (leçon des modules 1 et 3) **avant** d'écrire la moindre Policy — 4 mismatchs trouvés et évités d'entrée (`ActionProjet`→`"actions"`, `ActiviteActionProjet`→`"activites"`, `TacheActivite`→`"tache"`, `Participants`→`"participant"`, tous différents du nom de classe dérivé automatiquement).

**Même refonte que pour les Accords** : le legacy faisait persister objectifs/résultats attendus dans **deux mécanismes de session concurrents** (staging "brouillon" pour le formulaire de création, staging "BDD" pour ajout direct depuis une page de détail) plus un système de "wizard en cascade" entièrement piloté par la session pour naviguer objectifs→actions→activités→tâches. Remplacé par :
- **`Projet`** : formulaire structuré unique (`objectifs[]`/`resultats[]`/`zones[]`/`beneficiaires[]`/`repartition_couts[]` en tableaux imbriqués), traité transactionnellement par `ProjetService`.
- **Actions, Activités, Tâches** : chacune sa propre ressource REST classique (`actions.*`, `activites.*`, `taches-activites.*`) avec formulaire dédié pré-rempli par le parent (même principe que `StructureAffilieePartenaireController` au module 2) plutôt qu'un wizard de session à 5 niveaux — élimine une classe entière de bugs de désynchronisation.

**Point de conception important, propre à ce module** : contrairement aux pivots d'Accord (`accord_partenaires`, simple table de jonction), `ObjectifSpecifique` et `ResultatAttendu` sont de **vraies entités avec leur propre id**, et `ActionProjet` référence `objectif_specifique_id`. Un simple "purge et recrée" (comme pour les pivots d'accord) aurait orpheliné les actions existantes à chaque modification du projet. `ProjetService::syncObjectifs()/syncResultats()` font donc un **vrai diff par id** (id soumis + existant → mise à jour en place ; id absent → création ; id existant non soumis → suppression) — vérifié explicitement par test (un objectif renommé garde son id, ses actions restent attachées).

- `ProjetPolicy` : portée déduite de l'accord du projet (`accord.partenaire_principal_id` + partenaires liés dans le scope visible), même logique que `AccordPolicy`/`PartenairePolicy`.
- `ProjetItemPolicy` (nouveau, générique) : pour les entités enfants simples (`ObjectifSpecifique`, `ActionProjet`, `ActiviteActionProjet`, `TacheActivite`, `Participants`, `ActiviteHorsProjet`) qui n'ont jamais eu de portée propre en legacy (juste RBAC objet/opération) — même principe que `ReferentielPolicy`, avec sa propre table `OBJECT_NAMES` pour les 4 mismatchs identifiés en amont.
- `IndividuMobilitePolicy` (nouveau) : `EtudiantsInternationauxController`/`EnseignantsInternationauxController` fusionnés en un seul modèle `IndividuMobilite` (Phase 3 §6, discriminant `type_individu`) mais deux objets RBAC distincts déjà attribués (`etudiant_inter`/`enseignant_inter`) — même technique que `AccordPolicy`.
- `ActiviteHorsProjetService` : gère l'upload (rapport + image) et la synchronisation des participants via le pivot fusionné `activite_participants`.

**Bug réel trouvé en testant bout en bout (pas par relecture)** : `wherePivot('activite_type', 'hors_projet')` sur `ActiviteHorsProjet::participants()` ne filtre que les **lectures** — `sync()`/`attach()` sans préciser explicitement l'attribut pivot insèrent `activite_type` sans valeur, et MySQL retombe silencieusement sur la première valeur de l'énum (`"projet"`), peu importe le contexte d'appel. Un participant attaché à une activité hors-projet se retrouvait donc classé `"projet"` en base, invisible depuis la relation qui filtre justement sur `"hors_projet"`. Corrigé en passant explicitement `['activite_type' => 'hors_projet']` par participant dans `sync()`. Le même défaut de `->using(AccordPartenaire::class)` manquant (trouvé au module 3) existait aussi ici (`ActiviteHorsProjet::participants()`, `Participants::activitesHorsProjet()/activitesProjet()`) et a été corrigé en même temps.

**Bug corrigé en marge (complète le module 3)** : `ActiviteHorsProjetController::show()` vérifiait la permission `"activite_hors_projet","create"` au lieu de `"read"` — quelqu'un avec seulement le droit de lecture ne pouvait pas visualiser l'activité, et quelqu'un avec seulement le droit de création le pouvait. Corrigé.

**Nettoyage de sécurité** : ~25 routes AJAX de staging session (deux mécanismes concurrents, aucune vérification de permission nulle part, y compris pour la suppression d'un projet/action/objectif) retirées de `routes/web.php`, remplacées par les ressources REST Policy-protégées. Bouton "Supprimer projet" (JS) mis à jour vers la route resource `DELETE`. Un nouveau fichier `javascript_projets_v2.js` ajouté pour les boutons de suppression qui n'avaient tout simplement **aucun gestionnaire JS câblé** en legacy (`objectif-specifique`, `actions`, `activites`, `taches-activites`, `activitehorsprojet`, `participant`, `etudiant`, `enseignant` — leur `destroy()` était un stub vide, donc le bouton n'avait jamais eu besoin de fonctionner) ; l'ancien gestionnaire de `.btn-supprimer-objectif-specifique` (qui appelait l'ancien point d'entrée AJAX) a été retiré pour éviter un double gestionnaire sur le même bouton.

- **Fichiers concernés** : `ProjetService`/`ProjetPolicy`/`ProjetRequest`/`ProjetController`, `ProjetItemPolicy`, `IndividuMobilitePolicy`/`IndividuMobiliteService`, `ActiviteHorsProjetService`, 9 contrôleurs réécrits, `app/Http/Requests/Admin/Projets/*` (10 fichiers), 2 modèles corrigés (`ActiviteHorsProjet`, `Participants` — fix `.using()`), 22 vues Blade (dont 6 nouvellement créées : `create-objectif-specifique`, `create-actions-projet`, `create-activites-projet`, plus les `index-*` manquants), `routes/web.php` (nettoyage), `javascript_admin.js` (fix bouton suppression projet + retrait du gestionnaire en doublon), nouveau `javascript_projets_v2.js`.
- **Hors de portée, différé explicitement** : les méthodes désormais mortes de `RequeteAjaxAdminController` (mécanisme de staging Objectifs/Actions/Résultats) restent présentes mais inertes (aucune route ne pointe plus dessus) — même décision que pour les méthodes Accord du module 3, pour la même raison (fichier volumineux à concerns mêlés, retrait chirurgical risqué hors d'un passage dédié). `TypeBesoinController` (gap du module 1) et `RequeteAjaxInterrogationAccordController` (différé du module 3) restent non traités.
- **Tests faits** : cycle complet avec un vrai utilisateur pour chacun des 9 contrôleurs (création → vérification Policy positive et négative → modification → suppression), avec un focus particulier sur le diff-sync des objectifs/résultats (objectif renommé garde son id, objectif retiré est supprimé, nouvel objectif créé — vérifié en une seule requête de mise à jour), rendu réel de toutes les vues Blade (dont les cas où la production n'a aucune donnée réelle, comme pour l'accord-cadre au module 3 : objectifs/actions/activités/tâches/individus de mobilité créés temporairement pour le test), puis non-régression complète des modules 1, 2 et 3 dans la même session.

### Module 5/6 : Utilisateurs et droits ✅ Fait

Contrôleur unique (`GererUtilisateurController`, 540 lignes) couvrant deux domaines : la configuration des droits d'un rôle (grille de cases à cocher objet×opération) et la gestion des comptes utilisateurs (renommer/activer-désactiver/supprimer/attribuer-retirer un rôle).

**Remplacement du stockage RBAC** : le legacy recréait entièrement la table libre `role_permissions` (une ligne par objet/opération/rôle, sans normalisation) à chaque sauvegarde de la grille de droits. Remplacé par une synchronisation simple sur le catalogue normalisé `permissions` (144 lignes fixes, posées à l'Étape 7) via le pivot `role_permission` (`GererUtilisateurService::syncRolePermissions()` — un `sync()` unique plutôt qu'un delete-then-recreate ligne par ligne).

**Mécanisme mort confirmé et retiré** : `mettreEnSessionDroitClique()` (pré-visualisation en session de chaque case cochée, un aller-retour AJAX par clic) n'était plus appelable — son gestionnaire JS déclencheur (`.right-checkbox` click) était déjà commenté dans `javascript_gerer_utilisateur.js`. Route et méthode supprimées. Le bouton "Réinitialiser" (JS toujours actif) reste fonctionnel, `reinitialiserDroits()` conservé comme simple no-op (il n'y a plus d'état en session à effacer).

**Bug de permission corrigé** : `sauvegarderDroitsUtilisateur()` (une action d'écriture) ne vérifiait que la permission `"read"` en legacy — même classe de bug que la découverte du module 1 ("edit" pas "update"), corrigé en vérifiant `"edit"` (`SauvegarderDroitsRoleRequest::authorize()`).

**Gap de sécurité corrigé** : les 5 endpoints AJAX de gestion de compte (`attribuerDroitUtilisateur`, `retirerRoleUtilisateur`, `modifierNomUtilisateur`, `desactiverOuActiverCompteUtilisateur`, `supprimerCompteUtilisateur`) n'avaient **aucune vérification de permission** en legacy — même défaut que celui trouvé et corrigé aux modules 2 et 3 sur d'autres contrôleurs. Corrigé (`hasPermission('gerer-utilisateur', 'edit'|'delete')`), vérifié par un cas positif et un cas négatif (403) pour chacun des 5 endpoints.

**Garde-fou ajouté (absent en legacy)** : un utilisateur ne peut plus se désactiver ni se supprimer lui-même via ce panneau (`desactiverOuActiverCompteUtilisateur`/`supprimerCompteUtilisateur` renvoient 422 si `user_id` == utilisateur courant) — un blocage accidentel de tous les comptes admin aurait été difficile à rattraper sans accès direct à la base.

**Colonnes obsolètes corrigées** : `listUtilisateur()` filtrait sur `where('archive','non')`, colonne qui n'existe plus (le nouveau schéma utilise `softDeletes()`) — retiré, l'exclusion des comptes supprimés est désormais automatique. Les comparaisons `$user->active == "oui"/"non"` (vues et contrôleur) converties en comparaisons booléennes (`active` est un vrai booléen dans le nouveau schéma). `supprimerCompteUtilisateur()` faisait `$user->archive = "oui"` (colonne morte) — devient un vrai `$user->delete()` (soft-delete).

**Contrat AJAX préservé à l'identique** : les 5 endpoints gardent exactement les mêmes noms de route, mêmes paramètres (`user_id`/`role_id`/`user_name`) et même forme de réponse JSON (`{"message":"ok"}`/`{"message":"non_ok"}`) qu'en legacy — `javascript_gerer_utilisateur.js` n'a nécessité **aucune modification**. Seul le formulaire de sauvegarde des droits (`create-user-rights.blade.php`) passe de `method="GET"` à `method="POST"` (jusqu'à 144 cases à cocher pouvaient dépasser les limites de longueur d'URL en GET — risque latent en legacy, jamais déclenché faute d'avoir jamais eu autant de droits cochés simultanément en production).

**Fidélité évitée volontairement** : le legacy faisait transiter le nom du rôle par `ucfirst()` dans les dropdowns (`value="{{ ucfirst($role->name) }}"`), au risque d'un mismatch de casse avec la colonne `name` stockée telle quelle. La réécriture utilise partout la valeur brute `$role->name` (l'affichage seul reste `ucfirst()` pour la présentation).

**Bugs de layout partagé corrigés (même classe que le module 1)** : les 3 vues du module (`index-gerer-utilisateur`, `list-utilisateur`, et les boutons d'action qu'elle contient) appelaient encore `Auth::user()->isAuthorized(...)`, méthode supprimée du modèle `User` à l'Étape 8 — corrigé (`hasPermission`).

- **Fichiers concernés** : `GererUtilisateurController` (réécrit), `GererUtilisateurService` (nouveau), `SauvegarderDroitsRoleRequest` (nouveau), 3 vues Blade (`index-gerer-utilisateur`, `create-user-rights`, `list-utilisateur`), `routes/web.php` (retrait de la route morte `mettreEnSessionDroitClique`).
- **Hors de portée, inchangé** : `dialog-attribuer-role.blade.php`, `dialog-modifier-user-name.blade.php`, `dialog-create-role-user.blade.php` (partiels globaux déjà corrects, aucune référence à une colonne ou méthode obsolète).
- **Tests faits** : `php artisan route:list` (confirmation du retrait de la route morte, 310 routes au total contre 311 avant). Cycle complet via tinker avec un vrai utilisateur et ses vraies permissions (pas de mock, jamais de `RefreshDatabase` — la base réelle de développement) : création de rôle avec droits de lecture par défaut (36 objets) → sauvegarde d'une grille de droits personnalisée (remplacement complet vérifié : 4 permissions au lieu des 36 par défaut) → attribution/retrait de rôle à un utilisateur → renommage → activation/désactivation → suppression (soft-delete vérifié) → nettoyage. Cas négatif vérifié pour les 3 vues (403) et les 5 endpoints AJAX (403 JSON) avec un utilisateur réel sans la permission `gerer-utilisateur`. Garde-fou anti-auto-verrouillage vérifié (422 sur soi-même). Rendu réel des 4 vues (`index`, `list`, `create-user-rights` avec et sans rôle sélectionné) avec `$errors` partagé manuellement pour reproduire les conditions HTTP réelles (`ShareErrorsFromSession`, absent en appel direct de contrôleur via tinker). Non-régression vérifiée sur le module 4 (rendu de `ProjetController::index()` inchangé) après la modification de `routes/web.php`. Toutes les données de test créées pendant la vérification supprimées en fin de session.

### Module 6/6 : Frontend public ✅ Fait

Dernier module d'Étape 9. `FrontendController` (25 méthodes publiques, 1059 lignes, 44 requêtes SQL brutes d'après l'audit de Phase 1 — le plus fort taux de requêtes brutes de toute l'application) référençait encore intégralement les modèles legacy supprimés aux Étapes 7-8 (`AccordCadre`, `AccordCooperation`, `AccordCooperationPartenaireRelationship`, `EtablissementCibleAccordCooperation`, `StructureAffilieePartenaire`, `PivotAccordEtape`) : **la totalité des pages publiques du site (accueil, recherche, fiche accord, liste partenaires, cartographie...) étaient en erreur fatale `Class not found`** avant ce module — contrairement aux modules précédents (back-office), ce n'était pas une dégradation progressive mais une panne totale du site public.

**Simplification apportée par le schéma déjà fusionné (Phase 3 §3)** : la recherche d'accords (`rechercher_accord()`) dupliquait ~140 lignes de if/else imbriqués quasi identiques (branche accord de coopération vs branche accord cadre, chacune avec 8 combinaisons date_debut/date_fin/mot-clé). Remplacé par un unique query builder paramétré filtré sur le discriminant `type`. Même simplification pour `map_accord()`/`getAllAccordsWithPays()`/`statistique_an()` : les jointures redondantes vers 3 pivots concurrents (`accord_cooperation_partenaire_relationships`, `pivot_accord_etapes`, `etabl_cibles_accords`) deviennent une seule jointure vers `accord_partenaires`.

**Vulnérabilité de sécurité réelle trouvée et corrigée** : `rechercher_accord()` construisait la clause `LIKE` du moteur de recherche public via `DB::raw("'%".$q."%'")` — une concaténation directe de l'entrée utilisateur dans du SQL brut, **sans le moindre paramètre bindé**, exploitable en injection SQL depuis le formulaire de recherche public (accessible à tout visiteur anonyme, sans authentification). Confirmé par test ciblé (payload `%' OR '1'='1` retournant 0 résultat après correction, contre la totalité de la table si l'injection avait encore fonctionné). Corrigé en utilisant le query builder Eloquent standard (`where('intitule', 'like', "%$q%")`), qui bind le paramètre automatiquement.

**Toutes les requêtes `DB::table()` brutes du contrôleur (`map_accord`, `getAllAccordsWithPays`, `statistique_an`) forçées sur la connexion `new`** (`DB::connection('new')->table(...)`) : sans connexion explicite, `DB::table()` retombe sur la connexion par défaut (`mysql`, l'ancienne base legacy) qui ne contient plus ces tables depuis l'Étape 7 — piège déjà rencontré une fois pendant les tests de ce module même (une requête de vérification écrite avec `DB::table()` sans préciser la connexion a échoué contre la base legacy avant d'être corrigée), confirmant a posteriori que c'était bien la bonne chose à corriger dans le contrôleur.

**Point de conception propre à ce module** : `accord_partenaires.partenaire_id` est nullable (cas "Tous les établissements", cf. Étape 7/Phase 3 §3) — la relation `Accord::partenaires()` (`belongsToMany`) fait un `INNER JOIN` et n'expose donc **jamais** ces lignes-là. La page de détail d'un accord interrogeait directement le pivot (`AccordPartenaire::where('accord_id', ...)->with('partenaire')->get()`) pour ne pas perdre ces partenaires "génériques". Par ailleurs, `accord_etapes` n'a plus de `partenaire_id` (déjà simplifié à l'Étape 7 : une étape de suivi concerne l'accord entier, pas un partenaire précis) — la page de détail affichait auparavant une étape par partenaire ; remplacé par une section "Étapes de suivi" au niveau de l'accord, plus proche du schéma réel.

**Bug préexistant trouvé et corrigé (comptage)** : `index()` calculait `$nb_acccord_cadre` en comptant les accords de coopération dont la `nature_accord` valait `"Accord Cadre de Coopération"` — une confusion entre nature (texte libre) et type (discriminant structurel), qui n'a jamais réellement compté le nombre d'accords-cadres. Corrigé en comptant `Accord::where('type', AccordType::Cadre)`.

**Bug préexistant trouvé et corrigé (vue cassée)** : `actualites.blade.php` (page `/actualites`) référençait des variables jamais définies par le contrôleur (`$list_partenaires`, `$a` au lieu de `$actualites`) dans le bloc de pagination — une erreur de variable non définie qui aurait fait planter la page en PHP 8 strict. Corrigé.

**Stub jamais implémenté, mais bien lié depuis les cartes d'accord** : `typeAccordCooperation()` (route `view_type_accord`, cliquable depuis toutes les listes d'accords) était un `dd('/')` — dump-and-die immédiat au clic. Remplacé par une redirection vers `accords()` filtrée par type (réutilise la logique déjà testée plutôt que de la dupliquer). `viewAccordCadre()` était vide (`return;`, erreur "la vue doit retourner une Response") ; désormais partagée avec `viewAccordCooperation()` via une méthode privée commune, le modèle `Accord` étant unifié.

**`RequeteAjaxFrontendController`** (2 méthodes, incrément AJAX du nombre de vues/téléchargements avant navigation vers la fiche accord) référençait aussi la table legacy `accord_cooperations` — **cassait entièrement le clic sur les boutons "Consulter"/"Télécharger" du site public** (le JS attend la réponse de cet appel AJAX avant de naviguer ; un échec silencieux du endpoint bloquait la navigation). Corrigé (connexion `new`, table `accords`, colonne `nb_telechargements`).

**Non touché intentionnellement** : le double-comptage vues/téléchargements (une fois via l'appel AJAX inconditionnel au clic, une fois via le compteur cookie-gated de la page de destination) existait déjà en legacy et n'est pas une régression de ce module — laissé tel quel, uniquement cosmétique (compteur d'affichage, aucune donnée métier). Fichier `liste_accords.blade.php` confirmé orphelin (aucune vue/route ne l'inclut) — non touché, même traitement que les fichiers `.bladeoldNow.php` déjà rencontrés.

- **Fichiers concernés** : `FrontendController` (réécrit intégralement), `RequeteAjaxFrontendController` (corrigé), 12 vues Blade principales (`accueil_frontend`, `rechercher_accord`, `presentation_accord_cooperation`, `detail-presentation-partenaire`, `visualisation-accord-map`, `actualites`...) + 4 partiels partagés (`includes/section_accord`, `includes/section_accord_autre`, `includes/section_accord_cadre`, `includes/section_partenaire`). Aucune modification de `routes/web.php` nécessaire (tous les noms de méthode préservés à l'identique).
- **Hors de portée, inchangé** : les vues Fortify (`auth/register.blade.php` etc.) — réservées à l'Étape 11 (activation complète de Fortify), non touchées ici même si un même type de recherche de champ obsolète aurait pu s'y appliquer. Fichiers physiques des accords/photos absents de cet environnement de développement (seules les lignes de base ont été migrées à l'Étape 7, pas les fichiers eux-mêmes) — le comportement 404 gracieux déjà prévu par le code legacy pour ce cas a été conservé et vérifié.
- **Tests faits** : rendu réel de toutes les 25 méthodes du contrôleur via tinker avec un vrai visiteur anonyme (pas de mock, base réelle de développement) — page d'accueil, recherche (vide, avec mot-clé, cadre, cas d'injection SQL), fiche accord (coopération et cadre), liste des accords, liste des partenaires, fiche partenaire, cartographie, statistiques (année, partenaires, pays), pages statiques (mission, organigramme, mot de la directrice, services DCUS), actualités (liste et détail). `php artisan route:list` (310 routes, aucune régression). Non-régression vérifiée sur le module 5 (rendu de `GererUtilisateurController::index()` inchangé).
- **Gap découvert en marge, non corrigé (hors de portée de ce module)** : `php artisan route:cache` échoue (`LogicException: Another route has already been assigned name [password.email]`) — collision de nom de route entre `Auth::routes()` (scaffolding legacy) et le routing Fortify, déjà partiellement installé mais pas encore activé (Étape 8). Le routing non mis en cache fonctionne normalement (mode par défaut, aucun impact fonctionnel actuel) ; à résoudre à l'Étape 11 (activation complète de Fortify) qui devra de toute façon revoir les routes d'authentification.

---

## Étape 10 — Sécuriser effectivement les routes `/admin` ✅ Fait

Corrige le problème de sécurité identifié en Phase 1 (§4), traité ici comme prévu plutôt qu'en urgence isolée — maintenant qu'Étape 9 est entièrement terminée, chaque module Admin a une Policy à vérifier.

**État constaté avant correctif** : `routes/web.php` ne protégeait le groupe `/admin` par **aucun** middleware d'authentification au niveau du groupe. Seuls les 14 contrôleurs réécrits pendant l'Étape 9 (modules 1-5) avaient ajouté leur propre `$this->middleware('auth')` en constructeur — un rustine par contrôleur, oubliée partout ailleurs. **51 contrôleurs existent dans `app/Http/Controllers/Admin/`** ; en creusant plus large (pas seulement les 14 déjà connus), 13 autres avaient en fait déjà leur propre `$this->middleware("auth")` (guillemets doubles, raté par une première recherche trop étroite) et 24 n'avaient **absolument aucune protection**, y compris des contrôleurs d'import de données en masse (`MigrationDataDCUSController` : ré-exécutables par n'importe quel visiteur anonyme).

**Trois zones distinctes de routes `/admin/*` dans `routes/web.php`**, une seule visible au premier coup d'œil :
1. Le bloc principal `Route::group(['prefix' => 'admin'], ...)` (~370 lignes).
2. Un second bloc de routes `/admin/*` défini **hors de ce groupe**, à plat en fin de fichier (PDF, imports CSV ponctuels, recherche partenaire, recueil d'accords, messages de contact — ~45 lignes).
3. `routes/routes_supplementaires.php`, un fichier requis en toute fin, avec encore des routes `Admin\*` (dont 2 sans même `/admin` dans l'URI).

Un simple ajout de middleware sur le bloc principal (zone 1) aurait laissé les zones 2 et 3 totalement ouvertes. Les trois ont été enveloppées.

- **Correctif** : `middleware' => ['auth', 'verified']` ajouté à la définition du groupe principal (zone 1) ; les deux autres zones enveloppées chacune dans un `Route::middleware(['auth', 'verified'])->group(function () { ... })` sans déplacer la moindre route ni changer un seul chemin d'URL (risque de casse minimal). Combo `auth`+`verified` déjà utilisé par précédent sur la route `/admin/dashboard` elle-même — choix cohérent avec l'existant. `verified` est un no-op tant que `User` n'implémente pas `MustVerifyEmail` (pas encore le cas, réservé à l'Étape 11) : aucun risque de blocage des comptes existants.
- **Nettoyage** : les 14 `$this->middleware('auth')` (Étape 9) + les 13 `$this->middleware("auth")` (contrôleurs jamais convertis) devenus redondants une fois la garantie posée au niveau du groupe — retirés des 27 contrôleurs concernés (constructeurs vidés ou supprimés selon le cas).
- **Bug trouvé et corrigé au passage (même défaut que dans les vues Blade des modules 1 et 5)** : 8 contrôleurs jamais convertis à l'Étape 9 (`ActualiteController`, `AdminPanelController`, `BesoinController`, `BourseController`, `DetailInfoAccordController`, `InterrogationAccordController`, `ParametrageController`, `ProjetAccordOperationnelController`) appelaient encore `Auth::user()->isAuthorized(...)`, méthode supprimée du modèle `User` à l'Étape 8 — un utilisateur authentifié tombait sur une erreur fatale `Call to undefined method` en essayant d'utiliser ces panneaux. Renommage mécanique 1:1 (`isAuthorized` → `hasPermission`, même signature) appliqué partout où trouvé — un simple renommage sûr, pas une conversion de module complète.
- **Gap sérieux découvert, non corrigé (hors de portée de cette étape)** : `AdminPanelController::index()` — **le contrôleur de `/admin/dashboard`, la toute première page vue par un administrateur après connexion** — référence encore des modèles legacy supprimés (`AccordCadre`, `AccordCooperation`, `EtudiantsInternationaux`, `StructureAffilieePartenaire`) et un mécanisme de portée utilisateur disparu (`Auth::user()->portee_vue`/`universite_id`, remplacé par `scope_global`/`user_partenaire_scopes` dès l'Étape 8). Sa vue associée (`admin/includes/dashboard_header_partenaires_benin.blade.php`) et deux contrôleurs AJAX qui l'accompagnent (`RequeteAjaxAdminMapController`, `RequeteAjaxSupplementAdminController`, tableau croisé "accords entre deux partenaires") sont logés à la même enseigne, y compris des appels à des méthodes qui n'existent plus sur `Partenaire` (`listPartenairesCooperation()`, `accordsCooperationsAvecUnPartenaireSpecifique()`). **Un administrateur connecté obtient donc une erreur fatale dès la page d'accueil du panneau admin.** Corriger cela correctement demande le même traitement qu'un module Étape 9 à part entière (Service/Policy si besoin, réécriture de la vue et des deux contrôleurs AJAX liés) — délibérément non entrepris ici pour ne pas mélanger un chantier de fond avec le correctif de sécurité demandé. Candidat naturel pour un prochain module dédié ("Dashboard admin"), à prioriser vu son impact (page vue par 100% des connexions admin).
- **Fichiers concernés** : `routes/web.php` (middleware sur les 3 zones), 27 contrôleurs Admin (retrait du `middleware('auth')` redondant), 8 contrôleurs Admin (renommage `isAuthorized`→`hasPermission`).
- **Tests faits** : `php artisan route:list -v` sur un échantillon des 3 zones (confirmation de `Authenticate` + `EnsureEmailIsVerified` dans le middleware stack de chacune). `php artisan serve` + `curl` en conditions réelles sur 7 routes couvrant les 3 zones (dashboard, module Étape 9, import CSV, AJAX `routes_supplementaires.php`, route sans préfixe `/admin`, message de contact, actualités) — 302 vers `/login` pour un visiteur anonyme dans tous les cas. Non-régression complète des 6 modules d'Étape 9 (rendu réel avec un utilisateur authentifié réel, cas positif ET négatif — 403 confirmé pour un utilisateur sans la permission requise, à travers le nouveau middleware ET la vérification interne du contrôleur).
- **Gap découvert en marge, non corrigé** : `php artisan route:cache` échoue toujours (`LogicException` sur `password.email`, cf. note du module 6) — sans lien avec ce correctif, confirmé non-bloquant pour le fonctionnement normal (routing non caché).

---

## Module 7 — Dashboard admin ✅ Fait

Chantier dédié, ouvert directement à la suite du gap découvert à l'Étape 10 : `AdminPanelController::index()` (le contrôleur de `/admin/dashboard`, première page vue par tout administrateur après connexion) était fatal pour n'importe quel utilisateur authentifié, quel que soit son rôle — pas une simple omission de permission comme le reste de l'Étape 10, une vraie panne.

**Périmètre réel, plus large qu'un seul contrôleur** : trois fichiers interconnectés, tous sur le même schéma legacy mort.
- `AdminPanelController::index()` : références aux modèles supprimés (`AccordCadre`, `AccordCooperation`, `EtudiantsInternationaux`, `StructureAffilieePartenaire`) et à un mécanisme de portée utilisateur disparu depuis l'Étape 8 (`Auth::user()->portee_vue`/`universite_id`, remplacé par `scope_global`/`user_partenaire_scopes`, cf. `HasPartenaireScope`).
- `admin/includes/dashboard_header_partenaires_benin.blade.php` (tableau "stats rapides des accords des universités et organismes béninois") : mêmes noms de champs obsolètes (`nom_structure`, `accordsCooperations`, `listProjetsAccord`) plus deux appels à des **méthodes qui n'existaient que sur l'ancien modèle `Partenaire`** (`listPartenairesCooperation()`, `accordsCooperationsAvecUnPartenaireSpecifique()`) — jamais recréées lors de la réécriture des modèles à l'Étape 8.
- `RequeteAjaxAdminMapController`/`RequeteAjaxSupplementAdminController` : les deux contrôleurs AJAX qui alimentent ce même tableau (vue croisée "accords entre deux partenaires"), mêmes références mortes.

**Bug supplémentaire trouvé en creusant la vue (`admin/includes/dashboard_header.blade.php`, incluse via `@yield('dashboard-header')`, donc bien rendue)** : ce partiel attend 4 variables (`$nb_partenaire`, `$nb_projet`, `$nb_accords`, `$nb_pays`) que **le contrôleur legacy n'a jamais calculées** — un oubli antérieur à la migration elle-même, pas une régression des Étapes 7-8. Corrigé (4 comptages simples ajoutés).

**Deux méthodes ajoutées à `Partenaire`** pour remplacer les méthodes legacy disparues, réutilisées à la fois par la vue et par les deux contrôleurs AJAX (justifiant leur ajout au modèle plutôt qu'une requête dupliquée trois fois) :
- `accordsAvecPartenaire(int $autrePartenaireId)` : accords partagés avec un partenaire précis (remplace `accordsCooperationsAvecUnPartenaireSpecifique()`).
- `partenairesCooperants()` : les autres partenaires ayant co-signé au moins un accord avec celui-ci (remplace `listPartenairesCooperation()`).

**Simplification actée** : `$quelques_accords_en_cours` (liste paginée d'accords "en cours") calculée par le contrôleur legacy mais **jamais utilisée** — la section entière qui l'affichait dans `admin/accueil.blade.php` est un bloc Blade commenté (`{{-- ... --}}`), confirmé avant suppression. Retirée : plus de requête payée pour rien à chaque chargement du dashboard.

**Nettoyage de code mort trouvé en marge, dans le même petit fichier (`routes/routes_supplementaires.php`, 14 lignes)** : 4 routes retirées.
- `enregistrerPartenaireBeninoisDansTableIntermediaire`/`modifierTypePartenaireDansTableAccordCooperationRelationship` (`RequeteAjaxAdminMapController`) : scripts de backfill ponctuels de l'ancien pivot `accord_cooperation_partenaire_relationships`, totalement supersédés par l'ETL de l'Étape 7 — supprimés avec leurs méthodes (contrairement aux gros contrôleurs mixtes des modules 3/4, ce fichier est petit et dédié, le retrait chirurgical n'a pas le même risque).
- `effacerToutLeFormulaire`/`effacerToutLeFormulaireAccordCooperation` (`ProjetController`/`AccordCooperationController`) : pointaient déjà vers des méthodes supprimées aux modules 3 et 4 (mécanisme de staging en session éliminé) — routes mortes qui auraient fait un 500 au moindre appel, trouvées en corrigeant les 2 routes ci-dessus dans le même fichier.

**Contrat JSON préservé à l'identique** pour les deux endpoints AJAX (`getAccordsEntreDeuxPartenaires`, `getAccordsUnSeulPartenaire`) : `javascript_supplementaire.js` lit chaque accord via des noms de champs legacy (`date_premiere_signature_accord`, `nature_accord`, `document`) — remis en forme côté serveur (nouveaux champs `date_premiere_signature`/`natures`/`document_url` reconvertis vers les anciens noms dans la réponse JSON) plutôt que de toucher au JS.

- **Fichiers concernés** : `AdminPanelController` (réécrit), `Partenaire` (2 méthodes ajoutées), `RequeteAjaxAdminMapController`/`RequeteAjaxSupplementAdminController` (réécrits), `admin/includes/dashboard_header_partenaires_benin.blade.php`, `routes/routes_supplementaires.php` (4 routes mortes retirées).
- **Tests faits** : rendu réel du dashboard via tinker avec un utilisateur authentifié réel (cas positif et négatif — 403 confirmé sans la permission `admin`/`read`) ; données vérifiées cohérentes (28 partenaires béninois avec accords, comptages de partenaires co-signataires et d'accords partagés corrects sur un cas réel UNA/QueensLand University) ; les deux endpoints AJAX testés avec des ids de partenaires réels, réponse JSON conforme au contrat attendu par le JS. `php artisan serve` + `curl` anonyme sur les 4 routes concernées (302 vers `/login`). Non-régression complète des 6 modules d'Étape 9 + Frontend public.

---

## Étape 11 — Activer Fortify + Sanctum

- **Fichiers concernés** : `composer.json` (ajout réel des packages), `app/Providers/FortifyServiceProvider.php`/`JetstreamServiceProvider.php` (le second supprimé si Jetstream n'est finalement pas utilisé — seul Fortify est retenu pour l'auth web, cf. Phase 4), `app/Models/User.php` (réactivation de `HasApiTokens`).
- **Risques** : rupture de connexion pour les utilisateurs existants si le format de session change — tester sur un compte de test avant bascule générale.
- **Dépendances** : Étape 10 (l'auth doit être stable avant de la faire reposer sur Fortify).
- **Tests** : connexion, inscription, réinitialisation de mot de passe, émission d'un token API et appel authentifié à un endpoint `api/v1`.

---

## Étape 12 — Développer les fonctionnalités nouvelles de l'offre

- **Fichiers concernés** : `Api/V1/*Controller`, `RapportDynamiqueService`, `SyncPartenaireService`, `AuditObserver`, interface Admin de l'espace EPES (filtrage `categorie_institution = epes`).
- **Risques** : périmètre le plus proche de l'offre technique elle-même — risque principal = dérive de périmètre (cf. règle « ne pas s'écarter du périmètre »).
- **Dépendances** : Étapes 1-11 terminées et stables.
- **Tests** : détaillés dans l'offre elle-même (tests fonctionnels, techniques, sécurité — Phase 5 du document de mission).

---

## Étape 13 — Suite de tests complète

- **Fichiers concernés** : `tests/Feature/*`, `tests/Unit/*` par module.
- **Risques** : aucun sur la prod, mais un périmètre de test insuffisant laisse passer des régressions en Étape 14.
- **Dépendances** : toutes les étapes précédentes.
- **Tests** : c'est l'étape de test elle-même — couverture minimale : un test Feature par endpoint API, par action CRUD Admin, par règle de Policy, plus les tests de sécurité de l'Étape 10.

---

## Étape 14 — Déploiement

- **Fichiers concernés** : configuration serveur (PHP 8.3, extensions requises), script de bascule (migration DB en production avec sauvegarde préalable obligatoire).
- **Risques** : le plus élevé en impact (production réelle) mais le plus bas en incertitude technique si les étapes précédentes ont été suivies et testées sur staging.
- **Dépendances** : validation du comité de suivi (Phase 5-6 du document de mission).
- **Tests** : vérification post-déploiement sur l'environnement réel, accompagnement au démarrage (Phase 6 de l'offre).

---

## Vue d'ensemble des dépendances entre étapes

```
0 → 1 → 2 → 3 → 4 → 5 → 6 → 7 → 8 → 9 → 10 → 11 → 12 → 13 → 14
```

Chaîne volontairement linéaire : chaque étape suppose la précédente stable, pour qu'une régression détectée pointe toujours vers un seul changement récent — pas de parallélisation qui rendrait le diagnostic plus difficile sur un projet sans historique Git préexistant.
