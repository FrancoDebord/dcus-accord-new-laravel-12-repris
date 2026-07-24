<?php

namespace Database\Factories;

use App\Models\Pilier;
use Illuminate\Database\Eloquent\Factories\Factory;

class PilierFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Pilier::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            "intitule_pilier"=>$this->faker->randomElement(
                ["Pilier sérieux","Pilier randomier","Pilier sarclage"]
            )
        ];
    }
}
