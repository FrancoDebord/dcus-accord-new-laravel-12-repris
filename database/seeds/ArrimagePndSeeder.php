<?php

namespace Database\Seeders;

use App\Models\ArrimagePnd;
use Illuminate\Database\Seeder;

class ArrimagePndSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        ArrimagePnd::factory(5)->create();
    }
}
