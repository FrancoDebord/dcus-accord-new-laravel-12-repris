<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Utilisateurs\SauvegarderDroitsRoleRequest;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use App\Services\GererUtilisateurService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * RBAC (rôles, permissions, comptes utilisateurs) - Étape 9 module 5.
 * L'objet RBAC "gerer-utilisateur" couvre à la fois la configuration des
 * droits d'un rôle et la gestion des comptes (renommer/activer/supprimer),
 * exactement comme en legacy : un seul objet de permission pour tout le
 * domaine, pas de Policy par modèle ici (Role et User sont tous les deux
 * concernés, sans distinction de portée dans les données RBAC réelles).
 */
class GererUtilisateurController extends Controller
{
    public function __construct(private GererUtilisateurService $gererUtilisateurService)
    {
        $this->middleware('auth');
    }

    /**
     * Matrice de lecture : objets x rôles.
     */
    public function index()
    {
        if (! Auth::user()->hasPermission('gerer-utilisateur', 'read')) {
            abort(403);
        }

        $all_roles = Role::orderBy('name')->get();
        $catalogue = $this->objectsCatalog();

        $tab_roles_permissions = [];

        foreach ($catalogue as $object => $infos) {
            foreach ($all_roles as $role) {
                $operations = $role->permissions()->where('object', $object)->pluck('operation');
                $tab_roles_permissions[$infos['definition_object']][$role->name] = $operations->implode(',');
            }
        }

        return view('admin.gerer-utilisateur.index-gerer-utilisateur', compact('all_roles', 'tab_roles_permissions'));
    }

    /**
     * Formulaire de configuration des droits d'un rôle (création si le nom
     * n'existe pas encore).
     */
    public function createUserRightsForm(Request $request)
    {
        if (! Auth::user()->hasPermission('gerer-utilisateur', 'create')) {
            abort(403);
        }

        $user_role_name = $request->input('intitule_role');
        $role = null;

        if ($user_role_name) {
            $role = $this->gererUtilisateurService->createOrGetRole($user_role_name);
        }

        $catalogue = $this->objectsCatalog();
        $permissions_role = [];

        if ($role) {
            $operationsByObject = $role->permissions()->get()->groupBy('object');

            foreach ($catalogue as $object => $infos) {
                $permissions_role["{$object}#{$infos['definition_object']}"] = $operationsByObject
                    ->get($object, collect())
                    ->pluck('operation')
                    ->all();
            }
        }

        $all_roles = Role::orderBy('name')->get();

        return view('admin.gerer-utilisateur.create-user-rights', compact('all_roles', 'user_role_name', 'permissions_role'));
    }

    /**
     * Enregistre l'ensemble des droits d'un rôle (remplacement complet à
     * partir des cases cochées, comme en legacy) - corrige au passage la
     * vérification de permission (legacy ne vérifiait que "read" sur une
     * action d'écriture, cf. la découverte "edit" du module 1).
     */
    public function sauvegarderDroitsUtilisateur(SauvegarderDroitsRoleRequest $request)
    {
        $role = Role::where('name', $request->validated('intitule_role'))->firstOrFail();

        $this->gererUtilisateurService->syncRolePermissions($role, $request->objectOperationPairs());

        return redirect()->route('createUserRightsForm', ['intitule_role' => $role->name])->with([
            'message' => 'Profil bien configuré',
            'code_erreur' => 0,
        ]);
    }

    /**
     * Le mécanisme de pré-visualisation en session des cases cochées était
     * déjà désactivé côté JS (gestionnaire commenté) avant cette réécriture -
     * conservé comme simple action bouton "Réinitialiser" (recharge la page
     * sans rien sauvegarder), pour ne pas casser ce bouton.
     */
    public function reinitialiserDroits(Request $request)
    {
        return response()->json(['message' => 'ok']);
    }

    public function listUtilisateur()
    {
        if (! Auth::user()->hasPermission('gerer-utilisateur', 'read')) {
            abort(403);
        }

        $all_users = User::with('roles')->orderBy('name')->get();

        return view('admin.gerer-utilisateur.list-utilisateur', compact('all_users'));
    }

    public function attribuerDroitUtilisateur(Request $request)
    {
        if (! Auth::user()->hasPermission('gerer-utilisateur', 'edit')) {
            return response()->json(['message' => 'non_ok'], 403);
        }

        $user = User::find($request->input('user_id'));

        if (! $user) {
            return response()->json(['message' => 'non_ok'], 404);
        }

        $this->gererUtilisateurService->assignRole($user, (int) $request->input('role_id'));

        return response()->json(['message' => 'ok']);
    }

    public function retirerRoleUtilisateur(Request $request)
    {
        if (! Auth::user()->hasPermission('gerer-utilisateur', 'edit')) {
            return response()->json(['message' => 'non_ok'], 403);
        }

        $user = User::find($request->input('user_id'));

        if (! $user) {
            return response()->json(['message' => 'non_ok'], 404);
        }

        $this->gererUtilisateurService->removeRole($user, (int) $request->input('role_id'));

        return response()->json(['message' => 'ok']);
    }

    public function modifierNomUtilisateur(Request $request)
    {
        if (! Auth::user()->hasPermission('gerer-utilisateur', 'edit')) {
            return response()->json(['message' => 'non_ok'], 403);
        }

        $user = User::find($request->input('user_id'));

        if (! $user) {
            return response()->json(['message' => 'non_ok'], 404);
        }

        $this->gererUtilisateurService->renameUser($user, (string) $request->input('user_name'));

        return response()->json(['message' => 'ok']);
    }

    /**
     * Un utilisateur ne peut pas désactiver son propre compte via ce
     * panneau - garde-fou absent en legacy, mais un blocage accidentel de
     * tous les comptes admin serait difficile à rattraper sans accès direct
     * à la base.
     */
    public function desactiverOuActiverCompteUtilisateur(Request $request)
    {
        if (! Auth::user()->hasPermission('gerer-utilisateur', 'edit')) {
            return response()->json(['message' => 'non_ok'], 403);
        }

        $user = User::find($request->input('user_id'));

        if (! $user || $user->id === Auth::id()) {
            return response()->json(['message' => 'non_ok'], $user ? 422 : 404);
        }

        $this->gererUtilisateurService->toggleActive($user);

        return response()->json(['message' => 'ok']);
    }

    public function supprimerCompteUtilisateur(Request $request)
    {
        if (! Auth::user()->hasPermission('gerer-utilisateur', 'delete')) {
            return response()->json(['message' => 'non_ok'], 403);
        }

        $user = User::find($request->input('user_id'));

        if (! $user || $user->id === Auth::id()) {
            return response()->json(['message' => 'non_ok'], $user ? 422 : 404);
        }

        $this->gererUtilisateurService->deleteAccount($user);

        return response()->json(['message' => 'ok']);
    }

    private function objectsCatalog(): \Illuminate\Support\Collection
    {
        return Permission::orderBy('object')->get()->groupBy('object')->map(fn ($rows) => [
            'definition_object' => $rows->first()->definition_object,
            'operations' => $rows->pluck('operation')->all(),
        ]);
    }
}
