<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Bus;

class BusSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        //
        Bus::create([
        'user_id' => 1, // company
        'bus_name' => 'Express Bus A',
        'plate_number' => 'WXY1234'
        ]);
    }
}
