@extends('layouts.master')
@section('title', 'Chỉnh sửa khóa học')
@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1>Chỉnh sửa khóa học: {{ $course->title }}</h1>
    <a href="{{ route('courses.index') }}" class="btn btn-secondary">Quay lại</a>
</div>

<form action="{{ route('courses.update', $course) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label class="form-label">Tên khóa học</label>
        <input type="text" name="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title', $course->title) }}" required>
        @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="mb-3">
        <label class="form-label">Giá (VNĐ)</label>
        <input type="number" step="0.01" name="price" class="form-control @error('price') is-invalid @enderror" value="{{ old('price', $course->price) }}" required>
        @error('price') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="mb-3">
        <label class="form-label">Mô tả</label>
        <textarea name="description" class="form-control" rows="5">{{ old('description', $course->description) }}</textarea>
    </div>
    <div class="mb-3">
        <label class="form-label">Hình ảnh hiện tại</label><br>
        @if($course->image)
            <img src="{{ asset('storage/'.$course->image) }}" width="150" class="mb-2">
        @else
            <span class="text-muted">Chưa có ảnh</span>
        @endif
        <input type="file" name="image" class="form-control mt-2">
        <small class="text-muted">Để trống nếu không muốn thay đổi</small>
    </div>
    <div class="mb-3">
        <label class="form-label">Trạng thái</label>
        <select name="status" class="form-select">
            <option value="draft" {{ old('status', $course->status) == 'draft' ? 'selected' : '' }}>Draft</option>
            <option value="published" {{ old('status', $course->status) == 'published' ? 'selected' : '' }}>Published</option>
        </select>
    </div>
    <button type="submit" class="btn btn-primary">Cập nhật</button>
</form>
@endsection