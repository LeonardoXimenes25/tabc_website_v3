<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;

class WorshipSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $worships = [
            [
                'author_id' => 1,
                'worship_type_id' => 1,
                'date' => '2025-08-10',
                'theme' => 'Kasih Allah yang Tak Berkesudahan',
                'bible_verse' => 'Yohanes 3:16',
                'preacher_id' => 2,
                'liturgist_id' => 3,
                'singer_id' => 2,
                'musician_id' => 3,
                'greeter_id' => 1,
                'collector_id' => 2,
                'offering_prayer_id' => 3,
                'lcd_operator_id' => 1,
                'start_time' => '09:00:00',
                'end_time' => '10:30:00',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'author_id' => 2,
                'worship_type_id' => 1,
                'date' => '2025-08-17',
                'theme' => 'Kemerdekaan Dalam Kristus',
                'bible_verse' => 'Galatia 5:1',
                'preacher_id' => 3,
                'liturgist_id' => 1,
                'singer_id' => 3,
                'musician_id' => 2,
                'greeter_id' => 2,
                'collector_id' => 1,
                'offering_prayer_id' => 1,
                'lcd_operator_id' => 2,
                'start_time' => '09:00:00',
                'end_time' => '10:30:00',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        DB::table('worships')->insert($worships);
    }
}
