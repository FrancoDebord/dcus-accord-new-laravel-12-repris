<?php

namespace Database\Seeders;

use App\Pilier;
use Illuminate\Database\Seeder;

class PilierSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Pilier::factory(5)->create();
    }
}
