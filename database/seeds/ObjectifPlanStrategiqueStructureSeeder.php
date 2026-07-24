<?php

namespace Database\Seeders;

use App\ObjectifPlanStrategiqueStructure;
use Illuminate\Database\Seeder;

class ObjectifPlanStrategiqueStructureSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        ObjectifPlanStrategiqueStructure::factory(5)->create();
    }
}
