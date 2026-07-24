<?php

namespace App\Models;

// use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class EtapeAccord extends Model
{
    // use HasFactory;
    use SoftDeletes;

    protected $table="etape_accords";

    protected $guarded = ["created_at","updated_at"];


    public function accords(){

        return $this->belongsToMany("App\Models\AccordCooperation","pivot_accord_etapes","etape_accord_id","accord_id")
        ->withPivot([
            "partenaire_id","date_etape_accord","info","active"
        ])
        ->withTimestamps();

    }
}
