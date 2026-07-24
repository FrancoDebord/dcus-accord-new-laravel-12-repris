<?php

namespace Database\Factories;

use App\Models\Projet;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProjetFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Projet::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            "intitule_projet"=>$this->faker->randomElement([
                "Projet de construction", "Projet de bitumage","Projet de rénovation des batiments de UAC"
            ]),
            "reference_projet"=>$this->faker->text(50),
            "nature_projet"=>$this->faker->randomElement(["Académique","Recherche"]),
            "pilier_id"=>rand(1,5),
            "axe_id"=>rand(1,5),
            "secteur_activite_projet_id"=>rand(1,5),
            "organe_tutelle_id"=>rand(1,5),
            "accord_cooperation_id"=>rand(1,50),
            "arrimage_odd_id"=>rand(1,5),
            "arrimage_pnd_id"=>rand(1,5),
            "objectif_plan_strategique_structure_id"=>rand(1,5),
            "objectif_global"=>$this->faker->text(50),
            "description_projet"=>$this->faker->text(100),
            "carte_potentiel_financement"=>$this->faker->text(5),
            "cout_global"=>rand(35000,150000),
            "zones_intervention"=>"Zou#departement@cotonou#commune@malé#village@#kpakpamè#arrondissement"
        ];
    }
}
