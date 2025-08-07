<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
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
        DB::table('users')->insert([
            'first_name' => 'Dinda',
            'middle_name' => 'Oktavianus',
            'last_name' => 'silpiah',
            'email' => 'pamulung@mail.com',
            'password' => Hash::make('12345678'),
            'role' => 'global_admin',
            'status' => 1,
            'phone_number' => '+446545748844',
            'address' => 'Labuhan Badas',
            'profile_picture' => null, // Default null if no picture
            'activation_token' => null, // Default null if no activation token
            'remember_token' => null,
            'two_factor_auth' => 0,
            'email_verified_at' => now(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
