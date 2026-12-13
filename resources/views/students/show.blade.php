@extends('layouts.app')
@section('title', $student->name)

@section('content')
    <div class="mx-auto w-full max-w-4xl">
        <h1 class="mb-6 text-2xl font-bold text-gray-900">{{ $student->name }}</h1>

        <div class="rounded-lg border border-gray-200 bg-white p-5 shadow-sm sm:p-8">
            <dl class="grid grid-cols-1 gap-5 md:grid-cols-2">
                <div>
                    <dt class="text-sm font-medium text-gray-500">Email</dt>
                    <dd class="mt-1 font-semibold text-gray-900">{{ $student->email }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Phone</dt>
                    <dd class="mt-1 font-semibold text-gray-900">{{ $student->phone }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Address</dt>
                    <dd class="mt-1 font-semibold text-gray-900">{{ $student->address }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Date of birth</dt>
                    <dd class="mt-1 font-semibold text-gray-900">{{ $student->date_of_birth->format('d M Y') }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Created</dt>
                    <dd class="mt-1 text-gray-700">{{ $student->created_at }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Updated</dt>
                    <dd class="mt-1 text-gray-700">{{ $student->updated_at }}</dd>
                </div>
            </dl>

            <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                <a href="{{ route('students.edit', $student) }}"
                   class="rounded-md bg-blue-600 px-4 py-2.5 text-center font-medium text-white hover:bg-blue-700">Edit</a>
                <a href="{{ route('students.index') }}"
                   class="rounded-md border border-gray-300 bg-white px-4 py-2.5 text-center font-medium text-gray-700 hover:bg-gray-50">Back</a>
            </div>
        </div>
    </div>
@endsection
