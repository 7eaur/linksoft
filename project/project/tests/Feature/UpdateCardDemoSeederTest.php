<?php

namespace Tests\Feature;

use App\Models\BasicControl;
use App\Models\Card;
use App\Models\Category;
use App\Models\Content;
use App\Models\Currency;
use App\Models\TopUp;
use Database\Seeders\UpdateCardDemoSeeder;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class UpdateCardDemoSeederTest extends TestCase
{
    use DatabaseTransactions;

    private function catalog(): array
    {
        return json_decode(file_get_contents(database_path('seeders/data/update-card-demo.json')), true, 512, JSON_THROW_ON_ERROR);
    }

    public function test_catalog_is_repeatable_and_keeps_admin_edits_and_existing_data(): void
    {
        $before = DB::table('codes')->count();
        $this->seed(UpdateCardDemoSeeder::class);
        $this->assertSame('USD', BasicControl::first()->base_currency);
        $this->assertEquals(1, Currency::where('code', 'USD')->value('rate'));
        $this->assertSame(['USD'], Currency::where('status', 1)->pluck('code')->all());
        $counts = [];
        foreach ($this->catalog()['categories'] as $section) {
            $category = Category::where(['name' => $section['name'], 'type' => $section['type']])->firstOrFail();
            $this->assertEquals(count($section['products']), $category->active_children);
            $class = $section['type'] === 'card' ? Card::class : TopUp::class;
            $counts[$section['type']] = $class::count();
        }
        $item = TopUp::where('slug', slug('ببجي موبايل'))->firstOrFail();
        $item->description = '<p>وصف حرره صاحب المتجر</p>';
        $item->save();
        $service = $item->services()->first();
        $service->price = 17.25;
        $service->save();
        $item->activeServices;
        $ids = $item->services()->pluck('id')->all();
        $this->seed(UpdateCardDemoSeeder::class);
        $this->assertSame($item->description, $item->fresh()->description);
        $this->assertEquals(17.25, $service->fresh()->price);
        $this->assertSame($ids, $item->services()->pluck('id')->all());
        $this->assertSame($counts['card'], Card::count());
        $this->assertSame($counts['top_up'], TopUp::count());
        $this->assertSame($before, DB::table('codes')->count());
    }

    public function test_product_detail_pages_render_with_the_copied_images_in_both_languages_and_themes(): void
    {
        $this->seed(UpdateCardDemoSeeder::class);
        foreach ($this->catalog()['categories'] as $section) {
            $class = $section['type'] === 'card' ? Card::class : TopUp::class;
            foreach ($section['products'] as $source) {
                $item = $class::where('slug', slug($source['name']))->firstOrFail();
                $this->assertSame($source['sha256'], hash_file('sha256', Storage::disk('local')->path($source['image'])));
                $this->assertCount(count($source['variants']), $item->activeServices);
                $url = $section['type'] === 'card' ? $item->card_detail_route : $item->top_up_detail_route;
                foreach (['ar' => 'rtl', 'en' => 'ltr'] as $language => $direction) {
                    foreach (['light', 'dark'] as $theme) {
                        $this->withSession(['lang' => $language, 'rtl' => $direction === 'rtl'])
                            ->get($url . '?theme=' . $theme)->assertOk()
                            ->assertSee($source['name'])->assertSee($source['image'], false)
                            ->assertSee('dir="' . $direction . '"', false);
                    }
                }
            }
        }
    }

    public function test_stock_demo_buttons_are_repaired_and_custom_links_are_kept(): void
    {
        $stock = Content::create(['name' => 'light_exclusive_card', 'type' => 'single', 'media' => ['button_link' => 'https://bugfinder.net/', 'image' => 'keep.webp']]);
        $custom = Content::create(['name' => 'dark_exclusive_card', 'type' => 'single', 'media' => ['button_link' => 'https://example.test/my-offer']]);
        $this->seed(UpdateCardDemoSeeder::class);
        $this->assertSame('/cards', $stock->fresh()->media->button_link);
        $this->assertSame('keep.webp', $stock->fresh()->media->image);
        $this->assertSame('https://example.test/my-offer', $custom->fresh()->media->button_link);
        $this->seed(UpdateCardDemoSeeder::class);
        $this->assertSame('/cards', $stock->fresh()->media->button_link);
    }
}
