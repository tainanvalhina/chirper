<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;

class SendCommentEmail implements ShouldQueue
{
    use Queueable;

    //tries e backoff sao recursos nativos do laravel
//limita a 3 tentativas 
    public $tries = 3;
    // Tempo de espera, em segundos, antes de tentar novamente.
public $backoff = 10;

    public function __construct()
    {
        //
    }

    public function handle(): void
    {
        // // Registra uma mensagem quando o Job for executado.
        Log::info('Job SendCommentEmail executado com sucesso!');
    }

// Executado pelo Laravel quando o Job falha definitivamente.
public function failed(\Throwable $exception): void
{
    Log::error('O Job SendCommentEmail falhou definitivamente!', [
        'erro' => $exception->getMessage(),
    ]);
}

}