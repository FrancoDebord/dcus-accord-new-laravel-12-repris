<?php

namespace Database\Seeders;

use App\Models\PivotAccordNatureAccord;
use Illuminate\Database\Seeder;

class PivotAccordNatureAccordSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        PivotAccordNatureAccord::factory(100)->create();
    }
}
