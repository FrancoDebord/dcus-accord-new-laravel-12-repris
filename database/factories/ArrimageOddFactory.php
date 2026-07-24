<?php

namespace Database\Factories;

use App\Models\ArrimageOdd;
use Illuminate\Database\Eloquent\Factories\Factory;

class ArrimageOddFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = ArrimageOdd::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            "intitule_objectif"=>$this->faker->unique()->randomElement(
                [
                    "Objectif 1","Objectif 2","Objectif 3","Objectif 4","Objectif 5"
                ]
            )
        ];
    }
}
