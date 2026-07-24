<?php

namespace App;

// use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RepartitionCoutProjet extends Model
{
    // use HasFactory;

    protected $table="repartition_couts";

    public function partenaire(){

        return $this->belongsTo("App\Partenaire","partenaire_id");
    }
}
