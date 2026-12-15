<?php

namespace Backpack\CRUD\Tests\Feature;

use Backpack\CRUD\app\Library\Auth\PasswordBrokerManager;
use Backpack\CRUD\app\Notifications\ResetPasswordNotification;
use Backpack\CRUD\Tests\config\CrudPanel\BaseDBCrudPanel;
use Backpack\CRUD\Tests\config\Models\NotifiableUser as User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Timebox;

/**
 * @covers Backpack\CRUD\app\Http\Controllers\Auth\ForgotPasswordController
 */
class ForgotPasswordTest extends BaseDBCrudPanel
{
    protected function getEnvironmentSetUp($app)
    {
        parent::getEnvironmentSetUp($app);
        $app['config']->set('app.key', random_bytes(32));

        $app['config']->set('backpack.base.user_model_fqn', User::class);
    }

    protected function setUp(): void
    {
        parent::setUp();

        Schema::create(config('auth.passwords.'.config('backpack.base.passwords').'.table'), function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Notification::fake();
    }

    public function test_reset_link_uses_the_framework_timebox()
    {
        config(['auth.timebox_duration' => 250000]);
        $timebox = $this->createMock(Timebox::class);
        $timebox->expects($this->once())->method('call')->with($this->isInstanceOf(\Closure::class), 250000)
            ->willReturnCallback(fn ($callback) => $callback());
        $this->app->instance(Timebox::class, $timebox);

        $broker = (new PasswordBrokerManager($this->app))->broker(config('backpack.base.passwords'));
        $this->assertSame($broker::INVALID_USER, $broker->sendResetLink(['email' => 'missing@example.com']));
    }

    public function test_the_response_is_the_same_whether_the_account_exists_or_not()
    {
        $existing = $this->post(backpack_url('password/email'), ['email' => User::find(1)->email]);
        $missing = $this->post(backpack_url('password/email'), ['email' => 'nobody@example.com']);
        $throttled = $this->post(backpack_url('password/email'), ['email' => User::find(1)->email]);

        foreach ([$existing, $missing, $throttled] as $response) {
            $response->assertRedirect();
            $response->assertSessionHasNoErrors();
            $response->assertSessionHas('status', trans('backpack::base.reset_link_sent'));
        }

        Notification::assertSentToTimes(User::find(1), ResetPasswordNotification::class, 1);
    }
}
