<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('basic_controls')->where('site_title', 'Update Card')
            ->update(['site_title' => 'أبديت كارد']);
        Cache::forget('ConfigureSetting');
    }

    public function down(): void
    {
        // The owner may subsequently edit the store name in Settings.
    }
};
