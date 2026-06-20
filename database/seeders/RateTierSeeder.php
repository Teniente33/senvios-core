<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RateTierSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('rate_tiers')->insert([

            ['code'=>'A1','name'=>'Corporativo estratégico','factor'=>1.50,'is_public'=>false,'active'=>true],

            ['code'=>'AAA','name'=>'Corporativo premium','factor'=>1.55,'is_public'=>false,'active'=>true],

            ['code'=>'AA','name'=>'Corporativo alto','factor'=>1.60,'is_public'=>false,'active'=>true],

            ['code'=>'A+','name'=>'Corporativo preferente','factor'=>1.65,'is_public'=>false,'active'=>true],

            ['code'=>'A','name'=>'Corporativo estándar','factor'=>1.70,'is_public'=>false,'active'=>true],

            ['code'=>'B+','name'=>'PyME preferente','factor'=>1.75,'is_public'=>false,'active'=>true],

            ['code'=>'B','name'=>'PyME estándar','factor'=>1.80,'is_public'=>false,'active'=>true],

            ['code'=>'C+','name'=>'Agente preferente','factor'=>1.85,'is_public'=>false,'active'=>true],

            ['code'=>'C','name'=>'Agente estándar','factor'=>1.90,'is_public'=>false,'active'=>true],

            ['code'=>'D+','name'=>'Precio público autorizado','factor'=>2.00,'is_public'=>true,'active'=>true],

            ['code'=>'D','name'=>'Precio público','factor'=>2.20,'is_public'=>true,'active'=>true],

            ['code'=>'E','name'=>'Retail alto','factor'=>2.35,'is_public'=>true,'active'=>true],

            ['code'=>'F','name'=>'Frágil','factor'=>2.60,'is_public'=>true,'active'=>true],

            ['code'=>'G','name'=>'Especial','factor'=>2.80,'is_public'=>true,'active'=>true],

            ['code'=>'H','name'=>'Urgente','factor'=>2.80,'is_public'=>true,'active'=>true],

            ['code'=>'I','name'=>'Incidencia','factor'=>0.00,'is_public'=>false,'active'=>true],

            ['code'=>'BASE','name'=>'Costo Carrier','factor'=>1.00,'is_public'=>false,'active'=>true],
        ]);
    }
}
