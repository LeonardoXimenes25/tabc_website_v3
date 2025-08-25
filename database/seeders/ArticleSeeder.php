<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ArticleSeeder extends Seeder
{
    public function run(): void
    {
        // Ambil user admin pertama
        $adminUser = User::where('role', 'admin')->first();
        // Ambil user kedua (bisa user biasa)
        $secondUser = User::where('id', '!=', $adminUser->id)->first();

        if (!$adminUser || !$secondUser) {
            $this->command->error('User admin atau user kedua belum ada. Jalankan dulu UserSeeder!');
            return;
        }

        $articles = [
            [
                'title' => 'Tansa Fe Nia Importánsia iha Moris Kristaun',
                'author_id' => $adminUser->id,
                'category_id' => 1,
                'slug' => Str::slug('Tansa Iman Nia Importánsia iha Moris Kristaun'),
                'body' => 'Iman mak base iha moris rohani husi ema Kristaun. Tanba la iha iman, la bele agradavel ba Maromak. Iman hatudu ita atu fiar katak Maromak eziste no recompensa ba sira neebe buka Nia.',
                'image_url' => null,
                'status' => 'published',
                'published_at' => Carbon::now(),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Moris Foun iha Cristo',
                'author_id' => $adminUser->id,
                'category_id' => 2,
                'slug' => Str::slug('Moris Foun iha Cristo'),
                'body' => 'Bainhira ema simu Jesus, nia moris muda. Ida nee mak komesa viajen foun ho Maromak. Moris foun signifika ita husi laran muda, laos deit husi liur.',
                'image_url' => null,
                'status' => 'draft',
                'published_at' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Domin ne’ebé Muda Moris',
                'author_id' => $secondUser->id,
                'category_id' => 1,
                'slug' => Str::slug('Domin ne’ebé Muda Moris'),
                'body' => 'Domin Maromak laos teoria, maibee forsa real ida ne’ebé bele muda moris ema. Bainhira ita simu domin ida nee, ita bele perdoa no hatudu ksolok ba seluk.',
                'image_url' => null,
                'status' => 'published',
                'published_at' => Carbon::now()->subDays(3),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            // Tambah artikel lain sesuai kebutuhan
        ];

        DB::table('articles')->insert($articles);
    }
}
