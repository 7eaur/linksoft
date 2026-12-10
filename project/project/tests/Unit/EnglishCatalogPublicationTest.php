<?php

namespace Tests\Unit;

use App\Http\Middleware\Language;
use App\Services\LocalizationService;
use App\Translation\CatalogLoader;
use Illuminate\Container\Container;
use Illuminate\Database\Capsule\Manager;
use Illuminate\Database\ConnectionResolverInterface;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Filesystem\Filesystem;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Facade;
use Illuminate\Support\Facades\Schema;
use Illuminate\Translation\FileLoader;
use PHPUnit\Framework\TestCase;

class EnglishCatalogPublicationTest extends TestCase
{
    private ?Container $previousContainer = null;
    private ?Container $previousFacadeApplication = null;
    private ?ConnectionResolverInterface $previousResolver = null;

    protected function setUp(): void
    {
        parent::setUp();

        if (!in_array('sqlite', \PDO::getAvailableDrivers(), true)) {
            $this->markTestSkipped('An isolated SQLite connection is required.');
        }

        $this->previousContainer = Container::getInstance();
        $this->previousFacadeApplication = Facade::getFacadeApplication();
        $this->previousResolver = Model::getConnectionResolver();
        $app = new Application(dirname(__DIR__, 2));
        $app->useLangPath($app->resourcePath('lang'));
        $manager = new Manager($app);
        $manager->addConnection(['driver' => 'sqlite', 'database' => ':memory:', 'foreign_key_constraints' => true]);
        $manager->bootEloquent();
        $app->instance('db', $manager->getDatabaseManager());
        $app->instance('db.schema', $manager->getDatabaseManager()->connection()->getSchemaBuilder());
        $app->scoped(LocalizationService::class);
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
        ]);

        $overrides = require database_path('migrations/2026_11_29_000000_create_language_catalog_overrides.php');
        $overrides->up();
    }

    protected function tearDown(): void
    {
        if ($this->previousContainer !== null) {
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
}
