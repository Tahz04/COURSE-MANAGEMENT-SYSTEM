@extends('layouts.master')
@section('title', 'Danh sách khóa học')
@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1><i class="fas fa-book"></i> Khóa học</h1>
    <a href="{{ route('courses.create') }}" class="btn btn-primary"><i class="fas fa-plus"></i> Thêm khóa học</a>
</div>

<!-- Form lọc và sắp xếp -->
<form method="GET" class="row g-3 mb-4">
    <div class="col-md-3">
        <input type="text" name="title" class="form-control" placeholder="Tên khóa học" value="{{ request('title') }}">
    </div>
    <div class="col-md-2">
        <input type="number" name="price_min" class="form-control" placeholder="Giá từ" value="{{ request('price_min') }}">
    </div>
    <div class="col-md-2">
        <input type="number" name="price_max" class="form-control" placeholder="Giá đến" value="{{ request('price_max') }}">
    </div>
    <div class="col-md-2">
        <select name="status" class="form-select">
            <option value="">Tất cả trạng thái</option>
            <option value="draft" {{ request('status')=='draft' ? 'selected' : '' }}>Draft</option>
            <option value="published" {{ request('status')=='published' ? 'selected' : '' }}>Published</option>
        </select>
    </div>
    <div class="col-md-2">
        <select name="sort" class="form-select">
            <option value="created_at" {{ request('sort')=='created_at' ? 'selected' : '' }}>Mới nhất</option>
            <option value="price" {{ request('sort')=='price' ? 'selected' : '' }}>Giá</option>
            <option value="student_count" {{ request('sort')=='student_count' ? 'selected' : '' }}>Số học viên</option>
        </select>
    </div>
    <div class="col-md-1">
        <button type="submit" class="btn btn-secondary w-100"><i class="fas fa-search"></i> Lọc</button>
    </div>
</form>

<!-- Bảng danh sách khóa học -->
<div class="table-responsive">
    <table class="table table-bordered table-hover align-middle">
        <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>Hình ảnh</th>
                <th>Tên khóa học</th>
                <th>Giá</th>
                <th>Trạng thái</th>
                <th>Bài học</th>
                <th>Hành động</th>
            </tr>
        </thead>
        <tbody>
            @forelse($courses as $index => $course)
            <tr>
                <td>{{ $courses->firstItem() + $index }}</td>
                <td>
                    <img src="{{ $course->image ? asset('storage/'.$course->image) : 'https://placehold.co/50x50' }}" 
                         alt="{{ $course->title }}" width="50" class="rounded">
                </td>
                <td><strong>{{ $course->title }}</strong></td>
                <td>{{ number_format($course->price, 0, ',', '.') }} đ</td>
                <td>
                    @if($course->status == 'published')
                        <span class="badge bg-success">Published</span>
                    @else
                        <span class="badge bg-secondary">Draft</span>
                    @endif
                </td>
                <td>{{ $course->lesson_count }}</td>
                <td>
                    <div class="btn-group btn-group-sm" role="group">
                        <a href="{{ route('courses.lessons.index', $course) }}" class="btn btn-info" title="Bài học">
                            <i class="fas fa-list"></i> Bài học
                        </a>
                        <a href="{{ route('courses.enroll.create', $course) }}" class="btn btn-success" title="Ghi danh">
                            <i class="fas fa-user-plus"></i> Ghi danh
                        </a>
                        <a href="{{ route('courses.edit', $course) }}" class="btn btn-warning" title="Sửa">
                            <i class="fas fa-edit"></i> Sửa
                        </a>
                        <form action="{{ route('courses.destroy', $course) }}" method="POST" class="d-inline" onsubmit="return confirm('Xóa khóa học này?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger" title="Xóa">
                                <i class="fas fa-trash"></i> Xóa
                            </button>
                        </form>
                    </div>
                 </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="text-center text-muted">Không có khóa học nào.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<!-- Phân trang -->
<div class="d-flex justify-content-center mt-4">
    {{ $courses->appends(request()->query())->onEachSide(1)->links('pagination::bootstrap-5') }}
</div>
@endsection