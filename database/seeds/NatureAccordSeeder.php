<?php

namespace Database\Seeders;

use App\Models\NatureAccord;
use Illuminate\Database\Seeder;

class NatureAccordSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {

        NatureAccord::factory(13)->create();
    }
}
