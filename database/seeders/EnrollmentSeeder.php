<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Student;
use App\Models\Enrollment;
use Illuminate\Database\Seeder;

class EnrollmentSeeder extends Seeder
{
    public function run(): void
    {
        $courses = Course::all();
        $students = Student::all();

        foreach ($courses as $course) {
            // Random từ 1 đến 20 học viên cho mỗi khóa
            $randomStudents = $students->random(rand(1, 20));
            foreach ($randomStudents as $student) {
                Enrollment::firstOrCreate([
                    'course_id' => $course->id,
                    'student_id' => $student->id,
                ]);
            }
        }
    }
}