<?php

namespace App;

// use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class OrganeTutelle extends Model
{
    // use HasFactory;
    use SoftDeletes;

    protected $table="organe_tutelles";

    protected $guarded = ["created_at","updated_at"];

    public function listeProjetsAffilies(){

        return $this->hasMany("App\Projet","organe_tutelle_id");
    }
}
