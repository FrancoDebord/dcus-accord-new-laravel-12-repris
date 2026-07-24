<?php

namespace Database\Factories;

use App\Models\AccordCooperationPartenaireRelationship;
use Illuminate\Database\Eloquent\Factories\Factory;

class AccordCooperationPartenaireRelationshipFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = AccordCooperationPartenaireRelationship::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            "partenaire_id"=>$this->faker->randomElement([1,2,3,4,5]),
            "accord_cooperation_id"=>rand(1,50),
            "type_partenaire_accord"=>$this->faker->randomElement(
                ["universite","ecole"]
            ),
            "date_signature"=>$this->faker->dateTime()
        ];
    }
}
