@props(['title', 'description', 'price', 'status', 'image' => null])

<div class="card mb-3">
    <img src="{{ $image ? asset('storage/'.$image) : 'https://placehold.co/300x150' }}" class="card-img-top" alt="{{ $title }}">
    <div class="card-body">
        <h5 class="card-title">{{ $title }}</h5>
        <p class="card-text">{{ Str::limit($description, 100) }}</p>
        <x-badge-status :status="$status" />
        <p class="mt-2 fw-bold">{{ number_format($price) }} đ</p>
    </div>
</div>