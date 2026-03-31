<x-app-layout>
    <x-slot name="title">
        Job Match — {{ $jobMatch->job_title ?? 'Results' }}
    </x-slot>

    <div class="max-w-4xl mx-auto space-y-6">

        {{-- Back link --}}
        <a href="{{ route('resume.show', $resume) }}"
           class="inline-flex items-center gap-1.5 text-sm text-zinc-500 dark:text-zinc-400 hover:text-zinc-800 dark:hover:text-zinc-200 transition-colors">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="15,18 9,12 15,6"/></svg>
            Back to resume
        </a>

        {{-- Header --}}
        <div class="flex items-start justify-between gap-4 flex-wrap">
            <div>
                <h1 class="text-2xl font-bold text-zinc-900 dark:text-zinc-50 font-['Cabinet_Grotesk',sans-serif]">
                    Job Match Results
                </h1>
                @if($jobMatch->job_title || $jobMatch->company_name)
                    <p class="mt-1 text-sm text-zinc-500 dark:text-zinc-400">
                        {{ $jobMatch->job_title }}
                        @if($jobMatch->job_title && $jobMatch->company_name) · @endif
                        {{ $jobMatch->company_name }}
                    </p>
                @endif
            </div>
            {{-- Match Score Badge --}}
            @php
                $score = $jobMatch->match_score;
                $scoreColor = match(true) {
                    $score >= 75 => ['bg' => 'bg-green-50 dark:bg-green-900/20',  'border' => 'border-green-200 dark:border-green-800',  'text' => 'text-green-700 dark:text-green-300',  'ring' => 'text-green-500'],
                    $score >= 50 => ['bg' => 'bg-amber-50 dark:bg-amber-900/20',  'border' => 'border-amber-200 dark:border-amber-800',  'text' => 'text-amber-700 dark:text-amber-300',  'ring' => 'text-amber-500'],
                    default      => ['bg' => 'bg-red-50 dark:bg-red-900/20',      'border' => 'border-red-200 dark:border-red-800',      'text' => 'text-red-700 dark:text-red-300',      'ring' => 'text-red-500'],
                };
                $scoreLabel = match(true) {
                    $score >= 75 => 'Strong Match',
                    $score >= 50 => 'Partial Match',
                    default      => 'Weak Match',
                };
                $circumference = 2 * M_PI * 34; // r=34
                $offset = $circumference - ($score / 100) * $circumference;
            @endphp

            <div class="flex items-center gap-4 px-5 py-4 rounded-2xl border {{ $scoreColor['bg'] }} {{ $scoreColor['border'] }}">
                <div class="relative w-16 h-16">
                    <svg class="w-16 h-16 -rotate-90" viewBox="0 0 80 80">
                        <circle cx="40" cy="40" r="34" fill="none" stroke="currentColor"
                                class="text-zinc-100 dark:text-zinc-800" stroke-width="6"/>
                        <circle cx="40" cy="40" r="34" fill="none" stroke="currentColor"
                                class="{{ $scoreColor['ring'] }}" stroke-width="6"
                                stroke-dasharray="{{ number_format($circumference, 2) }}"
                                stroke-dashoffset="{{ number_format($offset, 2) }}"
                                stroke-linecap="round"/>
                    </svg>
                    <div class="absolute inset-0 flex items-center justify-center">
                        <span class="text-sm font-bold {{ $scoreColor['text'] }}">{{ $score }}%</span>
                    </div>
                </div>
                <div>
                    <p class="font-semibold text-sm {{ $scoreColor['text'] }}">{{ $scoreLabel }}</p>
                    <p class="text-xs text-zinc-400 dark:text-zinc-500 mt-0.5">Match score</p>
                </div>
            </div>
        </div>

        {{-- Two-column grid --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

            {{-- Matched Keywords --}}
            <div class="bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-2xl p-5">
                <div class="flex items-center gap-2 mb-4">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="text-green-500 shrink-0"><polyline points="20,6 9,11 4,16"/></svg>
                    <h2 class="text-sm font-semibold text-zinc-800 dark:text-zinc-200">Matched Keywords</h2>
                    <span class="ml-auto text-xs font-medium px-2 py-0.5 rounded-full bg-green-50 dark:bg-green-900/20 text-green-700 dark:text-green-400 border border-green-200 dark:border-green-800">
                        {{ count($jobMatch->matched_keywords) }} found
                    </span>
                </div>
                @if(count($jobMatch->matched_keywords))
                    <div class="flex flex-wrap gap-2">
                        @foreach($jobMatch->matched_keywords as $kw)
                            <span class="text-xs font-medium px-2.5 py-1 rounded-full bg-green-50 dark:bg-green-900/20 text-green-700 dark:text-green-300 border border-green-200 dark:border-green-800">
                                {{ $kw }}
                            </span>
                        @endforeach
                    </div>
                @else
                    <p class="text-sm text-zinc-400 dark:text-zinc-500 italic">No matching keywords found.</p>
                @endif
            </div>

            {{-- Missing Keywords --}}
            <div class="bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-2xl p-5">
                <div class="flex items-center gap-2 mb-4">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="text-red-400 shrink-0"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                    <h2 class="text-sm font-semibold text-zinc-800 dark:text-zinc-200">Missing Keywords</h2>
                    <span class="ml-auto text-xs font-medium px-2 py-0.5 rounded-full bg-red-50 dark:bg-red-900/20 text-red-700 dark:text-red-400 border border-red-200 dark:border-red-800">
                        {{ count($jobMatch->missing_keywords) }} gaps
                    </span>
                </div>
                @if(count($jobMatch->missing_keywords))
                    <div class="flex flex-wrap gap-2">
                        @foreach($jobMatch->missing_keywords as $kw)
                            <span class="text-xs font-medium px-2.5 py-1 rounded-full bg-red-50 dark:bg-red-900/20 text-red-700 dark:text-red-300 border border-red-200 dark:border-red-800">
                                {{ $kw }}
                            </span>
                        @endforeach
                    </div>
                @else
                    <p class="text-sm text-zinc-400 dark:text-zinc-500 italic">No missing keywords — great fit!</p>
                @endif
            </div>

        </div>

        {{-- Strengths --}}
        @if(count($jobMatch->strengths ?? []))
            <div class="bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-2xl p-5">
                <div class="flex items-center gap-2 mb-4">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="text-teal-500 shrink-0"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87L18.18 21 12 17.77 5.82 21 7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                    <h2 class="text-sm font-semibold text-zinc-800 dark:text-zinc-200">Your Strengths for This Role</h2>
                </div>
                <ul class="space-y-2.5">
                    @foreach($jobMatch->strengths as $strength)
                        <li class="flex items-start gap-2.5 text-sm text-zinc-700 dark:text-zinc-300">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" class="text-teal-500 shrink-0 mt-0.5"><polyline points="20,6 9,11 4,16"/></svg>
                            {{ $strength }}
                        </li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Suggestions --}}
        @if(count($jobMatch->suggestions ?? []))
            <div class="bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-2xl p-5">
                <div class="flex items-center gap-2 mb-4">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="text-amber-500 shrink-0"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                    <h2 class="text-sm font-semibold text-zinc-800 dark:text-zinc-200">Suggestions to Improve Your Match</h2>
                </div>
                <ul class="space-y-2.5">
                    @foreach($jobMatch->suggestions as $suggestion)
                        <li class="flex items-start gap-2.5 text-sm text-zinc-700 dark:text-zinc-300">
                            <span class="shrink-0 mt-1 w-1.5 h-1.5 rounded-full bg-amber-400"></span>
                            {{ $suggestion }}
                        </li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Experience Gap --}}
        @if($jobMatch->experience_gap)
            <div class="flex items-start gap-3 px-5 py-4 rounded-2xl bg-zinc-50 dark:bg-zinc-800/50 border border-zinc-200 dark:border-zinc-700">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="text-zinc-400 shrink-0 mt-0.5"><rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 7V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v2"/></svg>
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wide text-zinc-400 dark:text-zinc-500 mb-0.5">Experience Gap</p>
                    <p class="text-sm text-zinc-700 dark:text-zinc-300">{{ $jobMatch->experience_gap }}</p>
                </div>
            </div>
        @endif

        {{-- Cover Letter --}}
        @if($jobMatch->cover_letter)
            <div class="bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-2xl p-5"
                 x-data="{ copied: false }">
                <div class="flex items-center justify-between mb-4">
                    <div class="flex items-center gap-2">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="text-zinc-400 shrink-0"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14,2 14,8 20,8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10,9 9,9 8,9"/></svg>
                        <h2 class="text-sm font-semibold text-zinc-800 dark:text-zinc-200">Generated Cover Letter</h2>
                    </div>
                    <button
                        type="button"
                        x-on:click="
                            navigator.clipboard.writeText($refs.coverLetter.innerText);
                            copied = true;
                            setTimeout(() => copied = false, 2000);
                        "
                        class="inline-flex items-center gap-1.5 text-xs font-medium px-3 py-1.5 rounded-lg border border-zinc-200 dark:border-zinc-700 text-zinc-600 dark:text-zinc-400 hover:bg-zinc-50 dark:hover:bg-zinc-800 transition-colors"
                    >
                        <template x-if="!copied">
                            <span class="flex items-center gap-1.5">
                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="9" y="9" width="13" height="13" rx="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/></svg>
                                Copy
                            </span>
                        </template>
                        <template x-if="copied">
                            <span class="flex items-center gap-1.5 text-teal-600 dark:text-teal-400">
                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20,6 9,11 4,16"/></svg>
                                Copied!
                            </span>
                        </template>
                    </button>
                </div>
                <div
                    x-ref="coverLetter"
                    class="text-sm text-zinc-700 dark:text-zinc-300 leading-relaxed whitespace-pre-wrap bg-zinc-50 dark:bg-zinc-800/50 rounded-xl px-5 py-4 border border-zinc-100 dark:border-zinc-700 max-h-96 overflow-y-auto"
                >{{ $jobMatch->cover_letter }}</div>
            </div>
        @endif

        {{-- Footer actions --}}
        <div class="flex flex-wrap items-center gap-3 pt-2 pb-8">
            <a href="{{ route('resume.show', $resume) }}"
               class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl border border-zinc-200 dark:border-zinc-700 text-sm font-medium text-zinc-700 dark:text-zinc-300 hover:bg-zinc-50 dark:hover:bg-zinc-800 transition-colors">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="15,18 9,12 15,6"/></svg>
                Back to Resume
            </a>
            <a href="{{ route('dashboard') }}"
               class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl border border-zinc-200 dark:border-zinc-700 text-sm font-medium text-zinc-700 dark:text-zinc-300 hover:bg-zinc-50 dark:hover:bg-zinc-800 transition-colors">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/></svg>
                Dashboard
            </a>
        </div>

    </div>

</x-app-layout>
