<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class AllianceSeeder extends Seeder
{
    public function run()
    {
        $alliances = [];
        for ($i = 1; $i <= 80; $i++) {
            $alliances[] = [
                'name' => 'Alliance ' . $i,
                'status' => 1,
                'registration_date' => now(),
                'description' => 'Descripción alianza ' . $i,
                'client_category_id' => rand(1, 3),
            ];
        }

        DB::table('alliances')->insert($alliances);
    }
}
