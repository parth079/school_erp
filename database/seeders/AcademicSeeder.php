<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Class_;
use App\Models\Section;
use App\Models\Subject;
use App\Models\AcademicSession;

class AcademicSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create Academic Session
        $session = AcademicSession::updateOrCreate(
            ['name' => '2024-2025'],
            [
                'start_year' => 2024,
                'end_year' => 2025,
                'start_date' => '2024-04-01',
                'end_date' => '2025-03-31',
                'is_active' => true,
            ]
        );

        // Create Classes
        $classesData = [
            ['name' => 'Class 1', 'slug' => 'class-1', 'description' => 'Class 1'],
            ['name' => 'Class 2', 'slug' => 'class-2', 'description' => 'Class 2'],
            ['name' => 'Class 3', 'slug' => 'class-3', 'description' => 'Class 3'],
            ['name' => 'Class 4', 'slug' => 'class-4', 'description' => 'Class 4'],
            ['name' => 'Class 5', 'slug' => 'class-5', 'description' => 'Class 5'],
        ];

        foreach ($classesData as $classData) {
            $class = Class_::updateOrCreate(
                ['slug' => $classData['slug']],
                $classData
            );

            // Create Sections for each class
            for ($i = 1; $i <= 3; $i++) {
                Section::updateOrCreate(
                    ['class_id' => $class->id, 'slug' => $class->slug . '-section-' . chr(64 + $i)],
                    [
                        'class_id' => $class->id,
                        'name' => chr(64 + $i),
                        'description' => 'Section ' . chr(64 + $i),
                    ]
                );
            }

            // Create Subjects for each class
            $subjectsData = [
                ['name' => 'English', 'code' => 'ENG-' . $class->id],
                ['name' => 'Mathematics', 'code' => 'MATH-' . $class->id],
                ['name' => 'Science', 'code' => 'SCI-' . $class->id],
                ['name' => 'Social Studies', 'code' => 'SS-' . $class->id],
                ['name' => 'Physical Education', 'code' => 'PE-' . $class->id],
            ];

            foreach ($subjectsData as $subjectData) {
                Subject::updateOrCreate(
                    ['class_id' => $class->id, 'code' => $subjectData['code']],
                    [
                        'class_id' => $class->id,
                        'name' => $subjectData['name'],
                        'code' => $subjectData['code'],
                        'credits' => 1,
                    ]
                );
            }
        }
    }
}
