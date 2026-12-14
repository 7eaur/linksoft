<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Language;
use App\Models\Page;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class LocalizedCmsPageLifecycleTest extends TestCase
{
    public function test_admin_page_keeps_its_url_and_settings_when_a_translation_is_added(): void
    {
        if (!app()->environment('testing') || DB::getDefaultConnection() !== 'mysql'
            || DB::connection()->getDatabaseName() !== 'linksoft_bilingual_lab'
            || config('database.connections.mysql.host') !== '127.0.0.1') {
            $this->markTestSkipped('Requires disposable bilingual lab.');
        }

        DB::beginTransaction();
        try {
            $admin = Admin::orderBy('id')->firstOrFail();
            $languages = Language::whereIn('short_name', ['ar', 'en'])->pluck('id', 'short_name');
            foreach (['light', 'dark'] as $theme) {
                $slug = 'cms-fixture-' . $theme;
                $arabic = ['language_id' => $languages['ar'], 'name' => 'صفحة الاختبار',
                    'page_content' => '<p>نص عربي تجريبي</p>', 'slug' => $slug, 'status' => 1, 'breadcrumb_status' => 0];
                $this->actingAs($admin, 'admin')->post(route('admin.create.page.store', $theme), $arabic)
                    ->assertRedirect()->assertSessionHasNoErrors();
                $page = Page::where('template_name', $theme)->where('slug', $slug)->sole();
                $uri = '/' . $slug . '?theme=' . $theme;
                $this->signOutOfAdmin();
                $this->withSession(['lang' => 'ar'])->get($uri)->assertOk()->assertSee('نص عربي تجريبي');
                $this->withSession(['lang' => 'en'])->get($uri)->assertOk()
                    ->assertHeader('X-Robots-Tag', 'noindex, follow')
                    ->assertSee('This page is not available in English yet.')
                    ->assertDontSee('نص عربي تجريبي');

                $this->actingAs($admin, 'admin')->get(route('admin.edit.page', [$page->id, $theme, $languages['en']]))
                    ->assertOk()->assertDontSee('name="status"', false)->assertDontSee('name="slug"', false);
                $this->post(route('admin.update.page', [$page->id, $theme]), [
                    'language_id' => $languages['en'], 'name' => 'English fixture page',
                    'page_content' => '<p>English fixture body</p>', 'slug' => 'unexpected-replacement',
                    'status' => 0, 'breadcrumb_status' => 1,
                ])->assertRedirect()->assertSessionHasNoErrors();
                $this->assertSame($slug, $page->fresh()->slug);
                $this->assertSame(1, (int) $page->fresh()->status);
                $this->assertSame(0, (int) $page->fresh()->breadcrumb_status);

                $arabic['page_content'] = '<p>نص عربي بعد التعديل</p>';
                $this->post(route('admin.update.page', [$page->id, $theme]), $arabic)
                    ->assertRedirect()->assertSessionHasNoErrors();
                $this->signOutOfAdmin();
                $this->withSession(['lang' => 'en'])->get($uri)->assertOk()->assertSee('English fixture body')
                    ->assertDontSee('This page is not available in English yet.');
                $this->withSession(['lang' => 'ar'])->get($uri)->assertOk()->assertSee('نص عربي بعد التعديل')
                    ->assertDontSee('English fixture body');
                $page->update(['status' => 0]);
                foreach (['ar', 'en'] as $locale) {
                    $this->withSession(['lang' => $locale])->get($uri)->assertNotFound();
                }
            }
        } finally {
            DB::rollBack();
        }
    }

    private function signOutOfAdmin(): void
    {
        Auth::guard('admin')->logout();
        Auth::shouldUse('web');
    }
}
