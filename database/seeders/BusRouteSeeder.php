<?php

namespace Database\Seeders;

use App\Models\BusRoute;
use Illuminate\Database\Seeder;

class BusRouteSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        //
        BusRoute::create([
        'origin' => 'Kuala Lumpur',
        'destination' => 'Penang',
        'distance' => 350.50
        ]);
    }
}
