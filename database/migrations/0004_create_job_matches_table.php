<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('job_matches', function (Blueprint $table) {
            $table->id();
            $table->foreignId('resume_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();

            $table->string('job_title')->nullable();
            $table->string('company_name')->nullable();
            $table->text('job_description');

            $table->unsignedTinyInteger('match_score')->default(0);
            $table->json('matched_keywords')->nullable();
            $table->json('missing_keywords')->nullable();
            $table->text('experience_gap')->nullable();
            $table->json('strengths')->nullable();
            $table->json('suggestions')->nullable();

            $table->longText('cover_letter')->nullable();
            $table->enum('status', ['pending', 'matched', 'cover_letter_generated', 'failed'])->default('pending');

            $table->timestamps();

            $table->index(['resume_id', 'created_at']);
            $table->index(['user_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('job_matches');
    }
};
