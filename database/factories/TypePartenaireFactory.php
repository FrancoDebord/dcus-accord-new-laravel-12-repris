<?php

namespace Database\Factories;

use App\Models\TypePartenaire;
use Illuminate\Database\Eloquent\Factories\Factory;

class TypePartenaireFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = TypePartenaire::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            "intitule"=>$this->faker->unique()->randomElement([
                "Université",
                "Structure de Recherche",
                "ONG",
                "Entreprise Publique",
                "Entreprise Privée",
                "Institution d'Etat",
                "Partenaires Techniques et Financiers",
                "Associations Professionnelles",
                "Autre",
            ])
        ];
    }
}
