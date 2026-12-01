<?php

use Database\Seeders\UpdateCardStorefrontSeeder;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        (new UpdateCardStorefrontSeeder())->run();
    }

    public function down(): void
    {
        // Page and identity records may have been edited since deployment.
        // Restore the pre-storefront database backup if a data rollback is required.
    }
};
