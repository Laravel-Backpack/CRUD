<?php

namespace Backpack\CRUD\Tests\Unit;

use Backpack\CRUD\app\Library\Auth\AuthenticatesUsers;
use Backpack\CRUD\Tests\BaseTestClass;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

/**
 * @covers Backpack\CRUD\app\Library\Auth\AuthenticatesUsers
 */
class AuthenticatesUsersLockoutTest extends BaseTestClass
{
    public function test_login_stops_when_an_overridden_lockout_response_is_returned()
    {
        $controller = new class
        {
            use AuthenticatesUsers;

            public bool $attemptedLogin = false;

            protected function hasTooManyLoginAttempts(Request $request)
            {
                return true;
            }

            protected function sendLockoutResponse(Request $request)
            {
                return new Response('locked out', 429);
            }

            protected function attemptLogin(Request $request)
            {
                $this->attemptedLogin = true;

                return true;
            }
        };

        $request = Request::create('/login', 'POST', ['email' => 'user@example.com', 'password' => 'secret']);

        $response = $controller->login($request);

        $this->assertFalse($controller->attemptedLogin);
        $this->assertSame(429, $response->getStatusCode());
    }
}
