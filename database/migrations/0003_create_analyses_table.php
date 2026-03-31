<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('analyses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('resume_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();

            // Scores (stored as tinyint for efficiency)
            $table->unsignedTinyInteger('overall_score')->default(0);
            $table->unsignedTinyInteger('clarity_score')->default(0);
            $table->unsignedTinyInteger('relevance_score')->default(0);
            $table->unsignedTinyInteger('impact_score')->default(0);
            $table->unsignedTinyInteger('keyword_score')->default(0);
            $table->unsignedTinyInteger('format_score')->default(0);
            $table->unsignedTinyInteger('ats_score')->default(0);

            // Structured feedback (stored as JSON)
            $table->json('section_feedback')->nullable();        // {summary, experience, skills, education}
            $table->json('action_verb_suggestions')->nullable(); // {weak: [], replacements: {}}
            $table->json('ats_issues')->nullable();             // []
            $table->json('top_improvements')->nullable();       // []

            // Raw AI response for debugging
            $table->longText('raw_gemini_response')->nullable();

            $table->timestamps();

            $table->index(['user_id', 'created_at']);
            $table->index('resume_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('analyses');
    }
};
