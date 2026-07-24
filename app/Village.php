<?php

namespace App;

// use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Village extends Model
{
    // use HasFactory;

    protected $guarded = [
        "created_at",
        "updated_at"
    ];

    function arrondissement(){

        return $this->belongsTo("App\Arrondissement","arrondissemrnt_id");
    }

}
