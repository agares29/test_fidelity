<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ClientCategorySeeder extends Seeder
{
    public function run()
    {
        DB::table('client_categories')->insert([
            [
                'name' => '3230',
                'program_id' => 1,
            ],
            [
                'name' => '3231',
                'program_id' => 2,
            ],
            [
                'name' => '3232',
                'program_id' => 3,
            ],
        ]);
    }
}
