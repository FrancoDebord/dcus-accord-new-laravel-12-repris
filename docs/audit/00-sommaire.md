# Mission — Migration Laravel 7 → Laravel 12 & nouvelles fonctionnalités DCUS

Documentation de mission, mise à jour au fil des phases. Chaque phase fait l'objet d'un fichier dédié. Ces fichiers Markdown sont conservés durablement dans `docs/audit/` : ils seront annexés à la plateforme comme guide d'analyse, d'architecture et d'utilisation (documentation technique, rapport d'analyse de l'existant — livrables explicites de l'offre technique).

## Sommaire

| Phase | Fichier | Statut |
|---|---|---|
| 1. Audit du projet Laravel | [01-audit-existant.md](01-audit-existant.md) | ✅ Validé |
| 1a. Schéma de base de données détaillé (annexe) | [02-schema-bdd-existant.md](02-schema-bdd-existant.md) | ✅ Validé |
| 2. Analyse fonctionnelle & Gap Analysis | [03-analyse-fonctionnelle-gap-analysis.md](03-analyse-fonctionnelle-gap-analysis.md) | ✅ Rédigé |
| 3. Refonte du modèle de données | [04-refonte-bdd.md](04-refonte-bdd.md) | ✅ Rédigé |
| 4. Proposition d'architecture Laravel 12 | [05-architecture-cible.md](05-architecture-cible.md) | ✅ Rédigé |
| 5. Plan de migration détaillé | [06-plan-migration.md](06-plan-migration.md) | ✅ Rédigé |
| 6. Développement | — | 🔄 En cours — Étapes 0-8 faites + Étape 9 module 1/6 sur la branche `laravel-12-migration` |

## Avancement de la Phase 6 (développement)

- ✅ **Étape 0** : dépôt Git initialisé (commit initial `0b5d02a`), `.gitignore` en place.
- ✅ **Étape 1** : code mort supprimé (contrôleurs/modèles doublons, routes mortes, fichiers racine parasites) — cf. détail dans [06-plan-migration.md](06-plan-migration.md#étape-1--nettoyage-du-code-mort-aucun-changement-fonctionnel--fait).
- ⚠️ **Étape 2** : fichiers de config avec secrets en clair supprimés (`appold.php`, `mailold.php`). **Action restante hors de ma portée** : la rotation effective de l'`APP_KEY` de production et du mot de passe SMTP exposé nécessite un accès aux systèmes d'infrastructure réels (hébergeur, compte de messagerie) — à faire côté DCUS. Tant que ce n'est pas fait, ces deux identifiants doivent être considérés comme compromis.
- ✅ **Étape 4** : les 5 paliers de montée de version faits et vérifiés sur la branche `laravel-12-migration` (`master` reste intact) : **Laravel 7 → 8 → 9 → 10 → 11 → 12**, chacun testé (boot, `route:list`, lecture de la base de dev réelle) avant de passer au suivant — cf. détail et commits dans [06-plan-migration.md](06-plan-migration.md#étape-4--monter-les-dépendances-composer--fait-branche-laravel-12-migration). Bug préexistant trouvé et corrigé au passage : fuseau horaire invalide dans `config/app.php`. `composer audit` propre (0 vulnérabilité, contre 3 avant).
- ✅ **Étape 5** (Kernel.php → bootstrap/app.php) : faite et vérifiée en conditions HTTP réelles.
- ✅ **Étape 6** : modèles déplacés vers `app/Models/`, contrôleurs de back-office vers `app/Http/Controllers/Admin/`, 9 fichiers morts supprimés au total. Toutes les références corrigées et vérifiées (0 résiduelle).
- ✅ **Correction hors plan** : collision entre la route `/partenaires` et le dossier `public/partenaires/` (uploads) — renommée en `/nos-partenaires`, découverte et corrigée grâce aux tests HTTP réels systématiques.
- ✅ **Étape 7** : bascule du schéma vers une **base séparée** (`base_dcus_cooperation_v2`), à la demande explicite du porteur de mission — la base existante n'a jamais été modifiée. Nouveau schéma (53 tables, `database/migrations_v2/`) + commande ETL (`php artisan legacy:migrate-data`) qui copie et transforme les données. Toutes les tables vérifiées ligne par ligne (référentiels, géo, 399 partenaires, 25 utilisateurs, 406 accords, 144 138 contacts...). Détail complet, bugs rencontrés et corrigés dans [06-plan-migration.md](06-plan-migration.md#étape-7--nouvelles-migrations-db--etl-des-données-existantes--fait).
- ✅ **Étape 8** : les 39 modèles Eloquent réécrits pour le nouveau schéma, RBAC (Role/Permission/hasPermission) et 9 Enums PHP créés, Fortify + Sanctum installés et partiellement activés. Détail complet : [06-plan-migration.md](06-plan-migration.md#étape-8--mettre-à-jour-les-modèles-eloquent--fait).
- 🔄 **Étape 9, module 1/6 (Référentiels)** fait — gabarit établi (Service + Policy + Form Requests par module), testé de bout en bout avec un utilisateur réel. Découverte clé pour la suite : le RBAC existant utilise `"edit"` et non `"update"` comme nom d'opération. Modules restants : Partenaires, Accords, Projets, Utilisateurs, Frontend public.
- ⏳ Étapes 9 (modules 2-6) à 14 à suivre (Partenaires/EPES, Accords, Projets, Utilisateurs/droits, Frontend public, puis sécurisation effective de `/admin`, activation complète de Fortify, nouvelles fonctionnalités, tests, déploiement). **L'application ne pointe pas encore intégralement vers la nouvelle base** — seul le module Référentiels est fonctionnel de bout en bout sur le nouveau schéma pour l'instant.

## Décisions actées avec le porteur de mission

- **Sécurité des routes `/admin`** (aucune authentification actuellement) : ne fait pas l'objet d'un correctif d'urgence isolé sur l'existant. Traité comme exigence de conception dans la nouvelle architecture (Policies + middleware `auth`/`verified` systématiques, cf. [Phase 4 §2.3](05-architecture-cible.md#23-sécurisation-du-groupe-admin-corrige-le-problème-de-sécurité-de-la-phase-1)) et dans le plan de migration ([Étape 10](06-plan-migration.md#étape-10--sécuriser-effectivement-les-routes-admin)).
- **Fortify / Sanctum** : le code résiduel (`app/Actions/Fortify`, `app/Actions/Jetstream`) est présent mais les packages ne sont pas installés (aucune trace dans `composer.json`/`vendor`). Décision : activer réellement **Laravel Fortify** (actions d'authentification web) et **Laravel Sanctum** (tokens API) dans la nouvelle version — cf. [Phase 4 §2](05-architecture-cible.md#2-authentification--autorisation).
- Les **EPES** restent dans la table `partenaires` existante, via une colonne dédiée (`categorie_institution`) plutôt qu'une entité séparée — cf. [Phase 3 §2](04-refonte-bdd.md#2-domaine--partenaires--institutions--inclut-les-epes).
- Les **accords** (accord-cadre + accord de coopération, aujourd'hui deux tables) sont **regroupés en une seule table `accords`** avec discriminant, pour simplifier les requêtes — cf. [Phase 3 §3](04-refonte-bdd.md#3-domaine--accords--fusion-en-une-seule-table). Le même principe de fusion a été étendu à `structure_affiliee_partenaires` (absorbée dans `partenaires` via l'auto-référence `partenaire_parent`, déjà utilisée par une grande partie du code actuel) et aux tables de mobilité internationale (étudiants/enseignants fusionnés).
