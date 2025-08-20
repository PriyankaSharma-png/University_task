<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased">
    <div class="min-h-screen bg-gray-100 flex">

        <!-- Sidebar -->
        <aside class="w-64 bg-white shadow-md">
            <div class="p-4 text-lg font-bold border-b">
                @if(Auth::user()->role === 'superadmin') Super Admin Panel
                @else University Admin Panel
                @endif
            </div>
            <nav class="p-4 space-y-2">
                <a href="{{ route('dashboard') }}" class="block py-2 px-3 rounded hover:bg-gray-200">Dashboard</a>
                @if(Auth::user()->role === 'superadmin')
                <a href="{{ route('universities.index') }}" class="block py-2 px-3 rounded hover:bg-gray-200">Universities</a>
                @endif
                <a href="{{ route('departments.index') }}" class="block py-2 px-3 rounded hover:bg-gray-200">Departments</a>
                <a href="{{ route('courses.index') }}" class="block py-2 px-3 rounded hover:bg-gray-200">Courses</a>
                <a href="{{ route('users.index') }}" class="block py-2 px-3 rounded hover:bg-gray-200">Users</a>
            </nav>
        </aside>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col">
            <!-- Top Navigation -->
            @include('layouts.navigation')

            <!-- Page Heading -->
            @isset($header)
                <header class="bg-white shadow">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <!-- Page Content -->
            <main class="p-6">
                {{ $slot }}
            </main>
        </div>
    </div>
</body>
</html>
