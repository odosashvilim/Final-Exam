@extends('layouts.front')

@section('content')
    <div class="container px-5 my-5" style="max-width: 800px;">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold mb-0">Edit Post</h2>
            <a href="{{ route('admin.posts.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i> Back
            </a>
        </div>

        <div class="card shadow-sm border-0">
            <div class="card-body p-4">

                <form action="{{ route('admin.posts.update', $post) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    @csrf
                    @method('PUT')

                    <div class="mb-4">
                        <label class="form-label">Current Image</label>

                        @if($post->image)
                            <div class="mb-2">
                                <img src="{{ asset('storage/'.$post->image) }}"
                                     style="width: 200px; border-radius: 10px;">
                            </div>
                        @endif

                        <input type="file"
                               name="image"
                               class="form-control @error('image') is-invalid @enderror">

                        @error('image')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Title</label>
                        <input type="text"
                               name="title"
                               value="{{ old('title', $post->title) }}"
                               class="form-control @error('title') is-invalid @enderror">
                        @error('title')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Content</label>
                        <textarea name="content"
                                  rows="6"
                                  class="form-control @error('content') is-invalid @enderror">{{ old('content', $post->content) }}</textarea>
                        @error('content')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>



                    <button class="btn btn-primary">
                        <i class="bi bi-save me-1"></i> Update
                    </button>
                </form>

            </div>
        </div>

    </div>
@endsection
