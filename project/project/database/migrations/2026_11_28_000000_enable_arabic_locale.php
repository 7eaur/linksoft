<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::transaction(function () {
            $languages = DB::table('languages');
            $english = (clone $languages)->where('short_name', 'en')->first();
            $arabic = (clone $languages)->where('short_name', 'ar')->first();

            if (!$english) {
                $languages->insert([
                    'short_name' => 'en',
                    'name' => 'English',
                    'status' => 1,
                    'rtl' => 0,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            } elseif (!$english->status || $english->rtl) {
                (clone $languages)->where('id', $english->id)->update(['status' => 1, 'rtl' => 0]);
            }

            if (!$arabic) {
                $arabicId = $languages->insertGetId([
                    'short_name' => 'ar',
                    'name' => 'العربية',
                    'status' => 1,
                    'rtl' => 1,
                    'default_status' => 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            } else {
                $arabicId = $arabic->id;
                (clone $languages)->where('id', $arabicId)->update([
                    'status' => 1,
                    'rtl' => 1,
                    'default_status' => 1,
                ]);
            }

            (clone $languages)->where('id', '<>', $arabicId)->where('default_status', 1)
                ->update(['default_status' => 0]);
        });
    }

    public function down(): void
    {
        // Keep language rows and their content and notification templates.
        DB::transaction(function () {
            DB::table('languages')->where('default_status', 1)->update(['default_status' => 0]);
            DB::table('languages')->where('short_name', 'en')->update(['default_status' => 1]);
        });
    }
};
