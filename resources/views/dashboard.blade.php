@extends('layouts.master')
@section('title', 'Dashboard')
@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-4 border-bottom">
    <h1><i class="fas fa-chart-line"></i> Tổng quan</h1>
</div>

<div class="row g-4 mb-5">
    <div class="col-md-3">
        <div class="card text-white bg-primary shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title text-uppercase fw-bold">Tổng khóa học</h6>
                        <h2 class="mb-0">{{ $totalCourses }}</h2>
                    </div>
                    <i class="fas fa-book fa-3x opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-success shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title text-uppercase fw-bold">Tổng học viên</h6>
                        <h2 class="mb-0">{{ $totalStudents }}</h2>
                    </div>
                    <i class="fas fa-users fa-3x opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-warning shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title text-uppercase fw-bold">Doanh thu</h6>
                        <h2 class="mb-0">{{ number_format($totalRevenue, 0, ',', '.') }} đ</h2>
                    </div>
                    <i class="fas fa-money-bill-wave fa-3x opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-info shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title text-uppercase fw-bold">Khóa nhiều học viên nhất</h6>
                        <h6 class="mb-0">{{ $mostEnrolledCourse?->title ?? 'Chưa có' }}</h6>
                        <small>{{ $mostEnrolledCourse?->students_count ?? 0 }} học viên</small>
                    </div>
                    <i class="fas fa-crown fa-3x opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-6 mb-4">
        <div class="card shadow-sm">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0"><i class="fas fa-clock me-2"></i> 5 khóa học mới nhất</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Khóa học</th>
                                <th>Giá</th>
                                <th>Học viên</th>
                                <th>Ngày tạo</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($latestCourses as $course)
                            <tr>
                                <td><strong>{{ Str::limit($course->title, 40) }}</strong></td>
                                <td>{{ number_format($course->price, 0, ',', '.') }} đ</td>
                                <td>{{ $course->students_count }}</td>
                                <td>{{ $course->created_at->format('d/m/Y') }}</td>
                            </tr>
                            @empty
                            <tr><td colspan="4" class="text-center text-muted">Chưa có khóa học nào</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-6 mb-4">
        <div class="card shadow-sm">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0"><i class="fas fa-chart-bar me-2"></i> Thống kê theo khóa học</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive" style="max-height: 420px; overflow-y: auto;">
                    <table class="table table-sm table-hover mb-0">
                        <thead class="table-light sticky-top">
                            <tr>
                                <th>#</th>
                                <th>Khóa học</th>
                                <th>Số học viên</th>
                                <th>Doanh thu</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($courseStats as $index => $course)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ Str::limit($course->title, 45) }}</td>
                                <td>{{ $course->students_count }}</td>
                                <td>{{ number_format($course->revenue, 0, ',', '.') }} đ</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection