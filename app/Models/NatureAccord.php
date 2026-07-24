<?php

namespace App\Models;

// use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class NatureAccord extends Model
{
    // use HasFactory;
    use SoftDeletes;

    protected $table="nature_accords";

    protected $guarded = ["created_at","updated_at"];

    public function accordsCooperations(){

        return $this->belongsToMany("App\Models\AccordCooperation", "pivot_accord_nature_accords","accord_cooperation_id","nature_accord_id");
    }
}
