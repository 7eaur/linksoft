<?php

use App\Services\LocalizationService;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    private const KEYS = [
        'Unable to load users. Please refresh the page and try again.',
        'Google Authenticator Has Been Enabled.',
        'Wrong Verification Code.',
        'Incorrect password. Please try again.',
        'Two-step authentication disabled successfully.',
        'Mail has been sent',
        'Subscribed successfully',
        'Invalid Request',
        'This is DEMO version. You can just explore all the features but can\'t take any action.',
        'Please submit KYC information to access all the resource',
        'Your KYC is not approved yet',
    ];

    public function up(): void
    {
        app(LocalizationService::class)->extendPublishedEnglishInterface(self::KEYS);
    }

    public function down(): void
    {
        // Retain approved copy and editor changes on code rollback.
    }
};
