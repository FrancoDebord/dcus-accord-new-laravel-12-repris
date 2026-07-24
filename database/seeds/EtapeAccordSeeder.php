<?php

namespace Database\Seeders;

use App\Models\EtapeAccord;
use Illuminate\Database\Seeder;

class EtapeAccordSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        EtapeAccord::factory(7)->create();
    }
}
