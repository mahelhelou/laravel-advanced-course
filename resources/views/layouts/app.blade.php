<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ config('app.name', 'Laravel') }}</title>

    {{-- Tailwind CDN (dev fallback only) --}}
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-gray-50 text-gray-900 antialiased">
    <div class="flex min-h-screen flex-col">

        {{-- Header --}}
        <header class="border-b bg-white">
            <div class="mx-auto flex h-16 max-w-7xl items-center px-4">
                <a href="{{ url('/') }}" class="text-lg font-bold text-indigo-600">
                    {{ config('app.name', 'Laravel') }}
                </a>

                <nav class="ml-auto text-sm font-medium text-gray-600">
                    <a href="{{ route('posts.index') }}" class="hover:text-indigo-600">
                        Posts
                    </a>
                </nav>
            </div>
        </header>

        {{-- Main --}}
        <main class="flex-1">
            @yield('content')
        </main>

        {{-- Footer --}}
        <footer class="border-t bg-white">
            <div class="mx-auto max-w-7xl px-4 py-4 text-center text-xs text-gray-500">
                © {{ date('Y') }} {{ config('app.name', 'Laravel') }}
            </div>
        </footer>

    </div>
</body>
</html>
