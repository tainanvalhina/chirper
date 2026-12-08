<?php

namespace App\Listeners;

use App\Events\CommentCreated;
use App\Notifications\CommentAdded;

class SendCommentNotification
{
    /**
     * Handle the event.
     */
    public function handle(CommentCreated $event): void
    {
        // Recupera o comentário criado.
        $comment = $event->comment;

        // Recupera o Chirp onde o comentário foi publicado.
        $chirp = $comment->chirp;

        // Recupera o usuário que escreveu o comentário.
        $user = $comment->user;

        // Não notifica quando o usuário comenta na própria publicação.
        if ($chirp->user_id === $user->id) {
            return;
        }

        // Notifica o dono da publicação.
        $chirp->user->notify(
            new CommentAdded($user, $chirp, $comment)
        );
    }
}