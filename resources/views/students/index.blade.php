@extends('layouts.app')

@section('title', 'Students')

@section('content')

<h1>Students</h1>

<a href="{{ route('students.create') }}">
    + Add Student
</a>

<table border="1" cellpadding="10">
    <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Date of Birth</th>
        </tr>
    </thead>

    <tbody>
        @forelse ($students as $student)
            <tr>
                <td>{{ $student->id }}</td>
                <td>{{ $student->name }}</td>
                <td>{{ $student->email }}</td>
                <td>{{ $student->phone }}</td>
                <td>{{ $student->date_of_birth }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="5">No students yet.</td>
            </tr>
        @endforelse
    </tbody>
</table>

@endsection