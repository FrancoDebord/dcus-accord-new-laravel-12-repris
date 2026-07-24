<?php

namespace App\Models;

// use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PivotAccordNatureAccord extends Model
{
    // use HasFactory;

    protected $table="pivot_accord_nature_accords";
    protected $guarded = ["created_at","updated_at","deleted_at"];
}
