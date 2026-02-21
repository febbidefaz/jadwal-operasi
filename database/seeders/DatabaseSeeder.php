<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $userData = [
            [
                'username'=> 'superadmin',
                'name'=> 'superadmin',
                'role'=> 'admin',
                'password'=> bcrypt('123'),
            ],
            [
                'username'=> 'anif',
                'name'=> 'Anif',
                'role'=> 'admin',
                'password'=> bcrypt('123'),
            ],
            [
                'username'=> 'lulu',
                'name'=> 'Lulu',
                'role'=> 'perawat',
                'password'=> bcrypt('123'),
            ]
        ];

        foreach($userData as $key => $val){
            User::create($val);
        }
    }
}
