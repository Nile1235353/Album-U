<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;

class DailyjobSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('dailyjob')->insert([
            'id' => 1,
            'Staff_Name' => Str::random(10),
            'Customer_Name' => Str::random(10),
            'Customer_Phone' => Str::random(11),
            'Job_Date' => now()
        ]);
    }
}
