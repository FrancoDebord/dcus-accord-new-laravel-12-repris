<?php

namespace Database\Factories;

use App\EcoleFaculte;
use Illuminate\Database\Eloquent\Factories\Factory;

class EcoleFaculteFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = EcoleFaculte::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            "nom_ecole"=>$this->faker->randomElement(
                [
                    "IFRI","ENAM","IUT","HECM","ENEAM","FASEG","FADESP","FLASH","ANGLAIS","MEDECINE","PHARMACIE"
                ]
                ),
            "sigle"=>$this->faker->randomElement(
                [
                    "IFRI","ENAM","IUT","HECM","ENEAM","FASEG","FADESP","FLASH","ANGLAIS","MEDECINE","PHARMACIE"
                ]
                ),
                "email"=>$this->faker->email,
                "bp"=>$this->faker->postcode,
                "universite_id"=>$this->faker->randomElement([
                    1,2,3,4,5
                ]),
                "agree"=>$this->faker->randomElement([
                    "oui","non"
                ])
        ];
    }
}
