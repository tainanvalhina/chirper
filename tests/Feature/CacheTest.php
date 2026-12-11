<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class CacheTest extends TestCase
{
    use RefreshDatabase;

    //testa se a quantidade de usuarios aparece certa no home
    public function test_home_displays_total_users(): void
{
    // Cria 3 usuários no banco de dados.
    User::factory()->count(3)->create();

    // Acessa a página inicial.
    $response = $this->get('/');

    // Verifica se a página foi carregada com sucesso.
    $response->assertOk();

    // Verifica se a quantidade de usuários foi exibida.
    $response->assertSee('3');
    $response->assertSee('users in our community');
}


// verifica se a Home utiliza o valor armazenado no cache, em vez de consultar novamente o banco de dados.
public function test_home_uses_cached_total_users(): void
{
    // Cria 3 usuários no banco.
    User::factory()->count(3)->create();

    // Armazena propositalmente o valor 99 no cache.
    Cache::put('total_users', 99, 300);

    // Acessa a página inicial.
    $response = $this->get('/');

    // Verifica se o valor armazenado no cache foi utilizado.
    $response->assertSee('99');
}

}