<?php

namespace App\Providers;

use App\Listeners\SendEmailVerificationNotification;
use App\Models\Book;
use App\Observers\BookObserver;
use Illuminate\Auth\Events\Registered;
use Illuminate\Mail\Events\MessageSending;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Observe the Book model for cache invalidation
        Book::observe(BookObserver::class);

        Event::listen(
            Registered::class,
            SendEmailVerificationNotification::class,
        );

        // dynamically choose mailer based on recipient address
        Event::listen(MessageSending::class, function (MessageSending $event) {
            $toAddresses = array_keys($event->message->getTo() ?? []);
            if (empty($toAddresses)) {
                return;
            }

            // if any recipient is a real Gmail address, use SMTP; otherwise log
            $useSmtp = collect($toAddresses)->contains(function ($address) {
                return Str::endsWith(strtolower($address), '@gmail.com');
            });

            config(['mail.default' => $useSmtp ? 'smtp' : 'log']);
        });
    }
}
