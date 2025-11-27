<?php

namespace App\Listeners;

use App\Events\CommentCreated;
use App\Jobs\SendNewCommentEmail;

class SendCommentNotification
{
    public function handle(CommentCreated $event): void
    {
        SendNewCommentEmail::dispatch($event->comment);
    }
}
