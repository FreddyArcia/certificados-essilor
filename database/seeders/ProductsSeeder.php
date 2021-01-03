<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('essilor_products')->insert([
            ['product' => 'Eyezen'],
            ['product' => 'Varilux'],
            ['product' => 'Transitions'],
            ['product' => 'Crizal']
        ]);
    }
}
