<?php

namespace Backpack\CRUD\app\Library\Auth;

use Backpack\CRUD\app\Library\Auth\PasswordBroker as BackpackPasswordBroker;
use Illuminate\Auth\Passwords\PasswordBrokerManager as OriginalPasswordBrokerManager;
use Illuminate\Support\Timebox;
use InvalidArgumentException;

/**
 * @mixin \Illuminate\Contracts\Auth\PasswordBroker
 */
class PasswordBrokerManager extends OriginalPasswordBrokerManager
{
    /**
     * Resolve the given broker.
     *
     * @param  string  $name
     * @return \Illuminate\Contracts\Auth\PasswordBroker
     *
     * @throws \InvalidArgumentException
     */
    protected function resolve($name)
    {
        $config = $this->getConfig($name);

        if (is_null($config)) {
            throw new InvalidArgumentException("Password resetter [{$name}] is not defined.");
        }

        // Older Laravel brokers do not accept timebox constructor arguments.
        $options = [];
        if (property_exists(BackpackPasswordBroker::class, 'timeboxDuration')) {
            $options['timebox'] = $this->app->make(Timebox::class);
            $options['timeboxDuration'] = $this->app['config']->get('auth.timebox_duration', 200000);
        }

        return new BackpackPasswordBroker(
            $this->createTokenRepository($config),
            $this->app['auth']->createUserProvider($config['provider'] ?? null),
            ...$options
        );
    }
}
