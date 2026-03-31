<x-app-layout>
    <x-slot name="title">Resume Analysis</x-slot>

    <div class="max-w-4xl mx-auto space-y-8">

        {{-- ── Header ──────────────────────────────────────────────────── --}}
        <div class="flex items-start justify-between flex-wrap gap-4">
            <div>
                <a href="{{ route('dashboard') }}"
                   class="inline-flex items-center gap-1.5 text-sm text-zinc-500 dark:text-zinc-400 hover:text-zinc-800 dark:hover:text-zinc-200 transition-colors mb-3">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="15,18 9,12 15,6"/></svg>
                    Dashboard
                </a>
                <h1 class="font-['Cabinet_Grotesk',sans-serif] font-bold text-2xl text-zinc-900 dark:text-zinc-50">
                    Resume Analysis
                </h1>
                <p class="mt-1 text-sm text-zinc-500 dark:text-zinc-400 truncate max-w-sm">
                    {{ $resume->original_filename }} · {{ $resume->created_at->format('M d, Y') }}
                </p>
            </div>
            <form method="POST" action="{{ route('resume.destroy', $resume) }}"
                  onsubmit="return confirm('Delete this resume and its analysis?')">
                @csrf @method('DELETE')
                <button type="submit"
                        class="inline-flex items-center gap-1.5 px-3 py-2 text-xs font-medium text-red-600 dark:text-red-400 hover:bg-red-50 dark:hover:bg-red-900/20 rounded-lg border border-red-200 dark:border-red-800 transition-colors">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3,6 5,6 21,6"/><path d="M19,6l-1,14a2,2,0,0,1-2,2H8a2,2,0,0,1-2-2L5,6"/><path d="M10,11v6M14,11v6"/><path d="M9,6V4h6v2"/></svg>
                    Delete
                </button>
            </form>
        </div>

        {{-- ── Overall Score + Sub-scores ──────────────────────────────── --}}
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">

            {{-- Big overall score ring --}}
            <div class="sm:col-span-1 bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-2xl p-6 flex flex-col items-center justify-center gap-3"
                 x-data="scoreRing({{ $analysis->overall_score }})">
                <div class="relative w-28 h-28" x-ref="ringWrap">
                    <svg class="w-28 h-28 -rotate-90" viewBox="0 0 112 112">
                        <circle cx="56" cy="56" r="46" fill="none"
                                stroke="currentColor" stroke-width="8"
                                class="text-zinc-100 dark:text-zinc-800"/>
                        <circle cx="56" cy="56" r="46" fill="none"
                                :stroke="ringColor"
                                stroke-width="8"
                                stroke-linecap="round"
                                :stroke-dasharray="circumference"
                                :stroke-dashoffset="offset"
                                style="transition: stroke-dashoffset 1.4s cubic-bezier(0.16,1,0.3,1)"/>
                    </svg>
                    <div class="absolute inset-0 flex flex-col items-center justify-center">
                        <span class="font-['Cabinet_Grotesk',sans-serif] font-bold text-3xl leading-none"
                              :style="`color: ${ringColor}`"
                              x-text="displayed"></span>
                        <span class="text-xs text-zinc-400 mt-0.5">/100</span>
                    </div>
                </div>
                <div class="text-center">
                    <p class="font-semibold text-zinc-900 dark:text-zinc-50 text-sm">Overall Score</p>
                    <p class="text-xs mt-0.5 font-medium" :style="`color: ${ringColor}`" x-text="label"></p>
                </div>
            </div>

            {{-- Sub-score bars --}}
            <div class="sm:col-span-2 bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-2xl p-6">
                <h2 class="font-semibold text-sm text-zinc-900 dark:text-zinc-100 mb-5">Score Breakdown</h2>
                <div class="space-y-4" x-data="{ mounted: false }" x-init="setTimeout(() => mounted = true, 100)">
                    @foreach([
                        ['label' => 'Clarity',    'score' => $analysis->clarity_score,   'color' => 'bg-sky-500'],
                        ['label' => 'Relevance',  'score' => $analysis->relevance_score,  'color' => 'bg-violet-500'],
                        ['label' => 'Impact',     'score' => $analysis->impact_score,     'color' => 'bg-amber-500'],
                        ['label' => 'Keywords',   'score' => $analysis->keyword_score,    'color' => 'bg-teal-500'],
                        ['label' => 'Formatting', 'score' => $analysis->format_score,     'color' => 'bg-rose-500'],
                    ] as $item)
                        <div class="space-y-1.5">
                            <div class="flex items-center justify-between">
                                <span class="text-xs font-medium text-zinc-600 dark:text-zinc-400">{{ $item['label'] }}</span>
                                <span class="text-xs font-bold text-zinc-800 dark:text-zinc-200">{{ $item['score'] }}<span class="text-zinc-400 font-normal">/100</span></span>
                            </div>
                            <div class="h-1.5 bg-zinc-100 dark:bg-zinc-800 rounded-full overflow-hidden">
                                <div class="{{ $item['color'] }} h-full rounded-full transition-all duration-[1200ms] ease-out"
                                     :style="mounted ? 'width: {{ $item['score'] }}%' : 'width: 0%'"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- ── ATS Score + Top Improvements ────────────────────────────── --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

            {{-- ATS Score --}}
            <div class="bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-2xl p-6">
                <div class="flex items-center gap-2 mb-4">
                    <div class="w-7 h-7 rounded-lg bg-indigo-50 dark:bg-indigo-900/20 flex items-center justify-center">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="text-indigo-600 dark:text-indigo-400"><rect x="2" y="3" width="20" height="14" rx="2"/><line x1="8" y1="21" x2="16" y2="21"/><line x1="12" y1="17" x2="12" y2="21"/></svg>
                    </div>
                    <h2 class="font-semibold text-sm text-zinc-900 dark:text-zinc-100">ATS Compatibility</h2>
                    <span class="ml-auto text-lg font-bold font-['Cabinet_Grotesk',sans-serif]
                        {{ $analysis->ats_score >= 70 ? 'text-emerald-600 dark:text-emerald-400' : ($analysis->ats_score >= 50 ? 'text-amber-600 dark:text-amber-400' : 'text-red-600 dark:text-red-400') }}">
                        {{ $analysis->ats_score }}/100
                    </span>
                </div>
                @if(!empty($analysis->ats_issues))
                    <ul class="space-y-2">
                        @foreach($analysis->ats_issues as $issue)
                            <li class="flex items-start gap-2 text-sm text-zinc-600 dark:text-zinc-400">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="shrink-0 mt-0.5 text-amber-500"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
                                {{ $issue }}
                            </li>
                        @endforeach
                    </ul>
                @else
                    <p class="text-sm text-emerald-600 dark:text-emerald-400 flex items-center gap-1.5">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22,4 12,14.01 9,11.01"/></svg>
                        No ATS issues detected
                    </p>
                @endif
            </div>

            {{-- Top 3 Improvements --}}
            <div class="bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-2xl p-6">
                <div class="flex items-center gap-2 mb-4">
                    <div class="w-7 h-7 rounded-lg bg-teal-50 dark:bg-teal-900/20 flex items-center justify-center">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="text-teal-600 dark:text-teal-400"><polyline points="23,6 13.5,15.5 8.5,10.5 1,18"/><polyline points="17,6 23,6 23,12"/></svg>
                    </div>
                    <h2 class="font-semibold text-sm text-zinc-900 dark:text-zinc-100">Top Improvements</h2>
                </div>
                @if(!empty($analysis->top_improvements))
                    <ol class="space-y-3">
                        @foreach($analysis->top_improvements as $i => $tip)
                            <li class="flex items-start gap-3">
                                <span class="shrink-0 w-5 h-5 rounded-full bg-teal-100 dark:bg-teal-900/40 text-teal-700 dark:text-teal-400 text-[10px] font-bold flex items-center justify-center font-['Cabinet_Grotesk',sans-serif]">
                                    {{ $i + 1 }}
                                </span>
                                <span class="text-sm text-zinc-600 dark:text-zinc-400 leading-relaxed">{{ $tip }}</span>
                            </li>
                        @endforeach
                    </ol>
                @endif
            </div>
        </div>

        {{-- ── Section Feedback ─────────────────────────────────────────── --}}
        @if(!empty($analysis->section_feedback))
        <div class="bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-2xl p-6">
            <h2 class="font-semibold text-sm text-zinc-900 dark:text-zinc-100 mb-5">Section-by-Section Feedback</h2>
            <div class="divide-y divide-zinc-100 dark:divide-zinc-800"
                 x-data="{ open: 'summary' }">
                @foreach($analysis->section_feedback as $section => $feedback)
                    <div class="py-3">
                        <button type="button"
                                @click="open = open === '{{ $section }}' ? null : '{{ $section }}'"
                                class="w-full flex items-center justify-between gap-3 text-left group">
                            <span class="text-sm font-medium text-zinc-800 dark:text-zinc-200 capitalize group-hover:text-teal-600 dark:group-hover:text-teal-400 transition-colors">
                                {{ str_replace('_', ' ', $section) }}
                            </span>
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                 class="shrink-0 text-zinc-400 transition-transform duration-200"
                                 :class="open === '{{ $section }}' ? 'rotate-180' : ''">
                                <polyline points="6,9 12,15 18,9"/>
                            </svg>
                        </button>
                        <div x-show="open === '{{ $section }}'"
                             x-transition:enter="transition duration-150 ease-out"
                             x-transition:enter-start="opacity-0 -translate-y-1"
                             x-transition:enter-end="opacity-100 translate-y-0"
                             class="mt-2 pr-6">
                            <p class="text-sm text-zinc-600 dark:text-zinc-400 leading-relaxed">{{ $feedback }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
        @endif

        {{-- ── Action Verb Suggestions ──────────────────────────────────── --}}
        @if(!empty($analysis->action_verb_suggestions['weak_phrases_found']))
        <div class="bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-2xl p-6">
            <div class="flex items-center gap-2 mb-5">
                <div class="w-7 h-7 rounded-lg bg-rose-50 dark:bg-rose-900/20 flex items-center justify-center">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="text-rose-600 dark:text-rose-400"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                </div>
                <h2 class="font-semibold text-sm text-zinc-900 dark:text-zinc-100">Weak Action Verbs Found</h2>
            </div>
            <div class="flex flex-wrap gap-2">
                @foreach($analysis->action_verb_suggestions['weak_phrases_found'] as $phrase)
                    @php
                        $replacement = $analysis->action_verb_suggestions['replacements'][$phrase] ?? null;
                    @endphp
                    <div class="flex items-center gap-1.5 px-3 py-1.5 rounded-full border border-rose-200 dark:border-rose-800 bg-rose-50 dark:bg-rose-900/10">
                        <span class="text-xs text-rose-700 dark:text-rose-400 line-through">{{ $phrase }}</span>
                        @if($replacement)
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="text-zinc-400 shrink-0"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12,5 19,12 12,19"/></svg>
                            <span class="text-xs text-emerald-700 dark:text-emerald-400 font-medium">{{ $replacement }}</span>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
        @endif

        {{-- ── Job Match Form ───────────────────────────────────────────── --}}
        <div class="bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-2xl p-6"
             id="job-match">
            <div class="flex items-center gap-2 mb-2">
                <div class="w-7 h-7 rounded-lg bg-violet-50 dark:bg-violet-900/20 flex items-center justify-center">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="text-violet-600 dark:text-violet-400"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                </div>
                <h2 class="font-semibold text-sm text-zinc-900 dark:text-zinc-100">Match Against a Job</h2>
            </div>
            <p class="text-sm text-zinc-500 dark:text-zinc-400 mb-5 ml-9">
                Paste a job description to get a match score, missing keywords, and a tailored cover letter.
            </p>

            <form method="POST" action="{{ route('job-match.store', $resume) }}"
                  x-data="{ submitting: false }"
                  @submit="submitting = true">
                @csrf

                <div class="space-y-4">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="space-y-1.5">
                            <label class="block text-xs font-medium text-zinc-600 dark:text-zinc-400">Job Title <span class="text-zinc-400">(optional)</span></label>
                            <input type="text" name="job_title"
                                   value="{{ old('job_title') }}"
                                   placeholder="e.g. Senior Laravel Developer"
                                   class="w-full px-3.5 py-2.5 text-sm rounded-lg bg-zinc-50 dark:bg-zinc-800 border border-zinc-200 dark:border-zinc-700 text-zinc-900 dark:text-zinc-100 placeholder:text-zinc-400 dark:placeholder:text-zinc-600 focus:outline-none focus:ring-2 focus:ring-teal-500/40 focus:border-teal-500 transition-colors">
                        </div>
                        <div class="space-y-1.5">
                            <label class="block text-xs font-medium text-zinc-600 dark:text-zinc-400">Company Name <span class="text-zinc-400">(optional)</span></label>
                            <input type="text" name="company_name"
                                   value="{{ old('company_name') }}"
                                   placeholder="e.g. Infosys"
                                   class="w-full px-3.5 py-2.5 text-sm rounded-lg bg-zinc-50 dark:bg-zinc-800 border border-zinc-200 dark:border-zinc-700 text-zinc-900 dark:text-zinc-100 placeholder:text-zinc-400 dark:placeholder:text-zinc-600 focus:outline-none focus:ring-2 focus:ring-teal-500/40 focus:border-teal-500 transition-colors">
                        </div>
                    </div>

                    <div class="space-y-1.5">
                        <label class="block text-xs font-medium text-zinc-600 dark:text-zinc-400">
                            Job Description <span class="text-red-500">*</span>
                        </label>
                        <textarea name="job_description"
                                  rows="7"
                                  required
                                  placeholder="Paste the full job description here…"
                                  class="w-full px-3.5 py-2.5 text-sm rounded-lg bg-zinc-50 dark:bg-zinc-800 border border-zinc-200 dark:border-zinc-700 text-zinc-900 dark:text-zinc-100 placeholder:text-zinc-400 dark:placeholder:text-zinc-600 focus:outline-none focus:ring-2 focus:ring-teal-500/40 focus:border-teal-500 transition-colors resize-none leading-relaxed @error('job_description') border-red-400 @enderror">{{ old('job_description') }}</textarea>
                        @error('job_description')
                            <p class="flex items-center gap-1.5 text-xs text-red-600 dark:text-red-400">
                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="shrink-0"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <button type="submit"
                            :disabled="submitting"
                            class="w-full flex items-center justify-center gap-2 px-5 py-2.5 bg-violet-600 hover:bg-violet-700 disabled:bg-zinc-200 dark:disabled:bg-zinc-700 disabled:text-zinc-400 disabled:cursor-not-allowed text-white text-sm font-medium rounded-lg transition-colors">
                        <template x-if="!submitting">
                            <span class="flex items-center gap-2">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                                Match & Generate Cover Letter — uses 1 credit
                            </span>
                        </template>
                        <template x-if="submitting">
                            <span class="flex items-center gap-2">
                                <svg class="animate-spin w-4 h-4" viewBox="0 0 24 24" fill="none">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"/>
                                </svg>
                                Analyzing match…
                            </span>
                        </template>
                    </button>
                </div>
            </form>

            {{-- Previous matches --}}
            @if($jobMatches->isNotEmpty())
                <div class="mt-6 pt-5 border-t border-zinc-100 dark:border-zinc-800">
                    <p class="text-xs font-medium text-zinc-500 dark:text-zinc-400 mb-3">Previous matches</p>
                    <div class="space-y-2">
                        @foreach($jobMatches as $match)
                            <a href="{{ route('job-match.show', [$resume, $match]) }}"
                               class="flex items-center justify-between px-4 py-3 rounded-xl bg-zinc-50 dark:bg-zinc-800 hover:bg-zinc-100 dark:hover:bg-zinc-700 border border-zinc-200 dark:border-zinc-700 transition-colors">
                                <div>
                                    <p class="text-sm font-medium text-zinc-800 dark:text-zinc-200">
                                        {{ $match->job_title ?? 'Untitled role' }}
                                        @if($match->company_name)
                                            <span class="text-zinc-400 font-normal">at {{ $match->company_name }}</span>
                                        @endif
                                    </p>
                                    <p class="text-xs text-zinc-400 mt-0.5">{{ $match->created_at->diffForHumans() }}</p>
                                </div>
                                <div class="flex items-center gap-3">
                                    <span class="text-lg font-bold font-['Cabinet_Grotesk',sans-serif]
                                        {{ $match->match_score >= 70 ? 'text-emerald-600 dark:text-emerald-400' : ($match->match_score >= 50 ? 'text-amber-600 dark:text-amber-400' : 'text-red-500 dark:text-red-400') }}">
                                        {{ $match->match_score }}%
                                    </span>
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="text-zinc-400"><polyline points="9,18 15,12 9,6"/></svg>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>

    </div>

    @push('scripts')
    <script>
        function scoreRing(score) {
            const r = 46;
            const circ = 2 * Math.PI * r;
            return {
                score,
                displayed: 0,
                circumference: circ,
                offset: circ,
                get ringColor() {
                    if (this.score >= 75) return '#10b981'; // emerald
                    if (this.score >= 50) return '#f59e0b'; // amber
                    return '#ef4444';                        // red
                },
                get label() {
                    if (this.score >= 75) return 'Excellent';
                    if (this.score >= 50) return 'Good';
                    if (this.score >= 30) return 'Needs Work';
                    return 'Poor';
                },
                init() {
                    // Trigger after paint for CSS transition to fire
                    requestAnimationFrame(() => {
                        setTimeout(() => {
                            this.offset = circ - (this.score / 100) * circ;
                            // Animate number count-up
                            let start = 0;
                            const step = Math.ceil(this.score / 60);
                            const timer = setInterval(() => {
                                start = Math.min(start + step, this.score);
                                this.displayed = start;
                                if (start >= this.score) clearInterval(timer);
                            }, 20);
                        }, 200);
                    });
                }
            }
        }
    </script>
    @endpush

</x-app-layout>
