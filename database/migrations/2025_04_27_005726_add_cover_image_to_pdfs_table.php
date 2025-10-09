<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Check if the column already exists before trying to add it
        if (!Schema::hasColumn('pdfs', 'cover_image')) {
            Schema::table('pdfs', function (Blueprint $table) {
                $table->string('cover_image')->nullable()->after('file_path');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn('pdfs', 'cover_image')) {
            Schema::table('pdfs', function (Blueprint $table) {
                $table->dropColumn('cover_image');
            });
        }
    }
};
