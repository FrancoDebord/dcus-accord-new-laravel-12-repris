<?php

namespace Database\Seeders;

use App\Models\TypeBesoin;
use Illuminate\Database\Seeder;

class TypeBesoinSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        TypeBesoin::factory(16)->create();
    }
}
