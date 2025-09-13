<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\StudentData;
use Illuminate\Support\Facades\File;

class StudentDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $json = File::get(database_path('data/students.json'));
        $data = json_decode($json);

        foreach ($data as $item) {
            StudentData::create([
                'nim' => $item->nim,
                'name' => $item->nama,
                'class' => $item->kelas,
            ]);
        }
    }
}
