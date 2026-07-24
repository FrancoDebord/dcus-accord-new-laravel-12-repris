<?php

namespace App\Models;

// use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pays extends Model
{
    // use HasFactory;

    protected $table="pays";

    protected $guarded = [
        "created_at","updated_at"
    ];

    public function listPartenaires(){

        return $this->hasMany("App\Models\Partenaire","pays_id");
    }



}
