<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ZoneSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('zones')->insert([

            ['code'=>'A','name'=>'Zona A'],
            ['code'=>'B','name'=>'Zona B'],
            ['code'=>'C','name'=>'Zona C'],
            ['code'=>'D','name'=>'Zona D'],
            ['code'=>'E','name'=>'Zona E'],
            ['code'=>'F','name'=>'Zona F'],
            ['code'=>'G','name'=>'Zona G'],
            ['code'=>'H','name'=>'Zona H'],
            ['code'=>'I','name'=>'Zona I'],

        ]);
    }
}
