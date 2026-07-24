<?php

namespace Database\Seeders;

use App\Models\RolePermission;
use Illuminate\Database\Seeder;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $list_roles_permissions = [
            "3"=>[ //simple
                "partenaires#Gestion des Partenaires"=>"read",
                "structure_affiliee_partenaire#Gestion des structures affiliées aux partenaires"=>"read",
                "actualite#Gestion des actualités"=>"read",
                "bourses#Gestion des bourses"=>"read",
                "accord_cadre#Gestion des accords cadres"=>"read",
                "accord_cooperation#Gestion des accords de coopération inter universitaires"=>"read",
                "projet#Gestion des projets liés aux accords"=>"read",
                "activite_hors_projet#Gestion des activités hors projet"=>"read",
                "participant#Gestion des participants liés aux activités hors projet"=>"read",
                "objectif_specifique#Gestion des objectifs spécifiques liés aux projets"=>"read",
                "resultat_attendu#Gestion des résultats attendus liés aux projets"=>"read",
                "actions#Gestion des actions liées aux projets"=>"read",
                "activites#Gestion des activités liées aux actions des projets"=>"read",
                "tache#Gestion des tâches liées aux activités"=>"read",
                "requeteur_accord#Interrogation de la base de données des accords"=>"read",
                "etudiant_inter#Gestion des étudiants internationaux"=>"read",
                "enseignant_inter#Gestion des enseignants internationaux"=>"read",
                "besoin_universite#Gestion des besoins des universités"=>"read",
                "admin#Accès à l'Interface d'administration"=>"read",
                "gerer-utilisateur#Gestion des utilisateurs et de leurs droits"=>"read",
                //autres
                "pays#Gestion des pays"=>"read",
                "departement#Gestion des départements"=>"read",
                "commune#Gestion des communes"=>"read",
                "arrondissement#Gestion des arrondissements"=>"read",
                "village#Gestion des villages"=>"read",
                "etape_accord#Gestion des étapes d'accord"=>"read",
                "nature_accord#Gestion de la nature des accords"=>"read",
                "plan_strategique#Gestion des objectifs du plan stratégique"=>"read",
                "organe_tutelle#Gestion des organes de tutelle"=>"read",
                "pilier#Gestion des piliers"=>"read",
                "axe#Gestion des axes"=>"read",
                "odd#Gestion des ODD"=>"read",
                "pnd#Gestion des PND"=>"read",
                "secteur_activite#Gestion des secteurs d'activité"=>"read",
                "user#Gestion utilisateur"=>"read",
                "type_besoin#Gestion des types de besoin"=>"read",
                "besoin#Gestion des besoins des universités"=>"read",
            ],

            "1"=>[ //editor
                "partenaires#Gestion des Partenaires"=>"read,create,edit",
                "structure_affiliee_partenaire#Gestion des structures affiliées aux partenaires"=>"read,create,edit",
                "actualite#Gestion des actualités"=>"read,create,edit",
                "bourses#Gestion des bourses"=>"read,create,edit",
                "accord_cadre#Gestion des accords cadres"=>"read,create,edit",
                "accord_cooperation#Gestion des accords de coopération inter universitaires"=>"read,create,edit",
                "projet#Gestion des projets liés aux accords"=>"read,create,edit",
                "activite_hors_projet#Gestion des activités hors projet"=>"read,create,edit",
                "participant#Gestion des participants liés aux activités hors projet"=>"read,create,edit",
                "objectif_specifique#Gestion des objectifs spécifiques liés aux projets"=>"read,create,edit",
                "resultat_attendu#Gestion des résultats attendus liés aux projets"=>"read,create,edit",
                "actions#Gestion des actions liées aux projets"=>"read,create,edit",
                "activites#Gestion des activités liées aux actions des projets"=>"read,create,edit",
                "tache#Gestion des tâches liées aux activités"=>"read,create,edit",
                "requeteur_accord#Interrogation de la base de données des accords"=>"read,create,edit",
                "etudiant_inter#Gestion des étudiants internationaux"=>"read,create,edit",
                "enseignant_inter#Gestion des enseignants internationaux"=>"read,create,edit",
                "besoin_universite#Gestion des besoins des universités"=>"read,create,edit",
                "admin#Accès à l'Interface d'administration"=>"read,create,edit",
                "gerer-utilisateur#Gestion des utilisateurs et de leurs droits"=>"read,create,edit",
                //autres
                "pays#Gestion des pays"=>"read,create,edit",
                "departement#Gestion des départements"=>"read,create,edit",
                "commune#Gestion des communes"=>"read,create,edit",
                "arrondissement#Gestion des arrondissements"=>"read,create,edit",
                "village#Gestion des villages"=>"read,create,edit",
                "etape_accord#Gestion des étapes d'accord"=>"read,create,edit",
                "nature_accord#Gestion de la nature des accords"=>"read,create,edit",
                "plan_strategique#Gestion des objectifs du plan stratégique"=>"read,create,edit",
                "organe_tutelle#Gestion des organes de tutelle"=>"read,create,edit",
                "pilier#Gestion des piliers"=>"read,create,edit",
                "axe#Gestion des axes"=>"read,create,edit",
                "odd#Gestion des ODD"=>"read,create,edit",
                "pnd#Gestion des PND"=>"read,create,edit",
                "secteur_activite#Gestion des secteurs d'activité"=>"read,create,edit",
                "user#Gestion utilisateur"=>"read,create,edit",
                "type_besoin#Gestion des types de besoin"=>"read,create,edit",
                "besoin#Gestion des besoins des universités"=>"read,create,edit",
            ],

            "2,4"=>[ //admin,superadmin
                "partenaires#Gestion des Partenaires"=>"read,create,edit,delete",
                "structure_affiliee_partenaire#Gestion des structures affiliées aux partenaires"=>"read,create,edit,delete",
                "actualite#Gestion des actualités"=>"read,create,edit,delete",
                "bourses#Gestion des bourses"=>"read,create,edit,delete",
                "accord_cadre#Gestion des accords cadres"=>"read,create,edit,delete",
                "accord_cooperation#Gestion des accords de coopération inter universitaires"=>"read,create,edit,delete",
                "projet#Gestion des projets liés aux accords"=>"read,create,edit,delete",
                "activite_hors_projet#Gestion des activités hors projet"=>"read,create,edit,delete",
                "participant#Gestion des participants liés aux activités hors projet"=>"read,create,edit,delete",
                "objectif_specifique#Gestion des objectifs spécifiques liés aux projets"=>"read,create,edit,delete",
                "resultat_attendu#Gestion des résultats attendus liés aux projets"=>"read,create,edit,delete",
                "actions#Gestion des actions liées aux projets"=>"read,create,edit,delete",
                "activites#Gestion des activités liées aux actions des projets"=>"read,create,edit,delete",
                "tache#Gestion des tâches liées aux activités"=>"read,create,edit,delete",
                "requeteur_accord#Interrogation de la base de données des accords"=>"read,create,edit,delete",
                "etudiant_inter#Gestion des étudiants internationaux"=>"read,create,edit,delete",
                "enseignant_inter#Gestion des enseignants internationaux"=>"read,create,edit,delete",
                "besoin_universite#Gestion des besoins des universités"=>"read,create,edit,delete",
                "admin#Accès à l'Interface d'administration"=>"read,create,edit,delete",
                "gerer-utilisateur#Gestion des utilisateurs et de leurs droits"=>"read,create,edit,delete",
                //autres
                "pays#Gestion des pays"=>"read,create,edit,delete",
                "departement#Gestion des départements"=>"read,create,edit,delete",
                "commune#Gestion des communes"=>"read,create,edit,delete",
                "arrondissement#Gestion des arrondissements"=>"read,create,edit,delete",
                "village#Gestion des villages"=>"read,create,edit,delete",
                "etape_accord#Gestion des étapes d'accord"=>"read,create,edit,delete",
                "nature_accord#Gestion de la nature des accords"=>"read,create,edit,delete",
                "plan_strategique#Gestion des objectifs du plan stratégique"=>"read,create,edit,delete",
                "organe_tutelle#Gestion des organes de tutelle"=>"read,create,edit,delete",
                "pilier#Gestion des piliers"=>"read,create,edit,delete",
                "axe#Gestion des axes"=>"read,create,edit,delete",
                "odd#Gestion des ODD"=>"read,create,edit,delete",
                "pnd#Gestion des PND"=>"read,create,edit,delete",
                "secteur_activite#Gestion des secteurs d'activité"=>"read,create,edit,delete",
                "user#Gestion utilisateur"=>"read,create,edit,delete",
                "type_besoin#Gestion des types de besoin"=>"read,create,edit,delete",
                "besoin#Gestion des besoins des universités"=>"read,create,edit,delete",
            ]
        ];


        foreach ($list_roles_permissions as $roles => $tab_permissions) {

            $tab_roles = explode(",",$roles);

            foreach ($tab_permissions as $objects_def => $operations) {

                $tab_object_and_definition = explode("#",$objects_def);

                $tab_operations = explode(",",$operations);


                foreach ($tab_roles as $key => $role) {


                    foreach ($tab_operations as $key => $operation) {


                        RolePermission::create([
                            "role_id"=>$role,
                            "object"=>$tab_object_and_definition[0],
                            "definition_object"=>$tab_object_and_definition[1],
                            "operation"=>$operation
                        ]);


                    }
                }
            }

        }
    }
}
