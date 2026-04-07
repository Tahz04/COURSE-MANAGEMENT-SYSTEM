@extends('layouts.master')
@section('title', 'Bài học của '.$course->title)
@section('content')
<div class="d-flex justify-content-between">
    <h1>Bài học: {{ $course->title }}</h1>
    <a href="{{ route('courses.lessons.create', $course) }}" class="btn btn-primary">Thêm bài học</a>
</div>
<x-table :headers="['Thứ tự', 'Tiêu đề', 'Video URL', 'Hành động']">
    @foreach($lessons as $lesson)
    <tr>
        <td>{{ $lesson->order }}</td>
        <td>{{ $lesson->title }}</td>
        <td>{{ $lesson->video_url }}</td>
        <td>
            <a href="{{ route('courses.lessons.edit', [$course, $lesson]) }}" class="btn btn-sm btn-warning">Sửa</a>
            <form action="{{ route('courses.lessons.destroy', [$course, $lesson]) }}" method="POST" class="d-inline">
                @csrf @method('DELETE')
                <button class="btn btn-sm btn-danger" onclick="return confirm('Xóa bài học?')">Xóa</button>
            </form>
        </td>
    </tr>
    @endforeach
</x-table>
@endsection