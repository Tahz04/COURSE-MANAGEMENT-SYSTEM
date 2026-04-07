@extends('layouts.master')
@section('title', 'Thêm bài học cho ' . $course->title)
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1>Thêm bài học: {{ $course->title }}</h1>
    <a href="{{ route('courses.lessons.index', $course) }}" class="btn btn-secondary">Quay lại</a>
</div>

<form action="{{ route('courses.lessons.store', $course) }}" method="POST">
    @csrf
    <div class="mb-3">
        <label class="form-label">Tiêu đề bài học</label>
        <input type="text" name="title" class="form-control" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Nội dung</label>
        <textarea name="content" class="form-control" rows="5"></textarea>
    </div>
    <div class="mb-3">
        <label class="form-label">URL Video (YouTube, Vimeo...)</label>
        <input type="url" name="video_url" class="form-control" placeholder="https://...">
    </div>
    <div class="mb-3">
        <label class="form-label">Thứ tự</label>
        <input type="number" name="order" class="form-control" value="0" required>
    </div>
    <button type="submit" class="btn btn-primary">Lưu bài học</button>
</form>
@endsection