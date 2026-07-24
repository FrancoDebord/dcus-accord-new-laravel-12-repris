<?php

namespace Database\Seeders;

use App\Models\ArrimageOdd;
use Illuminate\Database\Seeder;

class ArrimageOddSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        ArrimageOdd::factory(5)->create();
    }
}
