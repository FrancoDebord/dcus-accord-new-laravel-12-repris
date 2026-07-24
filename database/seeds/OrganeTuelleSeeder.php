<?php

namespace Database\Seeders;

use App\OrganeTutelle;
use Illuminate\Database\Seeder;

class OrganeTuelleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        OrganeTutelle::factory(4)->create();
    }
}
