<?php

namespace App\Models;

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

        return $this->belongsTo("App\Models\Arrondissement","arrondissemrnt_id");
    }

}
