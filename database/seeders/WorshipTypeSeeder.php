<?php

namespace Database\Seeders;

use App\Models\WorshipType;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class WorshipTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $types = [
            [
                'name' => 'Misa Domingu', 
                'code' => 'MD'
            ],
            [
                'name' => 'Misa Sexta-Feira Santa', 
                'code' => 'STF'
            ],
            [
                'name' => 'Misa Natal', 
                'code' => 'NAT'
            ],
            [
                'name' => 'Misa Paskua', 
                'code' => 'PAS'
            ],
        ];

        foreach ($types as $type) {
            WorshipType::updateOrCreate(['code' => $type['code']], $type);
        }
    }
}
