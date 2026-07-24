<?php

namespace Database\Factories;

use App\Models\PivotAccordEtape;
use Illuminate\Database\Eloquent\Factories\Factory;

class PivotAccordEtapeFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = PivotAccordEtape::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            "accord_id"=>rand(1,50),
            "partenaire_id"=>rand(1,5),
            "etape_accord_id"=>rand(1,7),
            "active"=>$this->faker->randomElement(["oui","non"]),
            "date_etape_accord"=>$this->faker->dateTime(),
            "info"=>"info"
        ];
    }
}
