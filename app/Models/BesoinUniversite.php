<?php

namespace App\Models;

// use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class BesoinUniversite extends Model
{
    // use HasFactory;
    use SoftDeletes;
    protected $guarded = ['created_at','updated_at','deleted_at'];

    protected $table="besoins_universites";

    public function partenaire(){

        return $this->belongsTo("App\Models\Partenaire","partenaire_id");
    }

}
