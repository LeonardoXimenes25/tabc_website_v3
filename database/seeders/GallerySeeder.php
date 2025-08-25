<?php

namespace Database\Seeders;

use App\Models\Gallery;
use App\Models\User;
use Illuminate\Database\Seeder;

class GallerySeeder extends Seeder
{
    public function run(): void
    {
        // Pastikan ada user terlebih dahulu
        $user = User::first(); // Ambil user pertama, bisa kamu sesuaikan

        // Contoh seed data gallery
        Gallery::create([
            'author_id' => $user->id,
            'title' => 'Misa Domingu',
            'event_date' => '06-07-2025',
            'image' => 'storage/gallery/image_1.webp',
        ]);

        Gallery::create([
            'author_id' => $user->id,
            'title' => 'Misa Domingu',
            'event_date' => '13-07-2025',
            'image' => 'storage/gallery/image_1.webp',
        ]);

        Gallery::create([
            'author_id' => $user->id,
            'title' => 'Misa Domingu',
            'event_date' => '20-07-2025',
            'image' => 'storage/gallery/image_1.webp',
        ]);

         Gallery::create([
            'author_id' => $user->id,
            'title' => 'Misa Domingu',
            'event_date' => '27-07-2025',
            'image' => 'storage/gallery/image_1.webp',
        ]);
    }
}
