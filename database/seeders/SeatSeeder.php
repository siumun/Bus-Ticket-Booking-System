<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Bus;
use App\Models\Seat;

class SeatSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        //
        $bus = Bus::first();

        for ($i = 1; $i <= 24; $i++){
            Seat::create([
            'bus_id' => $bus->id,
            'seat_number' => 'A' . $i
            ]);
        }
    }
}
