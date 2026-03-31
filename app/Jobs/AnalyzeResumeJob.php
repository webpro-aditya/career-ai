<?php

namespace App\Jobs;

use App\Models\Resume;
use App\Models\Analysis;
use App\Services\GeminiService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Throwable;

class AnalyzeResumeJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries   = 2;
    public int $timeout = 120;

    public function __construct(private readonly Resume $resume) {}

    public function handle(GeminiService $gemini): void
    {
        $this->resume->markAs('analyzing');

        $data = $gemini->analyzeResume($this->resume->extracted_text);

        Analysis::create([
            'resume_id'               => $this->resume->id,
            'user_id'                 => $this->resume->user_id,
            'overall_score'           => $data['overall_score']            ?? 0,
            'clarity_score'           => $data['scores']['clarity']        ?? 0,
            'relevance_score'         => $data['scores']['relevance']      ?? 0,
            'impact_score'            => $data['scores']['impact']         ?? 0,
            'keyword_score'           => $data['scores']['keywords']       ?? 0,
            'format_score'            => $data['scores']['formatting']     ?? 0,
            'ats_score'               => $data['ats_score']                ?? 0,
            'section_feedback'        => $data['section_feedback']         ?? [],
            'action_verb_suggestions' => $data['action_verb_suggestions']  ?? [],
            'ats_issues'              => $data['ats_issues']               ?? [],
            'top_improvements'        => $data['top_improvements']         ?? [],
            'raw_gemini_response'     => json_encode($data),
        ]);

        $this->resume->markAs('analyzed');

        // Deduct credit after successful analysis
        $this->resume->user->deductCredit();

        // Cache the final status
        Cache::put("resume_status_{$this->resume->id}", 'analyzed', now()->addHours(2));
    }

    public function failed(Throwable $exception): void
    {
        Log::error('AnalyzeResumeJob failed', [
            'resume_id' => $this->resume->id,
            'error'     => $exception->getMessage(),
        ]);
        $this->resume->markAs('failed', 'AI analysis failed. Please try again.');
    }
}
