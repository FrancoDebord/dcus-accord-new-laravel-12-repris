<?php

namespace Database\Seeders;

use App\Models\AccordCooperationPartenaireRelationship;
use Illuminate\Database\Seeder;

class AccordCooperationPartenaireRelationshipSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        AccordCooperationPartenaireRelationship::factory(100)->create();
    }
}
