<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;
use App\Events\PostPublished;
use App\Events\CommentCreated;
use App\Listeners\SendPostPublishedNotification;
use App\Listeners\SendCommentNotification;

class EventServiceProvider extends ServiceProvider
{
    protected $listen = [
        PostPublished::class => [
            SendPostPublishedNotification::class,
        ],
        CommentCreated::class => [
            SendCommentNotification::class,
        ],
    ];
}
