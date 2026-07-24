<?php

namespace Database\Factories;

use App\Models\InfosBesoin;
use Illuminate\Database\Eloquent\Factories\Factory;

class InfosBesoinFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = InfosBesoin::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            "demandeur_besoin"=>rand(1,5),
            "type_demandeur"=>"partenaire",
            "description_besoin"=>$this->faker->text(100)
        ];
    }
}
