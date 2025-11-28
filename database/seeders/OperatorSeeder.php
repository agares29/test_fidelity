<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class OperatorSeeder extends Seeder
{
    public function run()
    {
        DB::table('operators')->insert([
            [
                'username'   => 'operador',
                'password'   => bcrypt('operador'),
                'program_id' => 1,
            ],
        ]);
    }
}
