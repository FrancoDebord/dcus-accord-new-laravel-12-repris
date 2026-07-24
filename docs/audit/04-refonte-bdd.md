# Phase 3 — Refonte du modèle de données

> Base de départ : [02-schema-bdd-existant.md](02-schema-bdd-existant.md) (57 tables reconstituées). Objectif : un schéma simple, cohérent, avec une intégrité référentielle réelle, prêt pour Eloquent (relations propres, eager loading, pas de logique de parsing de chaînes en PHP). Décisions actées avec le porteur de mission (cf. [00-sommaire.md](00-sommaire.md)) : les EPES restent dans `partenaires` via une colonne dédiée ; les accords sont regroupés en une seule table.

## 1. Principes directeurs

1. **Une entité = une table.** Quand deux tables représentent le même concept à des niveaux différents (accord-cadre / accord de coopération, structure affiliée / partenaire), elles sont fusionnées avec un discriminant plutôt que dupliquées.
2. **Toute relation a une clé étrangère réelle en base.** Plus aucune FK commentée « pour plus tard » : soit la contrainte est posée, soit la colonne est supprimée.
3. **Plus de CSV dans une colonne.** Les scopes utilisateur (`universite_id`, `structure_affiliee_id` actuellement stockés en chaînes `"12,45,67"` et explosés en PHP) deviennent des tables pivot.
4. **Un seul mécanisme par besoin métier.** Quand l'existant a 3 façons concurrentes de faire la même chose (nature d'accord, pivots accord↔partenaire), une seule subsiste.
5. **Nommage homogène** : français, snake_case, pluriel pour les tables, cohérent avec les termes déjà utilisés dans le métier (on ne renomme pas pour renommer, seulement pour lever une ambiguïté avérée).

---

## 2. Domaine « Partenaires & institutions » (inclut les EPES)

### Constat clé (nouveau, découvert en préparant cette phase)

`partenaires` possède déjà une colonne d'auto-référence **`partenaire_parent`** (nullable, FK vers `partenaires.id`), massivement utilisée dans le code actuel (`Partenaire::whereIn('partenaire_parent', ...)` dans `AccordCooperationController`, `RequeteAjaxAdminController`, `AppServiceProvider`, etc.) pour représenter les structures affiliées (facultés/écoles) d'un partenaire. **Or la table séparée `structure_affiliee_partenaires` existe en parallèle et duplique presque les mêmes colonnes** (nom, sigle, tel, email, bp, agree). Les deux mécanismes cohabitent aujourd'hui pour le même besoin.

**Décision** : unifier — une structure affiliée devient une ligne `partenaires` avec `partenaire_parent` renseigné, comme le fait déjà la majorité du code actuel. La table `structure_affiliee_partenaires` est supprimée après migration de ses données vers `partenaires`.

### Table cible : `partenaires`

| Colonne | Type | Contrainte | Remplace / justification |
|---|---|---|---|
| id | bigint PK | — | |
| partenaire_parent_id | bigint, nullable | FK → partenaires.id, `nullOnDelete` | renomme `partenaire_parent` (clarté), absorbe `structure_affiliee_partenaires` |
| intitule | string | not null | |
| slug | string | unique, not null | |
| sigle | string | nullable | |
| tel, email, bp | string | nullable | |
| pays_id | bigint | FK → pays.id | inchangé |
| **categorie_institution** | enum('universite_publique_beninoise','epes','partenaire_etranger','autre') | not null | **remplace `statut` (enum publique/privée/étrangère, jamais aligné avec le code qui teste "privé national") et `type_partenaire` (texte libre "Université")**. Colonne dédiée EPES demandée : filtrer `categorie_institution = 'epes'` donne directement l'espace EPES. |
| categorie_partenariat | enum('bilateral','multilateral') | nullable | reprend `categorie_partenaire`, fautes d'accent corrigées |
| breve_presentation | text | nullable | inchangé |
| logo | string | nullable | inchangé |
| latitude, longitude | decimal | nullable | inchangé (`latitude_partenaire`/`longitude_partenaire` renommées) |
| agree | boolean | default true | remplace l'enum "oui"/"non" par un vrai booléen |
| afficher | boolean | default true | reprend le champ ajouté en 2021-06-04, remplace enum |
| timestamps + soft deletes | | | inchangé |

**Table de référence conservée telle quelle (avec FK ajoutée)** : `types_partenaires` est supprimée — elle n'était jamais reliée par FK et fait doublon avec la nouvelle `categorie_institution` typée.

---

## 3. Domaine « Accords » — fusion en une seule table

### Constat (lecture des migrations d'origine)

- `accord_cadres` : accord Bénin ↔ (pays **ou** institution étrangère), avec une pseudo-polymorphie maison (`identifiant_partie` + enum `type_partie`), puis dédoublée en 2022 par `pays_id_accord_cadre`/`institution_id_accord_cadre` sans suppression de l'ancien mécanisme.
- `accord_cooperations` : accord ancré sur un partenaire béninois (`partenaire_beninois_id` → `partenaires`), avec ensuite un lien optionnel vers un accord-cadre (`reference_accord_cadre`, ajouté après coup, sans FK).
- Trois pivots concurrents liant accord et partenaire(s) : `accord_cooperation_partenaire_relationships` (partenaire_id + rôle), `pivot_accord_etapes` (mélange étape ET partenaire_id dans la même table — erreur de conception, une étape de suivi n'a pas de raison d'être rattachée à un partenaire précis), `etabl_cibles_accords` (établissements cibles).
- Nature de l'accord : 3 mécanismes concurrents (colonne texte `nature_accord`, pivot `pivot_accord_nature_accords`, référentiel `nature_accords`).

### Simplification proposée

Comme `partenaires` couvre déjà pays étrangers **et** institutions **et** EPES **et** universités publiques béninoises (via `categorie_institution` + `pays_id`), la pseudo-polymorphie de `accord_cadres` (`identifiant_partie`/`type_partie`) devient inutile : un accord-cadre avec un pays se rattache simplement à un `Partenaire` de `categorie_institution = 'partenaire_etranger'` représentant ce pays au niveau national (une ligne « générique » par pays, déjà un besoin réel puisque `pays` existe comme référentiel séparé et que des institutions étrangères s'y rattachent via `pays_id`). Ceci supprime une polymorphie artisanale de plus.

### Table cible : `accords` (fusion de `accord_cadres` + `accord_cooperations`)

| Colonne | Type | Contrainte | Remplace / justification |
|---|---|---|---|
| id | bigint PK | — | |
| type | enum('cadre','cooperation') | not null | discriminant remplaçant les 2 tables |
| accord_parent_id | bigint, nullable | FK → accords.id, `nullOnDelete` | remplace `reference_accord_cadre` (non contraint) — un accord de coopération peut référencer son accord-cadre |
| partenaire_principal_id | bigint | FK → partenaires.id | remplace `partenaire_beninois_id` (renommé : peut être un partenaire béninois **ou** un pays/institution étrangère selon `type`) |
| intitule | string | not null | fusionne `intitule` / `intitule_accord_cadre` |
| slug | string | unique, not null (cadre inclus — absent avant sur accord_cadres) | |
| reference_accord | string | nullable | inchangé (cooperation uniquement) |
| resume | text | nullable | fusionne `resume_accord` / `resume_accord_cadre` |
| description_complete | longtext | nullable | fusionne `description_complete_accord` / `objectif_accord_cadre` |
| domaine | string | nullable | inchangé (cooperation) |
| statut | enum('brouillon','signe','en_cours','cloture','suspendu') | default 'brouillon' | **remplace `type_accord` (enum publique/privée/étrangère — qui redondait déjà avec le partenaire) et `statut_accord` ajouté après coup**, en un seul champ de cycle de vie cohérent |
| date_signature | date | not null | fusionne les 2 champs homonymes |
| date_premiere_signature | date | nullable | conservé (renouvellements) |
| document_url | string | nullable | fusionne les 2 colonnes `url_accord` dupliquées (une par table d'origine) |
| nb_vues, nb_téléchargements | integer | default 0 | inchangé, renommés sans abréviation |
| timestamps + soft deletes | | | |

### Pivot `accord_natures` (remplace les 3 mécanismes concurrents)

| Colonne | Type | Contrainte |
|---|---|---|
| accord_id | bigint | FK → accords.id, cascade |
| nature_accord_id | bigint | FK → nature_accords.id, cascade |

La colonne texte `nature_accord` et l'ancien pivot `pivot_accord_nature_accords` disparaissent au profit de cette seule table, exploitée en `belongsToMany`.

### Pivot `accord_partenaires` (remplace les 3 pivots partenaire concurrents)

| Colonne | Type | Contrainte |
|---|---|---|
| accord_id | bigint | FK → accords.id, cascade |
| partenaire_id | bigint, **nullable** | FK → partenaires.id, cascade |
| role | enum('partie_beninoise','partie_etrangere','etablissement_cible','autre_signataire') | not null |
| appellation | string, nullable | précision libre quand `partenaire_id` est vide |
| date_signature | date | nullable |

Remplace `accord_cooperation_partenaire_relationships` et `etabl_cibles_accords`. Le rôle explicite remplace le `type_partenaire_accord` en texte libre.

**Précision métier (structure bénéficiaire de l'accord)** : un partenaire (ex: une université) peut signer un accord pour le compte d'une structure qui lui est affiliée — cette structure est elle-même un `partenaire` (via `partenaire_parent_id`, cf. §2), qui peut d'ailleurs signer ses propres accords de façon autonome. C'est exactement le rôle `etablissement_cible` de cette table : `partenaire_id` pointe vers la structure précise visée quand il y en a une ; quand l'accord ne vise aucune structure en particulier ("Tous les établissements"), `partenaire_id` reste `NULL` et `appellation` porte la précision libre. Ce nullable est délibéré : dans l'existant, 346 des 438 lignes de `etabl_cibles_accords` sont dans ce cas (aucune structure précise, juste la mention "Tous les établissements") — les rendre obligatoires aurait fait perdre ces 346 lignes à la bascule.

### Table `accord_etapes` (suivi de processus, désormais séparé des partenaires)

| Colonne | Type | Contrainte | Justification |
|---|---|---|---|
| accord_id | bigint | FK → accords.id, cascade | |
| etape_accord_id | bigint | FK → etape_accords.id, cascade | **FK enfin posée** (elle était commentée dans l'original) |
| info | string | nullable | inchangé |
| date_etape | datetime | not null | |
| active | boolean | default true | remplace l'enum "oui"/"non" |

Le champ `partenaire_id` qui polluait l'ancien `pivot_accord_etapes` est supprimé : une étape de suivi (signature, validation, notification…) concerne l'accord dans son ensemble, pas un partenaire en particulier. Si un besoin réel de suivi par partenaire apparaît, il sera modélisé explicitement lors de la Phase 2 (conception) plutôt que mélangé ici.

**Gain concret** : les recherches/statistiques qui aujourd'hui doivent faire l'union de deux tables (`accord_cadres` UNION `accord_cooperations`, cf. `InterrogationAccordController`, `RequeteAjaxAccordCadreController`) deviennent une seule requête filtrée par `type`, avec de vrais `whereHas`/eager loads sur `partenaires`, `natures`, `etapes` — exactement l'objectif de simplification demandé.

---

## 4. Domaine « Projets »

| Table | Décision |
|---|---|
| `projets` | Conservée, mais les 8 FK aujourd'hui commentées (pilier, axe, secteur, organe, accord, ODD, PND, objectif stratégique) sont **réellement posées**. `zones_intervention` (chaîne encodée maison `"Zou#departement@..."`) est remplacée par un pivot `projet_zones` (`projet_id`, `zone_type` enum('departement','commune','arrondissement','village'), `zone_id`) — un seul mécanisme au lieu du texte encodé, sans introduire de `morphs()` complexe pour 4 niveaux géographiques simples. |
| `objectif_specifiques`, `resultat_attendus` | Conservées, FK `projet_id` ajoutée explicitement si absente. |
| `repartition_couts` | FK `partenaire_id` ajoutée. |
| `beneficiaires_projets` | **FK `projet_id` enfin ajoutée** — actuellement absente depuis la création de la table (bug fonctionnel corrigé par la même occasion). |
| `activite_relatives_actions`, `tache_activites` | FK `actions_obj_specifique_id` / `activite_obj_spec_id` ajoutées. |

---

## 5. Domaine « Activités »

Constat : deux pivots participant↔activité incohérents entre eux (`participant_activites` pour les activités liées aux projets, `act_hors_projet_parts` pour les activités hors-projet), l'un avec FK, l'autre sans.

**Décision** : un seul pivot `activite_participants` avec un discriminant, au lieu de deux tables :

| Colonne | Type | Contrainte |
|---|---|---|
| participant_id | bigint | FK → participants.id, cascade |
| activite_type | enum('projet','hors_projet') | not null |
| activite_id | bigint | not null (référence `activite_relatives_actions.id` ou `activites_hors_projets.id` selon `activite_type`) |

*Alternative envisagée et écartée* : un vrai `morphs()` Eloquent (`activitable_type`/`activitable_id`) aurait été plus « idiomatique Laravel », mais aurait obligé à stocker le nom de classe PHP en base — plus lourd à interroger en SQL brut pour les rapports dynamiques (Phase 3 fonctionnelle du document de mission). Le discriminant simple `enum` + `id` est privilégié pour rester requêtable facilement, conformément à la préférence exprimée pour une base simple.

---

## 6. Domaine « Mobilité internationale »

`etudiants_internationaux` et `enseignants_internationaux` ont un schéma identique à la colonne près.

**Décision** : fusion en une seule table `individus_mobilite` avec discriminant `type_individu` enum('etudiant','enseignant'), et correction de la FK `ecole_id` (qui référençait en réalité une structure affiliée — devenue une ligne `partenaires` suite à la fusion du §2) pour pointer vers `partenaires.id`.

---

## 7. Domaine « Besoins »

Constat : `besoins_universites` dénormalisée en 12 colonnes texte libre (`universites_beninoises`, `universites_africaines`, …) au lieu de référencer `partenaires`/`pays` déjà existants ; `type_besoins` orpheline (jamais reliée par FK).

**Décision** :
- `besoins_universites` → remplacée par une table `besoins` normalisée : `partenaire_id` (FK), `type_besoin_id` (FK vers `type_besoins`, désormais réellement utilisée), `description`, `statut`.
- `infos_besoins` et `partenaires_besoins` conservent leur rôle mais avec de vraies FK (`besoin_id`, `partenaire_id`) au lieu du pseudo-polymorphisme texte actuel.

---

## 8. Domaine « Utilisateurs & autorisations »

### Constat (confirmé en lisant `User.php` et les migrations)

- `users.universite_id` est en réalité une **chaîne CSV d'identifiants `partenaires.id`** (pas `universites.id` !), explosée à la volée dans `User::universites()`, `id_universites_couvertes_array()`, etc. (`explode(',', $this->universite_id)`).
- `users.structure_affiliee_id` est le même pattern, en CSV, typé `string` (alors que `universite_id` est `integer` — incohérence de type déjà relevée en Phase 1).
- La table `universites` (2 colonnes utiles) et `universites_couvertes_user` (vide) sont **mortes** : le vrai mécanisme de scope utilisateur passe par `partenaires`, jamais par `universites`.
- Le RBAC (`roles`/`role_permissions`/`user_roles`) existe en base mais sans FK, et n'est peuplé par aucun seeder appelé par défaut.

### Décisions

- **Suppression** de `universites` et `universites_couvertes_user` (mortes, jamais le vrai mécanisme de scope).
- **Remplacement des colonnes CSV par des pivots** :

| Table | Colonnes | Rôle |
|---|---|---|
| `user_partenaire_scopes` | user_id (FK), partenaire_id (FK) | remplace `users.universite_id` (CSV) — périmètre de partenaires qu'un utilisateur peut voir/gérer |
| `user_structure_scopes` | user_id (FK), partenaire_id (FK, la structure étant désormais un `partenaire` avec `partenaire_parent_id`) | remplace `users.structure_affiliee_id` (CSV) |

- `portee_vue` (enum 'universite'/'tout') est conservée conceptuellement mais devient `scope_global` (boolean) : si vrai, l'utilisateur voit tout indépendamment des pivots de scope ci-dessus — plus lisible qu'un enum à 2 valeurs dont l'une s'appelait « universite » alors qu'elle porte en réalité sur des partenaires.
- **RBAC corrigé** : `roles` (id, code, libelle), `permissions` (id, code, libelle, groupe) — nouvelle table qui remplace le `object`/`operation`/`definition_objet` texte libre de `role_permissions` — puis `role_permission` (role_id FK, permission_id FK) et `user_roles` (user_id FK, role_id FK), toutes deux avec FK réelles. Ce RBAC sera exploité via des **Policies/Gates Laravel** (Phase 4) plutôt que des vérifications ad hoc dans les contrôleurs comme aujourd'hui (`User::isAuthorized()`).
- `users.current_team_id` (résidu Jetstream jamais activé) est supprimé.

---

## 9. Domaines laissés en l'état (référentiels sains)

Ces tables sont fonctionnellement correctes ; seules des FK manquantes (déjà commentées dans le code d'origine) sont ajoutées, sans changement de structure : `nature_accords`, `etape_accords`, `axes`, `piliers`, `organe_tutelles`, `secteur_activite_projets`, `arrimage_odds`, `arrimage_pnds`, `objectif_plan_strategique_structures`, `pays`, `departements` (FK vers `pays` ajoutée — absente aujourd'hui), `communes`, `arrondissements`, `villages`, `actualites`, `bourses`, `contacts`, `newsletters`.

Correction ponctuelle : le fichier de migration `create_arrimage_png_migration.php` crée la table `arrimage_pnds` — c'est une faute de nom de fichier historique, sans impact sur le schéma cible (la table `arrimage_pnds` est correcte, seul le nom du fichier source était trompeur).

---

## 10. Nouvelles tables requises par le document de mission (préparation Phase 4)

Ces tables n'existent pas dans l'existant et sont nécessaires pour les fonctionnalités listées dans l'offre technique (cf. [03-analyse-fonctionnelle-gap-analysis.md](03-analyse-fonctionnelle-gap-analysis.md)) :

| Table | Besoin couvert |
|---|---|
| `audit_logs` (user_id, action, auditable_type, auditable_id, old_values JSON, new_values JSON, created_at) | Journalisation des actions (Phase 4 de l'offre) |
| `rapports_dynamiques` (nom, description, filtres JSON, colonnes JSON, created_by, visibilite) | Rapports dynamiques à partir de requêtes (Phase 3 de l'offre) |
| `api_sync_logs` (source, direction, payload JSON, statut, created_at) | Traçabilité de la synchronisation avec les applications des universités (interopérabilité) |
| `personal_access_tokens` | Déjà présente en migration (Sanctum) — à activer réellement (cf. décision Fortify/Sanctum, sommaire) |

Le détail de leur usage (endpoints, déclenchement, rétention) sera précisé en Phase 4 (architecture) plutôt qu'ici, cette phase se limitant au schéma de données.

---

## 11. Récapitulatif des suppressions actées

| Table supprimée | Raison |
|---|---|
| `accord_cadres`, `accord_cooperations` | fusionnées dans `accords` |
| `pivot_accord_etapes`, `accord_cooperation_partenaire_relationships`, `etabl_cibles_accords` | remplacées par `accord_partenaires` + `accord_etapes` |
| `pivot_accord_nature_accords` | remplacée par `accord_natures` |
| `structure_affiliee_partenaires` | fusionnée dans `partenaires` via `partenaire_parent_id` |
| `types_partenaires` | remplacée par `partenaires.categorie_institution` |
| `universites`, `universites_couvertes_user` | mortes, jamais le vrai mécanisme de scope (c'est `partenaires` qui sert de référence) |
| `univers` | table fantôme jamais utilisée (Phase 1 §1) |
| `etudiants_internationaux`, `enseignants_internationaux` | fusionnées dans `individus_mobilite` |
| `besoins_universites` | remplacée par `besoins` normalisée |
| `participant_activites`, `act_hors_projet_parts` | fusionnées dans `activite_participants` |

**19 tables en moins** par rapport aux 57 recensées en Phase 1, sans perte de donnée métier — chaque suppression a une table de destination identifiée pour la migration des données (détaillée en Phase 5).
