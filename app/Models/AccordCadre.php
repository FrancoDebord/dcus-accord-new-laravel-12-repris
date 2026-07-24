<?php

namespace App\Models;

// use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AccordCadre extends Model
{
    // use HasFactory;

    protected $table="accord_cadres";

    public function listAccordsCooperation(){

        return $this->hasMany("App\Models\AccordCooperation","reference_accord_cadre");
    }


    /**
     * Get the partenaireInstitution that owns the AccordCadre
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function partenaireAccordCadre(): BelongsTo
    {
        if($this->type_partie=="institution"){

            return $this->belongsTo(Partenaire::class, 'identifiant_partie', 'id');
        }
        else{

            return $this->belongsTo(Pays::class, 'identifiant_partie', 'id');
        }
    }

      /**
     * Get the partenaireInstitution that owns the AccordCadre
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function partenairePays(): BelongsTo
    {
        return $this->belongsTo(Pays::class, 'identifiant_partie', 'id')->where("type_partie",'pays');
    }
}
