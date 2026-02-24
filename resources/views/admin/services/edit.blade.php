@extends('layouts.admin')
@section('title','Edit Service')

@section('content')
    <form method="POST" action="{{ route('admin.services.update',$service) }}" class="bg-white p-3 border">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Title</label>
            <input name="title" class="form-control" value="{{ old('title', $service->title) }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control" rows="4">{{ old('description', $service->description) }}</textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Icon</label>
            <input name="icon" class="form-control" value="{{ old('icon', $service->icon) }}">
        </div>

        <button class="btn btn-primary">Update</button>
        <a href="{{ route('admin.services.index') }}" class="btn btn-secondary">Back</a>
    </form>
@endsection
