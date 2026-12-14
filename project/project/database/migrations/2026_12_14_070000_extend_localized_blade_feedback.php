<?php

use App\Services\LocalizationService;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    private const KEYS = [
        'Describe your blog details.',
        'Describe how to make a manual payment.',
        'Are you sure you want to proceed with the deletion of this card?',
        'Are you certain you want to proceed with the completion?',
        'Are you certain you want to proceed with the cancellation?',
        'Are you sure you want to proceed with the deletion of this service?',
        'Are you sure you want to proceed with the deletion of this category?',
        'Are you sure you want to proceed with the deletion of this coupon?',
        'Are you sure you want to proceed with the deletion of this currency?',
        'Are you sure you want to proceed with the deletion of this image?',
        'Are you sure you want to proceed with the deletion of this top up?',
        'Do you want to reject this identity verification?',
        'Add keywords',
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
