<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use RuntimeException;

class GeminiService
{
    private string $apiKey;
    private string $model;
    private string $baseUrl = 'https://generativelanguage.googleapis.com/v1beta/models';

    public function __construct()
    {
        $this->apiKey = config('services.gemini.key');
        $this->model = config('services.gemini.model', 'gemini-2.5-flash');
    }

    /**
     * Analyze a resume and return structured feedback.
     */
    public function analyzeResume(string $resumeText): array
    {
        $prompt = $this->buildResumeAnalysisPrompt($resumeText);
        $raw = $this->call($prompt, systemInstruction: $this->careerCounselorInstruction(), jsonMode: true);

        return $this->parseJsonResponse($raw);
    }

    /**
     * Match resume against a job description.
     */
    public function matchJob(string $resumeText, string $jobDescription): array
    {
        $jd     = \Illuminate\Support\Str::limit($jobDescription, 8000);
        $prompt = $this->buildJobMatchPrompt($resumeText, $jd);
        $raw = $this->call($prompt, systemInstruction: $this->careerCounselorInstruction(), jsonMode: true);

        return $this->parseJsonResponse($raw);
    }

    /**
     * Generate a cover letter.
     */
    public function generateCoverLetter(
        string $resumeSummary,
        string $jobTitle,
        string $companyName,
        array $matchedKeywords
    ): string {
        $keywords = implode(', ', array_slice($matchedKeywords, 0, 8));
        $prompt   = $this->buildCoverLetterPrompt($resumeSummary, $jobTitle, $companyName, $keywords);

        return trim($this->call($prompt));
    }

    // ─── Private: API Call ────────────────────────────────────────

    private function call(string $prompt, ?string $systemInstruction = null, bool $jsonMode = false): string
    {
        $url  = "{$this->baseUrl}/{$this->model}:generateContent?key={$this->apiKey}";

        $body = [
            'contents' => [
                ['role' => 'user', 'parts' => [['text' => $prompt]]],
            ],
            'generationConfig' => array_filter([
                'temperature'      => 0.3,
                'maxOutputTokens'  => 8192,
                'responseMimeType' => $jsonMode ? 'application/json' : null,
            ]),
        ];

        if ($systemInstruction) {
            $body['system_instruction'] = ['parts' => [['text' => $systemInstruction]]];
        }

        $response = Http::withOptions(['timeout' => 60])
            ->post($url, $body);

        if ($response->failed()) {
            Log::error('Gemini API error', [
                'status' => $response->status(),
                'body'   => $response->body(),
            ]);
            throw new RuntimeException("Gemini API request failed: {$response->status()}");
        }

        return data_get($response->json(), 'candidates.0.content.parts.0.text', '');
    }

    // ─── Private: JSON Parser ─────────────────────────────────────

    private function parseJsonResponse(string $raw): array
    {
        // Strip markdown code fences if present
        $clean = preg_replace('/^```(?:json)?\s*/m', '', $raw);
        $clean = preg_replace('/\s*```$/m', '', $clean);
        $clean = trim($clean);

        $decoded = json_decode($clean, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            Log::warning('Gemini JSON parse failed', ['raw' => $raw]);
            throw new RuntimeException('Failed to parse Gemini JSON response: ' . json_last_error_msg());
        }

        return $decoded;
    }

    // ─── Private: System Instructions ────────────────────────────

    private function careerCounselorInstruction(): string
    {
        return 'You are an expert career counselor and ATS specialist with 15 years of experience reviewing resumes for top tech and enterprise companies. You provide specific, data-driven, actionable feedback. Always respond with valid JSON only — no markdown fences, no explanation outside the JSON structure.';
    }

    // ─── Private: Prompts ─────────────────────────────────────────

    private function buildResumeAnalysisPrompt(string $resumeText): string
    {
        return <<<PROMPT
Analyze the resume below and return a JSON object with EXACTLY this structure:

{
  "overall_score": <integer 0-100>,
  "scores": {
    "clarity": <integer 0-100>,
    "relevance": <integer 0-100>,
    "impact": <integer 0-100>,
    "keywords": <integer 0-100>,
    "formatting": <integer 0-100>
  },
  "ats_score": <integer 0-100>,
  "section_feedback": {
    "summary": "<specific, actionable feedback for the summary/objective section>",
    "experience": "<specific feedback on work experience bullets, impact, and metrics>",
    "skills": "<feedback on skills section completeness and relevance>",
    "education": "<feedback on education section>",
    "overall_structure": "<feedback on overall resume structure and flow>"
  },
  "action_verb_suggestions": {
    "weak_phrases_found": ["<phrase1>", "<phrase2>"],
    "replacements": {"<weak phrase>": "<strong alternative>"}
  },
  "ats_issues": ["<specific ATS problem 1>", "<specific ATS problem 2>"],
  "top_improvements": [
    "<most critical specific improvement>",
    "<second most important improvement>",
    "<third improvement>"
  ],
  "detected_industry": "<inferred industry/role type>",
  "years_experience_detected": <integer or null>
}

RESUME TEXT:
{$resumeText}
PROMPT;
    }

    private function buildJobMatchPrompt(string $resumeText, string $jd): string
    {
        return <<<PROMPT
Compare the resume against the job description and return a JSON object with EXACTLY this structure:

{
  "match_score": <integer 0-100>,
  "matched_keywords": ["<keyword1>", "<keyword2>"],
  "missing_keywords": ["<missing1>", "<missing2>"],
  "experience_gap": "<specific description of experience gaps>",
  "strengths": ["<why this candidate fits>", "<another strength>"],
  "suggestions": [
    "<specific change to make to the resume for this role>",
    "<another specific suggestion>"
  ]
}

RESUME:
{$resumeText}

JOB DESCRIPTION:
{$jd}
PROMPT;
    }

    private function buildCoverLetterPrompt(
        string $resumeSummary,
        string $jobTitle,
        string $companyName,
        string $keywords
    ): string {
        return <<<PROMPT
Write a professional cover letter for this candidate.

Target role: {$jobTitle} at {$companyName}
Key skills to highlight: {$keywords}
Candidate background summary: {$resumeSummary}

Format: 3 well-structured paragraphs:
- Opening: Specific hook about why THIS role and company, not generic.
- Middle: 2 concrete achievements from their background relevant to the role, with metrics if possible.
- Closing: Confident call to action.

Tone: Professional, confident, and concise. Do NOT use phrases like "I am writing to express my interest" or "I believe I would be a great fit".
Return plain text only.
PROMPT;
    }
}
