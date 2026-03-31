<x-app-layout>
    <x-slot name="title">Dashboard</x-slot>

    <div class="space-y-8">
        {{-- Header --}}
        <div class="flex items-start justify-between">
            <div>
                <h1 class="font-['Cabinet_Grotesk',sans-serif] font-bold text-2xl text-zinc-900 dark:text-zinc-50">
                    Your Resumes
                </h1>
                <p class="mt-1 text-sm text-zinc-500 dark:text-zinc-400">
                    {{ $resumes->count() }} resume{{ $resumes->count() !== 1 ? 's' : '' }} · {{ auth()->user()->review_credits }} credits remaining
                </p>
            </div>
            <a href="{{ route('resume.upload') }}"
               class="inline-flex items-center gap-2 px-4 py-2 bg-teal-600 hover:bg-teal-700 text-white text-sm font-medium rounded-lg transition-colors">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                Upload Resume
            </a>
        </div>

        {{-- Resume Cards --}}
        @if($resumes->isEmpty())
            <div class="flex flex-col items-center justify-center py-24 text-center">
                <div class="w-12 h-12 rounded-full bg-zinc-100 dark:bg-zinc-800 flex items-center justify-center mb-4">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" class="text-zinc-400"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14,2 14,8 20,8"/></svg>
                </div>
                <h3 class="font-semibold text-zinc-900 dark:text-zinc-100 mb-1">No resumes yet</h3>
                <p class="text-sm text-zinc-500 dark:text-zinc-400 mb-6 max-w-xs">Upload your first resume to get AI-powered feedback and a score.</p>
                <a href="{{ route('resume.upload') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-teal-600 hover:bg-teal-700 text-white text-sm font-medium rounded-lg transition-colors">
                    Upload your first resume
                </a>
            </div>
        @else
            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                @foreach($resumes as $resume)
                    <div class="group relative bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-xl p-5 hover:shadow-md transition-all">
                        <div class="flex items-start justify-between mb-3">
                            <div class="flex-1 min-w-0 pr-2">
                                <p class="font-medium text-sm truncate text-zinc-900 dark:text-zinc-100">
                                    {{ $resume->original_filename }}
                                </p>
                                <p class="text-xs text-zinc-400 mt-0.5">{{ $resume->created_at->diffForHumans() }}</p>
                            </div>
                            @if($resume->isReady() && $resume->analysis)
                                <div class="shrink-0 text-center">
                                    <span class="text-2xl font-bold font-['Cabinet_Grotesk',sans-serif] text-teal-600 dark:text-teal-400">
                                        {{ $resume->analysis->overall_score }}
                                    </span>
                                    <span class="text-xs text-zinc-400 block">/100</span>
                                </div>
                            @endif
                        </div>

                        {{-- Status Badge --}}
                        <div class="mb-4">
                            @if($resume->status === 'analyzed')
                                <span class="inline-flex items-center gap-1 text-xs font-medium px-2 py-0.5 rounded-full bg-emerald-50 dark:bg-emerald-900/20 text-emerald-700 dark:text-emerald-400 border border-emerald-200 dark:border-emerald-800">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Analyzed
                                </span>
                            @elseif($resume->status === 'failed')
                                <span class="inline-flex items-center gap-1 text-xs font-medium px-2 py-0.5 rounded-full bg-red-50 dark:bg-red-900/20 text-red-700 dark:text-red-400 border border-red-200 dark:border-red-800">
                                    <span class="w-1.5 h-1.5 rounded-full bg-red-500"></span> Failed
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1 text-xs font-medium px-2 py-0.5 rounded-full bg-amber-50 dark:bg-amber-900/20 text-amber-700 dark:text-amber-400 border border-amber-200 dark:border-amber-800">
                                    <span class="w-1.5 h-1.5 rounded-full bg-amber-400 animate-pulse"></span> Processing
                                </span>
                            @endif
                        </div>

                        {{-- Action --}}
                        @if($resume->isReady())
                            <a href="{{ route('resume.analysis', $resume) }}"
                               class="block w-full text-center px-3 py-2 text-sm font-medium text-teal-600 dark:text-teal-400 bg-teal-50 dark:bg-teal-900/20 hover:bg-teal-100 dark:hover:bg-teal-900/40 rounded-lg border border-teal-200 dark:border-teal-800 transition-colors">
                                View Analysis
                            </a>
                        @elseif($resume->isProcessing())
                            <a href="{{ route('resume.status', $resume) }}"
                               class="block w-full text-center px-3 py-2 text-sm font-medium text-zinc-600 dark:text-zinc-400 bg-zinc-50 dark:bg-zinc-800 hover:bg-zinc-100 dark:hover:bg-zinc-700 rounded-lg border border-zinc-200 dark:border-zinc-700 transition-colors">
                                Check Status
                            </a>
                        @else
                            <p class="text-xs text-red-500 truncate" title="{{ $resume->error_message }}">
                                {{ Str::limit($resume->error_message, 60) }}
                            </p>
                        @endif
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</x-app-layout>
