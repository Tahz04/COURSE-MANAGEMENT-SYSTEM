<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Http\Requests\CourseRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CourseController extends Controller
{
    public function index(Request $request)
    {
        $query = Course::with(['lessons', 'enrollments']);

        // Advanced search
        if ($request->filled('title')) {
            $query->where('title', 'like', '%' . $request->title . '%');
        }
        if ($request->filled('price_min') && $request->filled('price_max')) {
            $query->priceBetween($request->price_min, $request->price_max);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Sorting
        $sort = $request->get('sort', 'created_at');
        $direction = $request->get('direction', 'desc');
        if ($sort === 'price') {
            $query->orderBy('price', $direction);
        } elseif ($sort === 'student_count') {
            $query->withCount('students')->orderBy('students_count', $direction);
        } else {
            $query->orderBy($sort, $direction);
        }

        $courses = $query->paginate(10);
        return view('courses.index', compact('courses'));
    }
    public function show(Course $course)
    {
        $course->load(['lessons' => fn($q) => $q->orderBy('order'), 'students']);
        return view('courses.show', compact('course'));
    }
    public function create()
    {
        return view('courses.create');
    }

    public function store(CourseRequest $request)
    {
        $data = $request->validated();
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('courses', 'public');
            $data['image'] = $path;
        }
        Course::create($data);
        return redirect()->route('courses.index')->with('success', 'Khóa học đã được tạo.');
    }

    public function edit(Course $course)
    {
        return view('courses.edit', compact('course'));
    }

    public function update(CourseRequest $request, Course $course)
    {
        $data = $request->validated();
        if ($request->hasFile('image')) {
            if ($course->image) {
                Storage::disk('public')->delete($course->image);
            }
            $path = $request->file('image')->store('courses', 'public');
            $data['image'] = $path;
        }
        $course->update($data);
        return redirect()->route('courses.index')->with('success', 'Khóa học đã cập nhật.');
    }

    public function destroy(Course $course)
    {
        $course->delete();
        return redirect()->route('courses.index')->with('success', 'Khóa học đã chuyển vào thùng rác.');
    }

    public function trash()
    {
        $courses = Course::onlyTrashed()->with(['lessons', 'enrollments'])->paginate(10);
        return view('courses.trash', compact('courses'));
    }

    public function restore($id)
    {
        $course = Course::onlyTrashed()->findOrFail($id);
        $course->restore();
        return redirect()->route('courses.trash')->with('success', 'Khóa học đã được phục hồi.');
    }
}