<?php

namespace Database\Seeders;

use App\Models\OutcomingMail;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Str;
use Carbon\Carbon;

class OutcomingMailSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
          $author = User::first();

        // Buat data dummy
        OutcomingMail::create([
            'author_id' => $author->id,
            'sent_date' => Carbon::now()->subDays(2),
            'letter_number' => '01/SU/TABCTL-DILI/III/2025',
            'recipient' => 'KBRI Dili',
            'subject' => 'Karta Konvite',
            'attachment' => 'lampiran_dokumen.pdf',
            'responsible_person' => 'Tino',
            'status' => 'draft',
        ]);

         OutcomingMail::create([
            'author_id' => $author->id,
            'sent_date' => Carbon::now()->subDays(2),
            'letter_number' => '02/SU/TABCTL-DILI/III/2025',
            'recipient' => 'Konik',
            'subject' => 'Karta Konvite',
            'attachment' => null,
            'responsible_person' => 'Tino',
            'status' => 'draft',
        ]);
    }
}
