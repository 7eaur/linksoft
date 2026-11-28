<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ArabicDemoArticleSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            $arabic = DB::table('languages')->where('short_name', 'ar')->lockForUpdate()->first();
            $english = DB::table('languages')->where('short_name', 'en')->value('id');

            if (!$arabic || !$english) {
                throw new \RuntimeException('Run the Arabic language migration before seeding demo articles.');
            }

            $translations = require resource_path('lang/ar/demo-articles.php');
            DB::table('blog_details')->where('language_id', $english)->orderBy('id')
                ->select(['id', 'blog_id', 'title', 'description'])->chunkById(100, function ($articles) use ($arabic, $translations) {
                    foreach ($articles as $article) {
                        $fingerprint = hash('sha256', $article->title . "\0" . $article->description);
                        if (!isset($translations[$fingerprint])) {
                            continue;
                        }

                        $details = DB::table('blog_details')->where('blog_id', $article->blog_id)->where('language_id', $arabic->id);
                        if ($details->exists()) {
                            continue;
                        }

                        DB::table('blog_details')->insert($translations[$fingerprint] + [
                            'blog_id' => $article->blog_id,
                            'language_id' => $arabic->id,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                    }
                });
        });
    }
}
