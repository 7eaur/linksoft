<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        foreach (['cards', 'top_ups'] as $table) {
            if (!Schema::hasColumn($table, 'localized_copy')) {
                Schema::table($table, fn (Blueprint $blueprint) => $blueprint->json('localized_copy')->nullable());
            }
        }
    }

    public function down(): void
    {
        // Preserve editor-authored translations on a code rollback.
    }
};
