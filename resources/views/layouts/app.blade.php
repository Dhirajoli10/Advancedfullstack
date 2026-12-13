<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Training Institute')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-gray-50 font-sans text-gray-900">
    <div class="flex min-h-screen flex-col">
        <nav class="bg-gray-900 text-white">
            <div class="mx-auto flex w-full max-w-7xl flex-col gap-3 px-4 py-4 sm:px-6 md:flex-row md:items-center md:justify-between lg:px-8">
                <a class="text-lg font-semibold text-white" href="{{ route('home') }}">
                    Training Institute
                </a>

                <div class="flex flex-col gap-2 sm:flex-row sm:flex-wrap sm:items-center">
                    @guest
                        <a class="rounded-md px-3 py-2 text-sm font-medium text-gray-200 hover:bg-gray-800 hover:text-white {{ request()->routeIs('register') ? 'bg-gray-800 text-white' : '' }}"
                           href="{{ route('register') }}">Register</a>
                        <a class="rounded-md px-3 py-2 text-sm font-medium text-gray-200 hover:bg-gray-800 hover:text-white {{ request()->routeIs('login') ? 'bg-gray-800 text-white' : '' }}"
                           href="{{ route('login') }}">Login</a>
                    @endguest

                    @auth
                        <a class="rounded-md px-3 py-2 text-sm font-medium text-gray-200 hover:bg-gray-800 hover:text-white {{ request()->routeIs('courses.*') ? 'bg-gray-800 text-white' : '' }}"
                           href="{{ route('courses.index') }}">Courses</a>
                        <a class="rounded-md px-3 py-2 text-sm font-medium text-gray-200 hover:bg-gray-800 hover:text-white {{ request()->routeIs('students.*') ? 'bg-gray-800 text-white' : '' }}"
                           href="{{ route('students.index') }}">Students</a>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button class="cursor-pointer rounded-md px-3 py-2 text-sm font-medium text-gray-200 hover:bg-gray-800 hover:text-white"
                                    type="submit">Log Out</button>
                        </form>
                    @endauth
                </div>
            </div>
        </nav>

        <main class="mx-auto w-full max-w-7xl flex-1 px-4 py-6 sm:px-6 sm:py-8 lg:px-8">
            @if (session('success'))
                <div class="mb-6 rounded-md border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
                    {{ session('success') }}
                </div>
            @endif

            @yield('content')
        </main>

        <footer class="border-t border-gray-200 bg-white">
            <div class="mx-auto w-full max-w-7xl px-4 py-5 text-center text-sm text-gray-500 sm:px-6 lg:px-8">
                Training Institute Management System
            </div>
        </footer>
    </div>

    @stack('scripts')

</body>
</html>