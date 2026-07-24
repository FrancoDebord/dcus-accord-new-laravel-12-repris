# Phase 2 — Analyse fonctionnelle & Gap Analysis

> Référence : offre technique « Implémentation de nouvelles fonctionnalités sur la plateforme web de suivi des accords et projets de coopération universitaire et scientifique ». Comparaison entre l'existant (audité en Phase 1) et les exigences du document de mission.

## 1. Modules fonctionnels existants (inventaire par le code)

| Module | Contrôleur(s) principal(aux) | Fonctionnement observé |
|---|---|---|
| **Accords-cadres** | `AccordCadreController`, `RequeteAjaxAccordCadreController` | Accords de niveau supérieur (Bénin ↔ pays ou institution étrangère). Relation polymorphe artisanale (`identifiant_partie`/`type_partie`), doublée depuis 2022 par des colonnes `pays_id_accord_cadre`/`institution_id_accord_cadre` non nettoyées. |
| **Accords de coopération** | `AccordCooperationController`, `InterrogationAccordController`, `RequeteAjaxInterrogationAccordController`, `DetailInfoAccordController` | Cœur du système : CRUD accord, liaison partenaires (3 pivots concurrents, cf. Phase 1 §5.4), nature de l'accord (3 mécanismes concurrents), étapes/statut, compteurs de vues/téléchargements, génération PDF. |
| **Partenaires** | `PartenaireController`, `StructureAffilieePartenaireController`, `RechercherPartenaireController` | Universités/institutions partenaires + structures affiliées (facultés/écoles). Champ `statut_partenaire` (texte libre : "publique national", "privé national", etc.) — **seule trace d'une distinction public/privé**, sans module ni portail dédié. |
| **Projets de coopération** | `ProjetController`, `ProjetAccordOperationnelController`, `RepartitionCoutProjetController` | Projets rattachés à un accord, avec axes/piliers/secteurs/ODD/PND/objectifs stratégiques, objectifs spécifiques, résultats attendus, répartition budgétaire, bénéficiaires (non reliés, cf. Phase 1), zones d'intervention (encodées en chaîne maison). |
| **Activités** | `ActionProjetController`, `ActiviteActionProjetController`, `ActiviteHorsProjetController`, `TacheActiviteController`, `ParticipantsController` | Suivi d'activités liées à un projet et d'activités hors-projet, avec tâches et participants. Deux pivots participant↔activité incohérents entre eux (cf. Phase 1 §5.13). |
| **Mobilité internationale** | `EtudiantsInternationauxController`, `EnseignantsInternationauxController` | Suivi des étudiants/enseignants en mobilité entrante/sortante. Tables jumelles quasi identiques (doublon structurel). |
| **Bourses** | `BourseController` | Publication d'offres de bourses avec date d'expiration. |
| **Actualités** | `ActualiteController` | CMS simple (actualités, compteur de vues). |
| **Besoins des universités** | `BesoinUniversiteController`, `BesoinController` | Recueil de besoins exprimés par les universités et mise en relation avec des partenaires potentiels — modèle très dénormalisé (12 colonnes texte libre, cf. Phase 1 §5.11). |
| **Référentiels / paramétrage** | `ParametrageController`, `NatureAccordController`, `ODDController`, `PNDController`, `PilierController`, `AxeController`, `OrganeTutelleController`, `SecteurActiviteController`, `TypeBesoinController` | CRUD des référentiels stratégiques (activer/désactiver plutôt que suppression physique — bonne pratique conservée). |
| **Gestion des utilisateurs et droits** | `GererUtilisateurController`, `RoleController` | RBAC maison (rôles/permissions en base) — non appliqué au niveau des routes (cf. Phase 1 §4), tables `role_permissions`/`user_roles` non peuplées par défaut. |
| **Génération de documents** | `GenerateurPDFController` | Export PDF d'accords/projets via `crabbly/fpdf-laravel` (package peu maintenu). |
| **Recherche & statistiques** | `RequeteAjaxAdmin*Controller`, `RequeteAjaxFrontendController` | Recherche multi-critères et graphiques (bar/pie/line) **prédéfinis et câblés en dur** — pas de moteur de requêtes dynamique. |
| **Site public (frontend)** | `FrontendController`/`FrontendController1` | Vitrine publique : liste des accords, partenaires, actualités, cartographie, contact, statistiques publiques. |
| **Référentiel géographique Bénin** | `Departement`/`Commune`/`Arrondissement`/`Village` | Découpage administratif utilisé pour les zones d'intervention des projets, alimenté par des scripts de migration ponctuels (`MigrationLocalitesBeninController`). |
| **API** | `routes/api.php` | Quasi inexistante : une seule route (`/api/user`), non fonctionnelle (Sanctum non câblé, cf. Phase 1 §4). |
| **Cache / files d'attente** | — | `CACHE_DRIVER=file`, `QUEUE_CONNECTION=sync` (valeurs par défaut, jamais exploitées : aucun `Cache::` métier, aucun `::dispatch`/Job dans le code). Aucun traitement asynchrone ni mise en cache de requêtes lourdes. |

## 2. Gap Analysis — Offre technique vs existant

| Exigence de l'offre (Phase 3-4 du document) | État existant | Écart | Ampleur |
|---|---|---|---|
| Développement des interfaces API | Aucune API fonctionnelle (1 route non câblée) | **Total** — API à concevoir et développer intégralement (authentification, endpoints, contrats de données) | 🔴 Majeur |
| Synchronisation automatique des données avec les applications des universités | Inexistant | **Total** — aucun mécanisme d'échange, de webhook, ou de job de synchronisation | 🔴 Majeur |
| Gestion des échanges sécurisés | Sanctum présent en base/migration mais non activé ; pas de chiffrement/signature des échanges | **Total** | 🔴 Majeur |
| Suivre les activités de coopération | Module existant et fonctionnel (CRUD) | Partiel — logique en contrôleur, validation incohérente, pas de reporting | 🟡 Modéré (modernisation, pas recréation) |
| Suivre les projets de coopération | Module riche et existant | Partiel — mauvaise intégrité référentielle, pas de workflow d'état formalisé identifié | 🟡 Modéré |
| Produire des rapports dynamiques à partir de requêtes | Stats/graphiques **prédéfinis et câblés en dur**, PDF figés | **Quasi total** — pas de constructeur de rapports (choix de champs/filtres/export à la demande) | 🔴 Majeur |
| Créer un espace dédié aux établissements privés d'enseignement supérieur (EPES) | Une simple valeur de texte libre `statut_partenaire` distingue "national" vs "étranger" et "public" vs "privé", sans portail, compte, ni workflow dédié | **Total** — aucun espace, aucun rôle, aucun onboarding EPES | 🔴 Majeur |
| Administration de la plateforme à distance | Interface `/admin` déjà accessible techniquement à distance | Gap de **sécurité** plutôt que fonctionnel — routes non protégées (cf. Phase 1 §4) | 🟠 Élevé (à corriger dans la nouvelle architecture) |
| Gérer profils et accès DCUS + universités publiques selon rôles définis dans les TDR | RBAC maison présent en base (`roles`/`role_permissions`/`user_roles`) mais non appliqué, sans FK, tables vides par défaut | **Majeur** — l'intention existe, l'implémentation est cassée et à refaire avec Policies/Gates | 🔴 Majeur |
| Sécurisation des API | N/A (API inexistante) | **Total**, dépend du point 1 | 🔴 Majeur |
| Contrôle des accès | RBAC non appliqué aux routes, pas de Policies | **Majeur** | 🔴 Majeur |
| Journalisation des actions (audit trail) | Aucune table de log, aucun package d'audit | **Total** | 🔴 Majeur |
| Optimisation des performances | N+1 identifiés (`FrontendController`), pas de cache de requêtes exploité | **Majeur** | 🟠 Élevé |
| Sauvegarde des données | Rien dans le code applicatif (probablement géré côté infrastructure/serveur DCUS) | À clarifier avec la DCUS — hors périmètre code | ⚪ À vérifier |
| Tests fonctionnels/techniques/sécurité | Boilerplate par défaut uniquement | **Total** | 🔴 Majeur |

## 3. Lecture synthétique

- **Ce qui existe et fonctionne déjà** (à conserver et moderniser, pas à recréer) : la couverture fonctionnelle métier est en réalité assez large — accords-cadres, accords de coopération, projets, activités, mobilité internationale, bourses, actualités, besoins, référentiels stratégiques, site public. C'est la **qualité d'implémentation** (validation, intégrité BDD, séparation des responsabilités) qui est le problème, pas l'absence de fonctionnalités.
- **Ce qui est structurellement absent et doit être construit ex nihilo** : toute la couche interopérabilité/API, la synchronisation de données, le moteur de rapports dynamiques, l'espace EPES, la journalisation d'audit, et une couche de sécurité applicative réelle (Policies, contrôle d'accès effectif sur les routes, Sanctum opérationnel).
- **Ce qui est un problème de sécurité déguisé en dette technique** : le RBAC existe en intention (tables, UI de gestion des droits) mais n'est appliqué nulle part — c'est le même chantier que la protection des routes `/admin`, à traiter ensemble dans la nouvelle architecture (Policies + Gates + middleware, cf. décision actée en Phase 1).

## 4. Implication pour la suite

Ce constat oriente la Phase 3 (refonte BDD) et la Phase 4 (architecture cible) : il ne s'agit pas d'un projet de réécriture complète, mais d'une **modernisation ciblée** qui doit :
1. Fiabiliser le socle de données existant (FK, dénormalisation, RBAC) sans perdre les données métier actuelles ;
2. Faire émerger une couche Service/Policy/API Resource là où la logique est aujourd'hui uniquement dans les contrôleurs ;
3. Construire les briques réellement nouvelles (API, sync, rapports dynamiques, espace EPES, audit) sur cette base assainie plutôt que sur l'existant tel quel.
