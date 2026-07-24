<?php

namespace Database\Factories;

use App\Models\ActionProjet;
use Illuminate\Database\Eloquent\Factories\Factory;

class ActionProjetFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = ActionProjet::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            "intitule"=>$this->faker->randomElement([
                "Restaurer la paix",
                "Réhabiliter l'UAC ",
                "Renforcer la formation",
                "Formation des formateurs"
            ]),
            "objectif_specifique_id"=>rand(1,5)
        ];
    }
}
