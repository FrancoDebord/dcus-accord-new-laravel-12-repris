<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

use App\Models\Role;
use App\Models\RolePermission;
use App\Models\User;
use App\Models\UserRole;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class GererUtilisateurController extends Controller
{
    //
    public function __construct()
    {
        $this->middleware("auth");
    }

    function index(){


        if(!Auth::user()->isAuthorized("gerer-utilisateur","read")){

            abort(403);
        }

        $all_ressources = RolePermission::distinct()
        ->select("object","definition_object")
        ->get();



        $all_roles = Role::all();

        $tab_roles_permissions = [];

        foreach ($all_ressources as $key => $ressource) {

            foreach ($all_roles as $key => $role) {

                $operations = RolePermission::where("object",$ressource->object)
                ->where("role_id",$role->id)
                ->select("operation")
                ->get();

                $list_operations = [];

                foreach ($operations as $key => $op) {

                    $list_operations[] = $op->operation;
                }

                $tab_roles_permissions[$ressource->definition_object] [$role->name ]= implode(",",$list_operations);

            }
        }



        return view("admin.gerer-utilisateur.index-gerer-utilisateur",
        compact("all_ressources","all_roles","tab_roles_permissions"));

    }


    function createUserRightsForm(Request $request){

        

        if(!Auth::user()->isAuthorized("gerer-utilisateur","create")){

            abort(403);
        }

        $all_ressources = RolePermission::distinct()
        ->select("object","definition_object")
        ->get();


        $user_role_name = $request->intitule_role;


        $role = Role::where("name",$user_role_name)->first();

        
        if(!$role && !empty($user_role_name)){

            $role = Role::create([
                "name"=>$user_role_name
            ]);


            if(!$role){

                abort(503);
            }

                //attribution des droits par defaut, le read sur tout

                foreach ($all_ressources as $key => $resource) {

                    // $res = RolePermission::where("object", $resource->object)->first();

                    $permission = RolePermission::create([
                        "object"=>$resource->object,
                        "definition_object"=>$resource->definition_object,
                        "operation"=>"read",
                        "role_id"=>$role->id
                    ]);
                }




        }




        $permissions_role = [];

        if($role){

            foreach ($all_ressources as $key => $resource) {
    
                $permissions_sur_ressource =RolePermission::where("object",$resource->object)
                ->where("role_id", $role->id)->get();
    
                $operations = [];
    
                foreach ($permissions_sur_ressource as $key => $perm) {
                    $operations[] = $perm->operation;
                }
    
                $permissions_role[$resource->object."#".$resource->definition_object] = $operations;

            }

        }

        $all_roles = Role::all();


        return view("admin.gerer-utilisateur.create-user-rights",
        compact("all_ressources","all_roles","user_role_name","permissions_role"));

    }



/**
 * Renvoie Reponse Json Ajax
 */
    function mettreEnSessionDroitClique(Request $request){

        $role_name = $request->role_name;
        $object = $request->object;
        $object_definition = $request->object_definition;
        $right = $request->right;
        $etat_clique = $request->etat_clique;

        $bouton_coche = ($etat_clique =="true")?true:false;
        
        
        $tab_rights_role = []; //tableau qui contient la liste des droits pour ce rôle
        
        if(session()->has("tab_rights_role")){
            
            $tab_rights_role = session()->get("tab_rights_role");
        }
        else{

            // dd("jesuisi ici");
        }


        if(array_key_exists($object, $tab_rights_role)){

            $old_rights = $tab_rights_role[$object];

            if($bouton_coche){ //le bouton est donc coché

                if(!in_array($right, $old_rights)){

                    $old_rights[] = $right;
                }
            }
            else{
                if (($key = array_search($right, $old_rights)) !== false) {
                    unset($old_rights[$key]);
                }
            }

            $tab_rights_role[$object] = $old_rights;
        }
        else
        {
            $tab_rights_role[$object]=[$right];
        }


        session()->put("tab_rights_role",$tab_rights_role);


      

        return response()->json([
            "message"=>"ok",
            "tab_rights_role"=>session()->get("tab_rights_role",$tab_rights_role)

        ]);
    }



    function reinitialiserDroits(Request $request){

        session()->forget("tab_rights_role");

        return 1;
    }


    // /**
    //  *
    //  */
    // function sauvegarderDroitsUtilisateur(Request $request){


    //     if(!Auth::user()->isAuthorized("gerer-utilisateur","read")){

    //         abort(403);
    //     }

      
    //     // dd( session()->get("tab_rights_role"));
    //     // $tab_rights_role = $request->except(["intitule_role",'_token']);
    //     // dd($tab_rights_role);

    //     if(!session()->has("tab_rights_role")){
            

    //         return redirect()->route("createUserRightsForm")->with([
    //             "message"=>"Veuillez définir d'abord les droits avant de chercher à enregistrer",
    //             "code_erreur"=>1
    //         ]);
    //     }
    //     else{

    //         $role = $request->intitule_role;


    //         if(!$role || $role == ""){


    //             return redirect()->route("createUserRightsForm")->with([
    //                 "message"=>"Veuillez choisir d'abord le profil à configurer dans la liste des rôles",
    //                 "code_erreur"=>1
    //             ]);

    //         }

    //         $rol_bdd = Role::where("name",$role)->first();

    //         //on va d'abord supprimer les anciens droits sauf les read pour ce rôle avant d'enregistrer les nouveaux

    //         DB::table('role_permissions')
    //         ->where("role_id",$rol_bdd->id)
    //         ->whereIn("operation",["create,edit, delete"])
    //         ->delete();


    //         // $tab_rights_role = session()->get("tab_rights_role");

    //         $tab_rights_role = $request->except(["intitule_role",'_token']);

    //         foreach ($tab_rights_role as $object => $tab_rights) {



    //             $object_bdd = RolePermission::where("object", $object)->first();


    //             foreach ($tab_rights as $key => $right) {

    //                 RolePermission::create([
    //                         "object"=>$object,
    //                         "definition_object"=>$object_bdd->definition_object,
    //                         "operation"=>$right,
    //                         "role_id"=>$rol_bdd->id
    //                 ]);
    //             }

    //         }

    //     }

    //     session()->forget("tab_rights_role");

    //     return redirect()->route("createUserRightsForm",["intitule_role"=>ucfirst($rol_bdd->name)])->with([
    //         "message"=>"Profil bien configuré",
    //         "code_erreur"=>0
    //     ]);
    // }

    /**
     *
     */
    function sauvegarderDroitsUtilisateur(Request $request){


        if(!Auth::user()->isAuthorized("gerer-utilisateur","read")){

            abort(403);
        }

      
        // dd( session()->get("tab_rights_role"));
        $tab_rights_role = $request->except(["intitule_role",'_token']);
        // dd($tab_rights_role);

       


        if(!$tab_rights_role){
            

            return redirect()->route("createUserRightsForm")->with([
                "message"=>"Veuillez définir d'abord les droits avant de chercher à enregistrer",
                "code_erreur"=>1
            ]);
        }
        else{

            $role = $request->intitule_role;



            if(!$role || $role == ""){


                return redirect()->route("createUserRightsForm")->with([
                    "message"=>"Veuillez choisir d'abord le profil à configurer dans la liste des rôles",
                    "code_erreur"=>1
                ]);

            }

            $rol_bdd = Role::where("name",$role)->first();


            //on va d'abord supprimer les anciens droits sauf les read pour ce rôle avant d'enregistrer les nouveaux

            // $suppr = DB::table('role_permissions')
            // ->where("role_id",$rol_bdd->id)
            // ->whereIn("operation",["create,edit, delete"])
            // ->delete();

            $suppr = RolePermission::where("role_id",$rol_bdd->id)->delete();



            // $tab_rights_role = session()->get("tab_rights_role");

            // $tab_rights_role = $request->except(["intitule_role",'_token']);

            foreach ($tab_rights_role as $object_operation => $on) {

                $tab_object_operation = explode("#",$object_operation);

                $object = $tab_object_operation[0];
                $right = $tab_object_operation[1];


                $object_bdd = RolePermission::where("object", $object)->first();

                
                RolePermission::create([
                    "object"=>$object,
                    "definition_object"=>$object_bdd->definition_object,
                    "operation"=>$right,
                    "role_id"=>$rol_bdd->id
            ]);


                // foreach ($tab_rights as $key => $right) {

                //     RolePermission::create([
                //             "object"=>$object,
                //             "definition_object"=>$object_bdd->definition_object,
                //             "operation"=>$right,
                //             "role_id"=>$rol_bdd->id
                //     ]);
                // }

            }

        }

        session()->forget("tab_rights_role");

        return redirect()->route("createUserRightsForm",["intitule_role"=>ucfirst($rol_bdd->name)])->with([
            "message"=>"Profil bien configuré",
            "code_erreur"=>0
        ]);
    }




    function listUtilisateur(){

        if(!Auth::user()->isAuthorized("gerer-utilisateur","read")){

            abort(403);
        }

        $all_users = User::with([
            "roles"
        ])
        ->where('archive',"non")
        ->get();

        return view("admin.gerer-utilisateur.list-utilisateur", compact("all_users"));
    }

    /**
     * Attribuer un droit à un utilisateur
     */

    function attribuerDroitUtilisateur(Request $request){

        $user_id = $request->user_id;
        $role_id = $request->role_id;

        $user_role = UserRole::updateOrCreate([
            "user_id"=>$user_id,
            "role_id"=>$role_id
        ]);

        return response()->json([
            "message"=>"ok"
        ]);
    }


    /**
     * retirer un rôle à un utilisateur
     */

    function retirerRoleUtilisateur(Request $request){

        $user_id = $request->user_id;
        $role_id = $request->role_id;

        $user_role_deleted = DB::table('user_roles')
        ->where("role_id",$role_id)
        ->where("user_id",$user_id)
        ->delete();

        return response()->json([
            "message"=> $user_role_deleted> 0 ?"ok":"non_ok"
        ]);
    }


    /**
     * Modifier le ,om d'un utilisateur
     */

    function modifierNomUtilisateur(Request $request){

        $user_id = $request->user_id;
        $user_name = $request->user_name;

        $user = User::find($user_id);

        if($user){

            $user->name = $user_name;
            $user->save();
        }

        return response()->json([
            "message"=> "ok"
        ]);
    }


    /**
     * Désactiver ou activer le compte d'un utilisateur
     */

    function desactiverOuActiverCompteUtilisateur(Request $request){

        $user_id = $request->user_id;

        $user = User::find($user_id);

        if($user){

            $etat_actuel = $user->active;

            $user->active = ($etat_actuel=="oui")?"non":"oui";
            $user->save();
        }

        return response()->json([
            "message"=> "ok"
        ]);
    }


    /**
     * Supprimer le compte d'un utilisateur
     */

    function supprimerCompteUtilisateur(Request $request){

        $user_id = $request->user_id;

        $user = User::find($user_id);

        if($user){

            $user->archive = "oui";

            $user->save();
        }

        return response()->json([
            "message"=> "ok"
        ]);
    }
}
