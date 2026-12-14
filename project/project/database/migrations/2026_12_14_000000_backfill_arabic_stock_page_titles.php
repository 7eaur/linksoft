<?php

use Database\Seeders\ArabicStockPageSeeder;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        (new ArabicStockPageSeeder())->run();
    }

    public function down(): void
    {
        // Keep translations that editors may have changed since the backfill.
    }
};
