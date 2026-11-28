<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ArabicDemoPolicySeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            $arabic = DB::table('languages')->where('short_name', 'ar')->lockForUpdate()->first();
            $english = DB::table('languages')->where('short_name', 'en')->value('id');

            if (!$arabic || !$english) {
                throw new \RuntimeException('Run the Arabic language migration before seeding demo policies.');
            }

            $translations = require resource_path('lang/ar/demo-policies.php');
            $sourcePages = DB::table('page_details')
                ->join('pages', 'pages.id', '=', 'page_details.page_id')
                ->where('page_details.language_id', $english)
                ->whereIn('pages.slug', ['privacy-and-policy', 'terms-and-conditions', 'cookie-policy'])
                ->whereIn('pages.template_name', ['light', 'dark'])
                ->whereNull('page_details.sections')
                ->orderBy('page_details.id')
                ->get(['page_details.page_id', 'page_details.name', 'page_details.content']);

            foreach ($sourcePages as $page) {
                $fingerprint = hash('sha256', $page->name . "\0" . $page->content);
                if (!isset($translations[$fingerprint])) {
                    continue;
                }

                $details = DB::table('page_details')->where('page_id', $page->page_id)->where('language_id', $arabic->id);
                if ($details->exists()) {
                    continue;
                }

                [$name, $content] = $translations[$fingerprint];
                DB::table('page_details')->insert([
                    'page_id' => $page->page_id,
                    'language_id' => $arabic->id,
                    'name' => $name,
                    'content' => $content,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        });
    }
}
