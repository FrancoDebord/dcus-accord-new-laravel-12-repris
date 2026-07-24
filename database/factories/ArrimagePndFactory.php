<?php

namespace Database\Factories;

use App\Models\ArrimagePnd;
use Illuminate\Database\Eloquent\Factories\Factory;

class ArrimagePndFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = ArrimagePnd::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            "intitule_pnd"=>$this->faker->unique()->randomElement(
                [
                    "Objectif Pnd 1","Objectif pnd 2","Objectif pnd 3","Objectif pnd 4","Objectif pnd 5"
                ]
            )
        ];
    }
}
