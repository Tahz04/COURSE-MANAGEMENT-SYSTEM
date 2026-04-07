<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Lesson;
use Illuminate\Http\Request;

class LessonController extends Controller
{
    public function index(Course $course)
    {
        $lessons = $course->lessons()->orderBy('order')->get();
        return view('lessons.index', compact('course', 'lessons'));
    }

    public function create(Course $course)
    {
        return view('lessons.create', compact('course'));
    }

    public function store(Request $request, Course $course)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'nullable',
            'video_url' => 'nullable|url',
            'order' => 'required|integer',
        ]);
        $course->lessons()->create($validated);
        return redirect()->route('courses.lessons.index', $course)->with('success', 'Bài học đã thêm.');
    }

    public function edit(Course $course, Lesson $lesson)
    {
        return view('lessons.edit', compact('course', 'lesson'));
    }

    public function update(Request $request, Course $course, Lesson $lesson)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'nullable',
            'video_url' => 'nullable|url',
            'order' => 'required|integer',
        ]);
        $lesson->update($validated);
        return redirect()->route('courses.lessons.index', $course)->with('success', 'Bài học đã cập nhật.');
    }

    public function destroy(Course $course, Lesson $lesson)
    {
        $lesson->delete();
        return redirect()->route('courses.lessons.index', $course)->with('success', 'Bài học đã xóa.');
    }
}