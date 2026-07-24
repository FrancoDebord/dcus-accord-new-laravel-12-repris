<?php

namespace App\Models;

// use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PivotAccordEtape extends Model
{
    // use HasFactory;
    use SoftDeletes;


    protected $table="pivot_accord_etapes";
    protected $guarded=["created_at","updated_at","deleted_at"];
    
}
