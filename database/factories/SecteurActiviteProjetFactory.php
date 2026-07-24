<?php

namespace Database\Factories;

use App\Models\SecteurActiviteProjet;
use Illuminate\Database\Eloquent\Factories\Factory;

class SecteurActiviteProjetFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = SecteurActiviteProjet::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            "intitule_secteur"=>$this->faker->unique()->randomElement(
                [
                    "Education","Santé","Agroalimentaire","Business","Développement durable"
                ]
            )
        ];
    }
}
