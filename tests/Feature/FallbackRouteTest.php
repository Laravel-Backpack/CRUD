<?php

namespace Backpack\CRUD\Tests\Feature;

use Backpack\CRUD\app\Http\Middleware\CheckIfAdmin;
use Backpack\CRUD\Tests\config\CrudPanel\BaseDBCrudPanel;
use Backpack\CRUD\Tests\config\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/**
 * @covers Backpack\CRUD\BackpackServiceProvider
 * @covers Backpack\CRUD\app\Http\Controllers\AdminController
 */
class FallbackRouteTest extends BaseDBCrudPanel
{
    protected function getEnvironmentSetUp($app)
    {
        parent::getEnvironmentSetUp($app);

        $app['config']->set('backpack.base.user_model_fqn', User::class);
        $app['config']->set('backpack.base.setup_fallback_route', true);

        // use the real admin check, not the pass-through the other tests use
        $app->bind('App\Http\Middleware\CheckIfAdmin', CheckIfAdmin::class);
    }

    protected function defineRoutes($router)
    {
        $router->group([
            'prefix' => config('backpack.base.route_prefix'),
            'middleware' => ['web', backpack_middleware()],
        ], function ($router) {
            $router->get('existing-page', fn () => 'existing page');
            $router->post('existing-action', fn () => 'existing action');
        });

        $router->get('public-page', fn () => 'public page');
    }

    public function test_guests_get_the_same_redirect_for_existing_and_unknown_admin_urls()
    {
        $this->get('admin/existing-page')->assertRedirect(backpack_url('login'));
        $this->get('admin/unknown-page')->assertRedirect(backpack_url('login'));
        $this->get('admin/unknown/nested/page')->assertRedirect(backpack_url('login'));
    }

    public function test_guests_get_the_same_redirect_for_any_http_method()
    {
        $this->post('admin/existing-action')->assertRedirect(backpack_url('login'));

        foreach (['post', 'put', 'patch', 'delete'] as $method) {
            $this->{$method}('admin/unknown-page')->assertRedirect(backpack_url('login'));
        }
    }

    public function test_guests_get_a_redirect_instead_of_method_not_allowed_on_existing_admin_urls()
    {
        $this->get('admin/existing-action')->assertRedirect(backpack_url('login'));
        $this->post('admin/existing-page')->assertRedirect(backpack_url('login'));
    }

    public function test_guests_get_the_same_unauthorized_response_for_ajax_requests()
    {
        $this->getJson('admin/existing-page')->assertUnauthorized();
        $this->getJson('admin/unknown-page')->assertUnauthorized();
    }

    public function test_admins_get_a_404_for_unknown_admin_urls()
    {
        $this->actingAs(User::find(1), backpack_guard_name());

        $this->get('admin/existing-page')->assertOk()->assertSee('existing page');
        $this->get('admin/unknown-page')->assertNotFound();
        $this->post('admin/unknown-page')->assertNotFound();
        $this->get('admin/existing-action')->assertNotFound();
    }

    public function test_it_does_not_change_public_admin_routes()
    {
        $this->assertSame('backpack.auth.login', Route::getRoutes()->match(Request::create(backpack_url('login')))->getName());
        $this->assertSame('backpack.auth.password.reset', Route::getRoutes()->match(Request::create(backpack_url('password/reset')))->getName());
    }

    public function test_it_does_not_change_urls_outside_the_admin_prefix()
    {
        $this->get('public-page')->assertOk()->assertSee('public page');
        $this->get('unknown-public-page')->assertNotFound();
        $this->post('unknown-public-page')->assertNotFound();
    }
}
