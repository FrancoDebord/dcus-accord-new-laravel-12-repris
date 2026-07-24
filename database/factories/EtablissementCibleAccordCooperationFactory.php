<?php

namespace Database\Factories;

use App\Models\EtablissementCibleAccordCooperation;
use Illuminate\Database\Eloquent\Factories\Factory;

class EtablissementCibleAccordCooperationFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = EtablissementCibleAccordCooperation::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            "structure_affiliee_partenaire_id"=>$this->faker->randomElement([
                0,1,2,3,4,5,6,7,8,9,10,11
            ]),
            "accord_cooperation_id"=>rand(1,50),
            "appellation"=>"Tous Etablissements"
        ];
    }
}
