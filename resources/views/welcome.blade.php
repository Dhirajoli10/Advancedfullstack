@extends('layouts.app')

@section('title', 'Students')

@section('content')
    <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Students</h1>
            <p class="mt-1 text-sm text-gray-600">Manage the students registered in the institute.</p>
        </div>
        <a href="{{ route('students.create') }}"
           class="rounded-md bg-blue-600 px-4 py-2.5 text-center text-sm font-medium text-white hover:bg-blue-700">+ Add Student</a>
    </div>

    <div class="mt-6 overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[700px]">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-gray-600">#</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-gray-600">Name</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-gray-600">Email</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-gray-600">Phone</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-gray-600">Date of birth</th>
                        <th class="px-4 py-3 text-right text-xs font-semibold uppercase text-gray-600">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                @forelse ($students as $student)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3 text-sm text-gray-700">{{ $student->id }}</td>
                        <td class="px-4 py-3 text-sm font-medium whitespace-nowrap text-gray-900">{{ $student->name }}</td>
                        <td class="px-4 py-3 text-sm whitespace-nowrap text-gray-700">{{ $student->email }}</td>
                        <td class="px-4 py-3 text-sm whitespace-nowrap text-gray-700">{{ $student->phone }}</td>
                        <td class="px-4 py-3 text-sm whitespace-nowrap text-gray-700">{{ $student->date_of_birth->format('d M Y') }}</td>
                        <td class="px-4 py-3 text-right whitespace-nowrap">
                            <a href="{{ route('students.show', $student) }}"
                               class="rounded-md border border-gray-300 px-3 py-1.5 text-sm font-medium text-gray-700 hover:bg-gray-100">View</a>
                            <a href="{{ route('students.edit', $student) }}"
                               class="ml-1 rounded-md bg-blue-600 px-3 py-1.5 text-sm font-medium text-white hover:bg-blue-700">Edit</a>
                            <form action="{{ route('students.destroy', $student) }}" method="POST" class="ml-1 inline"
                                  onsubmit="return confirm('Delete this student?');">
                                @csrf
                                @method('DELETE')
                                <button class="cursor-pointer rounded-md bg-red-600 px-3 py-1.5 text-sm font-medium text-white hover:bg-red-700">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-8 text-center text-sm text-gray-500">No students yet.</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4">{{ $students->links() }}</div>
@endsection