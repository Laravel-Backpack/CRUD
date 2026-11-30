<?php

namespace Backpack\CRUD\Tests\Feature;

use Backpack\CRUD\BackpackServiceProvider;
use Backpack\CRUD\Tests\config\CrudPanel\BaseDBCrudPanel;
use Illuminate\Support\Facades\Route;

/**
 * @covers Backpack\CRUD\BackpackServiceProvider
 */
class FallbackRouteConfigTest extends BaseDBCrudPanel
{
    public function test_it_is_off_by_default()
    {
        $this->assertFalse(config('backpack.base.setup_fallback_route'));
        $this->assertFalse(Route::has('backpack.fallback'));

        $this->get('admin/unknown-page')->assertNotFound();
    }

    public function test_it_is_added_when_enabled()
    {
        config(['backpack.base.setup_fallback_route' => true]);

        $this->setupFallbackRoute();

        $this->assertTrue(Route::has('backpack.fallback'));
    }

    public function test_it_is_not_added_when_the_route_prefix_is_empty()
    {
        config(['backpack.base.setup_fallback_route' => true, 'backpack.base.route_prefix' => '']);

        $this->setupFallbackRoute();

        $this->assertFalse(Route::has('backpack.fallback'));
    }

    private function setupFallbackRoute(): void
    {
        (new BackpackServiceProvider($this->app))->setupFallbackRoute();

        // route names are indexed when the app boots, which already happened
        Route::getRoutes()->refreshNameLookups();
    }
}
