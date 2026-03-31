<x-app-layout>
    <x-slot name="title">Analyzing Resume</x-slot>

    <div class="max-w-2xl mx-auto">

        {{-- Back link --}}
        <a href="{{ route('dashboard') }}"
           class="inline-flex items-center gap-1.5 text-sm text-zinc-500 dark:text-zinc-400 hover:text-zinc-800 dark:hover:text-zinc-200 transition-colors mb-8">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="15,18 9,12 15,6"/></svg>
            Back to dashboard
        </a>

        {{-- Card --}}
        <div class="bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-2xl p-8 text-center"
             id="status-card"
             x-data="statusPoller({{ $resume->id }}, '{{ $resume->status }}')"
             x-init="init()">

            {{-- Processing state --}}
            <template x-if="!isFailed && !isReady">
                <div class="space-y-6">

                    {{-- Animated ring --}}
                    <div class="flex items-center justify-center">
                        <div class="relative w-20 h-20">
                            <svg class="w-20 h-20 -rotate-90" viewBox="0 0 80 80">
                                <circle cx="40" cy="40" r="34" fill="none" stroke="currentColor"
                                        class="text-zinc-100 dark:text-zinc-800" stroke-width="6"/>
                                <circle cx="40" cy="40" r="34" fill="none" stroke="currentColor"
                                        class="text-teal-500" stroke-width="6"
                                        stroke-dasharray="213.6"
                                        stroke-dashoffset="53"
                                        stroke-linecap="round">
                                    <animateTransform attributeName="transform" type="rotate"
                                        from="0 40 40" to="360 40 40" dur="1.4s" repeatCount="indefinite"/>
                                </circle>
                            </svg>
                            <div class="absolute inset-0 flex items-center justify-center">
                                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" class="text-teal-500">
                                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                                    <polyline points="14,2 14,8 20,8"/>
                                </svg>
                            </div>
                        </div>
                    </div>

                    {{-- Status label --}}
                    <div>
                        <h2 class="font-['Cabinet_Grotesk',sans-serif] font-bold text-xl text-zinc-900 dark:text-zinc-50"
                            x-text="statusLabel"></h2>
                        <p class="mt-1.5 text-sm text-zinc-500 dark:text-zinc-400">
                            This usually takes 15–30 seconds. Hang tight!
                        </p>
                    </div>

                    {{-- Step progress --}}
                    <div class="flex items-center justify-center gap-2">
                        @foreach([
                            ['key' => 'uploaded',  'label' => 'Uploaded'],
                            ['key' => 'parsing',   'label' => 'Parsing'],
                            ['key' => 'analyzing', 'label' => 'Analyzing'],
                            ['key' => 'analyzed',  'label' => 'Done'],
                        ] as $i => $step)
                            <div class="flex items-center gap-2">
                                @if($i > 0)
                                    <div class="w-6 h-px bg-zinc-200 dark:bg-zinc-700"></div>
                                @endif
                                <div class="flex flex-col items-center gap-1">
                                    <div class="w-2.5 h-2.5 rounded-full transition-colors
                                        {{ in_array($resume->status, array_slice(['uploaded','parsing','parsed','analyzing','analyzed'], $i)) 
                                           ? 'bg-teal-500' 
                                           : 'bg-zinc-200 dark:bg-zinc-700' }}">
                                    </div>
                                    <span class="text-[10px] text-zinc-400 dark:text-zinc-500">{{ $step['label'] }}</span>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    {{-- File info --}}
                    <div class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-zinc-50 dark:bg-zinc-800 border border-zinc-200 dark:border-zinc-700">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" class="text-zinc-400 shrink-0">
                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                            <polyline points="14,2 14,8 20,8"/>
                        </svg>
                        <span class="text-sm text-zinc-600 dark:text-zinc-300 font-medium truncate max-w-[220px]">
                            {{ $resume->original_filename }}
                        </span>
                        <span class="text-xs text-zinc-400 uppercase font-medium">{{ strtoupper($resume->file_type) }}</span>
                    </div>

                </div>
            </template>

            {{-- Failed state --}}
            <template x-if="isFailed">
                <div class="space-y-5">
                    <div class="flex items-center justify-center">
                        <div class="w-16 h-16 rounded-full bg-red-50 dark:bg-red-900/20 flex items-center justify-center">
                            <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" class="text-red-500">
                                <circle cx="12" cy="12" r="10"/>
                                <line x1="12" y1="8" x2="12" y2="12"/>
                                <line x1="12" y1="16" x2="12.01" y2="16"/>
                            </svg>
                        </div>
                    </div>
                    <div>
                        <h2 class="font-['Cabinet_Grotesk',sans-serif] font-bold text-xl text-zinc-900 dark:text-zinc-50">
                            Analysis failed
                        </h2>
                        <p class="mt-1.5 text-sm text-zinc-500 dark:text-zinc-400" x-text="errorMessage">
                            {{ $resume->error_message ?? 'Something went wrong while processing your resume.' }}
                        </p>
                    </div>
                    <a href="{{ route('resume.upload') }}"
                       class="inline-flex items-center gap-2 px-5 py-2.5 bg-teal-600 hover:bg-teal-700 text-white text-sm font-medium rounded-lg transition-colors">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="1,4 1,10 7,10"/><path d="M3.51 15a9 9 0 1 0 .49-3.86"/></svg>
                        Try again
                    </a>
                </div>
            </template>

            {{-- Success state (briefly shown before redirect) --}}
            <template x-if="isReady">
                <div class="space-y-5">
                    <div class="flex items-center justify-center">
                        <div class="w-16 h-16 rounded-full bg-teal-50 dark:bg-teal-900/20 flex items-center justify-center">
                            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="text-teal-500">
                                <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
                                <polyline points="22,4 12,14.01 9,11.01"/>
                            </svg>
                        </div>
                    </div>
                    <div>
                        <h2 class="font-['Cabinet_Grotesk',sans-serif] font-bold text-xl text-zinc-900 dark:text-zinc-50">
                            Analysis complete!
                        </h2>
                        <p class="mt-1.5 text-sm text-zinc-500 dark:text-zinc-400">
                            Redirecting to your results…
                        </p>
                    </div>
                    <div class="flex justify-center">
                        <div class="flex gap-1.5">
                            <span class="w-1.5 h-1.5 rounded-full bg-teal-400 animate-bounce" style="animation-delay: 0ms"></span>
                            <span class="w-1.5 h-1.5 rounded-full bg-teal-400 animate-bounce" style="animation-delay: 150ms"></span>
                            <span class="w-1.5 h-1.5 rounded-full bg-teal-400 animate-bounce" style="animation-delay: 300ms"></span>
                        </div>
                    </div>
                </div>
            </template>

        </div>

    </div>

    @push('scripts')
    <script>
        function statusPoller(resumeId, initialStatus) {
            return {
                status: initialStatus,
                isReady: initialStatus === 'analyzed',
                isFailed: initialStatus === 'failed',
                errorMessage: '',
                pollInterval: null,

                get statusLabel() {
                    const labels = {
                        uploaded:  'Resume uploaded…',
                        parsing:   'Extracting text from your resume…',
                        parsed:    'Text extracted, starting AI analysis…',
                        analyzing: 'AI is reviewing your resume…',
                        analyzed:  'Analysis complete!',
                        failed:    'Analysis failed',
                    };
                    return labels[this.status] ?? 'Processing…';
                },

                init() {
                    // If already terminal state, no polling needed
                    if (this.isReady || this.isFailed) return;

                    this.pollInterval = setInterval(() => this.poll(), 3000);
                },

                async poll() {
                    try {
                        const res  = await fetch(`/api/resume/${resumeId}/status`, {
                            headers: { 'X-Requested-With': 'XMLHttpRequest' }
                        });
                        const data = await res.json();

                        this.status = data.status;

                        if (data.status === 'analyzed' && data.redirect_to) {
                            this.isReady = true;
                            clearInterval(this.pollInterval);
                            setTimeout(() => { window.location.href = data.redirect_to; }, 1200);
                        }

                        if (data.status === 'failed') {
                            this.isFailed     = true;
                            this.errorMessage = data.error ?? 'Something went wrong. Please try again.';
                            clearInterval(this.pollInterval);
                        }
                    } catch (e) {
                        // Network blip — keep polling silently
                    }
                },

                destroy() {
                    if (this.pollInterval) clearInterval(this.pollInterval);
                }
            }
        }
    </script>
    @endpush

</x-app-layout>
