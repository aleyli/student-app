<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Student;

class StudentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Ensure we don't create duplicates when re-running seeder
        Student::firstOrCreate(
            ['name' => 'franie alely'],
            [
                'age' => 20,
                'course' => 'BSCS',
                'year_level' => '2nd Year',
            ]
        );
    }
}
