<?php

namespace Database\Factories;

use App\Models\TypeBesoin;
use Illuminate\Database\Eloquent\Factories\Factory;

class TypeBesoinFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = TypeBesoin::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            "libelle_besoin"=>$this->faker->unique()->randomElement(
                [
                    "Besoins en expertise d'enseignement",
                    "Immobiliers",
                    "Equipements Travaux pratiques",
                    "Intranet et Internet",
                    "Mobiliers de Bureau",
                    "Mobiliers Académiques",
                    "Fournitures pédagogiques",
                    "Besoins de salles de cours",
                    "Réhabilitation",
                    "Maintenance Equipements",
                    "NTIC",
                    "Développement Energies Renouvelables",
                    "Financement",
                    "Visibilité",
                    "Mutualisation des Ressources",
                    "Autre"
                ]
            )
        ];
    }
}
