<?php

namespace Database\Factories;

use App\Models\NatureAccord;
use Illuminate\Database\Eloquent\Factories\Factory;

class NatureAccordFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = NatureAccord::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            "intitule_nature"=>$this->faker->unique()->randomElement(
                [
                    "accord","accord cadre","accord de coopération","accord d'association","accord bilatéral","accord interinstitutionnel",
                    "accord global","accord spécifique","partenariat","convention","convention cadre","convention générale","projet de coopération","expertise"
                ]
            )
        ];
    }
}
