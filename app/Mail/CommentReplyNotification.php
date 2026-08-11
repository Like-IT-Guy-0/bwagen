<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;

class CommentReplyNotification extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public $reply;
    public $originalComment;

    public function __construct($reply, $originalComment)
    {
        $this->reply = $reply;
        $this->originalComment = $originalComment;
    }

    public function build()
    {
        return $this->subject('Someone replied to your comment')
                    ->view('emails.comment_reply');
    }
}
