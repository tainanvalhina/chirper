<?php

namespace Tests\Unit;

use App\Models\Chirp;
use App\Models\User;
use App\Policies\ChirpPolicy;
use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;

class ChirpPolicyTest extends TestCase
{
    use RefreshDatabase;

    public function test_owner_can_update_own_chirp(): void
    {

     // Cria um usuário real no banco de dados.
    $owner = User::factory()->create();

     // Cria um Chirp associado ao usuário.
    $chirp = $owner->chirps()->create([
        'message' => 'Meu Chirp de teste',
    ]);

        // Instanciamos a Policy diretamente.
        $policy = new ChirpPolicy();

        // Verificamos se o dono tem permissão para editar.
        $this->assertTrue($policy->update($owner, $chirp));
    }


    public function test_another_user_cannot_update_chirp(): void
    {
        // Cria o dono do Chirp.
        $owner = User::factory()->create();
    
        // Cria outro usuário.
        $anotherUser = User::factory()->create();
    
        // O dono cria seu Chirp.
        $chirp = $owner->chirps()->create([
            'message' => 'Chirp do proprietário',
        ]);
    
        // Instancia a Policy.
        $policy = new ChirpPolicy();
    
        // Verifica se o outro usuário NÃO pode editar.
        $this->assertFalse($policy->update($anotherUser, $chirp));
    }

public function test_owner_can_delete_own_chirp(): void
{
    // Cria o dono do Chirp.
    $owner = User::factory()->create();

    // Cria um Chirp associado ao dono.
    $chirp = $owner->chirps()->create([
        'message' => 'Chirp para excluir',
    ]);

    // Instancia a Policy.
    $policy = new ChirpPolicy();

    // Verifica se o dono pode excluir seu Chirp.
    $this->assertTrue($policy->delete($owner, $chirp));
}

public function test_another_user_cannot_delete_chirp(): void
{
    // Cria o dono do Chirp.
    $owner = User::factory()->create();

    // Cria outro usuário.
    $anotherUser = User::factory()->create();

    // O dono cria seu Chirp.
    $chirp = $owner->chirps()->create([
        'message' => 'Chirp que não deve ser excluído',
    ]);

    // Instancia a Policy.
    $policy = new ChirpPolicy();

    // Verifica se o outro usuário não pode excluir.
    $this->assertFalse($policy->delete($anotherUser, $chirp));
}


public function test_guest_cannot_update_chirp(): void
{
    // Cria um usuário proprietário do Chirp.
    $owner = User::factory()->create();

    // Cria um Chirp pertencente a esse usuário.
    $chirp = $owner->chirps()->create([
        'message' => 'Chirp de teste',
    ]);

    // Instancia a Policy.
    $policy = new ChirpPolicy();

    // Verifica se um usuário null não pode atualizar o Chirp.
    $this->assertFalse($policy->update(null, $chirp));
}



public function test_guest_cannot_delete_chirp(): void
{
    $owner = User::factory()->create();

    $chirp = $owner->chirps()->create([
        'message' => 'Chirp de teste',
    ]);

    $policy = new ChirpPolicy();

    $this->assertFalse($policy->delete(null, $chirp));
}

}