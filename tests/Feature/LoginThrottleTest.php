<?php

namespace Backpack\CRUD\Tests\Feature;

use Backpack\CRUD\app\Http\Controllers\Auth\LoginController;
use Backpack\CRUD\Tests\config\CrudPanel\BaseDBCrudPanel;
use Backpack\CRUD\Tests\config\Models\User;
use Illuminate\Contracts\Auth\UserProvider;
use Illuminate\Http\Request;

class LoginThrottleTest extends BaseDBCrudPanel
{
    public function test_login_limits_follow_provider_identity_and_ip()
    {
        $provider = $this->createStub(UserProvider::class);
        $provider->method('retrieveByCredentials')->willReturnCallback(fn ($credentials) => match ($credentials['email']) {
            'first', 'alias' => User::find(1),
            'second' => User::find(2),
            default => null,
        });
        $controller = new class($provider) extends LoginController
        {
            public function __construct(private $provider)
            {
            }

            protected function guard()
            {
                return $this;
            }

            public function getProvider()
            {
                return $this->provider;
            }

            public function checkLimit($email, $action)
            {
                $request = Request::create('/', 'POST', ['email' => $email]);

                return $this->{$action}($request);
            }

            public function key($email, $ip = '127.0.0.1')
            {
                $request = Request::create('/', 'POST', ['email' => $email], [], [], ['REMOTE_ADDR' => $ip]);

                return $this->throttleKey($request);
            }
        };

        $this->assertSame($controller->key('first'), $controller->key('alias'));
        $this->assertNotSame($controller->key('first'), $controller->key('second'));
        $this->assertNotSame($controller->key('first'), $controller->key('alias', '127.0.0.2'));
        $this->assertNotSame($controller->key('missing'), $controller->key('another'));

        for ($i = 0; $i < $controller->maxAttempts(); $i++) {
            $controller->checkLimit('first', 'incrementLoginAttempts');
        }
        $this->assertTrue($controller->checkLimit('alias', 'hasTooManyLoginAttempts'));
        $this->assertFalse($controller->checkLimit('second', 'hasTooManyLoginAttempts'));
        $controller->checkLimit('alias', 'clearLoginAttempts');
        $this->assertFalse($controller->checkLimit('first', 'hasTooManyLoginAttempts'));
    }
}
