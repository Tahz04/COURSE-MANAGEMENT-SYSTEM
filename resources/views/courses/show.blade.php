@extends('layouts.master')
@section('title', $course->title)
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1>{{ $course->title }}</h1>
    <div>
        <a href="{{ route('courses.enroll.create', $course) }}" class="btn btn-success">Ghi danh ngay</a>
        <a href="{{ route('courses.edit', $course) }}" class="btn btn-warning">Sửa</a>
        <a href="{{ route('courses.index') }}" class="btn btn-secondary">Quay lại</a>
    </div>
</div>

<div class="row">
    <div class="col-md-4">
        <img src="{{ $course->image ? asset('storage/'.$course->image) : 'https://placehold.co/400x300' }}" class="img-fluid rounded">
        <div class="mt-3">
            <h4>Giá: {{ number_format($course->price) }} đ</h4>
            <x-badge-status :status="$course->status" />
            <p class="mt-3"><strong>Số học viên:</strong> {{ $course->students_count ?? $course->students->count() }}</p>
        </div>
    </div>
    <div class="col-md-8">
        <h4>Mô tả khóa học</h4>
        <p>{{ $course->description }}</p>
        
        <h4>Danh sách bài học</h4>
        @if($course->lessons->count())
            <ul class="list-group">
                @foreach($course->lessons as $lesson)
                <li class="list-group-item d-flex justify-content-between align-items-center">
                    <div>
                        <strong>Bài {{ $lesson->order }}:</strong> {{ $lesson->title }}
                        @if($lesson->video_url) <span class="badge bg-info">Có video</span> @endif
                    </div>
                    <div>
                        <a href="{{ route('courses.lessons.edit', [$course, $lesson]) }}" class="btn btn-sm btn-outline-warning">Sửa</a>
                        <form action="{{ route('courses.lessons.destroy', [$course, $lesson]) }}" method="POST" class="d-inline">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger" onclick="return confirm('Xóa bài học?')">Xóa</button>
                        </form>
                    </div>
                </li>
                @endforeach
            </ul>
        @else
            <p class="text-muted">Chưa có bài học nào. <a href="{{ route('courses.lessons.create', $course) }}">Thêm bài học</a></p>
        @endif
    </div>
</div>
@endsection