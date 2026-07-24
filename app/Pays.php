<?php

namespace App;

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

        return $this->hasMany("App\Partenaire","pays_id");
    }



}
