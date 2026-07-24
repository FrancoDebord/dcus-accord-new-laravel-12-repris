<?php

namespace Database\Seeders;

use App\Besoin;
use Illuminate\Database\Seeder;

class BesoinSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Besoin::factory(150)->create();
    }
}
