<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\WorshipRole;

class WorshipRoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roles = [
            [
                'code' => 'PRE', 
                'name' => 'Pregador' // preacher
            ],      
            [
                'code' => 'MC',  
                'name' => 'MC'   // MC
            ],        
            [
                'code' => 'MUS', 
                'name' => 'Tokador' // musician
            ],
            [
                'code' => 'LIT', 
                'name' => 'Liturgia' // musician
            ],
            [
                'code' => 'KAN', 
                'name' => 'Kantor' // musician
            ],
            [
                'code' => 'ST', 
                'name' => 'Simu Tamu' // musician
            ],
            [
                'code' => 'OFE', 
                'name' => 'Ofertor' // musician
            ],
            [
                'code' => 'OPR', 
                'name' => 'Reze Ofertor' // musician
            ],
             [
                'code' => 'LCD', 
                'name' => 'Operador Multimedia' // musician
            ],                           
        ];

        foreach ($roles as $data) {
            WorshipRole::updateOrCreate(
                ['code' => $data['code']],
                ['name' => $data['name']],
            );
        }
    }
}
