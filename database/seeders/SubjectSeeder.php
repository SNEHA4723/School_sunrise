<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\SubjectClass;

class SubjectSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $subjects = ['Math', 'English', 'Science', 'History', 'Geography', 'Bengali','Computer','Nutrition','Biology','Web Development','c programming'];

        foreach ($subjects as $sub) {
            SubjectClass::create(['subject' => $sub]);
    }
}
}