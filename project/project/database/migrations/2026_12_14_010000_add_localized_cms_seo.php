<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        foreach (['pages', 'blogs'] as $table) {
            if (!Schema::hasColumn($table, 'localized_seo')) {
                Schema::table($table, fn (Blueprint $blueprint) => $blueprint->json('localized_seo')->nullable());
            }
        }
    }

    public function down(): void
    {
        // An application rollback must not erase SEO authored in either language.
    }
};
