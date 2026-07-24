<?php

namespace Database\Factories;

use App\Models\Partenaire;
use Illuminate\Database\Eloquent\Factories\Factory;

class PartenaireFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Partenaire::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            "intitule"=>$this->faker->unique()->randomElement(
                [
                    "Université d'Abomey-Calavi",
                    "Université de Parakou",
                    "Université de Paris",
                    "Université du Togo",
                    "HECM",
                    "ISMA",
                    "ISM Adonaï"
                ]),
                "slug"=>$this->faker->slug(20),
                "tel"=>$this->faker->phoneNumber,
                "bp"=>$this->faker->postcode,
                "sigle"=>$this->faker->unique()->randomElement([
                    "UAC","UP","UPa","UT","HECM","ISMA","ISM Adonaï"
                ]),
                "statut"=>$this->faker->randomElement(
                    ["publique","privée","étrangère"]
                ),
                "type_partenaire"=>$this->faker->randomElement(
                    [ 
                        "Université",
                        "Structure de Recherche",
                        "ONG",
                        "Entreprise Publique",
                        "Entreprise Privée",
                        "Institution d'Etat",
                        "Partenaires Techniques et Financiers",
                        "Associations Professionnelles",
                        "Autre"
                    ]
                ),
                
                "categorie_partenaire"=>$this->faker->randomElement(
                    ["bilatéral","multi-latéral"]
                ),
                "email"=>$this->faker->email,
                "pays_id"=>$this->faker->randomElement([1,2,3,4,5,6,7,8,9,10]),
                "agree"=>$this->faker->randomElement(["oui","non"])
        ];
    }
}
