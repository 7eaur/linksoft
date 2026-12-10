<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private const TABLES = ['categories', 'cards', 'card_services', 'top_ups', 'top_up_services'];

    public function up(): void
    {
        foreach (self::TABLES as $name) {
            $columns = array_filter(['name_ar', 'name_en'], fn ($column) => !Schema::hasColumn($name, $column));
            if ($columns !== []) {
                Schema::table($name, function (Blueprint $table) use ($columns) {
                    foreach ($columns as $column) {
                        $table->string($column)->nullable();
                    }
                });
            }
        }
    }

    public function down(): void
    {
        // Allow older code to run without discarding translations entered by the store.
    }
};
