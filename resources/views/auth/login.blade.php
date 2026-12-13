@extends('layouts.app')
@section('title', 'Log in')

@section('content')
    <div class="mx-auto w-full max-w-md rounded-lg border border-gray-200 bg-white p-5 shadow-sm sm:p-8">
        <h1 class="mb-6 text-2xl font-bold text-gray-900">Log in</h1>

        <form action="{{ route('login.store') }}" method="POST" class="flex flex-col gap-5">
            @csrf

            <div>
                <label for="email" class="mb-2 block text-sm font-medium text-gray-700">Email</label>
                <input id="email" type="email" name="email"
                       class="w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-gray-900 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/30 focus:outline-none"
                       value="{{ old('email') }}" required autofocus>
                @error('email') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="password" class="mb-2 block text-sm font-medium text-gray-700">Password</label>
                <input id="password" type="password" name="password"
                       class="w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-gray-900 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/30 focus:outline-none" required>
                @error('password') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <button type="submit"
                    class="cursor-pointer rounded-md bg-blue-600 px-4 py-2.5 font-medium text-white hover:bg-blue-700">
                Log in
            </button>
        </form>

        <p class="mt-5 text-center text-sm text-gray-600">
            Need an account?
            <a class="font-medium text-blue-600 hover:text-blue-700" href="{{ route('register') }}">Register</a>
        </p>
    </div>
@endsection
