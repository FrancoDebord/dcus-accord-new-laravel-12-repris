<?php

namespace App;

// use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class InfosBesoin extends Model
{
    // use HasFactory;
    use SoftDeletes;

    protected $table="infos_besoins";
    protected $guarded = [
        "created_at","updated_at","deleted_at"
    ];

    public function listbesoin(){

        return $this->hasMany("App\Besoin","infos_besoin_id");
    }

}
