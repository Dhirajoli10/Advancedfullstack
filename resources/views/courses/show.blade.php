@extends('layouts.app')
@section('title', $course->name)

@section('content')
    <div class="mx-auto w-full max-w-4xl">
        <h1 class="mb-6 text-2xl font-bold text-gray-900">{{ $course->name }}</h1>

        <div class="rounded-lg border border-gray-200 bg-white p-5 shadow-sm sm:p-8">
            <dl class="grid grid-cols-1 gap-5 md:grid-cols-2">
                <div class="md:col-span-2">
                    <dt class="text-sm font-medium text-gray-500">Description</dt>
                    <dd class="mt-1 text-base font-semibold text-gray-900">{{ $course->description }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Duration</dt>
                    <dd class="mt-1 font-semibold text-gray-900">{{ $course->duration }} weeks</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Fee</dt>
                    <dd class="mt-1 font-semibold text-gray-900">{{ number_format($course->fee, 2) }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Difficulty</dt>
                    <dd class="mt-1 font-semibold text-gray-900">{{ $course->difficulty }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Status</dt>
                    <dd class="mt-1 font-semibold text-gray-900">{{ $course->is_active ? 'Active' : 'Inactive' }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Created</dt>
                    <dd class="mt-1 text-gray-700">{{ $course->created_at }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Updated</dt>
                    <dd class="mt-1 text-gray-700">{{ $course->updated_at }}</dd>
                </div>
            </dl>

            <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                @can('manage-course', $course)
                    <a href="{{ route('courses.edit', $course) }}"
                       class="rounded-md bg-blue-600 px-4 py-2.5 text-center font-medium text-white hover:bg-blue-700">Edit</a>
                @endcan
                <a href="{{ route('courses.index') }}"
                   class="rounded-md border border-gray-300 bg-white px-4 py-2.5 text-center font-medium text-gray-700 hover:bg-gray-50">Back</a>
            </div>
        </div>
    </div>
@endsection
