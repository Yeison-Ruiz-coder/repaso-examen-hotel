<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Individual;
use App\Models\Room;
use Illuminate\Support\Facades\DB;

class IndividualsRoomsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $individuals = Individual::all();
        $rooms = Room::all();

        $individuals->each(function ($individual) use ($rooms) {
            $individual->rooms()->attach(
                $rooms->random(rand(1, 3))->pluck('id')
            );
        });
    }
}
