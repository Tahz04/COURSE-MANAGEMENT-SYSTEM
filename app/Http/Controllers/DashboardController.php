<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Student;
use App\Models\Enrollment;

class DashboardController extends Controller
{
    public function index()
    {
        $totalCourses = Course::count();
        $totalStudents = Student::count();

        // Tổng doanh thu = sum(price) từ bảng enrollments join courses
        $totalRevenue = Enrollment::join('courses', 'enrollments.course_id', '=', 'courses.id')
            ->sum('courses.price');

        // Khóa học có nhiều học viên nhất (dùng withCount)
        $mostEnrolledCourse = Course::withCount('students')
            ->orderBy('students_count', 'desc')
            ->first();

        // 5 khóa học mới nhất kèm số học viên (tránh N+1)
        $latestCourses = Course::withCount('students')
            ->latest()
            ->take(5)
            ->get();

        // Thống kê từng khóa: số học viên + doanh thu
        $courseStats = Course::withCount('students')->get();
        foreach ($courseStats as $course) {
            $course->revenue = $course->students_count * $course->price;
        }

        return view('dashboard', compact(
            'totalCourses',
            'totalStudents',
            'totalRevenue',
            'mostEnrolledCourse',
            'latestCourses',
            'courseStats'
        ));
    }
}