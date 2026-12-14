<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Language;
use App\Models\Role;
use App\Services\LocalizationService;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class LanguageManagementTest extends TestCase
{
    use DatabaseTransactions;

    public function test_language_lifecycle_preserves_catalogs_and_linked_content(): void
    {
        $this->signIn();
        $englishBefore = $this->catalogs()->catalog('en');
        $bundledBefore = hash_file('sha256', lang_path('ar.json'));
        $this->followingRedirects()->get(route('admin.language.index'))->assertOk();
        $locale = $this->createLanguage();
        $this->assertCount(count($englishBefore), $this->catalogs()->catalog('es'));

        $arabic = Language::where('short_name', 'ar')->sole();
        $this->put(route('admin.language.update', $locale), [
            'name' => 'Spanish QA', 'short_name' => 'es', 'status' => 1, 'default_lang' => 1,
        ])->assertSessionHasErrors('default_lang');
        $this->assertSame($arabic->id, Language::where('default_status', 1)->sole()->id);
        $this->withSession(['lang' => 'es'])->get('/')->assertOk()->assertSee('lang="ar" dir="rtl"', false);
        $this->put(route('admin.change.language.status', $arabic))->assertSessionHasErrors('language');
        $this->delete(route('admin.language.delete', $arabic))->assertSessionHasErrors('language');

        $this->put(route('admin.language.update', $arabic), [
            'name' => $arabic->name, 'short_name' => 'ar', 'status' => 1, 'rtl' => 1, 'default_lang' => 1,
        ])->assertRedirect();
        $this->put(route('admin.change.language.status', $locale))->assertRedirect();
        $this->assertEquals(0, $locale->fresh()->status);
        $this->put(route('admin.change.language.status', $locale))->assertRedirect();
        $this->assertEquals(1, $locale->fresh()->status);

        DB::table('page_details')->insert(['page_id' => DB::table('pages')->value('id'), 'language_id' => $locale->id, 'name' => 'Linked QA']);
        $this->delete(route('admin.language.delete', $locale))->assertSessionHasErrors('language');
        $this->assertDatabaseHas('page_details', ['language_id' => $locale->id, 'name' => 'Linked QA']);
        DB::table('page_details')->where('language_id', $locale->id)->delete();

        $this->postJson(route('admin.add.language.keyword', 'es'), ['key' => 'Fixture text', 'value' => 'Fixture translation'])->assertOk();
        $this->put(route('admin.language.update', $locale), [
            'name' => 'Spanish QA renamed', 'short_name' => 'sp', 'status' => 1,
        ])->assertRedirect();
        $this->assertSame('Fixture translation', $this->catalogs()->catalog('sp')['Fixture text']);
        $this->delete(route('admin.language.delete', $locale))->assertRedirect();
        $this->assertDatabaseMissing('language_catalog_overrides', ['language_id' => $locale->id]);
        $this->assertSame($englishBefore, $this->catalogs()->catalog('en'));
        $this->assertSame($bundledBefore, hash_file('sha256', lang_path('ar.json')));
    }

    public function test_explicit_language_preference_survives_an_older_session_save(): void
    {
        $this->get(route('language', 'en'))->assertRedirect()->assertCookie('site_locale', 'en');

        // The session can still contain the old locale when an earlier request finishes last.
        $this->withCookie('site_locale', 'en')->withSession(['lang' => 'ar', 'rtl' => 1])
            ->get('/')->assertOk()->assertSee('lang="en" dir="ltr"', false);
    }

    public function test_keywords_are_merged_and_used_by_laravel_and_api(): void
    {
        $this->signIn();
        $locale = $this->createLanguage();
        $key = 'Click / with + :name';
        $this->get(route('admin.language.keywords', 'es'))->assertOk();
        $this->postJson(route('admin.add.language.keyword', 'es'), ['key' => $key, 'value' => 'Prueba :name'])
            ->assertOk()->assertJsonStructure(['url']);
        $this->postJson(route('admin.add.language.keyword', 'es'), ['key' => $key, 'value' => 'Duplicate :name'])
            ->assertUnprocessable()->assertJsonValidationErrors('key');

        $routeKey = '~' . rtrim(strtr(base64_encode($key), '+/', '-_'), '=');
        $this->putJson(route('admin.update.language.keyword', ['es', $routeKey]), ['value' => 'Falta'])
            ->assertUnprocessable()->assertJsonValidationErrors('value');
        $this->putJson(route('admin.update.language.keyword', ['es', $routeKey]), ['value' => 'Texto \ con :name'])->assertOk();
        $this->app->forgetInstance('translator');
        $this->assertSame('Texto \ con QA', __('Click / with + :name', ['name' => 'QA'], 'es'));

        $arabic = Language::where('short_name', 'ar')->sole();
        $this->postJson(route('admin.add.language.keyword', 'ar'), ['key' => $key, 'value' => 'مثال :name'])->assertOk();
        $this->post(route('admin.language.import.json'), ['my_lang' => $locale->id, 'lang_id' => $arabic->id])->assertRedirect();
        $this->assertSame('Texto \ con :name', $this->catalogs()->catalog('es')[$key]);
        $this->post(route('admin.language.import.json'), ['my_lang' => $locale->id, 'lang_id' => $arabic->id, 'overwrite' => 1])->assertRedirect();
        $this->assertSame('مثال :name', $this->catalogs()->catalog('es')[$key]);
        $this->getJson('/api/language/' . $locale->id)->assertOk()->assertJsonPath('status', 'failed')
            ->assertJsonMissing([$key => 'مثال :name']);
        $this->getJson('/api/language/' . $arabic->id)->assertOk()->assertJsonFragment([$key => 'مثال :name']);

        $this->delete(route('admin.delete.language.keyword', ['es', $routeKey]))->assertRedirect();
        $this->assertArrayNotHasKey($key, $this->catalogs()->catalog('es'));
    }

    public function test_azure_preview_and_bulk_failures_leave_manual_values_intact(): void
    {
        $this->signIn();
        $this->createLanguage();
        config([
            'translateconfig.default' => 'azure',
            'translateconfig.translate_method.azure.end_point_url.value' => 'https://api.cognitive.microsofttranslator.com',
            'translateconfig.translate_method.azure.subscription_key.value' => 'qa-secret-not-real',
        ]);
        Http::preventStrayRequests();
        $batches = 0;
        $fail = false;
        $losePlaceholder = false;
        Http::fake(function (Request $request) use (&$batches, &$fail, &$losePlaceholder) {
            ++$batches;
            $this->assertStringContainsString('api-version=3.0', $request->url());
            $this->assertLessThanOrEqual(50, count($request->data()));
            if ($fail && $batches === 2) {
                return Http::response(['error' => 'fixture only'], 429);
            }
            return Http::response(array_map(fn ($item) => [
                'translations' => [['to' => 'es', 'text' => $losePlaceholder ? 'Traducido' : 'Traducido ' . $item['Text']]],
            ], $request->data()));
        });
        $this->get(route('admin.translate.api.config.edit', 'azure'))->assertOk()->assertDontSee('qa-secret-not-real');
        $this->get(route('admin.translate.api.config.edit', 'google'))->assertNotFound();
        $key = 'Preview :name';
        $this->postJson(route('admin.add.language.keyword', 'es'), ['key' => $key, 'value' => 'Manual :name'])->assertOk();
        $this->postJson(route('admin.single.keyword.translate'), ['shortName' => 'es', 'key' => $key])
            ->assertOk()->assertJsonPath('translatedText', 'Traducido Preview :name');
        $this->assertSame('Manual :name', $this->catalogs()->catalog('es')[$key]);
        $losePlaceholder = true;
        $this->postJson(route('admin.single.keyword.translate'), ['shortName' => 'es', 'key' => $key])
            ->assertUnprocessable()->assertJsonValidationErrors('translation');
        $losePlaceholder = false;

        $before = $this->catalogs()->catalog('es');
        $batches = 0;
        $fail = true;
        $this->postJson(route('admin.all.keyword.translate', 'es'))->assertUnprocessable();
        $this->assertSame(2, $batches);
        $this->assertSame($before, $this->catalogs()->catalog('es'));

        $fail = false;
        $this->post(route('admin.all.keyword.translate', 'es'))->assertRedirect()->assertSessionHasNoErrors();
        $this->assertSame('Manual :name', $this->catalogs()->catalog('es')[$key]);
        $this->assertStringStartsWith('Traducido ', $this->catalogs()->catalog('es')['Home']);
        $this->post(route('admin.all.keyword.translate', 'es'), ['overwrite' => 1])
            ->assertRedirect()->assertSessionHasNoErrors();
        $this->assertSame('Traducido Preview :name', $this->catalogs()->catalog('es')[$key]);
    }

    public function test_language_settings_require_control_panel_access(): void
    {
        $this->get(route('admin.language.index'))->assertRedirect(route('admin.login'));
        $role = new Role(['permission' => ['dashboard']]);
        $admin = Admin::query()->firstOrFail()->setRelation('role', $role);
        $this->actingAs($admin, 'admin');
        $this->get(route('admin.language.index'))->assertRedirect(route('admin.403'));
        $this->post(route('admin.language.store'), ['name' => 'Denied QA', 'short_name' => 'eu'])
            ->assertRedirect(route('admin.403'));
        $this->assertDatabaseMissing('languages', ['name' => 'Denied QA']);

        $role->permission = [title2snake('Control Panel')];
        $this->get(route('admin.language.index'))->assertOk();
    }

    public function test_new_release_keys_appear_beside_database_edits(): void
    {
        $this->signIn();
        $this->putJson(route('admin.update.language.keyword', ['ar', 'Home']), ['value' => 'واجهة معدلة'])
            ->assertOk();
        $directory = sys_get_temp_dir() . '/linksoft-catalog-' . bin2hex(random_bytes(8));
        mkdir($directory);
        try {
            file_put_contents($directory . '/ar.json', json_encode(['Home' => 'واجهة من Git', 'New release key' => 'مفتاح جديد']));
            $this->app->useLangPath($directory);
            $this->app->forgetInstance('translation.loader');
            $this->app->forgetInstance('translator');
            $this->assertSame('واجهة معدلة', __('Home', [], 'ar'));
            $this->assertSame('مفتاح جديد', __('New release key', [], 'ar'));
        } finally {
            unlink($directory . '/ar.json');
            rmdir($directory);
        }
    }

    private function signIn(): void
    {
        $this->actingAs(Admin::query()->firstOrFail(), 'admin')->withSession(['lang' => 'en']);
    }

    private function createLanguage(): Language
    {
        $this->post(route('admin.language.store'), ['name' => 'Spanish QA', 'short_name' => 'es', 'status' => 1])
            ->assertRedirect(route('admin.language.index'));
        return Language::where('short_name', 'es')->sole();
    }

    private function catalogs(): LocalizationService
    {
        return app(LocalizationService::class);
    }
}
