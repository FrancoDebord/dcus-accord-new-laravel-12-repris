<?php

namespace Database\Seeders;

use App\Models\InfosBesoin;
use Illuminate\Database\Seeder;

class InfosBesoinSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        InfosBesoin::factory(50)->create();
    }
}
