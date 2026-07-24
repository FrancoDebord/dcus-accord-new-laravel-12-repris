<?php

namespace Database\Factories;

use App\Models\PivotAccordNatureAccord;
use Illuminate\Database\Eloquent\Factories\Factory;

class PivotAccordNatureAccordFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = PivotAccordNatureAccord::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            "nature_accord_id"=>$this->faker->randomElement([
                1,2,3,4,5,6,7,8,9,10,11,12,13
            ]),
            "accord_cooperation_id"=>rand(1,50)
             
        ];
    }
}
