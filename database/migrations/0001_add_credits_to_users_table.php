<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->unsignedSmallInteger('review_credits')->default(3)->after('email');
            $table->string('target_role')->nullable()->after('review_credits');
            $table->enum('experience_level', ['fresher', 'junior', 'mid', 'senior', 'lead'])->default('mid')->after('target_role');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['review_credits', 'target_role', 'experience_level']);
        });
    }
};
