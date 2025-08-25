<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FellowshipSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $fellowships = [
            [
                'author_id' => 1,
                'date' => '2025-08-06',
                'fellowship_type_id' => 1,
                'theme' => 'Hidup dalam Kasih',
                'bible_verse' => '1 Korintus 13:4-7',
                'preacher_id' => 2,
                'mc_id' => 3,
                'musician_id' => 1,
                'start_time' => '18:30:00',
                'end_time' => '20:00:00',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'author_id' => 2,
                'date' => '2025-08-13',
                'fellowship_type_id' => 2,
                'theme' => 'Bertumbuh Dalam Iman',
                'bible_verse' => 'Ibrani 11:1',
                'preacher_id' => 1,
                'mc_id' => 2,
                'musician_id' => 3,
                'start_time' => '19:00:00',
                'end_time' => '20:30:00',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'author_id' => 3,
                'date' => '2025-08-20',
                'fellowship_type_id' => 1,
                'theme' => 'Harapan Dalam Kristus',
                'bible_verse' => 'Roma 15:13',
                'preacher_id' => 3,
                'mc_id' => 1,
                'musician_id' => 2,
                'start_time' => '17:30:00',
                'end_time' => '19:00:00',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        DB::table('fellowships')->insert($fellowships);
    }
}
