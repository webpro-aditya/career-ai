<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'CareerAI' }} — CareerAI</title>

    <link rel="preconnect" href="https://api.fontshare.com">
    <link href="https://api.fontshare.com/v2/css?f[]=cabinet-grotesk@400,500,700,800&f[]=satoshi@400,500,700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="h-full bg-zinc-50 dark:bg-zinc-950 font-['Satoshi',sans-serif] text-zinc-900 dark:text-zinc-100 antialiased">

    <nav class="sticky top-0 z-40 border-b border-zinc-200 dark:border-zinc-800 bg-white/80 dark:bg-zinc-900/80 backdrop-blur-md">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex items-center justify-between h-14">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-2 font-['Cabinet_Grotesk',sans-serif] font-bold text-lg tracking-tight">
                <svg width="28" height="28" viewBox="0 0 32 32" fill="none" aria-label="CareerAI logo">
                    <rect x="2" y="8" width="20" height="16" rx="2" stroke="currentColor" stroke-width="2"/>
                    <path d="M8 16h8M8 12h4M8 20h6" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                    <circle cx="26" cy="10" r="5" fill="currentColor" class="text-teal-600 dark:text-teal-400"/>
                    <path d="M24 10l1.5 1.5L28 8.5" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                CareerAI
            </a>

            <div class="flex items-center gap-3">
                <span class="text-xs font-medium px-2 py-1 rounded-full bg-teal-50 dark:bg-teal-900/30 text-teal-700 dark:text-teal-300 border border-teal-200 dark:border-teal-800">
                    {{ auth()->user()->review_credits }} credits
                </span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="text-sm text-zinc-500 hover:text-zinc-900 dark:hover:text-white transition-colors">
                        Sign out
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        @if(session('success'))
            <div class="mb-6 flex items-center gap-3 px-4 py-3 rounded-xl bg-emerald-50 dark:bg-emerald-900/20 border border-emerald-200 dark:border-emerald-800 text-emerald-800 dark:text-emerald-300 text-sm">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="shrink-0"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22,4 12,14.01 9,11.01"/></svg>
                {{ session('success') }}
            </div>
        @endif

        {{ $slot }}
    </main>

    @stack('scripts')
    @livewireScripts
</body>
</html>
