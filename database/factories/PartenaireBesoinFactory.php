<?php

namespace Database\Factories;

use App\Models\PartenaireBesoin;
use Illuminate\Database\Eloquent\Factories\Factory;

class PartenaireBesoinFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = PartenaireBesoin::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            "infos_besoin_id"=>rand(1,50),
            "partenaire_id"=>rand(1,5),
            "type_partenaire"=>"partenaire"
        ];
    }
}
