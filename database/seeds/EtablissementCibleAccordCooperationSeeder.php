<?php

namespace Database\Seeders;

use App\Models\EtablissementCibleAccordCooperation;
use Illuminate\Database\Seeder;

class EtablissementCibleAccordCooperationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        EtablissementCibleAccordCooperation::factory(100)->create();
    }
}
