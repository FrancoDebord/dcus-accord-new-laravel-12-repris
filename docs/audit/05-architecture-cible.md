# Phase 4 — Proposition d'architecture Laravel 12

> S'appuie sur le schéma cible de la [Phase 3](04-refonte-bdd.md) et corrige les manques identifiés en [Phase 1](01-audit-existant.md)/[Phase 2](03-analyse-fonctionnelle-gap-analysis.md) : absence de couche service, RBAC non appliqué, routes `/admin` non protégées, API inexistante. Décisions actées : Fortify + Sanctum activés réellement ; la sécurisation des routes `/admin` est traitée ici (conception), pas en correctif isolé sur l'ancien code.

## 1. Organisation des dossiers cible

```
app/
├── Console/Commands/          # commandes Artisan (imports, purge, exports planifiés)
├── Enums/                     # PHP enums natifs (remplacent les enums MySQL et les strings magiques)
├── Events/
├── Http/
│   ├── Controllers/
│   │   ├── Admin/             # back-office DCUS (ex: RequeteAjaxAdminController → éclaté par domaine)
│   │   ├── Api/V1/            # API pour applications partenaires (interopérabilité)
│   │   ├── Epes/              # espace dédié établissements privés
│   │   └── Public/            # ex-FrontendController, éclaté par page
│   ├── Middleware/
│   ├── Requests/               # un Form Request par action d'écriture
│   └── Resources/              # API Resources (transformation de sortie)
├── Jobs/
├── Listeners/
├── Models/                     # tous les modèles (déplacés hors de la racine app/)
├── Notifications/
├── Policies/
├── Providers/
└── Services/                   # logique métier extraite des contrôleurs
```

**Justification** : c'est la structure Laravel standard depuis longtemps, simplement jamais appliquée dans l'existant (modèles à la racine, aucun `Services/`). Aucune sur-ingénierie ajoutée : pas de couche Repository générique, car Eloquent + Services suffisent pour la complexité réelle du projet (cf. §4).

---

## 2. Authentification & autorisation

### 2.1 Fortify + Sanctum (décision actée)

| Besoin | Solution |
|---|---|
| Authentification web (login, register, reset password, vérification e-mail) | **Laravel Fortify** — le code résiduel `app/Actions/Fortify/*` déjà présent dans l'existant est repris et adapté (il correspond déjà au contrat d'actions attendu par Fortify), au lieu d'être réécrit de zéro. |
| Tokens API pour les applications numériques des universités (interopérabilité, cf. offre technique) | **Laravel Sanctum** — un token par application partenaire, avec des *abilities* (`accords:read`, `projets:read`, `sync:write`) plutôt qu'un accès total. |
| 2FA | Activable via Fortify (`two_factor_secret` déjà présent en base) — optionnel, à activer si la DCUS le demande explicitement en Phase 2 de l'offre (conception). |

### 2.2 RBAC → Policies + Gates

Le RBAC de la Phase 3 (`roles`, `permissions`, `role_permission`, `user_roles`) est exploité ainsi, en remplacement de `User::isAuthorized()` :

- Une **Policy par entité métier** (`AccordPolicy`, `ProjetPolicy`, `PartenairePolicy`, `UtilisateurPolicy`, `BesoinPolicy`...), chacune interrogeant les permissions de l'utilisateur via une méthode unique `Gate::before` :
  ```php
  Gate::before(fn (User $user, string $ability) => $user->hasPermission($ability) ?: null);
  ```
- `User::hasPermission(string $code)` remplace `isAuthorized($object, $operation)`, en s'appuyant sur les vraies relations Eloquent (`roles()->with('permissions')`) plutôt que sur une jointure `DB::table` manuelle.
- Les contrôleurs utilisent `$this->authorize('update', $accord)` / `Gate::authorize(...)` — plus aucune vérification de droits écrite à la main dans une méthode de contrôleur.

### 2.3 Sécurisation du groupe `/admin` (corrige le problème de sécurité de la Phase 1)

Comme acté, ce n'est pas un correctif isolé sur l'ancien code : dans la nouvelle architecture, **le groupe de routes Admin porte nativement `middleware(['auth', 'verified'])` au niveau du groupe**, avec en plus une vérification de permission par route sensible (`can:manage-accords`, etc.). Un test de sécurité automatisé (Phase 5) vérifie qu'aucune route du groupe Admin n'est accessible sans authentification — pour empêcher toute régression future du même type.

---

## 3. Enums PHP (remplacent enums MySQL + strings magiques)

| Enum | Valeurs | Remplace |
|---|---|---|
| `App\Enums\AccordType` | Cadre, Cooperation | `accords.type` |
| `App\Enums\AccordStatut` | Brouillon, Signe, EnCours, Cloture, Suspendu | `accords.statut` |
| `App\Enums\AccordPartenaireRole` | PartieBeninoise, PartieEtrangere, EtablissementCible, AutreSignataire | `accord_partenaires.role` |
| `App\Enums\CategorieInstitution` | UniversitePubliqueBeninoise, Epes, PartenaireEtranger, Autre | `partenaires.categorie_institution` |
| `App\Enums\TypeIndividuMobilite` | Etudiant, Enseignant | `individus_mobilite.type_individu` |
| `App\Enums\ActiviteType` | Projet, HorsProjet | `activite_participants.activite_type` |

Chaque enum implémente `HasLabel` (méthode `label()`) pour l'affichage Blade, et est castée nativement dans le modèle (`protected $casts = ['statut' => AccordStatut::class]`). Les Form Requests valident via `Rule::enum(AccordStatut::class)`.

---

## 4. Services (logique métier extraite des contrôleurs)

| Service | Remplace la logique aujourd'hui dans... | Responsabilité |
|---|---|---|
| `AccordService` | `AccordCooperationController` (1228 lignes), `AccordCadreController` | création/mise à jour d'un accord + ses pivots (partenaires, natures, étapes) en une transaction |
| `ProjetService` | `ProjetController` (1113 lignes) | création/mise à jour d'un projet + rattachements (axes, ODD, PND, zones) |
| `RechercheAccordService` | `InterrogationAccordController`, `RequeteAjaxInterrogationAccordController`, `RequeteAjaxAccordCadreController` | requêtes de recherche/statistiques, remplace le SQL brut dupliqué dans plusieurs contrôleurs par une seule source de vérité |
| `RapportDynamiqueService` | *(nouveau, cf. §6)* | traduit une définition de rapport (`rapports_dynamiques`) en requête Eloquent whitelistée |
| `SyncPartenaireService` | *(nouveau, cf. §7)* | synchronisation des données avec les applications numériques des universités |
| `UtilisateurScopeService` | `User::universites()`, `id_universites_couvertes_array()` | calcule le périmètre visible d'un utilisateur à partir des pivots `user_partenaire_scopes`/`user_structure_scopes` (Phase 3 §8), au lieu d'`explode(',', ...)` |

**Repositories** : non retenus. Les requêtes ne sont pas assez complexes ni assez réutilisées à travers des sources de données différentes pour justifier une couche d'abstraction supplémentaire au-dessus d'Eloquent — cela ajouterait de l'indirection sans bénéfice réel ici (cf. consigne « éviter la sur-ingénierie »).

**DTO** : utilisés ponctuellement là où un Service reçoit des données de plusieurs Form Requests à la fois (ex. `AccordData` regroupant accord + liste de partenaires + liste de natures avant appel à `AccordService::creer()`), pas systématiquement.

---

## 5. API — interopérabilité avec les applications des universités

| Élément | Détail |
|---|---|
| Préfixe | `api/v1/` (versionné dès le départ, cf. offre technique — les applications partenaires évolueront indépendamment) |
| Authentification | Sanctum, un token par application partenaire avec *abilities* dédiées |
| Endpoints en lecture | `GET /api/v1/accords`, `GET /api/v1/projets`, `GET /api/v1/partenaires` — paginés, filtrables, exposés via **API Resources** (`AccordResource`, `ProjetResource`) qui ne montrent que les champs pertinents pour un consommateur externe (pas de `document_url` interne, pas de champs de scope utilisateur par ex.) |
| Endpoints en écriture (synchronisation) | `POST /api/v1/sync/partenaires`, `POST /api/v1/sync/etudiants` — chaque appel journalisé dans `api_sync_logs` (Phase 3 §10) |
| Contrôle des accès | Middleware `auth:sanctum` + vérification d'ability (`$request->user()->tokenCan('accords:read')`) |
| Rate limiting | `throttle:api` (natif Laravel 12), seuils différenciés lecture/écriture |
| Documentation | Générée via annotations OpenAPI (`dedoc/scramble` ou équivalent) — livrable "documentation technique" de l'offre |

---

## 6. Rapports dynamiques (fonctionnalité manquante identifiée en Phase 2)

- Table `rapports_dynamiques` (Phase 3 §10) stocke une définition : entité cible, colonnes sélectionnées, filtres (JSON), tri.
- `RapportDynamiqueService::executer(RapportDynamique $rapport)` traduit cette définition en requête Eloquent, avec une **whitelist stricte des colonnes/relations autorisées par entité** (pas de colonne/table arbitraire injectable depuis le JSON — protection contre l'injection SQL).
- Export : CSV immédiat pour les petits volumes, **Job en file d'attente** (`ExporterRapportJob`) + notification de fin pour les gros volumes, au lieu de bloquer une requête HTTP (ce que fait aujourd'hui `GenerateurPDFController` de façon synchrone).

---

## 7. Jobs, Events, Notifications, Queues

L'existant n'utilise **aucun** de ces mécanismes (`QUEUE_CONNECTION=sync`, aucun `::dispatch`, aucun dossier `Jobs/`/`Events/`/`Notifications/`). Introduction ciblée, sans sur-ingénierie :

| Mécanisme | Cas d'usage concret | Pourquoi asynchrone |
|---|---|---|
| `GenererPdfAccordJob` | Génération PDF d'un accord/projet (remplace `GenerateurPDFController` synchrone, avec `barryvdh/laravel-dompdf` à la place de `crabbly/fpdf-laravel`) | Évite de bloquer la requête HTTP pour un document volumineux |
| `SyncPartenaireDataJob` | Synchronisation programmée avec les applications des universités | Tolérance aux pannes réseau côté partenaire, retry automatique |
| `ExporterRapportJob` | Export d'un rapport dynamique volumineux | cf. §6 |
| `AccordSigne` (Event) → `EnregistrerAuditLog`, `NotifierDCUS` (Listeners) | Déclenché à la signature d'un accord | Découple la journalisation d'audit et la notification de la logique métier d'`AccordService` |
| `NouvelleOffreBourse` (Notification, canal mail + database) | Publication d'une nouvelle bourse | Remplace l'absence actuelle de notification aux utilisateurs intéressés |
| Queue driver | `database` (suffisant pour le volume de cette plateforme, pas besoin de Redis dédié) | Remplace `sync` qui exécute tout en synchrone aujourd'hui |

---

## 8. Journalisation des actions (audit — Phase 4 de l'offre)

Un `AuditObserver` générique, attaché aux modèles sensibles (`Accord`, `Projet`, `Partenaire`, `User`) via `Model::observe()`, écrit dans `audit_logs` (Phase 3 §10) à chaque `created`/`updated`/`deleted`, avec l'utilisateur courant, l'ancien et le nouvel état (colonnes JSON). Solution retenue plutôt qu'un package tiers (`spatie/laravel-activitylog`) : le besoin est simple (qui a fait quoi, quand) et une implémentation maison de 40 lignes évite une dépendance supplémentaire pour un besoin non complexe.

---

## 9. Autres bonnes pratiques appliquées systématiquement

| Pratique | Application |
|---|---|
| Route Model Binding | `Route::get('accords/{accord}', ...)` partout, remplace les `{id}` bruts actuels — 404 automatique si non trouvé, plus besoin de `Accord::find($id)` répété dans chaque méthode |
| Eager Loading | `Accord::with(['partenaires', 'natures', 'etapes'])` systématique dans les Services — corrige les N+1 identifiés dans `FrontendController` (Phase 1 §3) |
| Pagination | `->paginate(20)` sur toutes les listes actuellement en `->get()` complet (le Frontend public notamment) |
| Soft Deletes | Étendu de façon cohérente à tous les modèles du domaine métier (corrige l'incohérence relevée en Phase 1 où `Projet`/`TacheActivite` n'en avaient pas alors que des modèles adjacents oui) |
| Cache | `Cache::remember()` sur les statistiques publiques coûteuses (page d'accueil, cartographie) avec invalidation via Observer au lieu de recalcul à chaque requête |
| Validation moderne | Form Requests systématiques (aujourd'hui utilisés par seulement 16 contrôleurs sur 68), avec `Rule::enum()`, `exists:`, règles de validation testées |

---

## 10. Dépendances Composer cibles

| Rôle | Remplace | Package retenu |
|---|---|---|
| Framework | laravel/framework ^7 | laravel/framework ^12 |
| Auth web | code Fortify orphelin | laravel/fortify |
| Auth API | Sanctum non câblé | laravel/sanctum |
| CORS | fruitcake/laravel-cors + middleware maison | natif Laravel (plus de package) |
| Proxies | fideloper/proxy | natif Laravel |
| PDF | crabbly/fpdf-laravel | barryvdh/laravel-dompdf |
| HTTP client | guzzlehttp/guzzle ^6 | guzzlehttp/guzzle ^7 (via illuminate/http) |
| Debug (dev) | facade/ignition | spatie/laravel-ignition |
| Faker (dev) | fzaninotto/faker | fakerphp/faker |
| Tests | phpunit ^8.5 | phpunit ^11 (ou Pest, au choix lors de la Phase 5) |
| Documentation API | — | dedoc/scramble (ou équivalent OpenAPI) |

---

Ce document sert de référence de conception pour la Phase 5 (plan de migration) et sera annexé à la documentation technique livrée à la DCUS.
