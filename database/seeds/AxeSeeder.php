<?php

namespace Database\Seeders;

use App\Models\Axe;
use Illuminate\Database\Seeder;

class AxeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Axe::factory(5)->create();
    }
}
