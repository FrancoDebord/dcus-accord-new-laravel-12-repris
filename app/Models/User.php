<?php

namespace App\Models;

use App\Models\Concerns\HasPartenaireScope;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Fortify\TwoFactorAuthenticatable;
use Laravel\Sanctum\HasApiTokens;

/**
 * Phase 3 §8 / Étape 8 : modèle réécrit pour le nouveau schéma. Remplace
 * universite_id/structure_affiliee_id (CSV explosé en PHP) par le pivot
 * user_partenaire_scopes (cf. HasPartenaireScope) et isAuthorized($object,
 * $operation) par le RBAC normalisé (roles -> permissions).
 */
class User extends Authenticatable
{
    use HasApiTokens;
    use HasFactory;
    use HasPartenaireScope;
    use Notifiable;
    use SoftDeletes;
    use TwoFactorAuthenticatable;

    protected $connection = 'new';

    protected $fillable = [
        'name',
        'email',
        'password',
        'telephone',
        'active',
    ];

    protected $hidden = [
        'password',
        'remember_token',
        'two_factor_recovery_codes',
        'two_factor_secret',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'active' => 'boolean',
        'scope_global' => 'boolean',
    ];

    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(Role::class, 'user_roles');
    }

    /**
     * Remplace User::isAuthorized($object, $operation) - même signature,
     * nouvelle implémentation basée sur le RBAC normalisé (Phase 3 §8).
     */
    public function hasPermission(string $object, string $operation): bool
    {
        return $this->roles()
            ->whereHas('permissions', fn ($q) => $q->where('object', $object)->where('operation', $operation))
            ->exists();
    }
}
