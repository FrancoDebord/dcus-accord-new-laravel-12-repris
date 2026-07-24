<?php

namespace App\Models;

// use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PartenaireBesoin extends Model
{
    // use HasFactory;
    use SoftDeletes;

    protected $table="partenaires_besoins";
    protected $guarded = [
        "created_at","updated_at","deleted_at"
    ];
    public function infosbesoin(){

        return $this->belongsTo("App\Models\InfosBesoin","infos_besoin_id");
    }
}
