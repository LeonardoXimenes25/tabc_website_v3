<?php

namespace Database\Seeders;

use App\Models\Position;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PositionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         $roles = [
            [
                'code' => 'xefe_majelis', 
                'name' => 'Xefe Majelis' // preacher
            ],      
            [
                'code' => 'vice_majelis',  
                'name' => 'Vice Majelis'   // MC
            ],        
            [
                'code' => 'sekretaria_1', 
                'name' => 'Sekretaria 1' // musician
            ],
            [
                'code' => 'sekretaria_2', 
                'name' => 'Sekretaria 2' // musician
            ],
            [
                'code' => 'tesoreira_1', 
                'name' => 'Tesoreira 1' // musician
            ],
            [
                'code' => 'Tesoreira_2', 
                'name' => 'Tesoreira 2' // musician
            ],           
        ];

        foreach ($roles as $data) {
            Position::updateOrCreate(
                ['code' => $data['code']],
                ['name' => $data['name']],
            );
        }
    }
}
