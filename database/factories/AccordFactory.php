<?php

namespace Database\Factories;

use App\Accord;
use Illuminate\Database\Eloquent\Factories\Factory;

class AccordFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Accord::class;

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
            "reference_accord"=>$this->faker->text(30),
            "resume_accord"=>$this->faker->text(500),
            "description_complete_accord"=>$this->faker->text(1000),
            "universite_beninoise_id"=>$this->faker->randomElement([1,2,3,4,5]),
            "partenaire_a"=>$this->faker->randomElement([1,2,3,4,5]),
            "type_partenaire_a"=>$this->faker->randomElement(
                ["universite","ecole"]
            ),
            "partenaire_b"=>$this->faker->randomElement([1,2,3,4,5]),
            "type_partenaire_b"=>$this->faker->randomElement(
                ["universite","ecole"]
            ),
            "partenaire_c"=>$this->faker->randomElement([1,2,3,4,5]),
            "type_partenaire_c"=>$this->faker->randomElement(
                ["universite","ecole"]
            ),
            "partenaire_d"=>$this->faker->randomElement([1,2,3,4,5]),
            "type_partenaire_d"=>$this->faker->randomElement(
                ["universite","ecole"]
            ),
            "etablissement_cible"=>$this->faker->randomElement([1,2,3,4,5,6,7,8,9,10,11]),
            "date_signature"=>$this->faker->dateTime(),
            "etat_accord"=>$this->faker->randomElement(["signé","en cours"]),
            "nature_accord"=>$this->faker->randomElement(["publique","privée","étrangère"]),
            "categorie"=>$this->faker->randomElement(["formation","développement","échanges","diplômes"]),
            "domaine"=>$this->faker->text(15),
            "document"=>$this->faker->text(10).".pdf"
            


        ];
    }
}
