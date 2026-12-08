<?php

namespace App\Services;

use App\Models\User;
use App\Models\Chirp;
use App\Models\Comment;

use App\Events\CommentCreated;


class CommentService
{
    public function createComment(
        User $user,
        Chirp $chirp,
        string $message
    ): Comment {

        // Cria o comentário associado à publicação.
        $comment = $chirp->comments()->make([
            'message' => $message,
        ]);

       // Associa o comentário ao usuário.
        $comment->user()->associate($user);

        // Salva o comentário no banco de dados.
        $comment->save();

           
        // Dispara o evento informando que um comentário foi criado.
        CommentCreated::dispatch($comment);


        return $comment;
    
    }
}