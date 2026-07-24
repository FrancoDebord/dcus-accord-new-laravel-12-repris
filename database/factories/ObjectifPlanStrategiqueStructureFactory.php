<?php

namespace Database\Factories;

use App\Models\ObjectifPlanStrategiqueStructure;
use Illuminate\Database\Eloquent\Factories\Factory;

class ObjectifPlanStrategiqueStructureFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = ObjectifPlanStrategiqueStructure::class;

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
                    "Objectif strategique 1","Objectif strategique 2","Objectif strategique 3","Objectif strategique 4","Objectif strategique 5"
                ]
            )
        ];
    }
}
