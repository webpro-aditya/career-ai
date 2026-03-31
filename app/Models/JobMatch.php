<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class JobMatch extends Model
{
    protected $fillable = [
        'resume_id',
        'user_id',
        'job_title',
        'company_name',
        'job_description',
        'match_score',
        'matched_keywords',
        'missing_keywords',
        'experience_gap',
        'strengths',
        'suggestions',
        'cover_letter',
        'status',
    ];

    protected $casts = [
        'matched_keywords' => 'array',
        'missing_keywords' => 'array',
        'strengths'        => 'array',
        'suggestions'      => 'array',
    ];


    protected function casts(): array
    {
        return [
            'matched_keywords' => 'array',
            'missing_keywords' => 'array',
            'strengths'        => 'array',
            'suggestions'      => 'array',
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
}
