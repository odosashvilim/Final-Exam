@extends('layouts.admin')
@section('title','Create Service')

@section('content')
    <form method="POST" action="{{ route('admin.services.store') }}" class="bg-white p-3 border">
        @csrf

        <div class="mb-3">
            <label class="form-label">Title</label>
            <input name="title" class="form-control" value="{{ old('title') }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control" rows="4">{{ old('description') }}</textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Icon</label>
            <input name="icon" class="form-control" placeholder="bi bi-lightning" value="{{ old('icon') }}">
        </div>

        <button class="btn btn-success">Save</button>
        <a href="{{ route('admin.services.index') }}" class="btn btn-secondary">Back</a>
    </form>
@endsection
