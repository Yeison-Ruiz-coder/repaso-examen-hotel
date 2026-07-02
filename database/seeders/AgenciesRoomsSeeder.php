<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Agency;
use App\Models\Room;

class AgenciesRoomsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $agencies = Agency::all();
        $rooms = Room::all();

        $agencies->each(function ($agency) use ($rooms) {
            $agency->rooms()->attach(
                $rooms->random(rand(1, 3))->pluck('id')
            );
        });
    }
}
