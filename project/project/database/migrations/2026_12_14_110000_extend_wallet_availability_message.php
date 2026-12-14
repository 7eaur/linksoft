<?php

use App\Services\LocalizationService;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    private const KEYS = ['No payment methods are currently available.'];

    public function up(): void
    {
        app(LocalizationService::class)->extendPublishedEnglishInterface(self::KEYS);
    }

    public function down(): void
    {
        // Retain approved copy and editor changes on code rollback.
    }
};
