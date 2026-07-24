<?php

namespace Database\Factories;

use App\Models\ActiviteHorsProjet;
use Illuminate\Database\Eloquent\Factories\Factory;

class ActiviteHorsProjetFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = ActiviteHorsProjet::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            "intitule_activite"=>$this->faker->randomElement([
                "Activité 1","Activité 2","Activité 3","Activité 4","Activité 5"
            ]),
            "accord_cooperation_id"=>rand(1,50),
            "objectif_activite"=>$this->faker->text(20),
            "date_activite"=>$this->faker->dateTime(),
            "lieu_activite"=>$this->faker->country,
            "preside_par"=>rand(1,10),
            "communication"=>$this->faker->text(50),
            "resultats"=>$this->faker->text(50),
            "montant"=>rand(20000,50000),
            "budget_financement"=>rand(200000,500000),
            "fichier_rapport"=>$this->faker->text(20).".pdf",
            "images"=>"images"
        ];
    }
}
