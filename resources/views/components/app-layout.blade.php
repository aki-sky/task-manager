<!DOCTYPE html>
<<<<<<< HEAD
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'タスク管理アプリ' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 min-h-screen">
    <x-navigation />
    
    <main class="container mx-auto px-4 py-8 max-w-4xl">
        {{-- 成功メッセージ --}}
        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
                {{ session('success') }}
            </div>
        @endif
        
        {{-- エラーメッセージ --}}
        @if(session('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
                {{ session('error') }}
            </div>
        @endif
        
        {{ $slot }}
    </main>
</body>
=======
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

<body class="font-sans antialiased bg-white">
    <!-- Page Heading -->
    @isset($header)
        <header class="bg-white border-b border-[#f7f6f6] relative">
            <div class="flex items-center justify-between h-16 px-4 sm:px-6 lg:px-8">
                <div class="w-24 flex justify-start">
                    <!-- 左側のスペース（ボタン幅に合わせて固定） -->
                </div>
                <div class="absolute left-1/2 transform -translate-x-1/2">
                    <a class="text-2xl font-serif text-amber-900 hover:text-amber-800" href="/">
                        FashionablyLate
                    </a>
                </div>
                <div class="w-24 flex justify-end">
                    {{ $header }}
                </div>
            </div>
        </header>
    @endisset

    <!-- Page Content -->
    <main>
        {{ $slot }}
    </main>
    @stack('scripts')
</body>

>>>>>>> 12db387 (Initial commit)
</html>
