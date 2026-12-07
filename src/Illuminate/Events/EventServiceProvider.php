<?php

namespace Illuminate\Events;

use Illuminate\Contracts\Queue\Factory as QueueFactoryContract;
use Illuminate\Support\ServiceProvider;

class EventServiceProvider extends ServiceProvider
{
    /**
     * Register the service provider.
     *
     * @return void
     */
    public function register()
    {
        $this->app->singleton('events', fn ($app) => (new Dispatcher($app))->setQueueResolver(fn () => app(QueueFactoryContract::class))->setTransactionManagerResolver(fn () => app()->bound('db.transactions')
            ? app('db.transactions')
            : null));
    }
}
