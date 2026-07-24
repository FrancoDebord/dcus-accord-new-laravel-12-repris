<?php

namespace Database\Seeders;

use App\Models\Participants;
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
