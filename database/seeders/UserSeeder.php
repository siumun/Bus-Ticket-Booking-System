<?php

namespace Database\Seeders;

use App\Http\Controllers\Users;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        //
         User::create([
        'name' => 'ABC Bus Company',
        'email' => 'company@test.com',
        'password' => Hash::make('password'),
        'role' => 'company'
        ]);

        User::create([
        'name' => 'John Passenger',
        'email' => 'user@test.com',
        'password' => Hash::make('password'),
        'role' => 'passenger'
        ]);
    }
}
