<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        foreach (['name_ar', 'name_en'] as $column) {
            if (!Schema::hasColumn('campaigns', $column)) {
                Schema::table('campaigns', fn (Blueprint $table) => $table->string($column)->nullable());
            }
        }
    }

    public function down(): void
    {
        // Preserve revised campaign copy for the next roll-forward.
    }
};
