<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

return new class extends Migration
{
    public function up(): void
    {
        $path = 'identity/update-card-logo.webp';
        $disk = Storage::disk('local');
        if (!$disk->put($path, file_get_contents(base_path('assets/identity/update-card-logo.webp')), 'public')) {
            throw new \RuntimeException('Unable to save store logo.');
        }

        DB::transaction(function () use ($path) {
            $settings = DB::table('basic_controls')->orderBy('id')->lockForUpdate()->first();
            if (!$settings) {
                throw new \RuntimeException('Store settings not found.');
            }
            DB::table('basic_controls')->where('id', $settings->id)->update([
                'site_title' => 'أبديت كارد',
                'logo' => $path, 'logo_driver' => 'local',
                'admin_logo' => $path, 'admin_logo_driver' => 'local',
                'admin_dark_mode_logo' => $path, 'admin_dark_mode_logo_driver' => 'local',
            ]);
        });
        Cache::forget('ConfigureSetting');
    }

    public function down(): void
    {
        // Restore the settings backup for an owner-approved rollback.
    }
};
