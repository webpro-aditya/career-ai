<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Fix extracted_text and error_message columns
        DB::statement('ALTER TABLE resumes 
            MODIFY extracted_text LONGTEXT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL,
            MODIFY error_message TEXT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL
        ');

        // Fix the whole table charset while we're here
        DB::statement('ALTER TABLE resumes CONVERT TO CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci');
    }

    public function down(): void
    {
        DB::statement('ALTER TABLE resumes 
            MODIFY extracted_text LONGTEXT NULL,
            MODIFY error_message VARCHAR(255) NULL
        ');
    }
};
