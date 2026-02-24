@extends('layouts.front')

@section('content')
    <div class="container px-5 my-5">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold mb-0">Posts</h2>
            <a href="{{ route('admin.posts.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-lg me-1"></i> Add Post
            </a>
        </div>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="row g-4">
            @forelse($posts as $post)
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 shadow-sm border-0">
                        <div class="card-body">
                            <div class="d-flex align-items-start justify-content-between">
                                <div>
                                    <h5 class="card-title mb-1">{{ $post->title }}</h5>
                                    <small class="text-muted">
                                        <i class="bi bi-calendar3 me-1"></i>{{ $post->created_at?->format('M d, Y') }}
                                    </small>
                                </div>

                            </div>

                            <p class="card-text text-muted mt-3">
                                {{ \Illuminate\Support\Str::limit($post->content, 120) }}
                            </p>
                        </div>

                        <div class="card-footer bg-white border-0 pt-0 pb-3">
                            <div class="d-flex gap-2">

                                <a href="{{ route('admin.posts.edit', $post) }}" class="btn btn-outline-warning btn-sm w-100">
                                    Edit
                                </a>

                                <form action="{{ route('admin.posts.destroy', $post) }}" method="POST" class="w-100"
                                      onsubmit="return confirm('Delete this post?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-outline-danger btn-sm w-100">Delete</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="alert alert-secondary mb-0">
                        No posts yet. Click <b>Add Post</b> to create one.
                    </div>
                </div>
            @endforelse
        </div>

        <div class="mt-4">
            {{ $posts->links() }}
        </div>

    </div>
@endsection
