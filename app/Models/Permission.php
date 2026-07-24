<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

/**
 * Phase 3 §8 : remplace l'ancien RolePermission (qui portait object/operation
 * directement sur la ligne role_permissions, sans normalisation). Une
 * Permission = un couple (object, operation) distinct, partageable entre
 * plusieurs rôles via role_permission.
 */
class Permission extends Model
{
    use HasFactory;

    protected $connection = 'new';

    protected $fillable = ['object', 'operation', 'definition_object'];

    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(Role::class, 'role_permission');
    }
}
