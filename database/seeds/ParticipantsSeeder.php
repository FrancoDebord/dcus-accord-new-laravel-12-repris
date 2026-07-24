<?php

namespace Database\Seeders;

use App\Participants;
use Illuminate\Database\Seeder;

class ParticipantsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Participants::factory(50)->create();
    }
}
