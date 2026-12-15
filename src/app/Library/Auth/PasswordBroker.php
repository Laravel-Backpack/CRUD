<?php

namespace Backpack\CRUD\app\Library\Auth;

use Backpack\CRUD\app\Notifications\ResetPasswordNotification;
use Closure;
use Illuminate\Auth\Passwords\PasswordBroker as OriginalPasswordBroker;
use Illuminate\Support\Timebox;

/**
 * Overwrite of Illuminate\Auth\Passwords\PasswordBroker in order to send
 * a custom notification for Backpack admins, not the default password reset notification.
 */
class PasswordBroker extends OriginalPasswordBroker
{
    public const RESET_THROTTLED = 'backpack::base.throttled';

    /**
     * Send a password reset link to a user.
     *
     * @param  array  $credentials
     * @return string
     */
    public function sendResetLink(array $credentials, ?Closure $callback = null)
    {
        // Leave token throttling and timeboxing to Laravel. Only the notification is custom.
        $notify = function ($user, $token) {
            $user->notify(new ResetPasswordNotification($token, $user->email));

            return static::RESET_LINK_SENT;
        };

        if (isset($this->timebox)) {
            return parent::sendResetLink($credentials, $notify);
        }

        // Older Laravel brokers do not provide a timebox.
        return app(Timebox::class)->call(
            fn () => parent::sendResetLink($credentials, $notify),
            config('auth.timebox_duration', 200000)
        );
    }
}
