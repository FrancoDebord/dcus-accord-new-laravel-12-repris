<?php

namespace Database\Factories;

use App\Models\EtapeAccord;
use Illuminate\Database\Eloquent\Factories\Factory;

class EtapeAccordFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = EtapeAccord::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            "intitule"=>$this->faker->unique()->randomElement([
                "Validé par une autorité béninoise",
                "est en cours",
                "est à terme",
                "n'a jamais été fonctionnel",
                "est renové",
                "est renouvelé",
                "est annulé"
            ]),
            "type_information_additionnelle"=>$this->faker->randomElement([
                "oui_non",
                "date",
                "text",
                "néant"
            ])
        ]; 
    }
}
