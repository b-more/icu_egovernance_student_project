<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $phones = ['0975020473', '0972959023', '0969893182'];

        DB::table('users')->insert([
            [
                "name" => "Blessmore Mulenga",
                "role_id" => 2,
                "email" => "blessmore.mulenga@icu.com",
                "phone" => "0975020473",
                "password" => Hash::make("Admin.1234!!!!"),
                "is_active" => 1,
            ],
            [
                "name" => "Admin",
                "role_id" => 2,
                "email" => "admin@icu.com",
                "phone" => "0975020473",
                "password" => Hash::make("Admin.1234!!!!"),
                "is_active" => 1,
            ],
            [
                "name" => "Ivwanaji Nankamba",
                "role_id" => 2,
                "email" => "ivwanaji.nankamba@icu.com",
                "phone" => "0978491717",
                "password" => Hash::make("Admin.1234!!!!"),
                "is_active" => 1,
            ]
        ]);
    }
}
