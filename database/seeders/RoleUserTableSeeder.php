<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
class RoleUserTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
       $adminUser = User::firstOrCreate(
       ['email' => 'admin@test'],
       [
            'name' => 'Admin User',
            'password' => bcrypt('password'),
       ]

       );
       $regulaUser = User::firstOrCreate(
        ['email' => 'test@test'],
        [
            'name' => 'Rugular User',
            'password' => bcrypt('password'),
        ]


        );

        $adminUser->roles()->attach(1);
        $regulaUser->roles()->attach(2);
    }
}
