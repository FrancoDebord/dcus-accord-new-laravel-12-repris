<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
// use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\DB;
// use Laravel\Fortify\TwoFactorAuthenticatable;
// use Laravel\Jetstream\HasProfilePhoto;
// use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    // use HasApiTokens;
    // use HasFactory;
    // use HasProfilePhoto;
    use Notifiable;
    // use TwoFactorAuthenticatable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        "universite_id",
        "portee_vue",
        "telephone",
        "structure_affiliee_id"
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password',
        'remember_token',
        'two_factor_recovery_codes',
        'two_factor_secret',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    /**
     * The accessors to append to the model's array form.
     *
     * @var array
     */
    protected $appends = [
        'profile_photo_url',
    ];



    public function roles()
    {
        return $this->belongsToMany(Role::class, 'user_roles');
    }

    public function isAuthorized($object, $operation)
    {
        return DB::table('role_permissions')
            ->where('object', $object)
            ->where('operation', $operation)
            ->join('user_roles', 'user_roles.role_id', '=', 'role_permissions.role_id')
            ->where('user_roles.user_id', $this->id)
            ->exists();
    }

    /**
     * Selectionner les informations de toutes les universités sur lesquelles cet utilisateur a de privilège de vue
     */
    public function universites(){

        if($this->universite_id == 0){

            return Partenaire::all();
        }
        else{


            $requete1 = Partenaire::whereIn("id",explode(",",$this->universite_id));
            $requete2 = Partenaire::whereIn("partenaire_parent",explode(",",$this->universite_id));

            return $requete1->union($requete2)->get();
            // return Partenaire::whereIn("id",explode(",",$this->universite_id))->get();
        }
    }

    /**
     * Selectionner les informations de toutes les structures affiliées des universités sur lesquelles cet utilisateur a de privilège de vue
     */
    public function structuresAffiliees(){

        if(empty($this->structure_affiliee_id)){

            return StructureAffilieePartenaire::with("partenaireAffilie")
            ->whereIn("partenaire_id",explode(",",$this->universite_id))->get();
            
        }
        else{
            
            return StructureAffilieePartenaire::with("partenaireAffilie")
            ->whereIn("id",explode(",",$this->structure_affiliee_id))->get();
        }
    }

/**
 * Retourne la liste des IDs universtés couvertes par cet utilisateur dans un tableau
 */
    public function id_universites_couvertes_array(){

        $partenaires_affilies_ids = Partenaire::whereIn("partenaire_parent",explode(",",$this->universite_id))->pluck("id")->toArray();
       $universites_ids = explode(',',$this->universite_id);

    //    $list_partenaires = array_merge($partenaires_affilies_ids, $universites_ids);

        return array_merge($partenaires_affilies_ids, $universites_ids);
    }

    /**
 * Retourne la liste des IDs des structures affiliées aux universtés couvertes par cet utilisateur dans un tableau
 */
public function id_structures_affiliees_couvertes_array(){

    return explode(',',$this->structure_affiliee_id);
}
}
