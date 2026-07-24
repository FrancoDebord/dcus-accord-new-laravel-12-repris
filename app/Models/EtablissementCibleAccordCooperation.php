<?php

namespace App\Models;

// use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EtablissementCibleAccordCooperation extends Model
{
    // use HasFactory;

    protected $table="etabl_cibles_accords";

    protected $guarded = ["created_at","updated_at","deleted_at"];
}
