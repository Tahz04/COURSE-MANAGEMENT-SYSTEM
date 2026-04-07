@extends('layouts.master')
@section('title', 'Chỉnh sửa bài học')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1>Chỉnh sửa bài học: {{ $lesson->title }}</h1>
    <a href="{{ route('courses.lessons.index', $course) }}" class="btn btn-secondary">Quay lại</a>
</div>

<form action="{{ route('courses.lessons.update', [$course, $lesson]) }}" method="POST">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label class="form-label">Tiêu đề bài học</label>
        <input type="text" name="title" class="form-control" value="{{ old('title', $lesson->title) }}" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Nội dung</label>
        <textarea name="content" class="form-control" rows="5">{{ old('content', $lesson->content) }}</textarea>
    </div>
    <div class="mb-3">
        <label class="form-label">URL Video</label>
        <input type="url" name="video_url" class="form-control" value="{{ old('video_url', $lesson->video_url) }}">
    </div>
    <div class="mb-3">
        <label class="form-label">Thứ tự</label>
        <input type="number" name="order" class="form-control" value="{{ old('order', $lesson->order) }}" required>
    </div>
    <button type="submit" class="btn btn-primary">Cập nhật</button>
</form>
@endsection