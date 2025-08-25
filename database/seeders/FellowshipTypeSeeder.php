<?php

namespace Database\Seeders;

use App\Models\FellowshipType;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class FellowshipTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $fellowship_type = [
            [
                'code' => 'KO',
                'name' => 'Kultu Orasaun',
            ],

            [
                'code' => 'ED',
                'name' => 'Eskola Dominika',
            ]
            ];

        DB::table('fellowship_types')->insert($fellowship_type);
    }
}
