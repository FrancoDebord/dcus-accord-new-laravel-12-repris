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
| 6. Développement | — | ⏳ Non démarré — cf. note ci-dessous |

## Note sur la Phase 6 (développement)

Le projet **n'est actuellement pas sous contrôle de version** (pas de dépôt Git). L'Étape 0 du [plan de migration](06-plan-migration.md) consiste précisément à y remédier avant toute modification de code — c'est un prérequis technique, pas une étape soumise à validation fonctionnelle. C'est la seule action à traiter avant de commencer à écrire du code ; le reste du plan (Étapes 1 à 14) peut ensuite s'enchaîner directement.

## Décisions actées avec le porteur de mission

- **Sécurité des routes `/admin`** (aucune authentification actuellement) : ne fait pas l'objet d'un correctif d'urgence isolé sur l'existant. Traité comme exigence de conception dans la nouvelle architecture (Policies + middleware `auth`/`verified` systématiques, cf. [Phase 4 §2.3](05-architecture-cible.md#23-sécurisation-du-groupe-admin-corrige-le-problème-de-sécurité-de-la-phase-1)) et dans le plan de migration ([Étape 10](06-plan-migration.md#étape-10--sécuriser-effectivement-les-routes-admin)).
- **Fortify / Sanctum** : le code résiduel (`app/Actions/Fortify`, `app/Actions/Jetstream`) est présent mais les packages ne sont pas installés (aucune trace dans `composer.json`/`vendor`). Décision : activer réellement **Laravel Fortify** (actions d'authentification web) et **Laravel Sanctum** (tokens API) dans la nouvelle version — cf. [Phase 4 §2](05-architecture-cible.md#2-authentification--autorisation).
- Les **EPES** restent dans la table `partenaires` existante, via une colonne dédiée (`categorie_institution`) plutôt qu'une entité séparée — cf. [Phase 3 §2](04-refonte-bdd.md#2-domaine--partenaires--institutions--inclut-les-epes).
- Les **accords** (accord-cadre + accord de coopération, aujourd'hui deux tables) sont **regroupés en une seule table `accords`** avec discriminant, pour simplifier les requêtes — cf. [Phase 3 §3](04-refonte-bdd.md#3-domaine--accords--fusion-en-une-seule-table). Le même principe de fusion a été étendu à `structure_affiliee_partenaires` (absorbée dans `partenaires` via l'auto-référence `partenaire_parent`, déjà utilisée par une grande partie du code actuel) et aux tables de mobilité internationale (étudiants/enseignants fusionnés).
