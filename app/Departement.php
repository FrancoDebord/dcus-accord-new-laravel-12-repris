<?php

namespace App;

// use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Departement extends Model
{
    // use HasFactory;

    protected $table="departements";

    protected $guarded = [
        "created_at",
        "updated_at"
    ];

    public function communes(){

        return $this->hasMany("App\Commune","departement_id");
    }
}
