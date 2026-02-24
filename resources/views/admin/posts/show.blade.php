@extends('layouts.front')

@section('content')
    <div class="container px-5 my-5" style="max-width: 900px;">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="fw-bold mb-1">{{ $post->title }}</h2>
                <small class="text-muted">
                    <i class="bi bi-calendar3 me-1"></i>{{ $post->created_at?->format('M d, Y') }}
                </small>
            </div>

            <div class="d-flex gap-2">
                <a href="{{ route('admin.posts.edit', $post) }}" class="btn btn-outline-warning btn-sm">Edit</a>
                <a href="{{ route('admin.posts.index') }}" class="btn btn-outline-secondary btn-sm">Back</a>
            </div>
        </div>



    </div>
@endsection
