<?php

use App\Services\LocalizationService;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('language_catalog_publications')) {
            Schema::create('language_catalog_publications', function (Blueprint $table) {
                $table->unsignedBigInteger('language_id')->primary();
                $table->json('catalog');
                $table->foreign('language_id')->references('id')->on('languages')->cascadeOnDelete();
            });
        }

        if (DB::table('languages')->where('short_name', 'en')->exists()
            && !DB::table('language_catalog_publications')->exists()) {
            app(LocalizationService::class)->publishBundledEnglish();
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('language_catalog_publications');
    }
};
