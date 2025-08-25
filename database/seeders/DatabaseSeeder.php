<?php

namespace Database\Seeders;

use App\Models\Song;
use App\Models\User;
use App\Models\Article;
use App\Models\Worship;
use App\Models\Category;
use App\Models\Fellowship;
use Illuminate\Support\Str;
use App\Models\CategorySong;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            CategorySeeder::class,
            ArticleSeeder::class,
            WorshipRoleSeeder::class,
            FellowshipTypeSeeder::class,
            FellowshipSeeder::class,
            WorshipTypeSeeder::class,
            WorshipSeeder::class,
            PositionSeeder::class,
            IncomingMailSeeder::class,
            OutcomingMailSeeder::class,
            GallerySeeder::class,
            SongSeeder::class,
        ]);
    }
}
