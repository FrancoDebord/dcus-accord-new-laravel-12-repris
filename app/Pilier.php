<?php

namespace App;

// use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Pilier extends Model
{
    // use HasFactory;
    use SoftDeletes;

    protected $table="piliers";

    protected $guarded = ["created_at","updated_at"];

    public function listeProjetsAffilies(){

        return $this->hasMany("App\Projet","pilier_id");
    }
}
