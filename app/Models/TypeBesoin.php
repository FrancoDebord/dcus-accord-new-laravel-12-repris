<?php

namespace App\Models;

// use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TypeBesoin extends Model
{
    // use HasFactory;


    protected $table="type_besoins";

    protected $guarded = ["created_at","updated_at"];
}
