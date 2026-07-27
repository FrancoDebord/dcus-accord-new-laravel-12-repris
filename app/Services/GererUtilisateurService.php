<?php

namespace App\Services;

use App\Models\Permission;
use App\Models\Role;
use App\Models\User;

/**
 * Remplace la gestion legacy des droits (table role_permissions non
 * normalisée, une ligne par object/operation/role_id recréée à chaque
 * sauvegarde) par une synchronisation sur le catalogue normalisé
 * `permissions` (Phase 3 §8) via le pivot role_permission.
 */
class GererUtilisateurService
{
    public function createOrGetRole(string $name): Role
    {
        $role = Role::where('name', $name)->first();

        if ($role) {
            return $role;
        }

        $role = Role::create(['name' => $name]);

        // Droits par défaut à la création d'un rôle : lecture sur tout,
        // comme en legacy.
        $role->permissions()->sync(Permission::where('operation', 'read')->pluck('id'));

        return $role;
    }

    /**
     * @param  string[]  $objectOperationPairs  ex: ["axe#read", "axe#edit", "projet#create"]
     */
    public function syncRolePermissions(Role $role, array $objectOperationPairs): void
    {
        $permissionIds = [];

        foreach ($objectOperationPairs as $pair) {
            [$object, $operation] = array_pad(explode('#', $pair, 2), 2, null);

            $permission = Permission::where('object', $object)->where('operation', $operation)->first();

            if ($permission) {
                $permissionIds[] = $permission->id;
            }
        }

        $role->permissions()->sync($permissionIds);
    }

    public function assignRole(User $user, int $roleId): void
    {
        $user->roles()->syncWithoutDetaching([$roleId]);
    }

    public function removeRole(User $user, int $roleId): void
    {
        $user->roles()->detach($roleId);
    }

    public function renameUser(User $user, string $name): void
    {
        $user->update(['name' => $name]);
    }

    public function toggleActive(User $user): void
    {
        $user->update(['active' => ! $user->active]);
    }

    public function deleteAccount(User $user): void
    {
        $user->delete();
    }
}
