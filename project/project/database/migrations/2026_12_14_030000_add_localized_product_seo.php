<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        foreach (['cards', 'top_ups'] as $table) {
            if (!Schema::hasColumn($table, 'localized_seo')) {
                Schema::table($table, fn (Blueprint $blueprint) => $blueprint->json('localized_seo')->nullable());
            }
        }
    }

    public function down(): void
    {
        // Keep SEO edited after release when rolling the application back.
    }
};
