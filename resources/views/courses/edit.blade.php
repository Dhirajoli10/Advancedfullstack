@extends('layouts.app')
@section('title', 'Edit Course')

@section('content')
    <div class="mx-auto w-full max-w-3xl rounded-lg border border-gray-200 bg-white p-5 shadow-sm sm:p-8">
        <h1 class="mb-6 text-2xl font-bold text-gray-900">Edit Course</h1>
        <form action="{{ route('courses.update', $course) }}" method="POST">
            @method('PUT')
            @include('courses._form')
        </form>
    </div>
@endsection
