<?php

namespace Database\Factories;

use App\Models\Axe;
use Illuminate\Database\Eloquent\Factories\Factory;

class AxeFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Axe::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            "intitule_axe"=>$this->faker->randomElement(
                [
                    "Axe managerial","Axe sérieux","Axe no me"
                ]
            )
        ];
    }
}
