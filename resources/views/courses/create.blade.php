@extends('layouts.master')
@section('title', 'Thêm khóa học')
@section('content')
<h1>Thêm khóa học</h1>
<form action="{{ route('courses.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="mb-3"><label>Tên khóa học</label><input type="text" name="title" class="form-control" required></div>
    <div class="mb-3"><label>Giá</label><input type="number" step="0.01" name="price" class="form-control" required></div>
    <div class="mb-3"><label>Mô tả</label><textarea name="description" class="form-control"></textarea></div>
    <div class="mb-3"><label>Hình ảnh</label><input type="file" name="image" class="form-control"></div>
    <div class="mb-3"><label>Trạng thái</label>
        <select name="status" class="form-select">
            <option value="draft">Draft</option>
            <option value="published">Published</option>
        </select>
    </div>
    <button type="submit" class="btn btn-primary">Lưu</button>
</form>
@endsection