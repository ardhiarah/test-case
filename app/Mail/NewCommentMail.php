<?php

namespace App\Mail;

use App\Models\Post;
use App\Models\Comment;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class NewCommentMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Post $post, public Comment $comment) {}

    public function build(): self
    {
        return $this->subject('New Comment')->view('emails.new_comment', ['post' => $this->post, 'comment' => $this->comment]);
    }
}
