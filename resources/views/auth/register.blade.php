<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Create Account — CareerAI</title>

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

            {{-- What you get --}}
            <div class="relative space-y-8">
                <div>
                    <h2 class="font-['Cabinet_Grotesk',sans-serif] font-bold text-3xl text-white leading-tight">
                        Start for free.<br>Land faster.
                    </h2>
                    <p class="mt-3 text-sm text-zinc-400 leading-relaxed max-w-xs">
                        Create your account and get 3 free resume reviews — no credit card needed.
                    </p>
                </div>

                {{-- Steps --}}
                <ol class="space-y-5">
                    @foreach([
                        ['step' => '01', 'title' => 'Upload your resume', 'desc' => 'PDF or DOCX, up to 5MB'],
                        ['step' => '02', 'title' => 'Get your AI score', 'desc' => 'Section-by-section feedback in under 30 seconds'],
                        ['step' => '03', 'title' => 'Match to any job', 'desc' => 'Paste a JD and get a tailored cover letter'],
                    ] as $item)
                        <li class="flex items-start gap-4">
                            <span class="shrink-0 w-7 h-7 rounded-full border border-teal-500/40 flex items-center justify-center text-[10px] font-bold text-teal-400 font-['Cabinet_Grotesk',sans-serif]">
                                {{ $item['step'] }}
                            </span>
                            <div>
                                <p class="text-sm font-medium text-zinc-200">{{ $item['title'] }}</p>
                                <p class="text-xs text-zinc-500 mt-0.5">{{ $item['desc'] }}</p>
                            </div>
                        </li>
                    @endforeach
                </ol>
            </div>

            {{-- Footer --}}
            <p class="relative text-xs text-zinc-600">
                3 free reviews included · No credit card required
            </p>
        </div>

        {{-- ── Right panel: Register form ───────────────────────────────── --}}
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
                        Create your account
                    </h1>
                    <p class="mt-1 text-sm text-zinc-500 dark:text-zinc-400">
                        Free to start · 3 resume reviews included
                    </p>
                </div>

                {{-- Form --}}
                <form
                    method="POST"
                    action="{{ route('register') }}"
                    x-data="{ showPass: false, showConfirm: false }"
                    class="space-y-5"
                >
                    @csrf

                    {{-- Name --}}
                    <div class="space-y-1.5">
                        <label for="name" class="block text-sm font-medium text-zinc-700 dark:text-zinc-300">
                            Full name
                        </label>
                        <input
                            id="name"
                            type="text"
                            name="name"
                            value="{{ old('name') }}"
                            required
                            autofocus
                            autocomplete="name"
                            placeholder="Aditya Dandotia"
                            class="w-full px-3.5 py-2.5 text-sm rounded-lg
                                   bg-white dark:bg-zinc-900
                                   border border-zinc-200 dark:border-zinc-700
                                   text-zinc-900 dark:text-zinc-100
                                   placeholder:text-zinc-400 dark:placeholder:text-zinc-600
                                   focus:outline-none focus:ring-2 focus:ring-teal-500/40 focus:border-teal-500
                                   transition-colors
                                   @error('name') border-red-400 dark:border-red-500 @enderror"
                        >
                        @error('name')
                            <p class="flex items-center gap-1.5 text-xs text-red-600 dark:text-red-400">
                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="shrink-0"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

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
                            autocomplete="username"
                            placeholder="you@example.com"
                            class="w-full px-3.5 py-2.5 text-sm rounded-lg
                                   bg-white dark:bg-zinc-900
                                   border border-zinc-200 dark:border-zinc-700
                                   text-zinc-900 dark:text-zinc-100
                                   placeholder:text-zinc-400 dark:placeholder:text-zinc-600
                                   focus:outline-none focus:ring-2 focus:ring-teal-500/40 focus:border-teal-500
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
                    <div class="space-y-1.5">
                        <label for="password" class="block text-sm font-medium text-zinc-700 dark:text-zinc-300">
                            Password
                        </label>
                        <div class="relative">
                            <input
                                id="password"
                                :type="showPass ? 'text' : 'password'"
                                name="password"
                                required
                                autocomplete="new-password"
                                placeholder="Min. 8 characters"
                                class="w-full px-3.5 py-2.5 pr-10 text-sm rounded-lg
                                       bg-white dark:bg-zinc-900
                                       border border-zinc-200 dark:border-zinc-700
                                       text-zinc-900 dark:text-zinc-100
                                       placeholder:text-zinc-400 dark:placeholder:text-zinc-600
                                       focus:outline-none focus:ring-2 focus:ring-teal-500/40 focus:border-teal-500
                                       transition-colors
                                       @error('password') border-red-400 dark:border-red-500 @enderror"
                            >
                            <button
                                type="button"
                                @click="showPass = !showPass"
                                :aria-label="showPass ? 'Hide password' : 'Show password'"
                                class="absolute right-3 top-1/2 -translate-y-1/2 text-zinc-400 hover:text-zinc-600 dark:hover:text-zinc-300 transition-colors"
                            >
                                <template x-if="!showPass">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                                </template>
                                <template x-if="showPass">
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

                    {{-- Confirm Password --}}
                    <div class="space-y-1.5">
                        <label for="password_confirmation" class="block text-sm font-medium text-zinc-700 dark:text-zinc-300">
                            Confirm password
                        </label>
                        <div class="relative">
                            <input
                                id="password_confirmation"
                                :type="showConfirm ? 'text' : 'password'"
                                name="password_confirmation"
                                required
                                autocomplete="new-password"
                                placeholder="Re-enter your password"
                                class="w-full px-3.5 py-2.5 pr-10 text-sm rounded-lg
                                       bg-white dark:bg-zinc-900
                                       border border-zinc-200 dark:border-zinc-700
                                       text-zinc-900 dark:text-zinc-100
                                       placeholder:text-zinc-400 dark:placeholder:text-zinc-600
                                       focus:outline-none focus:ring-2 focus:ring-teal-500/40 focus:border-teal-500
                                       transition-colors
                                       @error('password_confirmation') border-red-400 dark:border-red-500 @enderror"
                            >
                            <button
                                type="button"
                                @click="showConfirm = !showConfirm"
                                :aria-label="showConfirm ? 'Hide password' : 'Show password'"
                                class="absolute right-3 top-1/2 -translate-y-1/2 text-zinc-400 hover:text-zinc-600 dark:hover:text-zinc-300 transition-colors"
                            >
                                <template x-if="!showConfirm">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                                </template>
                                <template x-if="showConfirm">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/></svg>
                                </template>
                            </button>
                        </div>
                        @error('password_confirmation')
                            <p class="flex items-center gap-1.5 text-xs text-red-600 dark:text-red-400">
                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="shrink-0"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    {{-- Terms note --}}
                    <p class="text-xs text-zinc-400 dark:text-zinc-500 leading-relaxed">
                        By creating an account you agree to our
                        <a href="#" class="text-zinc-600 dark:text-zinc-400 underline underline-offset-2 hover:text-zinc-800 dark:hover:text-zinc-200 transition-colors">Terms of Service</a>
                        and
                        <a href="#" class="text-zinc-600 dark:text-zinc-400 underline underline-offset-2 hover:text-zinc-800 dark:hover:text-zinc-200 transition-colors">Privacy Policy</a>.
                    </p>

                    {{-- Submit --}}
                    <button
                        type="submit"
                        class="w-full flex items-center justify-center gap-2 px-5 py-2.5
                               bg-teal-600 hover:bg-teal-700 active:bg-teal-800
                               text-white text-sm font-medium rounded-lg
                               transition-colors focus:outline-none focus:ring-2 focus:ring-teal-500/50 focus:ring-offset-2 dark:focus:ring-offset-zinc-950"
                    >
                        Create free account
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12,5 19,12 12,19"/></svg>
                    </button>

                </form>

                {{-- Login link --}}
                <p class="mt-6 text-center text-sm text-zinc-500 dark:text-zinc-400">
                    Already have an account?
                    <a href="{{ route('login') }}"
                       class="font-medium text-teal-600 dark:text-teal-400 hover:text-teal-800 dark:hover:text-teal-300 transition-colors">
                        Sign in
                    </a>
                </p>

            </div>
        </div>
    </div>

</body>
</html>
