<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class Milanseeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('milans')->insert([

        'name' => 'Milan',
        'address' => 'Vadodara',
        'image' => 'demo.jpg',
        'city' => 'Vadodara',
        'gender' => 'Male',
        'skills' => 'PHP,Laravel,JavaScript',
        

        ]);
    }
}
