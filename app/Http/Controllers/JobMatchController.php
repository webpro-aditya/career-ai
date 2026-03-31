<?php

namespace App\Http\Controllers;

use App\Models\JobMatch;
use App\Models\Resume;
use App\Services\GeminiService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class JobMatchController extends Controller
{
    public function store(Request $request, Resume $resume)
    {
        Gate::authorize('view', $resume);

        $request->validate([
            'job_description' => ['required', 'string', 'min:100'],
            'job_title'       => ['nullable', 'string', 'max:100'],
            'company_name'    => ['nullable', 'string', 'max:100'],
        ]);

        if (! $request->user()->hasCredits()) {
            return back()->withErrors(['credits' => 'No credits remaining.']);
        }

        $gemini = app(GeminiService::class);
        $data   = $gemini->matchJob($resume->extracted_text, $request->job_description);

        $coverLetter = $gemini->generateCoverLetter(
            resumeSummary:   \Illuminate\Support\Str::limit($resume->extracted_text, 1500),
            jobTitle:        $request->job_title    ?? 'this role',
            companyName:     $request->company_name ?? 'your company',
            matchedKeywords: $data['matched_keywords'] ?? [],
        );

        $match = JobMatch::create([
            'resume_id'        => $resume->id,
            'user_id'          => $request->user()->id,
            'job_title'        => $request->job_title,
            'company_name'     => $request->company_name,
            'job_description'  => $request->job_description,
            'match_score'      => $data['match_score']      ?? 0,
            'matched_keywords' => $data['matched_keywords'] ?? [],
            'missing_keywords' => $data['missing_keywords'] ?? [],
            'experience_gap'   => $data['experience_gap']   ?? null,
            'strengths'        => $data['strengths']        ?? [],
            'suggestions'      => $data['suggestions']      ?? [],
            'cover_letter'     => $coverLetter,
            'status'           => 'cover_letter_generated',
        ]);

        $request->user()->deductCredit();

        return redirect()->route('job-match.show', [$resume, $match]);
    }

    public function show(Resume $resume, JobMatch $jobMatch)
    {
        Gate::authorize('view', $resume);

        return view('resume.job-match', compact('resume', 'jobMatch'));
    }
}
