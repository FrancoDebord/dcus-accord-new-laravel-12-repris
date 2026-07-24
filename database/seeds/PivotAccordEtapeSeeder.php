<?php

namespace Database\Seeders;

use App\Models\PivotAccordEtape;
use Illuminate\Database\Seeder;

class PivotAccordEtapeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        PivotAccordEtape::factory(100)->create();
    }
}
