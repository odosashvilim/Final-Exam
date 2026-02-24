@extends('layouts.front')

@push('banner')
    @include('front.components.banner')

@endpush
@section('content')
    @include('front.pages.home.components.feature')
    @include('front.pages.home.components.posts')
    @include('front.pages.home.components.description')
@endsection
