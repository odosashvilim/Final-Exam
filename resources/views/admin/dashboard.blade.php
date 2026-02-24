@extends('layouts.admin')

@section('title', 'Admin Dashboard')

@section('content')
    <div class="bg-white p-3 border rounded">
        <h5 class="mb-2">Welcome!</h5>
        <p class="mb-3">Choose what you want to manage:</p>

        <a class="btn btn-primary" href="{{ route('admin.services.index') }}">
            Manage Services
        </a>

        <a class="btn btn-primary" href="{{ route('admin.posts.index') }}">
            Manage Posts
        </a>

        <a class="btn btn-outline-secondary ms-2" href="{{ url('/') }}">
            Go to Site
        </a>
    </div>
@endsection
