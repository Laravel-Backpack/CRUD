<?php

namespace Backpack\CRUD\Tests\Feature;

use Backpack\CRUD\Tests\config\CrudPanel\BaseDBCrudPanel;
use Backpack\CRUD\Tests\config\Http\Controllers\UserAccessConditionCrudController;
use Backpack\CRUD\Tests\config\Models\User;

/**
 * @covers Backpack\CRUD\app\Http\Controllers\Operations\UpdateOperation
 */
class UpdateOperationTest extends BaseDBCrudPanel
{
    protected string $testBaseUrl;

    protected function defineRoutes($router)
    {
        $router->crud(config('backpack.base.route_prefix').'/users-access-condition', UserAccessConditionCrudController::class);
    }

    protected function setUp(): void
    {
        parent::setUp();
        $this->testBaseUrl = config('backpack.base.route_prefix').'/users-access-condition';
        $this->actingAs(User::find(1));
    }

    public function test_fake_key_cannot_grant_update_access()
    {
        $originalName = User::find(2)->name;
        User::find(2)->update(['extras' => json_encode(['id' => 1])]);

        $response = $this->put("{$this->testBaseUrl}/2", ['id' => 2, 'name' => 'updated']);

        $this->assertSame($originalName, User::find(2)->name);
        $response->assertForbidden();
    }

    public function test_fake_key_cannot_grant_delete_access()
    {
        User::find(2)->update(['extras' => json_encode(['id' => 1])]);

        $this->delete("{$this->testBaseUrl}/2")->assertForbidden();

        $this->assertNotNull(User::find(1));
        $this->assertNotNull(User::find(2));
    }

    public function test_update_uses_the_real_key_for_access()
    {
        User::find(1)->update(['extras' => json_encode(['id' => 2])]);

        $this->put("{$this->testBaseUrl}/1", ['id' => 1, 'name' => 'updated'])->assertRedirect();

        $this->assertSame('updated', User::find(1)->name);
    }

    public function test_delete_uses_the_real_key_for_access()
    {
        User::find(1)->update(['extras' => json_encode(['id' => 2])]);

        $this->delete("{$this->testBaseUrl}/1")->assertOk();

        $this->assertNull(User::find(1));
        $this->assertNotNull(User::find(2));
    }
}
