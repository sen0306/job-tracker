@props(['title' => 'Job Tracker'])

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }}</title>
    {{-- Runs before first paint so dark mode never flashes white --}}
    <script>
        document.documentElement.classList.toggle('dark', localStorage.theme === 'dark' || (!('theme' in localStorage) && matchMedia('(prefers-color-scheme: dark)').matches));
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 text-gray-800 dark:bg-gray-900 dark:text-gray-100 min-h-screen">
    <nav class="bg-white dark:bg-gray-800 shadow px-6 py-4 mb-8 flex items-center justify-between">
        <a href="{{ route('applications.index') }}" class="font-bold text-lg">Job Tracker</a>
        <button type="button" aria-label="Toggle dark mode"
                class="rounded px-2 py-1 hover:bg-gray-100 dark:hover:bg-gray-700 cursor-pointer"
                onclick="localStorage.theme = document.documentElement.classList.toggle('dark') ? 'dark' : 'light'">
            <span class="dark:hidden">🌙</span>
            <span class="hidden dark:inline">☀️</span>
        </button>
    </nav>

    <main class="max-w-3xl mx-auto px-6">
        @if (session('success'))
            <div class="bg-green-100 text-green-800 dark:bg-green-900/40 dark:text-green-300 px-4 py-3 rounded mb-4">{{ session('success') }}</div>
        @endif
        {{ $slot }}
    </main>
</body>
</html>
