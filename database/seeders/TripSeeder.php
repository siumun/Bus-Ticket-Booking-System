<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Trip;
use App\Models\Bus;
use App\Models\BusRoute;

class TripSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        //
        Trip::create([
        'bus_id' => Bus::first()->id,
        'route_id' => BusRoute::first()->id,
        'departure_time' => now()->addDay()->setTime(9, 0),
        'arrival_time' => now()->addDay()->setTime(15, 0),
        'price' => 45.00
        ]);
    }
}
