<?php

namespace Database\Factories;

use App\Models\AccordCooperation;
use Illuminate\Database\Eloquent\Factories\Factory;

class AccordCooperationFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = AccordCooperation::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            
            "intitule"=>$this->faker->randomElement([
                "Accord de partenariat en la Russie et l'UAC",
                "Protocole de formation des chercheurs de UP Benin",
                "Accord de renforcement des capacités des enseignants de IFRI"
            ]),
            "slug"=>$this->faker->slug(20),
            "reference_accord"=>$this->faker->text(30),
            "resume_accord"=>$this->faker->text(500),
            "description_complete_accord"=>$this->faker->text(1000),
            "partenaire_beninois_id"=>$this->faker->randomElement([1,2,3,4,5]),
            // "partenaire_a"=>$this->faker->randomElement([1,2,3,4,5]),
            // "type_partenaire_a"=>$this->faker->randomElement(
            //     ["universite","ecole"]
            // ),
            // "partenaire_b"=>$this->faker->randomElement([1,2,3,4,5]),
            // "type_partenaire_b"=>$this->faker->randomElement(
            //     ["universite","ecole"]
            // ),
            // "partenaire_c"=>$this->faker->randomElement([1,2,3,4,5]),
            // "type_partenaire_c"=>$this->faker->randomElement(
            //     ["universite","ecole"]
            // ),
            // "partenaire_d"=>$this->faker->randomElement([1,2,3,4,5]),
            // "type_partenaire_d"=>$this->faker->randomElement(
            //     ["universite","ecole"]
            // ),
            // "etablissement_cible"=>$this->faker->randomElement([1,2,3,4,5,6,7,8,9,10,11]),
            // "nature_accord_id"=>$this->faker->randomElement([1,2,3,4,5]),
            // "date_signature"=>$this->faker->dateTime(),
            "domaine"=>$this->faker->randomElement(["formation","développement","échanges","diplômes"]),
            "type_accord"=>$this->faker->randomElement(["publique","privée","étrangère"]),
            "document"=>$this->faker->text(10).".pdf"

        ];
    }
}
