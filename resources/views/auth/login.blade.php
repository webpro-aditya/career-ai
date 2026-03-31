<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sign In — CareerAI</title>

    <link rel="preconnect" href="https://api.fontshare.com">
    <link href="https://api.fontshare.com/v2/css?f[]=cabinet-grotesk@700,800&f[]=satoshi@400,500&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-dvh bg-zinc-50 dark:bg-zinc-950 font-['Satoshi',sans-serif] text-zinc-900 dark:text-zinc-100 antialiased">

    <div class="min-h-dvh flex flex-col lg:flex-row">

        {{-- ── Left panel: Branding (desktop only) ─────────────────────── --}}
        <div class="hidden lg:flex lg:w-[45%] xl:w-[40%] flex-col justify-between p-12 bg-zinc-900 dark:bg-zinc-950 relative overflow-hidden">

            {{-- Subtle background texture --}}
            <div class="absolute inset-0 opacity-[0.03]"
                 style="background-image: repeating-linear-gradient(45deg, #fff 0, #fff 1px, transparent 0, transparent 50%); background-size: 20px 20px;"></div>

            {{-- Logo --}}
            <div class="relative flex items-center gap-2.5">
                <svg width="32" height="32" viewBox="0 0 32 32" fill="none" aria-label="CareerAI logo" class="text-teal-400">
                    <rect x="2" y="8" width="20" height="16" rx="2" stroke="currentColor" stroke-width="1.75"/>
                    <path d="M8 16h8M8 12h4M8 20h6" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                    <circle cx="26" cy="10" r="5" fill="currentColor"/>
                    <path d="M24 10l1.5 1.5L28 8.5" stroke="#0f2628" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                <span class="font-['Cabinet_Grotesk',sans-serif] font-bold text-xl text-white tracking-tight">
                    CareerAI
                </span>
            </div>

            {{-- Feature highlights --}}
            <div class="relative space-y-8">
                <div>
                    <h2 class="font-['Cabinet_Grotesk',sans-serif] font-bold text-3xl text-white leading-tight">
                        Your resume,<br>scored in seconds.
                    </h2>
                    <p class="mt-3 text-sm text-zinc-400 leading-relaxed max-w-xs">
                        AI-powered analysis that tells you exactly what recruiters and ATS systems look for — and what to fix.
                    </p>
                </div>

                <ul class="space-y-4">
                    @foreach([
                        ['icon' => 'M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z', 'text' => 'Resume score with section-by-section feedback'],
                        ['icon' => 'M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z', 'text' => 'Job description matching with gap analysis'],
                        ['icon' => 'M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z', 'text' => 'Tailored cover letter in one click'],
                    ] as $item)
                        <li class="flex items-start gap-3">
                            <div class="shrink-0 mt-0.5 w-5 h-5 text-teal-400">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75">
                                    <path d="{{ $item['icon'] }}" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </div>
                            <span class="text-sm text-zinc-300">{{ $item['text'] }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>

            {{-- Footer note --}}
            <p class="relative text-xs text-zinc-600">
                Free to start · 3 reviews included
            </p>
        </div>

        {{-- ── Right panel: Login form ──────────────────────────────────── --}}
        <div class="flex-1 flex flex-col items-center justify-center px-6 py-12 sm:px-10">

            {{-- Mobile logo --}}
            <div class="lg:hidden flex items-center gap-2 mb-10">
                <svg width="28" height="28" viewBox="0 0 32 32" fill="none" class="text-teal-600 dark:text-teal-400">
                    <rect x="2" y="8" width="20" height="16" rx="2" stroke="currentColor" stroke-width="1.75"/>
                    <path d="M8 16h8M8 12h4M8 20h6" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                    <circle cx="26" cy="10" r="5" fill="currentColor"/>
                    <path d="M24 10l1.5 1.5L28 8.5" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                <span class="font-['Cabinet_Grotesk',sans-serif] font-bold text-xl tracking-tight">CareerAI</span>
            </div>

            <div class="w-full max-w-sm">

                {{-- Heading --}}
                <div class="mb-8">
                    <h1 class="font-['Cabinet_Grotesk',sans-serif] font-bold text-2xl text-zinc-900 dark:text-zinc-50">
                        Welcome back
                    </h1>
                    <p class="mt-1 text-sm text-zinc-500 dark:text-zinc-400">
                        Sign in to your CareerAI account
                    </p>
                </div>

                {{-- Session status --}}
                @if(session('status'))
                    <div class="mb-5 flex items-center gap-2.5 px-4 py-3 rounded-xl bg-emerald-50 dark:bg-emerald-900/20 border border-emerald-200 dark:border-emerald-800 text-sm text-emerald-700 dark:text-emerald-300">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="shrink-0"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22,4 12,14.01 9,11.01"/></svg>
                        {{ session('status') }}
                    </div>
                @endif

                {{-- Form --}}
                <form method="POST" action="{{ route('login') }}" class="space-y-5">
                    @csrf

                    {{-- Email --}}
                    <div class="space-y-1.5">
                        <label for="email" class="block text-sm font-medium text-zinc-700 dark:text-zinc-300">
                            Email address
                        </label>
                        <input
                            id="email"
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            required
                            autofocus
                            autocomplete="username"
                            placeholder="you@example.com"
                            class="w-full px-3.5 py-2.5 text-sm rounded-lg
                                   bg-white dark:bg-zinc-900
                                   border border-zinc-200 dark:border-zinc-700
                                   text-zinc-900 dark:text-zinc-100
                                   placeholder:text-zinc-400 dark:placeholder:text-zinc-600
                                   focus:outline-none focus:ring-2 focus:ring-teal-500/40 focus:border-teal-500 dark:focus:border-teal-500
                                   transition-colors
                                   @error('email') border-red-400 dark:border-red-500 @enderror"
                        >
                        @error('email')
                            <p class="flex items-center gap-1.5 text-xs text-red-600 dark:text-red-400">
                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="shrink-0"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    {{-- Password --}}
                    <div class="space-y-1.5" x-data="{ show: false }">
                        <div class="flex items-center justify-between">
                            <label for="password" class="block text-sm font-medium text-zinc-700 dark:text-zinc-300">
                                Password
                            </label>
                            @if (Route::has('password.request'))
                                <a href="{{ route('password.request') }}"
                                   class="text-xs text-teal-600 dark:text-teal-400 hover:text-teal-800 dark:hover:text-teal-300 transition-colors">
                                    Forgot password?
                                </a>
                            @endif
                        </div>
                        <div class="relative">
                            <input
                                id="password"
                                :type="show ? 'text' : 'password'"
                                name="password"
                                required
                                autocomplete="current-password"
                                placeholder="••••••••"
                                class="w-full px-3.5 py-2.5 pr-10 text-sm rounded-lg
                                       bg-white dark:bg-zinc-900
                                       border border-zinc-200 dark:border-zinc-700
                                       text-zinc-900 dark:text-zinc-100
                                       placeholder:text-zinc-400 dark:placeholder:text-zinc-600
                                       focus:outline-none focus:ring-2 focus:ring-teal-500/40 focus:border-teal-500 dark:focus:border-teal-500
                                       transition-colors
                                       @error('password') border-red-400 dark:border-red-500 @enderror"
                            >
                            {{-- Toggle password visibility --}}
                            <button
                                type="button"
                                @click="show = !show"
                                class="absolute right-3 top-1/2 -translate-y-1/2 text-zinc-400 hover:text-zinc-600 dark:hover:text-zinc-300 transition-colors"
                                :aria-label="show ? 'Hide password' : 'Show password'"
                            >
                                <template x-if="!show">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                                </template>
                                <template x-if="show">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/></svg>
                                </template>
                            </button>
                        </div>
                        @error('password')
                            <p class="flex items-center gap-1.5 text-xs text-red-600 dark:text-red-400">
                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="shrink-0"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    {{-- Remember me --}}
                    <div class="flex items-center gap-2.5">
                        <input
                            id="remember_me"
                            type="checkbox"
                            name="remember"
                            class="w-4 h-4 rounded border-zinc-300 dark:border-zinc-600
                                   bg-white dark:bg-zinc-900
                                   text-teal-600 focus:ring-teal-500/40
                                   transition-colors cursor-pointer"
                        >
                        <label for="remember_me" class="text-sm text-zinc-600 dark:text-zinc-400 cursor-pointer select-none">
                            Keep me signed in
                        </label>
                    </div>

                    {{-- Submit --}}
                    <button
                        type="submit"
                        class="w-full flex items-center justify-center gap-2 px-5 py-2.5
                               bg-teal-600 hover:bg-teal-700 active:bg-teal-800
                               text-white text-sm font-medium rounded-lg
                               transition-colors focus:outline-none focus:ring-2 focus:ring-teal-500/50 focus:ring-offset-2 dark:focus:ring-offset-zinc-950"
                    >
                        Sign in
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12,5 19,12 12,19"/></svg>
                    </button>

                </form>

                {{-- Register link --}}
                <p class="mt-6 text-center text-sm text-zinc-500 dark:text-zinc-400">
                    Don't have an account?
                    <a href="{{ route('register') }}"
                       class="font-medium text-teal-600 dark:text-teal-400 hover:text-teal-800 dark:hover:text-teal-300 transition-colors">
                        Create one free
                    </a>
                </p>

            </div>
        </div>
    </div>

</body>
</html>
