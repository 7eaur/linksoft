<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ArabicDemoNotificationSeeder extends Seeder
{
    private const TRANSLATED_COLUMNS = ['name', 'subject', 'email', 'sms', 'in_app', 'push'];

    public function run(): void
    {
        DB::transaction(function () {
            $arabic = DB::table('languages')->where('short_name', 'ar')->lockForUpdate()->first();
            $english = DB::table('languages')->where('short_name', 'en')->first();

            if (!$arabic || !$english) {
                throw new \RuntimeException('Run the Arabic language migration before seeding notifications.');
            }

            $translations = require resource_path('lang/ar/demo-notifications.php');
            $templates = DB::table('notification_templates')->where('language_id', $english->id)->orderBy('id')->get();

            foreach ($templates as $template) {
                $row = (array) $template;

                foreach (self::TRANSLATED_COLUMNS as $column) {
                    $source = trim($row[$column] ?? '');
                    if ($source === '') {
                        continue;
                    }

                    if (!isset($translations[$source])) {
                        // Leave customized templates and unmatched placeholders for editorial review.
                        continue 2;
                    }

                    $row[$column] = $translations[$source];
                }

                $alreadyExists = DB::table('notification_templates')->where([
                    'language_id' => $arabic->id,
                    'template_key' => $template->template_key,
                    'notify_for' => $template->notify_for,
                ])->exists();

                if ($alreadyExists) {
                    continue;
                }

                unset($row['id']);
                DB::table('notification_templates')->insert(array_replace($row, [
                    'language_id' => $arabic->id,
                    'lang_code' => 'ar',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]));
            }
        });
    }
}
