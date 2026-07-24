<?php

namespace Database\Seeders;

use App\Models\ActiviteHorsProjet;
use Illuminate\Database\Seeder;

class ActiviteHorsProjetSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        ActiviteHorsProjet::factory(50)->create();
    }
}
