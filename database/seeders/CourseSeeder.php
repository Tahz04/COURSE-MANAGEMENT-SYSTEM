<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Lesson;
use Illuminate\Database\Seeder;

class CourseSeeder extends Seeder
{
    public function run(): void
    {
        Course::factory(20)->create()->each(function ($course) {
            // Mỗi course có 5-12 lessons
            $numLessons = rand(5, 12);
            Lesson::factory($numLessons)->create([
                'course_id' => $course->id,
            ]);
        });
    }
}