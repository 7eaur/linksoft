<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Blog;
use App\Models\Page;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class LocalizedCmsSeoTest extends TestCase
{
    private bool $transactionStarted = false;

    protected function setUp(): void
    {
        parent::setUp();
        if (!app()->environment('testing') || config('database.connections.mysql.host') !== '127.0.0.1'
            || config('database.connections.mysql.database') !== 'linksoft_bilingual_lab' || DB::getDefaultConnection() !== 'mysql') {
            $this->markTestSkipped('Requires the disposable Linksoft MariaDB fixture.');
        }

        DB::beginTransaction();
        $this->transactionStarted = true;
    }

    protected function tearDown(): void
    {
        if ($this->transactionStarted) {
            DB::rollBack();
        }
        parent::tearDown();
    }

    public function test_admin_updates_either_language_and_public_routes_read_it_without_changing_legacy_fields(): void
    {
        $page = Page::where('slug', 'contact')->where('template_name', getTheme())->sole();
        $blog = Blog::orderBy('id')->firstOrFail();
        $records = [
            ['page', $page, '/contact'],
            ['blog', $blog, '/blog-details/' . $blog->slug],
        ];

        $this->actingAs(Admin::orderBy('id')->firstOrFail(), 'admin');
        foreach ($records as [$type, $record, $uri]) {
            $this->get(route("admin.$type.seo", $record->id))->assertOk()
                ->assertSee('localized_seo[ar][page_title]')->assertSee('localized_seo[en][page_title]');
            $legacy = $record->only(['slug', 'meta_title', 'meta_robots', 'meta_image']);
            $endpoint = route("admin.$type.seo.update", $record->id);
            $this->post($endpoint, ['localized_seo' => ['ar' => [
                'page_title' => 'عنوان اختبار المتجر',
                'meta_description' => 'وصف بحث عربي للاختبار',
            ]]])->assertRedirect()->assertSessionHasNoErrors();
            $this->post($endpoint, ['localized_seo' => ['en' => [
                'page_title' => 'Fixture store title',
                'meta_description' => 'English search fixture.',
            ]]])->assertRedirect()->assertSessionHasNoErrors();
            $this->post($endpoint, ['localized_seo' => ['fr' => ['page_title' => 'Invalid']]])
                ->assertSessionHasErrors('localized_seo');

            $saved = $record->fresh();
            $this->assertSame('عنوان اختبار المتجر', $saved->localized_seo['ar']['page_title']);
            $this->assertSame('Fixture store title', $saved->localized_seo['en']['page_title']);
            $this->assertSame($legacy, $saved->only(array_keys($legacy)));
            $this->assertArrayNotHasKey('localized_seo', $saved->toArray());
        }

        Auth::guard('admin')->logout();
        Auth::shouldUse('web');
        foreach ($records as [$type, $record, $uri]) {
            $this->withCookie('site_locale', 'ar')->get($uri)->assertOk()
                ->assertSee('عنوان اختبار المتجر')->assertSee('وصف بحث عربي للاختبار')->assertDontSee('English search fixture.');
            $this->withCookie('site_locale', 'en')->get($uri)->assertOk()
                ->assertSee('Fixture store title')->assertSee('English search fixture.')->assertDontSee('وصف بحث عربي للاختبار');
        }
    }
}
