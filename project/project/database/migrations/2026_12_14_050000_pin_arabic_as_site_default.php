<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::transaction(function () {
            $rows = DB::table('languages')->orderBy('id')->lockForUpdate()->get(['id', 'short_name']);
            $arabic = $rows->where('short_name', 'ar');
            if ($arabic->count() !== 1) {
                return;
            }

            $id = $arabic->first()->id;
            DB::table('languages')->where('id', '<>', $id)->where('default_status', 1)->update(['default_status' => 0]);
            DB::table('languages')->where('id', $id)->update(['default_status' => 1, 'status' => 1, 'rtl' => 1]);
        });

        Cache::forget('language');
        Cache::forget('footer_language');
    }

    public function down(): void
    {
        // Preserve the owner's Arabic-default decision when rolling back unrelated code.
    }
};
