<?php

namespace Database\Seeders;

use App\Models\StructureAffilieePartenaire;
use Illuminate\Database\Seeder;

class StructureAffilieePartenaireSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        StructureAffilieePartenaire::factory(11)->create();
    }
}
