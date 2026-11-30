<?php

namespace App\Services;

use App\Models\User;
use App\Models\Chirp;
use App\Notifications\ChirpLiked;

class LikeService
{
    public function like(User $user, Chirp $chirp): void
    {
        // Cria a curtida caso ela ainda não exista.
        $like = $chirp->likes()->firstOrCreate([
            'user_id' => $user->id,
        ]);

        // Verifica se a curtida foi criada agora
        // e se o usuário não curtiu a própria publicação.
        if ($like->wasRecentlyCreated && $chirp->user_id !== $user->id) {

            // Notifica o dono da publicação.
            $chirp->user->notify(
                new ChirpLiked($user, $chirp)
            );
        }
    }


    public function unlike(User $user, Chirp $chirp): void
{
    // Busca e remove a curtida do usuário nessa publicação.
    $chirp->likes()
        ->where('user_id', $user->id)
        ->delete();
}
}