<?php

namespace Database\Seeders;

use App\Models\SecteurActiviteProjet;
use Illuminate\Database\Seeder;

class SecteurActiviteProjetSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        SecteurActiviteProjet::factory(5)->create();
    }
}
