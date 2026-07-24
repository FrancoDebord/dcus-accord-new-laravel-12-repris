<?php

namespace App\Models;

// use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    // use HasFactory;

    protected $table = 'roles';

    protected $guarded = [
        "created_at","updated_at"
    ];

    
    public function permissions()
    {
        return $this->hasMany(RolePermission::class, 'role_id', 'id');
    }
     public function users()
    {
        return $this->belongsToMany(User::class, 'user_roles');
    }
}
