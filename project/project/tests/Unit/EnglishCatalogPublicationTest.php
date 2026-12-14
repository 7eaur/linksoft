<?php

namespace Tests\Unit;

use App\Http\Middleware\ApiLanguage;
use App\Http\Middleware\Language;
use App\Models\NotificationTemplate;
use App\Models\User;
use App\Services\LocalizationService;
use App\Translation\CatalogLoader;
use Illuminate\Config\Repository;
use Illuminate\Container\Container;
use Illuminate\Cookie\CookieJar;
use Illuminate\Database\Capsule\Manager;
use Illuminate\Database\ConnectionResolverInterface;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Events\Dispatcher;
use Illuminate\Filesystem\Filesystem;
use Illuminate\Foundation\Application;
use Illuminate\Http\Request;
use Illuminate\Session\ArraySessionHandler;
use Illuminate\Session\Store;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Facade;
use Illuminate\Support\Facades\Schema;
use Illuminate\Translation\FileLoader;
use Illuminate\Translation\Translator;
use PHPUnit\Framework\TestCase;

class EnglishCatalogPublicationTest extends TestCase
{
    private ?Container $previousContainer = null;
    private array $previousGuardableColumns = [];
    private ?Container $previousFacadeApplication = null;
    private ?ConnectionResolverInterface $previousResolver = null;

    protected function setUp(): void
    {
        parent::setUp();

        if (!in_array('sqlite', \PDO::getAvailableDrivers(), true)) {
            $this->markTestSkipped('An isolated SQLite connection is required.');
        }

        $this->previousContainer = Container::getInstance();
        $columns = new \ReflectionProperty(Model::class, 'guardableColumns');
        $this->previousGuardableColumns = $columns->getValue();
        $columns->setValue(null, []);

        $this->previousFacadeApplication = Facade::getFacadeApplication();
        $this->previousResolver = Model::getConnectionResolver();
        $app = new Application(dirname(__DIR__, 2));
        $app->useLangPath($app->resourcePath('lang'));
        $app->instance('config', new Repository(['app' => ['locale' => 'ar'], 'session' => ['lifetime' => 120]]));
        $manager = new Manager($app);
        $manager->addConnection(['driver' => 'sqlite', 'database' => ':memory:', 'foreign_key_constraints' => true]);
        $manager->bootEloquent();
        $app->instance('db', $manager->getDatabaseManager());
        $app->instance('db.schema', $manager->getDatabaseManager()->connection()->getSchemaBuilder());
        $app->scoped(LocalizationService::class);
        $app->instance('events', new Dispatcher($app));
        $app->instance('translator', new Translator(new FileLoader(new Filesystem(), lang_path()), 'ar'));
        $app->instance('cookie', new CookieJar());
        Facade::clearResolvedInstances();
        Facade::setFacadeApplication($app);

        Schema::create('languages', function (Blueprint $table) {
            $table->id();
            $table->string('short_name');
            $table->boolean('status');
        });

        DB::table('languages')->insert([
            ['id' => 1, 'short_name' => 'ar', 'status' => true],
            ['id' => 2, 'short_name' => 'en', 'status' => true],
            ['id' => 3, 'short_name' => 'fr', 'status' => true],
        ]);

        $overrides = require database_path('migrations/2026_11_29_000000_create_language_catalog_overrides.php');
        $overrides->up();
    }

    protected function tearDown(): void
    {
        if ($this->previousContainer !== null) {
            (new \ReflectionProperty(Model::class, 'guardableColumns'))->setValue(null, $this->previousGuardableColumns);
            Facade::clearResolvedInstances();
            Facade::setFacadeApplication($this->previousFacadeApplication);
            if ($this->previousResolver === null) {
                Model::unsetConnectionResolver();
            } else {
                Model::setConnectionResolver($this->previousResolver);
            }
            Container::setInstance($this->previousContainer);
        }

        parent::tearDown();
    }

    public function test_migration_preserves_overrides_and_reads_published_values_from_database(): void
    {
        $overrides = json_encode(['Card' => 'Store card', 'Legacy custom key' => 'Legacy value'], JSON_THROW_ON_ERROR);
        DB::table('language_catalog_overrides')->insert(['language_id' => 2, 'entries' => $overrides]);

        $migration = require database_path('migrations/2026_12_11_000000_create_language_catalog_publications.php');
        $migration->up();

        $publication = json_decode(DB::table('language_catalog_publications')->value('catalog'), true, flags: JSON_THROW_ON_ERROR);
        $publication['interface']['Wallet'] = 'Published wallet';
        $publication['groups']['auth']['failed'] = 'Published authentication message';
        DB::table('language_catalog_publications')->update(['catalog' => json_encode($publication, JSON_THROW_ON_ERROR)]);

        $catalogs = app(LocalizationService::class);
        $loader = new CatalogLoader(new FileLoader(new Filesystem(), lang_path()), $catalogs);
        $this->assertTrue((new Language())->canSelect('en'));
        $this->assertSame('Published wallet', $loader->load('en', '*', '*')['Wallet']);
        $this->assertSame('Store card', $catalogs->catalog('en')['Card']);
        $this->assertSame('Legacy value', $catalogs->catalog('en')['Legacy custom key']);
        $this->assertSame('Published authentication message', $loader->load('en', 'auth', '*')['failed']);
        $this->assertSame($overrides, DB::table('language_catalog_overrides')->where('language_id', 2)->value('entries'));

        $catalogs->publishBundledEnglish();
        $this->assertSame($catalogs->bundled('en')['Wallet'], $catalogs->catalog('en')['Wallet']);
        $this->assertSame('Store card', $catalogs->catalog('en')['Card']);

        $migration->down();
        $this->assertSame($overrides, DB::table('language_catalog_overrides')->where('language_id', 2)->value('entries'));
    }

    public function test_incomplete_english_falls_back_as_a_catalog_and_can_be_republished(): void
    {
        $migration = require database_path('migrations/2026_12_11_000000_create_language_catalog_publications.php');
        $migration->up();
        $publication = json_decode(DB::table('language_catalog_publications')->value('catalog'), true, flags: JSON_THROW_ON_ERROR);
        unset($publication['groups']['auth']['failed']);
        DB::table('language_catalog_publications')->update(['catalog' => json_encode($publication, JSON_THROW_ON_ERROR)]);

        $catalogs = app(LocalizationService::class);
        $loader = new CatalogLoader(new FileLoader(new Filesystem(), lang_path()), $catalogs);
        $this->assertFalse((new Language())->canSelect('en'));
        $languages = $catalogs->interfaceLanguages(collect([['short_name' => 'ar'], ['short_name' => 'en']]));
        $this->assertSame(['ar'], $languages->pluck('short_name')->all());
        $this->assertSame($catalogs->bundled('ar')['Wallet'], $loader->load('en', '*', '*')['Wallet']);
        $this->assertSame((require lang_path('ar/auth.php'))['failed'], $loader->load('en', 'auth', '*')['failed']);
        $this->assertSame($catalogs->bundled('en')['Wallet'], $catalogs->catalogForEditing('en')['Wallet']);

        $catalogs->publishBundledEnglish();
        $this->assertTrue((new Language())->canSelect('en'));
    }
    public function test_web_precedence_and_legacy_locale_fallback(): void
    {
        $this->publishCatalog();
        $language = new Language();
        $customer = new User(['language_id' => 2]);

        $request = $this->webRequest('/cards', ['lang' => 'ar'], [], $customer);
        $language->handle($request, static fn () => null);
        $this->assertSame('en', app()->getLocale());
        $this->assertSame(0, $request->session()->get('rtl'));

        $request = $this->webRequest('/cards', ['lang' => 'en'], ['site_locale' => 'ar'], $customer);
        $language->handle($request, static fn () => null);
        $this->assertSame('ar', app()->getLocale());
        $this->assertSame(1, $request->session()->get('rtl'));

        $request = $this->webRequest('/cards', ['lang' => 'fr']);
        $this->assertSame('ar', $language->getCode());
        $request = $this->webRequest('/admin/dashboard', [], [], $customer);
        $this->assertSame('ar', $language->getCode());
        $this->assertFalse($language->canSelect('fr'));
        $this->assertSame(['ar', 'en'], app(LocalizationService::class)
            ->interfaceLanguages(collect([['short_name' => 'ar'], ['short_name' => 'en'], ['short_name' => 'fr']]))
            ->pluck('short_name')->all());
    }

    public function test_explicit_customer_preference_persists_and_guest_can_read_the_cookie_after_logout(): void
    {
        $this->publishCatalog();
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('language_id')->nullable();
            $table->timestamps();
        });
        $customer = User::create(['language_id' => 1]);
        $request = $this->webRequest('/setting-change', ['lang' => 'ar'], [], $customer);
        $language = new Language();
        $language->saveCustomerPreference('en', $customer);
        $this->assertSame(2, (int) $customer->fresh()->language_id);
        $this->assertSame('en', $request->session()->get('lang'));
        $this->assertSame(0, $request->session()->get('rtl'));
        $this->assertSame('en', app('cookie')->queued('site_locale')->getValue());
        app('cookie')->unqueue('site_locale');
        $this->webRequest('/cards', [], ['site_locale' => 'en']);
        $this->assertSame('en', $language->getCode());
        $language->saveCustomerPreference('fr', $customer);
        $this->assertSame(2, (int) $customer->fresh()->language_id);
    }

    public function test_api_negotiation_is_stateless_and_honors_the_published_catalog(): void
    {
        $this->publishCatalog();
        $middleware = new ApiLanguage(new Language());
        $user = new User(['language_id' => 2]);
        $run = function (?string $header, bool $authenticated = false) use ($middleware, $user) {
            $request = Request::create('/api/cards');
            $request->headers->remove('Accept-Language');
            if ($header !== null) {
                $request->headers->set('Accept-Language', $header);
            }
            if ($authenticated) {
                $request->headers->set('Authorization', 'Bearer fixture-token');
                $request->setUserResolver(static fn ($guard) => $guard === 'sanctum' ? $user : null);
            }

            return $middleware->handle($request, static fn () => app()->getLocale());
        };
        $this->assertSame('en', $run('fr-FR, en-US;q=0.8, ar;q=0.5'));
        $this->assertSame('ar', $run('en;q=0, ar;q=0.5'));
        $this->assertSame('ar', $run('ar-YE, en;q=0.8', true));
        $this->assertSame('en', $run(null, true));
        $this->assertSame('ar', $run(null));
        DB::table('language_catalog_publications')->delete();
        app()->forgetInstance(LocalizationService::class);
        $this->assertSame('ar', $run('en'));
    }

    public function test_notification_language_comes_from_recipient_not_actor_or_legacy_code(): void
    {
        Schema::create('notification_templates', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('language_id');
            $table->string('template_key');
            $table->unsignedInteger('notify_for');
            $table->string('lang_code');
        });
        DB::table('notification_templates')->insert([
            ['id' => 10, 'language_id' => 1, 'template_key' => 'ORDER', 'notify_for' => 0, 'lang_code' => 'en'],
            ['id' => 11, 'language_id' => 2, 'template_key' => 'ORDER', 'notify_for' => 0, 'lang_code' => 'en'],
            ['id' => 12, 'language_id' => 3, 'template_key' => 'ORDER', 'notify_for' => 0, 'lang_code' => 'fr'],
            ['id' => 13, 'language_id' => 2, 'template_key' => 'ORDER', 'notify_for' => 1, 'lang_code' => 'en'],
        ]);
        app()->setLocale('en');
        $this->assertSame(10, NotificationTemplate::forRecipient('ORDER', 0)->id);
        $this->assertSame('ar', NotificationTemplate::forRecipient('ORDER', 0)->deliveryLocale());
        $this->assertSame(10, NotificationTemplate::forRecipient('ORDER', 0, 3)->id);
        $this->assertSame(11, NotificationTemplate::forRecipient('ORDER', 0, 2)->id);
        $this->assertSame(13, NotificationTemplate::forRecipient('ORDER', 1)->id);
        $this->assertNull(NotificationTemplate::forRecipient('UNKNOWN', 1));
        DB::table('languages')->where('short_name', 'en')->update(['status' => false]);
        $this->assertSame(10, NotificationTemplate::forRecipient('ORDER', 0, 2)->id);
        $this->assertNull(NotificationTemplate::forRecipient('ORDER', 1));
    }

    public function test_api_catalog_upgrade_preserves_editor_values_and_restores_additive_coverage(): void
    {
        $this->publishCatalog();
        $publication = json_decode(DB::table('language_catalog_publications')->value('catalog'), true, flags: JSON_THROW_ON_ERROR);
        $publication['interface']['Wallet'] = 'Owner published wallet';
        $publication['interface']['Top-up not found.'] = 'Owner published missing top-up';
        unset($publication['interface']['Order not found.']);
        DB::table('language_catalog_publications')->update(['catalog' => json_encode($publication, JSON_THROW_ON_ERROR)]);
        $catalogs = app(LocalizationService::class);
        $this->assertFalse($catalogs->englishIsAvailable());
        $migration = require database_path('migrations/2026_12_14_040000_extend_published_api_messages.php');
        $migration->up();
        $this->assertTrue($catalogs->englishIsAvailable());
        $this->assertSame('Order not found.', $catalogs->catalog('en')['Order not found.']);
        $this->assertSame('Owner published wallet', $catalogs->catalog('en')['Wallet']);
        $this->assertSame('Owner published missing top-up', $catalogs->catalog('en')['Top-up not found.']);
        $raw = DB::table('language_catalog_publications')->value('catalog');
        $migration->up();
        $this->assertSame($raw, DB::table('language_catalog_publications')->value('catalog'));
        DB::table('language_catalog_publications')->delete();
        $migration->up();
        $this->assertSame(0, DB::table('language_catalog_publications')->count());
        $this->assertFalse($catalogs->englishIsAvailable());
    }

    private function webRequest(string $uri, array $session, array $cookies = [], ?User $user = null): Request
    {
        $request = Request::create($uri, 'GET', [], $cookies);
        $store = new Store('fixture', new ArraySessionHandler(120));
        $store->put($session);
        $request->setLaravelSession($store);
        $request->setUserResolver(static fn () => $user);
        app()->instance('request', $request);
        app()->instance('session', $store);

        return $request;
    }

    private function publishCatalog(): void
    {
        $migration = require database_path('migrations/2026_12_11_000000_create_language_catalog_publications.php');
        $migration->up();
    }

}
