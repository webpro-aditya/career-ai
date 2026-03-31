<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Analysis extends Model
{
    protected $fillable = [
        'resume_id',
        'user_id',
        'overall_score',
        'clarity_score',
        'relevance_score',
        'impact_score',
        'keyword_score',
        'format_score',
        'ats_score',
        'section_feedback',
        'action_verb_suggestions',
        'ats_issues',
        'top_improvements',
        'raw_gemini_response',
    ];

    protected $casts = [
        'section_feedback'        => 'array',
        'action_verb_suggestions' => 'array',
        'ats_issues'              => 'array',
        'top_improvements'        => 'array',
    ];

    protected function casts(): array
    {
        return [
            'section_feedback'        => 'array',
            'action_verb_suggestions' => 'array',
            'ats_issues'              => 'array',
            'top_improvements'        => 'array',
        ];
    }

    public function resume(): BelongsTo
    {
        return $this->belongsTo(Resume::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Score label helper
    public function scoreLabel(int $score): string
    {
        return match(true) {
            $score >= 80 => 'Excellent',
            $score >= 60 => 'Good',
            $score >= 40 => 'Needs Work',
            default      => 'Poor',
        };
    }
}
