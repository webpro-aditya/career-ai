<?php

namespace App\Jobs;

use App\Models\Resume;
use App\Services\ResumeParserService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Throwable;

class ParseResumeJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries   = 3;
    public int $timeout = 120;
    public int $backoff = 10;

    public function __construct(private readonly Resume $resume) {}

    public function handle(ResumeParserService $parser): void
    {
        $this->resume->markAs('parsing');

        $fullPath = Storage::disk('local')->path($this->resume->file_path);

        $text = $parser->extract($fullPath, $this->resume->file_type);

        if (empty(trim($text))) {
            $this->resume->markAs('failed', 'Could not extract text from file. Please ensure the file is not scanned/image-based.');
            return;
        }

        $this->resume->update([
            'extracted_text' => $text,
            'status'         => 'parsed',
        ]);

        // Chain to analysis job
        AnalyzeResumeJob::dispatch($this->resume);
    }

    public function failed(Throwable $exception): void
    {
        Log::error('ParseResumeJob failed', [
            'resume_id' => $this->resume->id,
            'error'     => $exception->getMessage(),
        ]);
        $this->resume->markAs('failed', 'File parsing failed: ' . $exception->getMessage());
    }
}
