<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Student;
use App\Models\Enrollment;
use Illuminate\Http\Request;

class EnrollmentController extends Controller
{
    public function create(Course $course)
    {
        return view('enrollments.create', compact('course'));
    }

    public function store(Request $request, Course $course)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
        ]);

        // Tìm hoặc tạo student
        $student = Student::firstOrCreate(
            ['email' => $request->email],
            ['name' => $request->name]
        );

        // Kiểm tra đã ghi danh chưa
        $exists = Enrollment::where('course_id', $course->id)
            ->where('student_id', $student->id)
            ->exists();

        if ($exists) {
            return redirect()->back()->with('error', 'Học viên đã ghi danh khóa học này.');
        }

        Enrollment::create([
            'course_id' => $course->id,
            'student_id' => $student->id,
        ]);

        return redirect()->route('courses.show', $course)->with('success', 'Ghi danh thành công.');
    }
}