<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class SongSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $songs = [
            [
                'title' => 'Kasih Allah',
                'slug' => Str::slug('Kasih Allah'),
                'author_id' => 1,
                'categorysong_id' => 1,
                'image_cover' => 'kasih-allah.jpg',
                'body' => 'Lirik lagu tentang kasih Allah yang kekal...',
                'year' => 2020,
                'youtube_embed' => 'https://www.youtube.com/embed/example1',
                'status' => 'published',
                'published_at' => Carbon::now(),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'KuasaMu Besar',
                'slug' => Str::slug('KuasaMu Besar'),
                'author_id' => 1,
                'categorysong_id' => 2,
                'image_cover' => 'kuasamu-besar.jpg',
                'body' => 'Lagu rohani tentang kuasa Tuhan...',
                'year' => 2021,
                'youtube_embed' => 'https://www.youtube.com/embed/example2',
                'status' => 'published',
                'published_at' => Carbon::now(),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Tuhan Gembalaku',
                'slug' => Str::slug('Tuhan Gembalaku'),
                'author_id' => 2,
                'categorysong_id' => 1,
                'image_cover' => 'tuhan-gembalaku.jpg',
                'body' => 'Mazmur 23 sebagai lagu rohani...',
                'year' => 2019,
                'youtube_embed' => null,
                'status' => 'draft',
                'published_at' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Berjalan Dalam Iman',
                'slug' => Str::slug('Berjalan Dalam Iman'),
                'author_id' => 2,
                'categorysong_id' => 3,
                'image_cover' => 'berjalan-iman.jpg',
                'body' => 'Iman adalah dasar dari segala sesuatu...',
                'year' => 2018,
                'youtube_embed' => 'https://www.youtube.com/embed/example3',
                'status' => 'archived',
                'published_at' => Carbon::now()->subYears(2),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Pengharapan Baru',
                'slug' => Str::slug('Pengharapan Baru'),
                'author_id' => 1,
                'categorysong_id' => 2,
                'image_cover' => 'pengharapan-baru.jpg',
                'body' => 'Lagu tentang harapan baru di dalam Kristus...',
                'year' => 2022,
                'youtube_embed' => 'https://www.youtube.com/embed/example4',
                'status' => 'published',
                'published_at' => Carbon::now()->subMonths(3),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Janji Tuhan',
                'slug' => Str::slug('Janji Tuhan'),
                'author_id' => 2,
                'categorysong_id' => 1,
                'image_cover' => 'janji-tuhan.jpg',
                'body' => 'Kesetiaan Tuhan dalam janji-Nya...',
                'year' => 2023,
                'youtube_embed' => 'https://www.youtube.com/embed/example5',
                'status' => 'draft',
                'published_at' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        DB::table('songs')->insert($songs);
    }
}
