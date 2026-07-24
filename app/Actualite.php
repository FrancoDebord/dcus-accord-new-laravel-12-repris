<?php

namespace App;

// use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Actualite extends Model
{
    // use HasFactory;

    protected $table="actualites";
    
    function publisher(){

        return $this->belongsTo("App\User","user_id");
    }
}
