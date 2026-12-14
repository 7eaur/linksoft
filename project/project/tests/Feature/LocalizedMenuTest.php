<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Language;
use App\Models\ManageMenu;
use App\Models\Page;
use App\Models\Role;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class LocalizedMenuTest extends TestCase
{
    use DatabaseTransactions;

    public function test_custom_links_keep_independent_targets_by_locale_and_theme(): void
    {
        $old = basicControl()->theme;
        DB::table('basic_controls')->update(['theme' => 'light']);
        Cache::forget('ConfigureSetting');
        $ids = Language::whereIn('short_name', ['ar', 'en'])->pluck('id', 'short_name');
        $pages = [];
        foreach (['light', 'dark'] as $theme) {
            $page = Page::create(['name' => 'fixture-link', 'template_name' => $theme, 'type' => 3,
                'custom_link' => "https://example.test/$theme", 'home_name' => 'fixture-link']);
            $page->details()->create(['name' => 'رابط الاختبار', 'language_id' => $ids['ar']]);
            ManageMenu::where(['theme' => $theme, 'menu_section' => 'header'])->firstOrFail()
                ->update(['menu_items' => [$page->name]]);
            ManageMenu::where(['theme' => $theme, 'menu_section' => 'footer'])->firstOrFail()
                ->update(['menu_items' => ['fixture' => [$page->name]]]);
            $pages[$theme] = $page;
        }

        try {
            $this->withSession(['lang' => 'ar'])->get('/?theme=light')->assertOk()
                ->assertSee('href="https://example.test/light"', false);

            $admin = Admin::query()->firstOrFail();
            $admin->setRelation('role', new Role(['permission' => [title2snake('Website Management')]]));
            $this->actingAs($admin, 'admin')
                ->post(route('admin.update.custom.link', $pages['light']->id), [
                    'language_id' => $ids['en'], 'link_text' => [$ids['en'] => 'English fixture link'],
                    'link' => [$ids['en'] => 'https://example.test/light/en'],
                ])->assertRedirect()->assertSessionHas('success', 'Custom menu updated successfully.');
            $this->post(route('admin.update.custom.link', $pages['light']->id), [
                'language_id' => $ids['en'], 'link_text' => [$ids['en'] => 'English fixture link'],
                'link' => [$ids['en'] => 'mailto:test@example.test'],
            ])->assertRedirect()->assertSessionHasErrors('link.' . $ids['en']);
            $this->assertSame('https://example.test/light', $pages['light']->fresh()->custom_link);
            $this->getJson(route('admin.get.custom.link', ['pageId' => $pages['light']->id, 'languageId' => $ids['en']]))
                ->assertOk()->assertJsonPath('custom_link', 'https://example.test/light/en');

            auth()->forgetGuards();
            auth()->shouldUse('web');
            $this->withSession(['lang' => 'en'])->get('/?theme=light')->assertOk()
                ->assertSee('English fixture link')->assertSee('href="https://example.test/light/en"', false);
            $this->assertStringContainsString('https://example.test/light/en', implode(getFooterMenuData('fixture')));
            $this->withSession(['lang' => 'ar'])->get('/?theme=light')->assertOk()
                ->assertSee('href="https://example.test/light"', false)->assertDontSee('https://example.test/light/en');
            $this->withSession(['lang' => 'en'])->get('/?theme=dark')->assertOk()
                ->assertSee('href="https://example.test/dark"', false)->assertDontSee('https://example.test/light/en');
        } finally {
            DB::table('basic_controls')->update(['theme' => $old]);
            Cache::flush();
        }
    }
}
