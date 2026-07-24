<?php

namespace Database\Factories;

use App\Models\Departement;
use Illuminate\Database\Eloquent\Factories\Factory;

class DepartementFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Departement::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            "nom_departement"=>$this->faker->unique()->randomElement(

                [
                    "Zou","Collines","Atacora","Donga","Borgou","Alibori","Atlantique","Littoral","Mono","Couffo","Ouémé","Plateau"
                ]
            )
        ];
    }
}
