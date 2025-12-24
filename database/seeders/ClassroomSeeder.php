<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Classroom;

class ClassroomSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            ['name' => 'KTPM01'],
            ['name' => 'CNTT02'],
            ['name' => 'HTTT01'],
        ];

        Classroom::insert($data);
    }
}

