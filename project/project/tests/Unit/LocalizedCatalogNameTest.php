<?php

namespace Tests\Unit;

use App\Http\Controllers\Frontend\CartController;
use App\Models\Card;
use App\Models\Category;
use Illuminate\Cache\ArrayStore;
use Illuminate\Cache\Repository;
use Illuminate\Container\Container;
use Illuminate\Contracts\Bus\Dispatcher as BusDispatcher;
use Illuminate\Contracts\Routing\ResponseFactory;
use Illuminate\Database\Capsule\Manager;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Events\Dispatcher;
use Illuminate\Foundation\Application;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Session\ArraySessionHandler;
use Illuminate\Session\Store;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Facade;
use Illuminate\Support\Facades\Schema;
use PHPUnit\Framework\TestCase;

class LocalizedCatalogNameTest extends TestCase
{
    public function test_catalog_names_are_searchable_and_legacy_slugs_remain_stable(): void
    {
        $this->usingCatalogDatabase(function () {
            DB::table('cards')->insert([
                'id' => 10, 'category_id' => 1, 'name' => 'Legacy card', 'slug' => 'original-card-link',
                'name_ar' => 'بطاقة ألعاب', 'name_en' => 'Gaming card', 'status' => 1,
            ]);
            DB::table('categories')->insert(['id' => 11, 'name' => 'Legacy category', 'status' => 1]);
            DB::table('categories')->insert(['id' => 12, 'name' => 'Hidden category', 'status' => 0, 'name_ar' => 'بطاقة']);

            $card = Card::findOrFail(10);
            $this->assertSame('بطاقة ألعاب', $card->localizedName('ar'));
            $this->assertSame('Gaming card', $card->localizedName('en'));
            $this->assertSame('Legacy card', $card->localizedName('es'));
            $this->assertSame('Legacy category', Category::findOrFail(11)->localizedName('ar'));

            $this->assertSame([10], Card::matchingCatalogName('ألعاب', 'ar')->pluck('id')->all());
            $this->assertSame([], Card::matchingCatalogName('ألعاب', 'en')->pluck('id')->all());
            $this->assertSame([], Category::matchingCatalogName('بطاقة', 'ar')->where('status', 1)->pluck('id')->all());
            $this->assertArrayNotHasKey('name_ar', $card->attributesToArray());

            app()->instance(BusDispatcher::class, $this->createMock(BusDispatcher::class));
            $card->update(['name' => 'Edited legacy name', 'name_ar' => 'بطاقة للموبايل']);
            $this->assertSame('https://example.test/card/details/original-card-link', $card->fresh()->card_detail_route);
            $this->assertSame('بطاقة للموبايل', $card->fresh()->localizedName('ar'));
        });
    }

    public function test_existing_cart_displays_the_current_language_without_changing_its_snapshot(): void
    {
        $this->usingCatalogDatabase(function () {
            $session = new Store('test', new ArraySessionHandler(120));
            $session->put('cart', [
                1 => ['id' => 1, 'name' => 'Saved service name', 'image' => null, 'quantity' => 2,
                    'price' => 5, 'actualPrice' => 5, 'discount' => 0, 'discountType' => 'flat'],
                2 => ['id' => 2, 'name' => 'Deleted service snapshot', 'image' => null, 'quantity' => 1,
                    'price' => 4, 'actualPrice' => 4, 'discount' => 0, 'discountType' => 'flat'],
            ]);
            app()->instance('session', $session);
            app()->instance('cache', new Repository(new ArrayStore()));
            app('cache')->put('ConfigureSetting', (object) [
                'currency_symbol' => 'USD', 'base_currency' => 'USD',
                'is_currency_position' => 'right', 'has_space_between_currency_and_amount' => true,
            ]);
            $responses = $this->createMock(ResponseFactory::class);
            $responses->method('json')->willReturnCallback(fn ($data) => new JsonResponse($data));
            app()->instance(ResponseFactory::class, $responses);

            DB::table('card_services')->insert([
                'id' => 1, 'name' => 'Current service', 'name_ar' => 'شحن ألعاب', 'name_en' => 'Game top-up',
            ]);

            $controller = new CartController();
            config(['app.locale' => 'ar']);
            $arabic = $controller->getCartItems()->getData(true);
            $this->assertSame(['Deleted service snapshot', 'شحن ألعاب'], array_column($arabic['items'], 'name'));

            config(['app.locale' => 'en']);
            $english = $controller->cartCount()->getData(true);
            $this->assertSame('Game top-up', $english['sessionCard'][1]['name']);
            $this->assertSame('14 USD', $english['subTotal']);
            $this->assertSame('Saved service name', $session->get('cart')[1]['name']);
        });
    }

    private function usingCatalogDatabase(callable $test): void
    {
        if (!in_array('sqlite', \PDO::getAvailableDrivers(), true)) {
            $this->markTestSkipped('An isolated SQLite connection is required.');
        }

        $previousContainer = Container::getInstance();
        $previousFacade = Facade::getFacadeApplication();
        $previousResolver = Model::getConnectionResolver();
        $previousDispatcher = Model::getEventDispatcher();
        $guardable = new \ReflectionProperty(Model::class, 'guardableColumns');
        $previousGuardable = $guardable->getValue();
        $guardable->setValue(null, []);


        try {
            $app = new Application(dirname(__DIR__, 2));
            $app->instance('config', new \Illuminate\Config\Repository());
            $app->instance('request', Request::create('https://example.test'));
            $app['router']->get('card/details/{slug}', fn () => 'fixture')->name('card.details');
            $app['router']->getRoutes()->refreshNameLookups();
            if (!class_exists('Cache')) {
                class_alias(Cache::class, 'Cache');
            }
            $manager = new Manager($app);
            $manager->addConnection(['driver' => 'sqlite', 'database' => ':memory:']);
            $manager->setEventDispatcher(new Dispatcher($app));
            $manager->bootEloquent();
            $app->instance('db', $manager->getDatabaseManager());
            $app->instance('db.schema', $manager->getDatabaseManager()->connection()->getSchemaBuilder());
            Facade::clearResolvedInstances();
            Facade::setFacadeApplication($app);

            foreach (['categories', 'cards', 'card_services', 'top_ups', 'top_up_services'] as $name) {
                Schema::create($name, function (Blueprint $table) {
                    $table->id();
                    $table->string('name');
                    $table->string('slug')->nullable();
                    $table->unsignedBigInteger('category_id')->nullable();
                    $table->boolean('status')->default(true);
                    $table->timestamps();
                    $table->softDeletes();
                });
            }

            $migration = require database_path('migrations/2026_12_11_010000_add_localized_catalog_names.php');
            $migration->up();
            $migration->up();

            $test();
        } finally {
            $guardable->setValue(null, $previousGuardable);
            Facade::clearResolvedInstances();
            Facade::setFacadeApplication($previousFacade);
            Container::setInstance($previousContainer);
            $previousResolver === null ? Model::unsetConnectionResolver() : Model::setConnectionResolver($previousResolver);
            $previousDispatcher === null ? Model::unsetEventDispatcher() : Model::setEventDispatcher($previousDispatcher);
            Model::clearBootedModels();
        }
    }
}
