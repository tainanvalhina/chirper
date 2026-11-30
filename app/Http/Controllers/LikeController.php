<?php

namespace App\Http\Controllers;

use App\Models\Chirp;
use Illuminate\Http\RedirectResponse;
use App\Services\LikeService;


class LikeController extends Controller
{
    public function __construct(
        private LikeService $likeService
    ) {


    }



    public function store(Chirp $chirp): RedirectResponse
    {
        // Executa a operação de curtir através do Service.
    $this->likeService->like(
        auth()->user(),
        $chirp
    );

        return back();
    }

    //busca a curtida do usuario e exclui
    public function destroy(Chirp $chirp): RedirectResponse
    {
        // Executa a remoção da curtida através do Service.
    $this->likeService->unlike(
        auth()->user(),
        $chirp
    );

        return back();
    }
}