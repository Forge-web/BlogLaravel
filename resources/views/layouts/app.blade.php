<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <title>@yield('title', 'Блог')</title>
    
</head>

<body class="min-h-screen bg-gray-950 text-gray-100 antialiased">
    <header class="border-b border-white/10 bg-gray-900/60 backdrop-blur">
        <div class="mx-auto max-w-6xl px-4 py-4 flex items-center justify-between">
            <a href="{{ route('index') }}" class="text-lg font-semibold tracking-wide">
                Мой Блог
            </a>

            <nav class="flex items-center gap-6 text-sm text-gray-300">
                <a href="{{ route('blog.index') }}" class="hover:text-white transition">
                    Посты
                </a>
            </nav>
        </div>
    </header>
    <main class="mx-auto max-w-6xl px-4 py-10">
        @yield('content')
    </main>
</body>

</html>
