<?php

namespace Tests\Feature;

use App\Models\Category;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/**
 * Regression: categories.active_children is maintained by a queued job and can be
 * stale (live menu showed "(4)" while every list page said "No data found").
 * Menu, list pages and JSON must report the number of products actually visible.
 * Rows are written with the query builder so model events (and the job) do not run.
 */
class CategoryLiveCountTest extends TestCase
{
    use DatabaseTransactions;

    private function seedFixture(): array
    {
        $now = now();
        $cat = fn($name, $type) => DB::table('categories')->insertGetId([
            'name' => $name, 'type' => $type, 'icon' => 'fa-solid fa-gamepad', 'status' => 1,
            'sort_by' => 1, 'active_children' => 4, 'created_at' => $now, 'updated_at' => $now,
        ]);
        $c1 = $cat('Fixture Card Cat', 'card');
        $c2 = $cat('Fixture TopUp Cat', 'top_up');

        $cardVisible = DB::table('cards')->insertGetId(['category_id' => $c1, 'name' => 'Vis Card', 'slug' => 'vis-card', 'status' => 1, 'created_at' => $now, 'updated_at' => $now]);
        DB::table('card_services')->insert(['card_id' => $cardVisible, 'name' => 'S', 'status' => 1, 'created_at' => $now, 'updated_at' => $now]);
        DB::table('cards')->insert(['category_id' => $c1, 'name' => 'NoSvc Card', 'slug' => 'nosvc-card', 'status' => 1, 'created_at' => $now, 'updated_at' => $now]);

        $tu = DB::table('top_ups')->insertGetId(['category_id' => $c2, 'name' => 'NoSvc TopUp', 'slug' => 'nosvc-topup', 'status' => 1, 'created_at' => $now, 'updated_at' => $now]);

        return [$c1, $c2];
    }

    public function test_live_counts_override_stale_stored_counts(): void
    {
        [$c1, $c2] = $this->seedFixture();
        $cats = Category::withLiveCounts(Category::whereIn('id', [$c1, $c2])->orderBy('id')->get());
        $this->assertSame(1, $cats[0]->active_children);
        $this->assertSame(0, $cats[1]->active_children);
    }

    public function test_card_json_and_pages_agree(): void
    {
        [$c1, $c2] = $this->seedFixture();
        $json = $this->getJson('/card/list/' . $c1);
        $json->assertOk();
        $this->assertCount(1, $json->json('cards'));

        $all = $this->getJson('/card/list')->json('categories');
        $byId = collect($all)->keyBy('id');
        $this->assertSame(1, $byId[$c1]['active_children']);

        $html = $this->withSession(['lang' => 'en'])->get('/top-ups?category=' . $c2)->assertOk()->getContent();
        $this->assertStringContainsString('No data found', $html);
        $this->assertStringNotContainsString('NoSvc TopUp', $html);
    }

    public function test_header_menu_shows_live_count(): void
    {
        [$c1, $c2] = $this->seedFixture();
        \Cache::forget('cat_data');
        $html = $this->get('/')->assertOk()->getContent();
        $this->assertMatchesRegularExpression('/Fixture TopUp Cat<span>\(0\)<\/span>/', $html);
        $this->assertDoesNotMatchRegularExpression('/Fixture TopUp Cat<span>\(4\)<\/span>/', $html);
    }

    public function test_category_cache_is_dropped_on_change(): void
    {
        \Cache::put('cat_data', 'stale');
        Category::create(['name' => 'Cache Probe', 'type' => 'card', 'icon' => 'x', 'status' => 1, 'sort_by' => 1]);
        $this->assertNull(\Cache::get('cat_data'));
    }
}
