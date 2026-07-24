<?php

namespace Database\Factories;

use App\Models\StructureAffilieePartenaire;
use Illuminate\Database\Eloquent\Factories\Factory;

class StructureAffilieePartenaireFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = StructureAffilieePartenaire::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            
            "nom_structure"=>$this->faker->randomElement(
                [
                    "IFRI","ENAM","IUT","HECM","ENEAM","FASEG","FADESP","FLASH","ANGLAIS","MEDECINE","PHARMACIE"
                ]
                ),
                "slug"=>$this->faker->slug(20),
                "tel"=>$this->faker->phoneNumber,
            "sigle"=>$this->faker->randomElement(
                [
                    "IFRI","ENAM","IUT","HECM","ENEAM","FASEG","FADESP","FLASH","ANGLAIS","MEDECINE","PHARMACIE"
                ]
                ),
                "email"=>$this->faker->email,
                "bp"=>$this->faker->postcode,
                "partenaire_id"=>$this->faker->randomElement([
                    1,2,3,4,5
                ]),
                "agree"=>$this->faker->randomElement([
                    "oui","non"
                ])
        ];
    }
}
