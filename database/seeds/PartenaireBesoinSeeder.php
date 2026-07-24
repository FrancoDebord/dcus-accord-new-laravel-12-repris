<?php

namespace Database\Seeders;

use App\Models\PartenaireBesoin;
use Illuminate\Database\Seeder;

class PartenaireBesoinSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        PartenaireBesoin::factory(150)->create();
    }
}
