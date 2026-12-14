<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('page_details', 'custom_link')) {
            Schema::table('page_details', fn (Blueprint $table) => $table->text('custom_link')->nullable());
        }
    }

    public function down(): void
    {
        // Existing menu layout and localized links remain safe on application rollback.
    }
};
