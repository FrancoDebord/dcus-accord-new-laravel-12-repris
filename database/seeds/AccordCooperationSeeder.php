<?php

namespace Database\Seeders;

use App\Models\AccordCooperation;
use Illuminate\Database\Seeder;

class AccordCooperationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        AccordCooperation::factory()->count(50)->create();
    }
}
