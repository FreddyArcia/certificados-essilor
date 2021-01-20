<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UsersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('users')->insert([
            [
                'name' => 'Luis Romero',
                'email'=> 'lromero@arciait.com',
                'password'=>bcrypt('Arepa300'),
            ],
            [
                'name' => 'Essilor Admin',
                'email'=> 'admin@essilor.com',
                'password'=>bcrypt('Essilor2021#'),
            ],
            [
                'name' => 'Andrea Morales',
                'email'=> 'andrea.morales@essilor.com.co ',
                'password'=>bcrypt('Andrea2021#'),
            ],
            [
                'name' => 'Diana Zambrano',
                'email'=> 'diana.zambrano@essilor.com.co',
                'password'=>bcrypt('Diana2021#'),
            ],
            [
                'name' => 'Monica Gomez',
                'email'=> 'monicam.gomez@essilor.com.co',
                'password'=>bcrypt('Monica2021#'),
            ],
        ]);
    }
}


