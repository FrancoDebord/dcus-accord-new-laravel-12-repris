# Annexe — Schéma de base de données existant (reconstitué)

> Reconstitué à partir des 96 fichiers de `database/migrations` (2014-10-12 → 2022-06-27) et des seeders (`database/seeds`, `database/seeds_old`). Référence complémentaire au rapport de synthèse [01-audit-existant.md](01-audit-existant.md) §5. Base de travail pour la refonte du modèle de données en Phase 3.

## Tableau récapitulatif de toutes les tables

| Table | Rôle métier | Colonnes | FK manquante(s) |
|---|---|---|---|
| users | Comptes utilisateurs + RBAC ad hoc | 19 | Oui (current_team_id, universite_id, structure_affiliee_id) |
| password_resets | Reset mot de passe (Laravel std) | 3 | — |
| failed_jobs | Jobs en échec (queue) | 7 | — |
| personal_access_tokens | Tokens API (Sanctum) — package absent du composer.json | 9 | — |
| nature_accords | Référentiel « nature d'accord » | 6 | — |
| etape_accords | Référentiel étapes d'un accord | 5 | — |
| pays | Référentiel pays | 13 | — |
| partenaires | Universités/institutions partenaires | 19 | Non (pays_id a une FK) |
| structure_affiliee_partenaires | Facultés/écoles rattachées à un partenaire | 15 | Oui (partenaire_id, FK commentée) |
| accord_cooperations | Accord de coopération (entité centrale) | 21 | Oui (reference_accord_cadre, etablissement_partenaire_beninois) |
| sessions | Sessions HTTP | 6 | Oui (user_id sans contrainte) |
| modification_signature_accords | Historique modifs de signature | 6 | Non |
| etudiants_internationaux | Étudiants entrants/sortants | 12 | Non |
| enseignants_internationaux | Enseignants entrants/sortants (doublon structurel du précédent) | 12 | Non |
| pivot_accord_etapes | Suivi des étapes d'un accord | 9 | Oui (partenaire_id, etape_accord_id) |
| axes | Référentiel axes stratégiques | 5 | — |
| secteur_activite_projets | Référentiel secteurs d'activité | 5 | — |
| piliers | Référentiel piliers stratégiques | 5 | — |
| organe_tutelles | Référentiel organes de tutelle | 5 | — |
| arrimage_odds | Référentiel ODD | 5 | — |
| arrimage_pnds | Référentiel PND | 5 | — |
| objectif_plan_strategique_structures | Référentiel objectifs stratégiques | 5 | — |
| departements | Géo : départements | 4 | Non lien vers `pays` |
| communes | Géo : communes | 5 | Non (departement_id via constrained()) |
| arrondissements | Géo : arrondissements | 5 | Non (constrained()) |
| villages | Géo : villages | 5 | Non (constrained()) |
| projets | Projets rattachés à un accord | 19 | Oui (8 FK toutes commentées) |
| objectif_specifiques | Objectifs spécifiques d'un projet | 5 | Non |
| resultat_attendus | Résultats attendus d'un projet | 5 | Non |
| repartition_couts | Répartition budgétaire | 7 | Oui (partenaire_id) |
| beneficiaires_projets | Bénéficiaires — sans lien vers projets | 4 | Oui (partenaire_id, pas de projet_id du tout) |
| activite_relatives_actions | Activités liées aux actions | 5 | Oui (actions_obj_specifique_id) |
| tache_activites | Tâches d'une activité | 16 | Oui (activite_obj_spec_id) |
| participants | Personnes participant à des activités | 5 | — |
| activites_hors_projets | Activités hors-projet | 15 | Oui (accord_cooperation_id, preside_par) |
| participant_activites | Pivot participant ↔ activité (projet) | 4 | Non (constrained()) |
| besoins_universites | Formulaire de besoins (dénormalisé) | 17 | Oui (partenaire_id) |
| accord_cooperation_partenaire_relationships | Pivot accord ↔ partenaire (rôle) | 7 | Oui (partenaire_id, accord_cooperation_id) |
| act_hors_projet_parts | Pivot participant ↔ activité hors-projet | 5 | Oui (les deux) |
| etabl_cibles_accords | Établissements cibles d'un accord | 7 | Oui (toutes) |
| pivot_accord_nature_accords | Pivot accord ↔ nature (redondant avec colonne texte) | 5 | Oui (les deux) |
| zones_intervention_projets | Zones géo d'un projet (FK ambiguë) | 6 | Oui (projet_id, zone_id) |
| infos_besoins | Demandeur d'un besoin (pseudo-polymorphe) | 6 | Oui (structurel) |
| besoins | Libellés de besoins exprimés | 6 | Oui (infos_besoin_id) |
| partenaires_besoins | Pivot besoin ↔ partenaire (pseudo-polymorphe) | 7 | Oui |
| type_besoins | Référentiel type de besoin — orphelin | 3 | — (non utilisé en FK) |
| actions_obj_specifiques | Actions liées à un objectif spécifique | 5 | Oui |
| types_partenaires | Référentiel type de partenaire (créé après coup) | 3 | — (jamais relié à `partenaires`) |
| accord_cadres | Accords-cadres (niveau supérieur aux accords coop.) | 12 | Oui (identifiant_partie, pays_id_accord_cadre, institution_id_accord_cadre) |
| actualites | Actualités du site | 11 | Oui (user_id) |
| bourses | Offres de bourses | 6 | — |
| roles | Rôles RBAC custom | 4 | — |
| role_permissions | Permissions par rôle (texte libre) | 6 | Oui (role_id) |
| user_roles | Pivot user ↔ rôle | 4 | Oui (les deux) |
| universites_couvertes_user | Pivot user ↔ universités — vide, aucune colonne utile | 2 | Oui (structurel, table cassée) |
| universites | Référentiel universités | 3 | — |
| univers | Table fantôme, vide, doublon de `universites` | 2 | — |

*(57 tables au total ; certaines migrations comme `2022_05_21_093400_universite.php` sont vides et ne créent aucune table.)*

## Problèmes de modélisation détaillés (avec sources)

**1. `accord_cooperations` rafistolé sur 18 mois par 8 migrations ALTER distinctes**
`add_nature_accord_field...` (2021-01-16), `add_reference_accord_cadre...` (2021-01-17), `add_etablissement_partenaire_beninois...` (2021-01-22), `add_date_premiere_signature...` (2021-01-22), `add_nbvues_nbdownload...` (2021-03-16), `add_url_accord_field...` (2022-06-17), `add_statut_accord...` (2022-06-26) — table centrale sans design stabilisé.

**2. `beneficiaires_projets` ne référence pas `projets`**
La colonne `projet_id` est entièrement commentée dans `2020_11_23_121147_create_beneficiaires_projets_migration.php`, alors que le nom de la table l'implique. Table fonctionnellement incomplète depuis sa création.

**3. Redondance triple sur la « nature » d'un accord**
Colonne texte libre `nature_accord` sur `accord_cooperations` (`2021_01_16_143227_...`) **+** table pivot many-to-many `pivot_accord_nature_accords` (`2020_11_26_165548_...`) **+** référentiel `nature_accords` (`2020_11_20_100048_...`). Trois mécanismes concurrents pour la même information.

**4. Chevauchement de 3 tables de pivot accord↔partenaire**
`accord_cooperation_partenaire_relationships` (2020-11-24), `pivot_accord_etapes` (2020-11-23, qui embarque aussi un `partenaire_id`), et `etabl_cibles_accords` (2020-11-26). Rôles se recoupant, aucune n'a de FK réelle.

**5. `accord_cadres` vs `accord_cooperations`**
Deux entités « accord » distinctes, reliées par une simple colonne entière non contrainte (`reference_accord_cadre`, ajoutée après coup dans `2021_01_17_161010_...`). `accord_cadres` gère lui-même une relation polymorphe non standard (`identifiant_partie` + enum `type_partie` pays/institution) puis, un an plus tard, ajoute en doublon `pays_id_accord_cadre` et `institution_id_accord_cadre` (`2022_06_19_101357_...`) sans supprimer les anciennes colonnes.

**6. Quasi-totalité des clés étrangères commentées, y compris sur `projets`**
Les 8 FK de `projets` (pilier, axe, secteur, organe, accord, ODD, PND, objectif stratégique) sont toutes en commentaire dans `2020_11_23_113036_create_projets_migration.php`. Pattern répété dans `structure_affiliee_partenaires`, `pivot_accord_etapes`, `activite_relatives_actions`, `tache_activites`, `activites_hors_projets`, `etabl_cibles_accords`, `pivot_accord_nature_accords`, `zones_intervention_projets`, `besoins`, `partenaires_besoins`, `role_permissions`, `user_roles`.

**7. Faute de frappe/incohérence de nommage `arrimage_png` vs `arrimage_pnd`**
`database/migrations/2020_11_23_111111_create_arrimage_png_migration.php` (nom de fichier et classe `CreateArrimagePngMigration`) crée en réalité la table `arrimage_pnds`.

**8. Deux systèmes d'autorisation qui se chevauchent**
`users.user_type` (enum simple/admin_creator/super_admin, `2021_03_08_153523_...`) **et** le triptyque `roles`/`role_permissions`/`user_roles` (`2021_03_23_*`) fonctionnent en parallèle sans articulation visible. Aucun package RBAC/Jetstream/Fortify/Sanctum n'est présent dans `composer.json`, alors que `users` porte `two_factor_secret`, `two_factor_recovery_codes`, `current_team_id` et que `personal_access_tokens` existe (stubs jamais réellement câblés). De plus, `role_permissions`/`user_roles` n'ont aucune FK vers `roles`/`users`, et `DatabaseSeeder.php` n'appelle ni `RoleSeeder` ni `RolePermissionSeeder` — ces tables restent vides sur une installation fraîche.

**9. `users` alourdi par 8 migrations ALTER successives**
`two_factor_*` (2014, scaffolding), `user_type` (2021-03-08), `active` (2021-03-26), `archive` (2021-03-26), `universite_id`/`portee_vue` (2021-06-04), `structure_affiliee_id` (2022-06-26, typé **string** avec `default(0)` alors que `universite_id` est **integer** — incohérence de type). Aucune de ces 3 dernières colonnes n'a de contrainte FK.

**10. Doublon structurel `etudiants_internationaux` / `enseignants_internationaux`**
Schémas identiques à la colonne près (`2020_11_20_132406_...` et `2020_11_20_132843_...`), avec un nom de colonne `ecole_id` qui référence en réalité `structure_affiliee_partenaires` (incohérence nommage FK/table cible).

**11. `besoins_universites` dénormalisé en « tableur »**
12 colonnes texte libre type `universites_beninoises`, `universites_africaines`, `universites_americaines`, etc. (`2020_11_23_130329_...`) au lieu de référencer `partenaires`/`pays` déjà existants.

**12. `type_partenaire` en texte libre malgré l'existence de `types_partenaires`**
`partenaires.type_partenaire` (string, défaut "Université") créé le 2020-11-20, alors que la table référentielle `types_partenaires` n'est créée que le 2020-12-07 et n'est jamais reliée par FK à `partenaires`.

**13. Deux pivots participant↔activité incohérents**
`participant_activites` (lié à `activite_relatives_action_id`, pour les projets) vs `act_hors_projet_parts` (pour les activités hors-projet) : même besoin fonctionnel, deux noms de table et deux conventions différentes (l'un avec FK `constrained()`, l'autre sans FK du tout).

**14. Pseudo-polymorphisme artisanal sans `morphs()`**
`infos_besoins` (`demandeur_besoin` + enum `type_demandeur`), `partenaires_besoins` (`partenaire_id` + enum `type_partenaire`), `accord_cadres` (`identifiant_partie` + enum `type_partie`) : trois implémentations manuelles différentes du même patron polymorphe, aucune ne pouvant porter de contrainte FK.

**15. Tables mortes ou cassées**
`univers` (`2022_05_23_072448_...`, seulement `id`+timestamps, doublon apparent de `universites` créée 2 jours avant) ; `universites_couvertes_user` (`2021_06_07_081702_...`, seulement `id`+timestamps malgré son nom de pivot user↔université) ; migration vide `2022_05_21_093400_universite.php` (up()/down() sans contenu) ; migration cassée `2021_03_08_094905_add_expires_time_to_bourse_table.php` dont le `down()` tente de supprimer une colonne jamais créée par le `up()` ; hiérarchie géographique incomplète (`departements` sans lien vers `pays`, `zones_intervention_projets.zone_id` sans colonne de discrimination de niveau géographique) ; `projets.zones_intervention` stocke en parallèle une chaîne encodée maison (`"Zou#departement@cotonou#commune@..."`) plutôt qu'un pivot normalisé.

## Sources consultées
Les 96 fichiers de `database/migrations`, `database/seeds/DatabaseSeeder.php`, `RoleSeeder.php`, `RolePermissionSeeder.php`, `UserSeeder.php`, `database/seeds_old/DatabaseSeeder.php`, `database/factories/*`, et `composer.json`.
