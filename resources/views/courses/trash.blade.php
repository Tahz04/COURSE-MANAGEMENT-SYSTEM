@extends('layouts.master')
@section('title', 'Thùng rác khóa học')
@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1>Khóa học đã xóa</h1>
    <a href="{{ route('courses.index') }}" class="btn btn-secondary">Danh sách khóa học</a>
</div>

<x-table :headers="['ID', 'Tiêu đề', 'Giá', 'Ngày xóa', 'Hành động']">
    @foreach($courses as $course)
    <tr>
        <td>{{ $course->id }}</td>
        <td>{{ $course->title }}</td>
        <td>{{ number_format($course->price) }} đ</td>
        <td>{{ $course->deleted_at->format('d/m/Y H:i') }}</td>
        <td>
            <form action="{{ route('courses.restore', $course->id) }}" method="POST" class="d-inline">
                @csrf
                <button class="btn btn-sm btn-success" onclick="return confirm('Phục hồi khóa học này?')">Khôi phục</button>
            </form>
        </td>
    </tr>
    @endforeach
</x-table>
{{ $courses->links() }}
@endsection