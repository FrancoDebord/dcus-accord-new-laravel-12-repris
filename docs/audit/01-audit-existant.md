# Phase 1 — Audit du projet Laravel existant

> Périmètre : `e:\Projets_CREC\cooperation-universitaire`. Application Laravel 7 / PHP ^7.2.5, développée en continu depuis 2020 sans nettoyage de code mort.

## 0. Vue d'ensemble

Le projet est un monolithe Laravel 7 dont la structure révèle une base de code jamais réellement « figée » : fichiers `*old*`, `*copy*`, dossiers `olds/`, plusieurs versions concurrentes des fichiers de routes, et deux fichiers de config avec des secrets en clair (`appold.php`, `mailold.php`). L'application n'utilise quasiment aucune des briques d'architecture Laravel au-delà du strict socle MVC (routing + Eloquent + Blade) : **pas de Jobs, pas d'Events métier (hors le listener natif d'e-mail de vérification), pas de Notifications, pas de Listeners custom, pas de Policies, pas de commandes Artisan custom**. Toute la logique — y compris l'autorisation — vit dans les contrôleurs.

---

## 1. Architecture générale et organisation des dossiers

| Élément | Constat |
|---|---|
| Modèles | ~70 modèles **à la racine de `app/`** (namespace `App\`), aucun dossier `app/Models/` |
| Contrôleurs | 68 fichiers dans `app/Http/Controllers/` + 2 dans `app/Http/Controllers/olds/` |
| Services / Repositories / DTO | **Inexistants** — toute la logique métier est dans les contrôleurs (SQL brut compris) |
| Jobs / Events / Listeners / Notifications | **Aucun** (dossiers absents) |
| Policies | **Aucune** (`AuthServiceProvider::$policies` vide) — RBAC maison via `User::isAuthorized()` |
| Commandes Artisan custom | **Aucune** |
| Config | 19 fichiers, dont 2 legacy actifs par erreur (`appold.php`, `mailold.php`) contenant des **secrets en clair** |
| Vues | 183 fichiers Blade ; `vue@^2.5.17` déclaré en dépendance mais **quasi inutilisé** (1 seul `.vue`, le composant d'exemple par défaut du scaffold) |
| Routes | 8 fichiers dans `routes/`, dont **5 morts** (jamais chargés) |
| Fichiers racine parasites | `.env` (squelette Laravel 11, incohérent avec l'app réelle), `env.txt`, `htaccess` (sans le point, inactif), `index.html` (page d'hébergeur Infomaniak) |

### Anomalies structurelles ponctuelles

- `app/AccordCooperationController.php` : un **contrôleur** situé à la racine de `app/` (hors `Http/Controllers/`), quasi-doublon du vrai contrôleur, avec 3 `dd()` actifs (lignes 835, 883, 1115).
- `app/Http/Controllers/AccordCooperation.php` : à l'inverse, un **modèle** situé dans le dossier des contrôleurs (doublon quasi identique du modèle `app/AccordCooperation.php`).
- `app/User_7.php` : un second modèle `User` (même nom de classe que `App\User`) figé, en trop dans le même namespace.
- `app/create_newsletter_table.php` : nom de fichier de migration mais contient une classe `Model` vide, sans rapport avec `Newsletter.php`.
- `app/Univers.php` : modèle vide, doublon apparent et jamais câblé de `Universite.php`.
- `app/PDFGenerator.php` : étend `\Crabbly\Fpdf\Fpdf` (package PDF peu maintenu).

---

## 2. Modèles Eloquent

| Constat | Détail |
|---|---|
| `$fillable` | Utilisé sur seulement 4 modèles (`User`, `User_7`, `Contact`, `Newsletter`). Le reste utilise `$guarded` partiel (souvent limité aux timestamps) ou rien — **exposition à l'assignation de masse non maîtrisée**. |
| `$casts` | Quasi absent (2 modèles). Champs `date_*` et booléens (`active` = "oui"/"non" string sur `PivotAccordEtape`) non typés côté Eloquent. |
| SoftDeletes | Présent sur ~20 modèles (`AccordCooperation`, `Besoin`, `Partenaire`, `Axe`, `Pilier`, `EtapeAccord`...) mais absent sur des modèles adjacents du même domaine (`Projet`, `TacheActivite`, `Universite`) — incohérence. |
| Relations | Modèles à forte fan-out : `Projet.php` (11 relations), `AccordCooperation.php` (11), `Partenaire.php` (7). La majorité des ~40 autres modèles n'ont qu'1 relation. |
| Logique métier dans les modèles | `User.php` (lignes 74-141) contient une logique métier significative hors relations : `isAuthorized()` (jointure manuelle `role_permissions`/`user_roles`), `id_universites_couvertes_array()`/`id_structures_affiliees_couvertes_array()` (parsing CSV d'IDs stockés en texte) — violation du principe de responsabilité unique, autorisation « faite main » sans Policy ni Gate. |

---

## 3. Contrôleurs — le point le plus critique de l'audit

### Doublons confirmés morts (non routés, candidats à suppression)

`AccordCooperationControllerold.php`, `olds/AccordCooperationControllerold.php`, `olds/AccordCooperationControllerNewOld.php`, `ProjetControllerold.php`, `RequeteAjaxAdminControllerld.php`, `GererUtilisateurControllerOldNow.php`, `GenerateurPDFController copy.php`, `app/AccordCooperationController.php` (racine).

### Fat controllers (top 5 par volume)

| Fichier | Lignes | Méthodes publiques | Requêtes SQL brutes (`DB::table`/`raw`/`select`/`statement`) |
|---|---:|---:|---:|
| `RequeteAjaxAdminController.php` | 1667 | 44 | 12 |
| `AccordCooperationController.php` | 1228 | 9 | 14 |
| `FrontendController.php` | 1059 | 25 | **44** |
| `ProjetController.php` | 1113 | 10 | 8 |
| `DetailInfoAccordController.php` | 661 | 5 | **24** |

`FrontendController.php` cumule en plus des **N+1 flagrants** : boucles `foreach` exécutant une requête ou un `find()` à chaque itération au lieu d'un eager load / `whereIn` (lignes ~478-530, 687, 765), motif dupliqué à l'identique dans `FrontendController1.php`.

### Validation

- `app/Http/Requests/` contient 22 Form Requests, mais seuls **16 contrôleurs sur 68** les utilisent, et de façon incohérente au sein d'un même contrôleur (ex. `BesoinController::store()` validé via Form Request, `update()` non validé).
- ~50 contrôleurs (dont tous les `RequeteAjaxAdmin*`, `GererUtilisateurController`, `MigrationDataDCUSController`) n'ont **aucune validation identifiée** — `$request->all()`/`input()` utilisés directement dans des `create()`/`update()`/requêtes SQL.

### Middleware / Providers / Jetstream-Fortify

- `FortifyServiceProvider` et `JetstreamServiceProvider` existent dans `app/Providers/` mais **ne sont pas enregistrés** dans `config/app.php`.
- `composer.json` ne référence **ni Fortify, ni Jetstream, ni Sanctum** ; `vendor/laravel/` ne contient que `framework`, `tinker`, `ui`. Le code `app/Actions/Fortify/*` et `app/Actions/Jetstream/DeleteUser.php` est donc **mort dans l'état actuel**.
- `User.php` : traits Sanctum/Jetstream/Fortify (`HasApiTokens`, `HasProfilePhoto`, `TwoFactorAuthenticatable`) explicitement **commentés**.
- `app/Http/Middleware/CORS.php` (middleware maison) coexiste avec le package `fruitcake/laravel-cors` — double mécanisme CORS potentiellement conflictuel, et un import suspect (`Illuminate\Http\Client\Response` au lieu de la classe Response serveur).
- `AuthServiceProvider::$policies` vide — aucune Policy Laravel ; l'autorisation passe uniquement par le RBAC maison de `User::isAuthorized()`.

### Code obsolète / patterns à risque

- `dd()` actifs (non commentés) dans `AdminPanelController.php:108`, `FrontendController.php:556`, `FrontendController1.php:476`, `MigrationDataDCUSController.php` (5 occurrences dans des blocs `catch`), `app/AccordCooperationController.php` (3 occurrences).
- Stack front réellement en Blade + jQuery + Bootstrap 4 (Vue déclaré mais non exploité).

---

## 4. Routes — inclut une faille de sécurité active

- Fichiers réellement chargés (confirmé via `RouteServiceProvider::map()`) : `web.php` + `api.php` + `routes_supplementaires.php` (inclus via `require` en fin de `web.php`, ligne 664).
- **Morts et confirmés sans aucune référence ailleurs dans le repo** : `web1.php`, `web2023.php`, `webNew.php`, `webold.php`, `webOld17092023.php`.

### ⚠️ Problème de sécurité identifié

`Route::group(['prefix' => 'admin'], ...)` (`web.php:82`) **n'a aucun middleware d'authentification au niveau du groupe**. Seules 2 routes sur environ 250 déclarent explicitement `middleware(['auth','verified'])`. Tout le reste — CRUD accords/projets/partenaires/actualités/bourses, gestion des comptes utilisateurs, attribution/retrait de droits (`GererUtilisateurController`, lignes 502-523) — est **accessible sans authentification** dans le code actuel.

**Décision actée avec le porteur de mission :** ce point n'est pas traité comme un correctif d'urgence isolé sur l'existant, mais comme une exigence de conception à part entière dans la nouvelle architecture Laravel 12 (middleware + Policies systématiques sur tout le groupe `/admin`) et dans le plan de migration (phase 5), avec un ordre de bascule qui évite toute fenêtre où l'ancien et le nouveau système coexistent de façon non sécurisée.

### Autres incohérences

- Sanctum mal câblé : `auth:sanctum` utilisé sur `/api/user`, mais `HasApiTokens` commenté dans `User.php` et package absent de `composer.json`.
- Une collision de nom de route (`deletePartenaireFromAccordCooperation` définie deux fois pour deux URI différentes, la seconde écrasant la première).
- Aucun route model binding (paramètres `{id}` bruts), conventions de nommage d'URI incohérentes (kebab-case / camelCase / français-anglais mêlés), toutes les routes utilisent la syntaxe chaîne `"Controller@action"`.
- Groupe `/admin` unique et fourre-tout : pas de sous-groupes par rôle/permission alors que le système de « droits utilisateur » existe côté modèle mais n'est appliqué nulle part au niveau des routes.

**Décision actée :** activer réellement **Fortify** (actions d'authentification web) et **Sanctum** (tokens API) dans la nouvelle version — cohérent avec le besoin d'interopérabilité/API du document de mission.

---

## 5. Base de données

Voir annexe détaillée : [02-schema-bdd-existant.md](02-schema-bdd-existant.md) (57 tables reconstituées à partir de 96 migrations, table par table).

### Synthèse des 10 problèmes de modélisation les plus importants

1. **Intégrité référentielle quasi absente** — la quasi-totalité des clés étrangères sont commentées dans le code des migrations (`projets` : 8 FK commentées ; idem `structure_affiliee_partenaires`, `pivot_accord_etapes`, `tache_activites`, `activites_hors_projets`, `role_permissions`, `user_roles`...).
2. **`beneficiaires_projets` ne référence pas `projets`** — `projet_id` commenté depuis la création de la table.
3. **Triple mécanisme concurrent pour la « nature » d'un accord** (colonne texte + table pivot + référentiel), jamais unifié.
4. **Trois pivots accord↔partenaire qui se chevauchent** (`accord_cooperation_partenaire_relationships`, `pivot_accord_etapes`, `etabl_cibles_accords`).
5. **Deux systèmes d'autorisation en parallèle** : `users.user_type` (enum) et le triptyque `roles`/`role_permissions`/`user_roles` (sans FK, non peuplé par le seeder principal).
6. **`accord_cooperations` rafistolé par 8 migrations ALTER** sur 18 mois — table centrale jamais stabilisée.
7. Doublons structurels (`etudiants_internationaux`/`enseignants_internationaux`), tables mortes (`univers`, `universites_couvertes_user`), une migration au `down()` cassé (`add_expires_time_to_bourse_table`), une faute de nommage confirmée (`create_arrimage_png_migration.php` crée en réalité `arrimage_pnds`).
8. Hiérarchie géographique incomplète (`departements` sans lien vers `pays`) et zones d'intervention encodées en chaîne maison plutôt qu'en pivot normalisé.
9. `besoins_universites` dénormalisé en 12 colonnes texte libre au lieu de référencer `partenaires`/`pays` déjà existants.
10. Trois implémentations manuelles différentes d'un patron polymorphe (`infos_besoins`, `partenaires_besoins`, `accord_cadres`), sans `morphs()` Eloquent.

---

## 6. Dépendances et compatibilité Laravel 12

| Dépendance | Statut | Sévérité |
|---|---|---|
| `laravel/framework ^7.0`, `php ^7.2.5` | EOL, 5 versions majeures de retard | **Bloquant** |
| `guzzlehttp/guzzle ^6.3`, `phpunit ^8.5` | Incompatibles PHP 8.2+ | **Bloquant** |
| Absence de `composer.lock` | Build non reproductible | **Bloquant** |
| Absence de tests métier (seul boilerplate par défaut : `ExampleTest.php`) | Aucun filet de sécurité pour la migration | **Bloquant** |
| `fideloper/proxy`, `fruitcake/laravel-cors` | Fonctionnalités désormais natives en L9+ | Majeur |
| `crabbly/fpdf-laravel` | Quasi abandonné | Majeur |
| `fzaninotto/faker` | Archivé par l'auteur, remplacé par `fakerphp/faker` | Majeur |
| `facade/ignition` | Renommé `spatie/laravel-ignition` depuis L8 | Mineur (dev) |
| Code Jetstream/Fortify présent mais packages absents de `composer.json` | Code mort dans l'état actuel — clarifié : Fortify/Sanctum seront activés dans la V12 | Majeur → traité en Phase 4 |
| `config/appold.php` contient un `APP_KEY` en clair ; `config/mailold.php` contient un mot de passe SMTP en clair | **Secrets versionnés dans le code** | Majeur — sécurité |
| Double mécanisme CORS (Fruitcake + middleware custom) | À unifier | Majeur |
| Suppression du `Kernel.php` HTTP en Laravel 11+ | Réécriture complète en `bootstrap/app.php` | Structurel, planifié en Phase 5 |

---

## Synthèse des risques prioritaires

1. Sécurité des routes `/admin` et secrets en clair dans la config — traités comme exigences de conception de la nouvelle version (cf. décisions actées, sommaire).
2. Absence de filet de test avant une migration à 5 versions majeures d'écart.
3. Modèle de données à refondre en profondeur (FK absentes, redondances, deux systèmes RBAC concurrents).
4. Dette de code mort volumineuse (contrôleurs/routes/config dupliqués) à purger avant la bascule.
5. Aucune couche de service : logique métier à extraire des contrôleurs vers une architecture Laravel 12 moderne (Phase 4).
