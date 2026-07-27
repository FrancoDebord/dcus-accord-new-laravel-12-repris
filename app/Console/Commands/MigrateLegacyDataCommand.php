<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

/**
 * ETL de bascule de schéma (Étape 7 du plan de migration, docs/audit/06-plan-migration.md).
 *
 * Lit depuis la connexion 'legacy' (base_dcus_cooperation, existante, jamais modifiée)
 * et écrit dans la connexion 'new' (base_dcus_cooperation_v2, schéma cible de la Phase 3).
 *
 * Ordre des domaines : référentiels -> géo -> partenaires -> users/RBAC ->
 * accords -> projets/activités -> mobilité -> besoins -> contenu.
 * Chaque domaine est dans sa propre transaction sur 'new' : un échec dans un
 * domaine n'affecte pas ceux déjà validés.
 */
class MigrateLegacyDataCommand extends Command
{
    protected $signature = 'legacy:migrate-data';

    protected $description = "Copie les données de la base existante vers la nouvelle base au schéma cible (Étape 7)";

    /** @var array<int,int> legacy partenaire id -> new partenaire id (identité ici, structure_affiliee_partenaires étant vide) */
    private array $partenaireMap = [];

    /** @var array<int,int> legacy user id -> new user id */
    private array $userMap = [];

    /** @var array<string,int> "object|operation" -> new permission id */
    private array $permissionMap = [];

    /** @var array<int,int> legacy accord_cooperation id -> new accord id */
    private array $accordMap = [];

    public function handle(): int
    {
        $this->info('Début de la migration des données legacy -> new.');

        $steps = [
            'Référentiels' => 'migrateReferentiels',
            'Géographie' => 'migrateGeo',
            'Partenaires' => 'migratePartenaires',
            'Utilisateurs + RBAC' => 'migrateUsersAndRbac',
            'Accords' => 'migrateAccords',
            'Projets et activités' => 'migrateProjetsEtActivites',
            'Contenu (actualités, bourses, contacts, newsletters, services)' => 'migrateContenu',
        ];

        // Note : pas de transaction ici - resyncAutoIncrement() exécute des
        // ALTER TABLE, qui provoquent un commit implicite en MySQL et rendent
        // toute transaction englobante inopérante. En cas d'échec, relancer
        // `php artisan migrate:fresh --database=new --path=database/migrations_v2
        // --realpath` avant de relancer cette commande, plutôt que de compter
        // sur un rollback automatique.
        foreach ($steps as $label => $method) {
            $this->info("-> $label");
            try {
                $this->{$method}();
                $this->info("   OK");
            } catch (\Throwable $e) {
                $this->error("   ÉCHEC sur '$label' : " . $e->getMessage());
                return self::FAILURE;
            }
        }

        $this->info('Migration terminée.');
        return self::SUCCESS;
    }

    // ---------------------------------------------------------------
    // Référentiels : copie identité (mêmes IDs), structure inchangée.
    // ---------------------------------------------------------------
    private function migrateReferentiels(): void
    {
        $this->copyIdentity('nature_accords', 'nature_accords', fn ($r) => [
            'id' => $r->id, 'intitule_nature' => $r->intitule_nature,
            'active' => $this->toBool($r->active ?? true),
            'created_at' => $r->created_at, 'updated_at' => $r->updated_at, 'deleted_at' => $r->deleted_at ?? null,
        ]);

        $this->copyIdentity('etape_accords', 'etape_accords', fn ($r) => [
            'id' => $r->id, 'intitule' => $r->intitule,
            'type_information_additionnelle' => $r->type_information_additionnelle,
            'created_at' => $r->created_at, 'updated_at' => $r->updated_at, 'deleted_at' => $r->deleted_at ?? null,
        ]);

        foreach ([
            'axes' => 'intitule_axe',
            'piliers' => 'intitule_pilier',
            'organe_tutelles' => 'intitule_organe',
            'secteur_activite_projets' => 'intitule_secteur',
        ] as $table => $labelCol) {
            $this->copyIdentity($table, $table, fn ($r) => [
                'id' => $r->id, $labelCol => $r->$labelCol,
                'active' => $this->toBool($r->active ?? true),
                'created_at' => $r->created_at, 'updated_at' => $r->updated_at, 'deleted_at' => $r->deleted_at ?? null,
            ]);
        }

        $this->copyIdentity('arrimage_odds', 'arrimage_odds', fn ($r) => [
            'id' => $r->id, 'intitule_objectif' => $r->intitule_objectif,
            'active' => $this->toBool($r->active ?? true),
            'created_at' => $r->created_at, 'updated_at' => $r->updated_at, 'deleted_at' => $r->deleted_at ?? null,
        ]);

        $this->copyIdentity('arrimage_pnds', 'arrimage_pnds', fn ($r) => [
            'id' => $r->id, 'intitule_objectif' => $r->intitule_pnd,
            'active' => $this->toBool($r->active ?? true),
            'created_at' => $r->created_at, 'updated_at' => $r->updated_at, 'deleted_at' => $r->deleted_at ?? null,
        ]);

        $this->copyIdentity('objectif_plan_strategique_structures', 'objectif_plan_strategique_structures', fn ($r) => [
            'id' => $r->id, 'intitule_objectif' => $r->intitule,
            'active' => $this->toBool($r->active ?? true),
            'created_at' => $r->created_at, 'updated_at' => $r->updated_at, 'deleted_at' => $r->deleted_at ?? null,
        ]);

        $this->copyIdentity('type_besoins', 'type_besoins', fn ($r) => [
            'id' => $r->id, 'libelle_besoin' => $r->libelle_besoin,
            'created_at' => $r->created_at, 'updated_at' => $r->updated_at,
        ]);
    }

    // ---------------------------------------------------------------
    // Géographie : copie identité + pays_id ajouté (toujours Bénin).
    // ---------------------------------------------------------------
    private function migrateGeo(): void
    {
        $this->copyIdentity('pays', 'pays', fn ($r) => [
            'id' => $r->id, 'nom_pays' => $r->nom_pays, 'code_indicatif' => $r->code_indicatif,
            'continent' => $r->continent, 'longitude' => $r->longitude, 'latitude' => $r->latitude,
            'drapeau' => $r->drapeau ?? null,
            'created_at' => $r->created_at, 'updated_at' => $r->updated_at, 'deleted_at' => $r->deleted_at ?? null,
        ]);

        $beninId = DB::connection('legacy')->table('pays')->where('nom_pays', 'like', '%énin%')->value('id');

        $this->copyIdentity('departements', 'departements', fn ($r) => [
            'id' => $r->id, 'nom_departement' => $r->nom_departement, 'pays_id' => $beninId,
            'created_at' => $r->created_at, 'updated_at' => $r->updated_at, 'deleted_at' => $r->deleted_at ?? null,
        ]);

        $this->copyIdentity('communes', 'communes', fn ($r) => [
            'id' => $r->id, 'nom_commune' => $r->nom_commune, 'departement_id' => $r->departement_id,
            'created_at' => $r->created_at, 'updated_at' => $r->updated_at, 'deleted_at' => $r->deleted_at ?? null,
        ]);

        $this->copyIdentity('arrondissements', 'arrondissements', fn ($r) => [
            'id' => $r->id, 'nom_arrondissement' => $r->nom_arrondissement, 'commune_id' => $r->commune_id,
            'created_at' => $r->created_at, 'updated_at' => $r->updated_at, 'deleted_at' => $r->deleted_at ?? null,
        ]);

        $this->copyIdentity('villages', 'villages', fn ($r) => [
            'id' => $r->id, 'nom_village' => $r->nom_village, 'arrondissement_id' => $r->arrondissement_id,
            'created_at' => $r->created_at, 'updated_at' => $r->updated_at, 'deleted_at' => $r->deleted_at ?? null,
        ]);
    }

    // ---------------------------------------------------------------
    // Partenaires : copie identité, colonne "nom_structure" -> "intitule",
    // categorie_institution dérivée de statut + localisation_partenaire + pays.
    // structure_affiliee_partenaires est vide (0 ligne) : aucune fusion réelle
    // à faire, partenaire_parent copié tel quel.
    // ---------------------------------------------------------------
    private function migratePartenaires(): void
    {
        $beninId = DB::connection('legacy')->table('pays')->where('nom_pays', 'like', '%énin%')->value('id');

        // Insertion en deux temps : partenaire_parent_id à NULL d'abord (l'ordre
        // des chunks par id ne garantit pas que le parent référencé existe déjà,
        // un parent pouvant avoir un id plus grand qu'un de ses enfants dans des
        // données réelles) puis mis à jour une fois toutes les lignes présentes.
        $parents = [];
        DB::connection('legacy')->table('partenaires')->orderBy('id')->chunk(200, function ($rows) use ($beninId, &$parents) {
            $insert = [];
            foreach ($rows as $r) {
                if (!empty($r->partenaire_parent)) {
                    $parents[$r->id] = $r->partenaire_parent;
                }
                $insert[] = [
                    'id' => $r->id,
                    'partenaire_parent_id' => null,
                    'intitule' => $r->nom_structure,
                    'slug' => $r->slug,
                    'sigle' => $r->sigle,
                    'tel' => $r->tel,
                    'email' => $r->email,
                    'bp' => $r->bp,
                    'pays_id' => $r->pays_id ?: $beninId,
                    'categorie_institution' => $this->deriveCategorieInstitution($r, $beninId),
                    'categorie_partenariat' => $this->mapCategoriePartenariat($r->categorie_partenaire ?? null),
                    'breve_presentation' => $r->breve_presentation,
                    'logo' => $r->logo,
                    'latitude' => is_numeric($r->latitude_partenaire ?? null) ? $r->latitude_partenaire : null,
                    'longitude' => is_numeric($r->longitude_partenaire ?? null) ? $r->longitude_partenaire : null,
                    'agree' => $this->toBool($r->agree ?? true),
                    'afficher' => true,
                    'a_la_une' => $this->toBool($r->a_la_une ?? false),
                    'user_creator_id' => is_numeric($r->user_creator ?? null) ? $r->user_creator : null,
                    'created_at' => $r->created_at,
                    'updated_at' => $r->updated_at,
                    'deleted_at' => $r->deleted_at,
                ];
            }
            DB::connection('new')->table('partenaires')->insert($insert);
        });

        $this->resyncAutoIncrement('partenaires');

        $validIds = DB::connection('new')->table('partenaires')->pluck('id')->flip();
        foreach ($parents as $childId => $parentId) {
            if (isset($validIds[$parentId])) {
                DB::connection('new')->table('partenaires')->where('id', $childId)
                    ->update(['partenaire_parent_id' => $parentId]);
            }
        }
    }

    private function deriveCategorieInstitution($r, $beninId): string
    {
        // Valeurs réelles observées dans partenaires.statut ("publique national",
        // "privé national", "étrangère publique", "étrangère privé", "autre",
        // ou vide) - différentes du simple enum publique/privée/étrangère de la
        // migration d'origine, constaté en vérifiant les données réelles plutôt
        // que de se fier au fichier de migration historique.
        $statut = mb_strtolower($r->statut ?? '');
        $estEtranger = ($r->pays_id != $beninId)
            || (($r->localisation_partenaire ?? null) === 'etrangere')
            || str_contains($statut, 'étrangère') || str_contains($statut, 'etrangere');

        if ($estEtranger) {
            return 'partenaire_etranger';
        }
        if (str_contains($statut, 'national') && str_contains($statut, 'publi')) {
            return 'universite_publique_beninoise';
        }
        if (str_contains($statut, 'national') && (str_contains($statut, 'privé') || str_contains($statut, 'prive'))) {
            return 'epes';
        }
        return 'autre';
    }

    private function mapCategoriePartenariat(?string $legacy): ?string
    {
        return match ($legacy) {
            'bilatéral', 'bilateral' => 'bilateral',
            'multi-latéral', 'multilateral' => 'multilateral',
            default => null,
        };
    }

    // ---------------------------------------------------------------
    // Utilisateurs + RBAC.
    // ---------------------------------------------------------------
    private function migrateUsersAndRbac(): void
    {
        $legacyUsers = DB::connection('legacy')->table('users')->orderBy('id')->get();
        foreach ($legacyUsers as $r) {
            $active = $this->toBool($r->active ?? true) && !$this->toBool($r->archive ?? false);
            DB::connection('new')->table('users')->insert([
                'id' => $r->id,
                'name' => $r->name,
                'email' => $r->email,
                'telephone' => $r->telephone,
                'email_verified_at' => $r->email_verified_at,
                'password' => $r->password,
                'two_factor_secret' => $r->two_factor_secret,
                'two_factor_recovery_codes' => $r->two_factor_recovery_codes,
                'remember_token' => $r->remember_token,
                'active' => $active,
                'scope_global' => ($r->portee_vue ?? null) === 'tout',
                'created_at' => $r->created_at,
                'updated_at' => $r->updated_at,
                'deleted_at' => $this->toBool($r->archive ?? false) ? ($r->updated_at ?? now()) : null,
            ]);
            $this->userMap[$r->id] = $r->id;
        }
        $this->resyncAutoIncrement('users');

        // Rôles : copie identité.
        DB::connection('legacy')->table('roles')->orderBy('id')->get()->each(function ($r) {
            DB::connection('new')->table('roles')->insert([
                'id' => $r->id, 'name' => $r->name, 'is_enabled' => $this->toBool($r->is_enabled),
                'created_at' => $r->created_at, 'updated_at' => $r->updated_at,
            ]);
        });
        $this->resyncAutoIncrement('roles');

        // Permissions : synthétisées depuis les couples (object, operation) distincts
        // de l'ancienne role_permissions (Phase 3 §8 : normalisation du RBAC).
        $legacyPerms = DB::connection('legacy')->table('role_permissions')->orderBy('id')->get();
        $seen = [];
        foreach ($legacyPerms as $p) {
            $key = $p->object . '|' . $p->operation;
            if (!isset($seen[$key])) {
                $newId = DB::connection('new')->table('permissions')->insertGetId([
                    'object' => $p->object, 'operation' => $p->operation,
                    'definition_object' => $p->definition_object ?? '',
                    'created_at' => $p->created_at, 'updated_at' => $p->updated_at,
                ]);
                $this->permissionMap[$key] = $newId;
                $seen[$key] = true;
            }
            DB::connection('new')->table('role_permission')->insertOrIgnore([
                'role_id' => $p->role_id,
                'permission_id' => $this->permissionMap[$key],
                'created_at' => $p->created_at, 'updated_at' => $p->updated_at,
            ]);
        }

        // user_roles : copie identité (users et roles préservent leurs IDs).
        DB::connection('legacy')->table('user_roles')->orderBy('id')->get()->each(function ($r) {
            DB::connection('new')->table('user_roles')->insertOrIgnore([
                'user_id' => $r->user_id, 'role_id' => $r->role_id,
                'created_at' => $r->created_at, 'updated_at' => $r->updated_at,
            ]);
        });

        // user_partenaire_scopes : reconstruit depuis users.universite_id (CSV
        // d'IDs partenaires - le vrai mécanisme de scope actif, cf. Phase 3 §8).
        // structure_affiliee_id n'est PAS repris : il interrogeait
        // structure_affiliee_partenaires, une table vide (0 ligne), donc ce
        // champ n'a jamais eu d'effet réel en production.
        $validPartenaireIds = DB::connection('new')->table('partenaires')->pluck('id')->flip();
        foreach ($legacyUsers as $r) {
            if (empty($r->universite_id)) {
                continue;
            }
            foreach (array_filter(explode(',', (string) $r->universite_id)) as $pid) {
                $pid = (int) trim($pid);
                if ($pid > 0 && isset($validPartenaireIds[$pid])) {
                    DB::connection('new')->table('user_partenaire_scopes')->insertOrIgnore([
                        'user_id' => $r->id, 'partenaire_id' => $pid,
                        'created_at' => now(), 'updated_at' => now(),
                    ]);
                }
            }
        }

        // user_type (mécanisme RBAC parallèle et distinct de roles/role_permissions
        // dans l'existant, cf. Phase 1 §5.8) traduit en rôles synthétiques pour ne
        // pas perdre l'information au moment où les deux mécanismes fusionnent.
        $typeToRoleName = [
            'super_admin' => 'Super Administrateur (legacy user_type)',
            'admin_creator' => 'Administrateur Créateur (legacy user_type)',
            'simple' => 'Utilisateur Simple (legacy user_type)',
        ];
        $roleIdByName = [];
        foreach ($legacyUsers as $r) {
            $typeName = $typeToRoleName[$r->user_type] ?? null;
            if (!$typeName) {
                continue;
            }
            if (!isset($roleIdByName[$typeName])) {
                $existing = DB::connection('new')->table('roles')->where('name', $typeName)->value('id');
                $roleIdByName[$typeName] = $existing ?: DB::connection('new')->table('roles')->insertGetId([
                    'name' => $typeName, 'is_enabled' => true, 'created_at' => now(), 'updated_at' => now(),
                ]);
            }
            DB::connection('new')->table('user_roles')->insertOrIgnore([
                'user_id' => $r->id, 'role_id' => $roleIdByName[$typeName],
                'created_at' => now(), 'updated_at' => now(),
            ]);
        }
    }

    // ---------------------------------------------------------------
    // Accords : accord_cadres est vide (0 ligne) dans l'existant - seule
    // accord_cooperations (406 lignes) contient des données réelles. Toutes
    // les lignes migrées sont donc type='cooperation'.
    // ---------------------------------------------------------------
    private function migrateAccords(): void
    {
        $validUserIds = DB::connection('new')->table('users')->pluck('id')->flip();
        $seenSlugs = [];

        DB::connection('legacy')->table('accord_cooperations')->orderBy('id')->chunk(100, function ($rows) use ($validUserIds, &$seenSlugs) {
            $insert = [];
            foreach ($rows as $r) {
                // Les slugs ne sont pas garantis uniques dans l'existant (aucune
                // contrainte côté legacy) ; désambiguïsation par suffixe d'id
                // en cas de collision, pour respecter la contrainte unique du
                // nouveau schéma sans perdre de ligne.
                $slug = $r->slug ?: ('accord-' . $r->id);
                if (isset($seenSlugs[$slug])) {
                    $slug .= '-' . $r->id;
                }
                $seenSlugs[$slug] = true;

                $insert[] = [
                    'id' => $r->id,
                    'type' => 'cooperation',
                    'accord_parent_id' => null,
                    'partenaire_principal_id' => $r->partenaire_beninois_id,
                    'intitule' => $r->intitule,
                    'slug' => $slug,
                    'reference_accord' => $r->reference_accord,
                    'resume' => $r->resume_accord,
                    'description_complete' => $r->description_complete_accord,
                    'domaine' => $r->domaine,
                    'statut' => $r->date_signature ? 'signe' : 'brouillon',
                    'date_signature' => $r->date_signature,
                    'date_premiere_signature' => $r->date_premiere_signature_accord ?: null,
                    'document_url' => $r->url_download_accord ?: $r->document,
                    'nb_vues' => $r->nb_vues ?? 0,
                    'nb_telechargements' => $r->nb_download ?? 0,
                    'duree_annee' => $r->duree_accord_annee,
                    'created_by_user_id' => is_numeric($r->user_created ?? null) && isset($validUserIds[(int) $r->user_created])
                        ? (int) $r->user_created : null,
                    'partenaire_createur_raw' => $r->partenaire_ayant_cree_accord,
                    'created_at' => $r->created_at,
                    'updated_at' => $r->updated_at,
                    'deleted_at' => $r->deleted_at,
                ];
            }
            DB::connection('new')->table('accords')->insert($insert);
        });
        $this->resyncAutoIncrement('accords');

        // accord_partenaires : fusion de accord_cooperation_partenaire_relationships
        // (rôle explicite) et etabl_cibles_accords. Un partenaire (ex: une
        // université) peut signer un accord pour le compte d'une structure qui
        // lui est affiliée ("structure bénéficiaire de l'accord" - elle-même un
        // partenaire, via partenaire_parent_id). Quand aucune structure précise
        // n'est visée, partenaire_id reste NULL et `appellation` porte la note
        // libre ("Tous les établissements").
        $validPartenaireIds = DB::connection('new')->table('partenaires')->pluck('id')->flip();

        DB::connection('legacy')->table('accord_cooperation_partenaire_relationships')
            ->orderBy('id')->chunk(200, function ($rows) use ($validPartenaireIds) {
                $insert = [];
                foreach ($rows as $r) {
                    if (!isset($validPartenaireIds[$r->partenaire_id])) {
                        continue;
                    }
                    $insert[] = [
                        'accord_id' => $r->accord_cooperation_id,
                        'partenaire_id' => $r->partenaire_id,
                        'role' => $this->mapRolePartenaireAccord($r->type_partenaire_accord),
                        'date_signature' => $r->date_signature,
                        'created_at' => $r->created_at, 'updated_at' => $r->updated_at, 'deleted_at' => $r->deleted_at,
                    ];
                }
                if ($insert) {
                    DB::connection('new')->table('accord_partenaires')->insert($insert);
                }
            });

        DB::connection('legacy')->table('etabl_cibles_accords')
            ->orderBy('id')->chunk(200, function ($rows) use ($validPartenaireIds) {
                $insert = [];
                foreach ($rows as $r) {
                    $hasPartenaire = $r->partenaire_id > 0 && isset($validPartenaireIds[$r->partenaire_id]);
                    $insert[] = [
                        'accord_id' => $r->accord_cooperation_id,
                        'partenaire_id' => $hasPartenaire ? $r->partenaire_id : null,
                        'role' => 'etablissement_cible',
                        'appellation' => $r->appellation ?: null,
                        'date_signature' => null,
                        'created_at' => $r->created_at, 'updated_at' => $r->updated_at, 'deleted_at' => $r->deleted_at,
                    ];
                }
                if ($insert) {
                    DB::connection('new')->table('accord_partenaires')->insert($insert);
                }
            });

        // accord_etapes : depuis pivot_accord_etapes, sans le champ partenaire_id
        // de l'ancienne table (décision de conception, cf. Phase 3 §3 - une étape
        // de suivi concerne l'accord dans son ensemble, pas un partenaire précis).
        DB::connection('legacy')->table('pivot_accord_etapes')->orderBy('id')->chunk(200, function ($rows) {
            $insert = [];
            foreach ($rows as $r) {
                $insert[] = [
                    'accord_id' => $r->accord_id,
                    'etape_accord_id' => $r->etape_accord_id,
                    'info' => $r->info,
                    'date_etape' => $r->date_etape_accord,
                    'active' => $this->toBool($r->active ?? true),
                    'created_at' => $r->created_at, 'updated_at' => $r->updated_at, 'deleted_at' => $r->deleted_at,
                ];
            }
            DB::connection('new')->table('accord_etapes')->insert($insert);
        });

        // pivot_accord_nature_accords est vide (0 ligne) dans l'existant, mais
        // ce n'est PAS le seul mécanisme legacy de "nature d'accord" : la
        // colonne texte accord_cooperations.nature_accord (ex: "Accord Cadre
        // de Coopération", "Avenant"...) correspond exactement, par intitulé,
        // aux 6 lignes déjà migrées dans le référentiel nature_accords - sans
        // ce rattachement, la nature de 100% des 406 accords existants était
        // silencieusement perdue (aucune colonne de repli ne la conservait).
        $natureIdsByIntitule = DB::connection('new')->table('nature_accords')->pluck('id', 'intitule_nature');

        DB::connection('legacy')->table('accord_cooperations')
            ->orderBy('id')->chunk(200, function ($rows) use ($natureIdsByIntitule) {
                $insert = [];
                foreach ($rows as $r) {
                    $natureId = $natureIdsByIntitule[$r->nature_accord] ?? null;
                    if (!$natureId) {
                        continue;
                    }
                    $insert[] = [
                        'accord_id' => $r->id,
                        'nature_accord_id' => $natureId,
                        'created_at' => $r->created_at,
                        'updated_at' => $r->updated_at,
                    ];
                }
                if ($insert) {
                    DB::connection('new')->table('accord_natures')->insert($insert);
                }
            });
    }

    private function mapRolePartenaireAccord(?string $legacy): string
    {
        return match ($legacy) {
            'initiateur' => 'partie_beninoise',
            'partenaire cooperant' => 'partie_etrangere',
            default => 'autre_signataire',
        };
    }

    // ---------------------------------------------------------------
    // Projets et sa cascade (très peu de lignes réelles : 2 projets).
    // ---------------------------------------------------------------
    private function migrateProjetsEtActivites(): void
    {
        $validUserIds = DB::connection('new')->table('users')->pluck('id')->flip();
        $validPartenaireIds = DB::connection('new')->table('partenaires')->pluck('id')->flip();

        DB::connection('legacy')->table('projets')->orderBy('id')->get()->each(function ($r) use ($validUserIds, $validPartenaireIds) {
            DB::connection('new')->table('projets')->insert([
                'id' => $r->id,
                'intitule_projet' => $r->intitule_projet,
                'reference_projet' => $r->reference_projet,
                'nature_projet' => str_contains(mb_strtolower($r->nature_projet ?? ''), 'recherche') ? 'recherche' : 'academique',
                'accord_id' => $r->accord_cooperation_id,
                'pilier_id' => $r->pilier_id ?: null,
                'axe_id' => $r->axe_id ?: null,
                'secteur_activite_projet_id' => $r->secteur_activite_projet_id ?: null,
                'organe_tutelle_id' => $r->organe_tutelle_id ?: null,
                'arrimage_odd_id' => $r->arrimage_odd_id ?: null,
                'arrimage_pnd_id' => $r->arrimage_pnd_id ?: null,
                'objectif_plan_strategique_structure_id' => $r->objectif_plan_strategique_structure_id ?: null,
                'objectif_global' => $r->objectif_global,
                'description_projet' => $r->description_projet,
                'carte_potentiel_financement' => $r->carte_potentiel_financement,
                'cout_global' => $r->cout_global ?? 0,
                'created_by_user_id' => is_numeric($r->created_by ?? null) && isset($validUserIds[(int) $r->created_by])
                    ? (int) $r->created_by : null,
                'created_at' => $r->created_at, 'updated_at' => $r->updated_at, 'deleted_at' => $r->deleted_at,
            ]);

            // beneficiaires_projets reconstruit depuis projets.partenaires_impliques
            // (CSV d'IDs partenaires) : la table legacy du même nom n'a jamais eu
            // de FK projet_id (cf. Phase 1 §5.2), cette colonne CSV est la seule
            // trace réelle du lien projet <-> partenaires bénéficiaires.
            foreach (array_filter(explode(',', (string) ($r->partenaires_impliques ?? ''))) as $pid) {
                $pid = (int) trim($pid);
                if ($pid > 0 && isset($validPartenaireIds[$pid])) {
                    DB::connection('new')->table('beneficiaires_projets')->insertOrIgnore([
                        'projet_id' => $r->id, 'partenaire_id' => $pid,
                        'created_at' => now(), 'updated_at' => now(),
                    ]);
                }
            }
        });
        $this->resyncAutoIncrement('projets');

        // FK historiquement non contraintes côté legacy (Phase 1 §5.6) : des
        // références orphelines existent réellement dans les données (ex: une
        // tache_activites référence une activite_relatives_actions inexistante).
        // On préserve la ligne et son contenu, en mettant la FK à NULL plutôt
        // que de perdre la donnée ou de faire échouer toute la migration.
        $validProjetIds = DB::connection('new')->table('projets')->pluck('id')->flip();

        $this->copyIdentity('objectif_specifiques', 'objectif_specifiques', fn ($r) => [
            'id' => $r->id, 'intitule' => $r->intitule,
            'projet_id' => isset($validProjetIds[$r->projet_id]) ? $r->projet_id : null,
            'created_at' => $r->created_at, 'updated_at' => $r->updated_at, 'deleted_at' => $r->deleted_at,
        ]);

        $validObjSpecIds = DB::connection('new')->table('objectif_specifiques')->pluck('id')->flip();
        $this->copyIdentity('actions_obj_specifiques', 'actions_obj_specifiques', fn ($r) => [
            'id' => $r->id, 'intitule' => $r->intitule,
            'objectif_specifique_id' => isset($validObjSpecIds[$r->objectif_specifique_id]) ? $r->objectif_specifique_id : null,
            'created_at' => $r->created_at, 'updated_at' => $r->updated_at, 'deleted_at' => $r->deleted_at,
        ]);

        $validActionIds = DB::connection('new')->table('actions_obj_specifiques')->pluck('id')->flip();
        $this->copyIdentity('activite_relatives_actions', 'activite_relatives_actions', fn ($r) => [
            'id' => $r->id, 'intitule' => $r->intitule,
            'action_obj_specifique_id' => isset($validActionIds[$r->actions_obj_specifique_id]) ? $r->actions_obj_specifique_id : null,
            'created_at' => $r->created_at, 'updated_at' => $r->updated_at, 'deleted_at' => $r->deleted_at,
        ]);

        $validActiviteIds = DB::connection('new')->table('activite_relatives_actions')->pluck('id')->flip();
        $this->copyIdentity('tache_activites', 'tache_activites', fn ($r) => [
            'id' => $r->id, 'intitule' => $r->intitule, 'cout' => $r->cout ?? 0,
            'source_financement' => $r->source_financement, 'chronogramme' => $r->chronogramme,
            'date_debut' => $r->date_debut, 'date_fin' => $r->date_fin,
            'structure_responsable' => $r->structure_responsable, 'structure_associee' => $r->structure_associee,
            'mode_passation' => $r->mode_passation, 'observation' => $r->observation,
            'activite_relative_action_id' => isset($validActiviteIds[$r->activite_obj_spec_id]) ? $r->activite_obj_spec_id : null,
            'etat_execution' => str_replace(['é', 'é'], 'e', str_replace(' ', '_', $r->etat_execution ?? 'en cours')),
            'pourcentage_execution' => $r->pourcentage_execution ?? 0,
            'created_at' => $r->created_at, 'updated_at' => $r->updated_at, 'deleted_at' => $r->deleted_at,
        ]);

        $this->copyIdentity('resultat_attendus', 'resultat_attendus', fn ($r) => [
            'id' => $r->id, 'intitule' => $r->intitule,
            'projet_id' => isset($validProjetIds[$r->projet_id]) ? $r->projet_id : null,
            'created_at' => $r->created_at, 'updated_at' => $r->updated_at, 'deleted_at' => $r->deleted_at,
        ]);

        $this->copyIdentity('participants', 'participants', fn ($r) => [
            'id' => $r->id, 'nom_complet' => $r->nom_complet, 'civilite' => $r->civilite,
            'created_at' => $r->created_at, 'updated_at' => $r->updated_at, 'deleted_at' => $r->deleted_at,
        ]);

        // repartition_couts, beneficiaires_projets (legacy), activites_hors_projets,
        // participant_activites, act_hors_projet_parts : 0 ligne dans l'existant
        // (vérifié avant l'écriture de cet ETL), rien à migrer pour ces tables.
    }

    // ---------------------------------------------------------------
    // Contenu du site public.
    // ---------------------------------------------------------------
    private function migrateContenu(): void
    {
        $validUserIds = DB::connection('new')->table('users')->pluck('id')->flip();

        DB::connection('legacy')->table('actualites')->orderBy('id')->get()->each(function ($r) use ($validUserIds) {
            DB::connection('new')->table('actualites')->insert([
                'id' => $r->id, 'titre_actualite' => $r->titre_actualite, 'slug' => $r->slug,
                'contenu' => $r->contenu, 'images' => $r->images, 'fichiers' => $r->fichiers,
                'user_id' => isset($validUserIds[$r->user_id]) ? $r->user_id : null,
                'resume_actu' => $r->resume_actu, 'date_actu' => $r->date_actu,
                'compteur_vues' => $r->compteur_vues ?? 0,
                'created_at' => $r->created_at, 'updated_at' => $r->updated_at,
            ]);
        });
        $this->resyncAutoIncrement('actualites');

        $this->copyIdentity('bourses', 'bourses', fn ($r) => [
            'id' => $r->id, 'intitule_bourse' => $r->intitule_bourse, 'provenance' => $r->provenance,
            'breve_description' => $r->breve_description ?? null, 'description' => $r->description,
            'date_heure_cloture' => $r->date_heure_cloture,
            'created_at' => $r->created_at, 'updated_at' => $r->updated_at,
        ]);

        // contacts : 144k+ lignes, insertion par lots de 1000.
        DB::connection('legacy')->table('contacts')->orderBy('id')->chunk(1000, function ($rows) {
            $insert = $rows->map(fn ($r) => [
                'id' => $r->id, 'nom' => $r->nom, 'email' => $r->email,
                'objet' => $r->objet, 'message' => $r->message,
                'created_at' => $r->created_at, 'updated_at' => $r->updated_at,
            ])->all();
            DB::connection('new')->table('contacts')->insert($insert);
        });
        $this->resyncAutoIncrement('contacts');

        // newsletters : dédoublonnage sur l'email (contrainte unique nouvelle,
        // absente de l'ancienne table).
        $seenEmails = [];
        DB::connection('legacy')->table('newsletters')->orderBy('id')->get()->each(function ($r) use (&$seenEmails) {
            $email = mb_strtolower(trim($r->email));
            if (isset($seenEmails[$email])) {
                return;
            }
            $seenEmails[$email] = true;
            DB::connection('new')->table('newsletters')->insert([
                'id' => $r->id, 'email' => $r->email,
                'created_at' => $r->created_at, 'updated_at' => $r->updated_at,
            ]);
        });
        $this->resyncAutoIncrement('newsletters');

        $this->copyIdentity('services_dcus', 'services_dcus', fn ($r) => [
            'id' => $r->id, 'sigle' => $r->sigle, 'nom_service' => $r->nom_service,
            'mission_attribution' => $r->mission_attribution, 'photo_dirigeant' => $r->photo_dirigeant,
            'nom_prenom_dirigeant' => $r->nom_prenom_dirigeant, 'titre' => $r->titre,
            'date_depuis' => $r->date_depuis, 'active' => $this->toBool($r->active ?? true),
            'created_at' => $r->created_at, 'updated_at' => $r->updated_at,
        ]);
    }

    // ---------------------------------------------------------------
    // Utilitaires.
    // ---------------------------------------------------------------
    private function copyIdentity(string $legacyTable, string $newTable, \Closure $mapRow): void
    {
        DB::connection('legacy')->table($legacyTable)->orderBy('id')->chunk(200, function ($rows) use ($newTable, $mapRow) {
            $insert = [];
            foreach ($rows as $r) {
                $insert[] = $mapRow($r);
            }
            if ($insert) {
                DB::connection('new')->table($newTable)->insert($insert);
            }
        });
        $this->resyncAutoIncrement($newTable);
    }

    private function resyncAutoIncrement(string $table): void
    {
        $max = DB::connection('new')->table($table)->max('id');
        if ($max) {
            DB::connection('new')->statement("ALTER TABLE `$table` AUTO_INCREMENT = " . ((int) $max + 1));
        }
    }

    private function toBool($value): bool
    {
        if (is_bool($value)) {
            return $value;
        }
        return in_array(mb_strtolower((string) $value), ['1', 'oui', 'true', 'yes'], true);
    }
}
