<x-app-layout>
    <x-slot name="title">{{ $resume->original_filename }}</x-slot>

    <div class="max-w-4xl mx-auto space-y-6">

        {{-- Back link --}}
        <a href="{{ route('dashboard') }}"
           class="inline-flex items-center gap-1.5 text-sm text-zinc-500 dark:text-zinc-400 hover:text-zinc-800 dark:hover:text-zinc-200 transition-colors">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="15,18 9,12 15,6"/></svg>
            Back to dashboard
        </a>

        {{-- Header --}}
        <div class="flex items-start justify-between gap-4 flex-wrap">
            <div>
                <h1 class="text-2xl font-bold text-zinc-900 dark:text-zinc-50 font-['Cabinet_Grotesk',sans-serif] truncate max-w-lg">
                    {{ $resume->original_filename }}
                </h1>
                <p class="mt-1 text-sm text-zinc-400 dark:text-zinc-500">
                    Uploaded {{ $resume->created_at->diffForHumans() }}
                    · {{ strtoupper($resume->file_type) }}
                </p>
            </div>

            {{-- ATS Score Badge --}}
            @if($resume->ats_score !== null)
                @php
                    $ats = $resume->ats_score;
                    $atsColor = match(true) {
                        $ats >= 75 => ['bg' => 'bg-green-50 dark:bg-green-900/20', 'border' => 'border-green-200 dark:border-green-800', 'text' => 'text-green-700 dark:text-green-300', 'ring' => 'text-green-500'],
                        $ats >= 50 => ['bg' => 'bg-amber-50 dark:bg-amber-900/20', 'border' => 'border-amber-200 dark:border-amber-800', 'text' => 'text-amber-700 dark:text-amber-300', 'ring' => 'text-amber-500'],
                        default    => ['bg' => 'bg-red-50 dark:bg-red-900/20',     'border' => 'border-red-200 dark:border-red-800',     'text' => 'text-red-700 dark:text-red-300',     'ring' => 'text-red-500'],
                    };
                    $circumference = 2 * M_PI * 34;
                    $offset = $circumference - ($ats / 100) * $circumference;
                @endphp
                <div class="flex items-center gap-4 px-5 py-4 rounded-2xl border {{ $atsColor['bg'] }} {{ $atsColor['border'] }}">
                    <div class="relative w-14 h-14">
                        <svg class="w-14 h-14 -rotate-90" viewBox="0 0 80 80">
                            <circle cx="40" cy="40" r="34" fill="none" stroke="currentColor"
                                    class="text-zinc-100 dark:text-zinc-800" stroke-width="6"/>
                            <circle cx="40" cy="40" r="34" fill="none" stroke="currentColor"
                                    class="{{ $atsColor['ring'] }}" stroke-width="6"
                                    stroke-dasharray="{{ number_format($circumference, 2) }}"
                                    stroke-dashoffset="{{ number_format($offset, 2) }}"
                                    stroke-linecap="round"/>
                        </svg>
                        <div class="absolute inset-0 flex items-center justify-center">
                            <span class="text-xs font-bold {{ $atsColor['text'] }}">{{ $ats }}</span>
                        </div>
                    </div>
                    <div>
                        <p class="font-semibold text-sm {{ $atsColor['text'] }}">ATS Score</p>
                        <p class="text-xs text-zinc-400 dark:text-zinc-500 mt-0.5">Resume analysis</p>
                    </div>
                </div>
            @endif
        </div>

        {{-- Score Overview --}}
        @if($resume->overall_score !== null)
            @php
                $scores = [
                    'Overall'   => $resume->overall_score,
                    'Clarity'   => $resume->clarity_score,
                    'Relevance' => $resume->relevance_score,
                    'Impact'    => $resume->impact_score,
                    'Keywords'  => $resume->keyword_score,
                    'Format'    => $resume->format_score,
                ];
            @endphp
            <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                @foreach($scores as $label => $val)
                    @if($val !== null)
                        <div class="bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-xl px-4 py-3">
                            <p class="text-xs text-zinc-400 dark:text-zinc-500 mb-1">{{ $label }}</p>
                            <div class="flex items-center gap-2">
                                <div class="flex-1 h-1.5 bg-zinc-100 dark:bg-zinc-800 rounded-full overflow-hidden">
                                    <div class="h-full rounded-full {{ $val >= 75 ? 'bg-green-500' : ($val >= 50 ? 'bg-amber-400' : 'bg-red-400') }}"
                                         style="width: {{ $val }}%"></div>
                                </div>
                                <span class="text-sm font-semibold text-zinc-800 dark:text-zinc-200 w-7 text-right">{{ $val }}</span>
                            </div>
                        </div>
                    @endif
                @endforeach
            </div>
        @endif

        {{-- ATS Issues --}}
        @if(!empty($resume->ats_issues))
            <div class="bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-2xl p-5">
                <div class="flex items-center gap-2 mb-4">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="text-red-400 shrink-0"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                    <h2 class="text-sm font-semibold text-zinc-800 dark:text-zinc-200">ATS Issues</h2>
                </div>
                <ul class="space-y-2">
                    @foreach($resume->ats_issues as $issue)
                        <li class="flex items-start gap-2.5 text-sm text-zinc-700 dark:text-zinc-300">
                            <span class="shrink-0 mt-1.5 w-1.5 h-1.5 rounded-full bg-red-400"></span>
                            {{ $issue }}
                        </li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Top Improvements --}}
        @if(!empty($resume->top_improvements))
            <div class="bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-2xl p-5">
                <div class="flex items-center gap-2 mb-4">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="text-teal-500 shrink-0"><polyline points="23,6 13.5,15.5 8.5,10.5 1,18"/><polyline points="17,6 23,6 23,12"/></svg>
                    <h2 class="text-sm font-semibold text-zinc-800 dark:text-zinc-200">Top Improvements</h2>
                </div>
                <ul class="space-y-2.5">
                    @foreach($resume->top_improvements as $tip)
                        <li class="flex items-start gap-2.5 text-sm text-zinc-700 dark:text-zinc-300">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" class="text-teal-500 shrink-0 mt-0.5"><polyline points="20,6 9,11 4,16"/></svg>
                            {{ $tip }}
                        </li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Section Feedback --}}
        @if(!empty($resume->section_feedback))
            <div class="bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-2xl p-5">
                <div class="flex items-center gap-2 mb-4">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="text-zinc-400 shrink-0"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14,2 14,8 20,8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
                    <h2 class="text-sm font-semibold text-zinc-800 dark:text-zinc-200">Section Feedback</h2>
                </div>
                <div class="space-y-3">
                    @foreach($resume->section_feedback as $section => $feedback)
                        <div class="px-4 py-3 rounded-xl bg-zinc-50 dark:bg-zinc-800/50 border border-zinc-100 dark:border-zinc-700">
                            <p class="text-xs font-semibold uppercase tracking-wide text-zinc-400 dark:text-zinc-500 mb-1">{{ ucfirst($section) }}</p>
                            <p class="text-sm text-zinc-700 dark:text-zinc-300">{{ $feedback }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        {{-- Job Match CTA --}}
        <div class="bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-2xl p-6">
            <div class="flex items-start justify-between gap-4 flex-wrap">
                <div>
                    <h2 class="text-sm font-semibold text-zinc-800 dark:text-zinc-200 mb-1">Match Against a Job Description</h2>
                    <p class="text-sm text-zinc-500 dark:text-zinc-400">Paste a job description to see your match score, missing keywords, and a custom cover letter.</p>
                </div>
                <a href="{{ route('resume.analysis', $resume) }}"
                   class="shrink-0 inline-flex items-center gap-2 px-4 py-2.5 bg-teal-600 hover:bg-teal-700 text-white text-sm font-medium rounded-xl transition-colors">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                    Match a Job
                </a>
            </div>
        </div>

        {{-- Delete --}}
        <div class="flex justify-end pb-8">
            <form method="POST" action="{{ route('resume.destroy', $resume) }}"
                  onsubmit="return confirm('Delete this resume? This cannot be undone.')">
                @csrf
                @method('DELETE')
                <button type="submit"
                        class="inline-flex items-center gap-2 text-xs text-red-500 hover:text-red-700 dark:hover:text-red-400 transition-colors">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3,6 5,6 21,6"/><path d="M19,6l-1,14a2,2,0,0,1-2,2H8a2,2,0,0,1-2-2L5,6"/><path d="M10,11v6"/><path d="M14,11v6"/><path d="M9,6V4a1,1,0,0,1,1-1h4a1,1,0,0,1,1,1v2"/></svg>
                    Delete this resume
                </button>
            </form>
        </div>

    </div>
</x-app-layout>
