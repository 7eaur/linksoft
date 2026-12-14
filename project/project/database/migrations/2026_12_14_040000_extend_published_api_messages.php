<?php

use App\Services\LocalizationService;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    private const KEYS = [
        'Card not found',
        'Data not found',
        'Gateway not found.',
        'Order not found.',
        'Slug is required.',
        'Top-up not found.',
        'Top Up not found',
        'Insufficient Balance',
        'Sell Post Offer data not found',
        'Sell Post data not found',
        'This post already sold or not available to sell',
        'The given data was invalid.',
    ];

    public function up(): void
    {
        app(LocalizationService::class)->extendPublishedEnglishInterface(self::KEYS);
    }

    public function down(): void
    {
        // Do not remove editor-authored overrides or translations during rollback.
    }
};
