<?php

use Database\Seeders\ArabicDemoArticleSeeder;
use Database\Seeders\ArabicDemoContentSeeder;
use Database\Seeders\ArabicDemoNotificationSeeder;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::transaction(function () {
            (new ArabicDemoContentSeeder())->run();
            (new ArabicDemoArticleSeeder())->run();
            (new ArabicDemoNotificationSeeder())->run();
        });

    }

    public function down(): void
    {
        // Translations can be edited after release, so rolling back code keeps them.
    }
};
