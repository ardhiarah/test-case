<?php

namespace App\Mail;

use App\Models\Post;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class PostPublishedMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Post $post) {}

    public function build(): self
    {
        return $this->subject('Post Published')->view('emails.post_published', ['post' => $this->post]);
    }
}
