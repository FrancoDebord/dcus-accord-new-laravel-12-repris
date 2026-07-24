<?php

namespace Database\Factories;

use App\Models\OrganeTutelle;
use Illuminate\Database\Eloquent\Factories\Factory;

class OrganeTutelleFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = OrganeTutelle::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition() 
    {
        return [
            "intitule_organe"=>$this->faker->unique()->randomElement(

                [
                    "Minsitere des sports","Ministere des eaux et forets","Direction des services ","SBEE"
                ]
            )
        ];
    }
}
