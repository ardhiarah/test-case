<?php

namespace App\Listeners;

use App\Events\PostPublished;
use App\Jobs\SendPostPublishedEmail;

class SendPostPublishedNotification
{
    public function handle(PostPublished $event): void
    {
        SendPostPublishedEmail::dispatch($event->post);
    }
}
