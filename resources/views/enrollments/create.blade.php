@extends('layouts.master')
@section('title', 'Ghi danh - '.$course->title)
@section('content')
<h1>Ghi danh khóa học: {{ $course->title }}</h1>
<form action="{{ route('courses.enroll.store', $course) }}" method="POST">
    @csrf
    <div class="mb-3"><label>Họ tên</label><input type="text" name="name" class="form-control" required></div>
    <div class="mb-3"><label>Email</label><input type="email" name="email" class="form-control" required></div>
    <button type="submit" class="btn btn-success">Ghi danh</button>
</form>
@endsection