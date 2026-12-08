<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\User;
use Illuminate\Support\Facades\Gate;

class GateTest extends TestCase
{

    use RefreshDatabase;
    

    //usuario adm tenta acessar administrativo
    public function test_admin_can_access_admin_area(): void
{
    // Cria um usuário normalmente.
    $admin = User::factory()->create();

    // Define que esse usuário é administrador.
    $admin->is_admin = true;
    $admin->save();

    // Verifica se o Gate permite o acesso.
    $this->assertTrue(
        Gate::forUser($admin)->allows('access-admin')
    );
}

//usuario nao admin tenta acessar administrativo
//por padrao usuarios novos sao admin = false
public function test_regular_user_cannot_access_admin_area(): void
{
    // Cria um usuário comum.
    $user = User::factory()->create();

    // Verifica se o Gate nega o acesso.
    $this->assertFalse(
        Gate::forUser($user)->allows('access-admin')
    );
}


//verificamos se a autorização está sendo aplicada corretamente durante a execução da rota.
public function test_admin_can_access_admin_route(): void
{
    // Cria um usuário.
    $admin = User::factory()->create();

    // Define o usuário como administrador.
    $admin->is_admin = true;
    $admin->save();

    // Acessa a rota como administrador.
    $response = $this->actingAs($admin)->get(route('admin'));

    // Verifica se o acesso foi permitido.
    $response->assertOk();

    // Verifica se a mensagem da área administrativa foi exibida.
    $response->assertSee('Bem-vindo à área administrativa!');
}



// Usuário comum tenta acessar a área administrativa.
public function test_regular_user_cannot_access_admin_route(): void
{
    // Cria um usuário comum.
    $user = User::factory()->create();

    // Tenta acessar a rota como usuário autenticado.
    $response = $this->actingAs($user)->get(route('admin'));

    // Verifica se o acesso foi proibido.
    $response->assertForbidden();
}
}
