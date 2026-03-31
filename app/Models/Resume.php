<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Cache;

class Resume extends Model
{
    protected $fillable = [
        'user_id',
        'original_filename',
        'file_path',
        'file_type',
        'extracted_text',
        'status',
        'error_message',
    ];

    protected $casts = [
        'section_feedback'        => 'array',
        'action_verb_suggestions' => 'array',
        'ats_issues'              => 'array',
        'top_improvements'        => 'array',
    ];

    // ─── Relationships ────────────────────────────────────────────
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function analysis(): HasOne
    {
        return $this->hasOne(Analysis::class)->latestOfMany();
    }

    public function jobMatches(): HasMany
    {
        return $this->hasMany(JobMatch::class);
    }

    // ─── Status Helpers ───────────────────────────────────────────
    public function isReady(): bool
    {
        return $this->status === 'analyzed';
    }

    public function isFailed(): bool
    {
        return $this->status === 'failed';
    }

    public function isProcessing(): bool
    {
        return in_array($this->status, ['uploaded', 'parsing', 'parsed', 'analyzing']);
    }

    public function markAs(string $status, ?string $error = null): void
    {
        $this->update([
            'status'        => $status,
            'error_message' => $error ? mb_substr($error, 0, 500) : null,
        ]);
        Cache::forget("resume_status_{$this->id}");
    }

    public function latestAnalysis()
    {
        return $this->hasOne(Analysis::class)->latest();
    }
}
