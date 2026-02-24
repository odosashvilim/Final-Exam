@extends('layouts.admin')

@section('title','Services')

@section('content')
    <a href="{{ route('admin.services.create') }}" class="btn btn-primary mb-3">+ Add Service</a>

    <table class="table table-bordered bg-white">
        <thead>
        <tr>
            <th>ID</th>
            <th>Title</th>
            <th>Icon</th>
            <th>Actions</th>
        </tr>
        </thead>
        <tbody>
        @forelse($services as $service)
            <tr>
                <td>{{ $service->id }}</td>
                <td>{{ $service->title }}</td>
                <td>{{ $service->icon }}</td>
                <td>
                    <a class="btn btn-sm btn-warning" href="{{ route('admin.services.edit',$service) }}">Edit</a>
                </td>
            </tr>
        @empty
            <tr><td colspan="4" class="text-center">No services yet</td></tr>
        @endforelse
        </tbody>
    </table>
@endsection
