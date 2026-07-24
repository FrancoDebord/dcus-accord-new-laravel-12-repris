<?php

namespace Database\Factories;

use App\Models\Arrondissement;
use Illuminate\Database\Eloquent\Factories\Factory;

class ArrondissementFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Arrondissement::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            "nom_arrondissement"=>$this->faker->streetName,
            "commune_id"=>rand(1,77)
        ];
    }
}
