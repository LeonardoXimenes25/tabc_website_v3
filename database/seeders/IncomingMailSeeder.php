<?php

namespace Database\Seeders;

use App\Models\IncomingMail;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class IncomingMailSeeder extends Seeder
{
    public function run(): void
    {
        // Pastikan ada user untuk author_id
        $author = User::first();

        // Seed beberapa data masuk
        IncomingMail::create([
            'author_id' => $author->id,
            'letter_number' => '001/ABC/2024',
            'received_date' => '2024-07-01',
            'sender' => 'Kementerian Agama',
            'subject' => 'Undangan Rapat Nasional',
            'attachment' => 'documents/undangan-rapat.pdf',
            'receiver' => 'Sekretariat Gereja',
            'status' => 'approved',
            'rejection_note' => null,
        ]);

        IncomingMail::create([
            'author_id' => $author->id,
            'letter_number' => '002/DEF/2024',
            'received_date' => '2024-07-10',
            'sender' => 'Yayasan Kristen Timor',
            'subject' => 'Laporan Dana Bantuan',
            'attachment' => 'documents/laporan-dana.pdf',
            'receiver' => 'Bendahara',
            'status' => 'pending_review',
            'rejection_note' => null,
        ]);

        IncomingMail::create([
            'author_id' => $author->id,
            'letter_number' => '003/GHI/2024',
            'received_date' => '2024-07-20',
            'sender' => 'Gereja Mitra Dili',
            'subject' => 'Permintaan Data Jemaat',
            'attachment' => null,
            'receiver' => 'Sekretariat',
            'status' => 'rejected',
            'rejection_note' => 'Data belum lengkap dan perlu verifikasi ulang.',
        ]);
    }
}
