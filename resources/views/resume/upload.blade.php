<x-app-layout>
    <x-slot name="title">Upload Resume</x-slot>

    <div class="max-w-2xl mx-auto">

        {{-- Page Header --}}
        <div class="mb-8">
            <a href="{{ route('dashboard') }}"
                class="inline-flex items-center gap-1.5 text-sm text-zinc-500 dark:text-zinc-400 hover:text-zinc-800 dark:hover:text-zinc-200 transition-colors mb-4">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <polyline points="15,18 9,12 15,6" />
                </svg>
                Back to dashboard
            </a>
            <h1 class="text-2xl font-bold text-zinc-900 dark:text-zinc-50 font-['Cabinet_Grotesk',sans-serif]">
                Upload Your Resume
            </h1>
            <p class="mt-1 text-sm text-zinc-500 dark:text-zinc-400">
                PDF or DOCX · Max 5MB · Uses 1 credit
                <span class="ml-2 font-medium text-teal-600 dark:text-teal-400">
                    ({{ auth()->user()->review_credits }} remaining)
                </span>
            </p>
        </div>

        {{-- No Credits Warning --}}
        @if(auth()->user()->review_credits <= 0)
            <div class="mb-6 flex items-start gap-3 px-4 py-4 rounded-xl bg-amber-50 dark:bg-amber-900/20 border border-amber-200 dark:border-amber-800">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="shrink-0 text-amber-600 dark:text-amber-400 mt-0.5">
                <path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z" />
                <line x1="12" y1="9" x2="12" y2="13" />
                <line x1="12" y1="17" x2="12.01" y2="17" />
            </svg>
            <div class="flex-1">
                <p class="text-sm font-medium text-amber-800 dark:text-amber-300">No credits remaining</p>
                <p class="text-sm text-amber-700 dark:text-amber-400 mt-0.5">
                    You've used all your free review credits.
                    <a href="{{ route('pricing') }}"
                        class="font-semibold underline underline-offset-2 hover:text-amber-900 dark:hover:text-amber-200 transition-colors">
                        Upgrade to Pro →
                    </a>
                </p>
            </div>
    </div>
    @endif


    {{-- Validation Errors --}}
    @if ($errors->any())
    <div class="mb-6 flex items-start gap-3 px-4 py-4 rounded-xl bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="shrink-0 text-red-600 dark:text-red-400 mt-0.5">
            <circle cx="12" cy="12" r="10" />
            <line x1="12" y1="8" x2="12" y2="12" />
            <line x1="12" y1="16" x2="12.01" y2="16" />
        </svg>
        <ul class="text-sm text-red-700 dark:text-red-300 space-y-0.5">
            @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    {{-- Upload Form --}}
    <form
        method="POST"
        action="{{ route('resume.store') }}"
        enctype="multipart/form-data"
        x-data="resumeUpload()"
        @submit.prevent="submit($el)">
        @csrf

        {{-- Drop Zone --}}
        <div
            class="relative border-2 border-dashed rounded-xl transition-colors cursor-pointer mb-6"
            :class="dragging
                    ? 'border-teal-500 bg-teal-50 dark:bg-teal-900/20'
                    : 'border-zinc-300 dark:border-zinc-700 bg-zinc-50 dark:bg-zinc-900 hover:border-zinc-400 dark:hover:border-zinc-600'"
            @dragover.prevent="dragging = true"
            @dragleave.prevent="dragging = false"
            @drop.prevent="handleDrop($event)"
            @click="$refs.fileInput.click()">
            <input
                type="file"
                name="resume"
                accept=".pdf,.docx"
                class="sr-only"
                x-ref="fileInput"
                @change="handleFile($event)"
                required>

            <div class="flex flex-col items-center justify-center py-12 px-6 text-center select-none">

                {{-- Icon --}}
                <div class="w-12 h-12 rounded-full flex items-center justify-center mb-4 transition-colors"
                    :class="fileName ? 'bg-teal-100 dark:bg-teal-900/40' : 'bg-zinc-100 dark:bg-zinc-800'">
                    <template x-if="!fileName">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" class="text-zinc-400">
                            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" />
                            <polyline points="17,8 12,3 7,8" />
                            <line x1="12" y1="3" x2="12" y2="15" />
                        </svg>
                    </template>
                    <template x-if="fileName">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" class="text-teal-600 dark:text-teal-400">
                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                            <polyline points="14,2 14,8 20,8" />
                        </svg>
                    </template>
                </div>

                {{-- Text --}}
                <template x-if="!fileName">
                    <div>
                        <p class="text-sm font-medium text-zinc-700 dark:text-zinc-300">
                            Drop your resume here, or <span class="text-teal-600 dark:text-teal-400">browse</span>
                        </p>
                        <p class="text-xs text-zinc-400 dark:text-zinc-500 mt-1">PDF or DOCX up to 5MB</p>
                    </div>
                </template>
                <template x-if="fileName">
                    <div>
                        <p class="text-sm font-semibold text-zinc-800 dark:text-zinc-200" x-text="fileName"></p>
                        <p class="text-xs text-zinc-400 dark:text-zinc-500 mt-1" x-text="fileSize"></p>
                        <button
                            type="button"
                            class="mt-2 text-xs text-red-500 hover:text-red-700 dark:hover:text-red-400 transition-colors"
                            @click.stop="clearFile()">
                            Remove file
                        </button>
                    </div>
                </template>
            </div>
        </div>

        {{-- File type badges --}}
        <div class="flex items-center gap-2 mb-8">
            <span class="text-xs text-zinc-400 dark:text-zinc-500">Supported formats:</span>
            <span class="text-xs font-medium px-2 py-0.5 rounded-full bg-zinc-100 dark:bg-zinc-800 text-zinc-600 dark:text-zinc-400">PDF</span>
            <span class="text-xs font-medium px-2 py-0.5 rounded-full bg-zinc-100 dark:bg-zinc-800 text-zinc-600 dark:text-zinc-400">DOCX</span>
        </div>

        {{-- Submit --}}
        <button
            type="submit"
            :disabled="!fileName || submitting || {{ auth()->user()->review_credits <= 0 ? 'true' : 'false' }}"
            class="w-full flex items-center justify-center gap-2 px-5 py-3 bg-teal-600 hover:bg-teal-700 disabled:bg-zinc-200 dark:disabled:bg-zinc-700 disabled:text-zinc-400 dark:disabled:text-zinc-500 disabled:cursor-not-allowed text-white font-medium text-sm rounded-xl transition-colors">
            <template x-if="!submitting">
                <span>Analyze Resume — uses 1 credit</span>
            </template>
            <template x-if="submitting">
                <span class="flex items-center gap-2">
                    <svg class="animate-spin w-4 h-4" viewBox="0 0 24 24" fill="none">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z" />
                    </svg>
                    Uploading…
                </span>
            </template>
        </button>

    </form>

    {{-- Info note --}}
    <p class="mt-6 text-xs text-zinc-400 dark:text-zinc-500 text-center">
        Your resume is stored securely and used only to generate your analysis. It is never shared.
    </p>

    </div>

    @push('scripts')
    <script>
        function resumeUpload() {
            return {
                fileName: null,
                fileSize: null,
                dragging: false,
                submitting: false,

                handleFile(event) {
                    const file = event.target.files[0];
                    if (file) this.setFile(file);
                },

                handleDrop(event) {
                    this.dragging = false;
                    const file = event.dataTransfer.files[0];
                    if (file) {
                        // Assign to actual input
                        const dt = new DataTransfer();
                        dt.items.add(file);
                        this.$refs.fileInput.files = dt.files;
                        this.setFile(file);
                    }
                },

                setFile(file) {
                    const allowed = ['application/pdf', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'];
                    if (!allowed.includes(file.type) && !file.name.match(/\.(pdf|docx)$/i)) {
                        alert('Please upload a PDF or DOCX file only.');
                        return;
                    }
                    if (file.size > 5 * 1024 * 1024) {
                        alert('File size must be under 5MB.');
                        return;
                    }
                    this.fileName = file.name;
                    this.fileSize = (file.size / 1024).toFixed(0) + ' KB';
                },

                clearFile() {
                    this.fileName = null;
                    this.fileSize = null;
                    this.$refs.fileInput.value = '';
                },

                submit(form) {
                    if (!this.fileName) return;
                    this.submitting = true;
                    form.submit();
                }
            }
        }
    </script>
    @endpush

</x-app-layout>