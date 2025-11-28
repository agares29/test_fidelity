<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ProgramSeeder extends Seeder
{
    public function run()
    {
        DB::table('programs')->insert([
            [
                'id' => 1,
                'name' => 'Programa A',
            ],
            [
                'id' => 2,
                'name' => 'Programa B',
            ],
            [
                'id' => 3,
                'name' => 'Programa C',
            ],
        ]);
    }
}
