<?php

declare(strict_types=1);

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function testVisitanteCriaContaEAutenticaNoDashboard(): void
    {
        $response = $this->post(route('register.store'), [
            'name' => 'Nova Pessoa',
            'email' => 'nova@encurta.test',
            'password' => 'Senha1234',
            'password_confirmation' => 'Senha1234',
            'terms' => '1',
        ]);

        $response->assertRedirect(route('dashboard'));

        $user = User::query()->where('email', 'nova@encurta.test')->firstOrFail();

        $this->assertAuthenticatedAs($user);
        $this->assertSame('Nova Pessoa', $user->name);
        $this->assertTrue(Hash::check('Senha1234', $user->password));
    }

    public function testCadastroRejeitaEmailJaRegistado(): void
    {
        User::factory()->create(['email' => 'existente@encurta.test']);

        $response = $this->from(route('register'))->post(route('register.store'), [
            'name' => 'Outra Pessoa',
            'email' => 'existente@encurta.test',
            'password' => 'Senha1234',
            'password_confirmation' => 'Senha1234',
            'terms' => '1',
        ]);

        $response
            ->assertRedirect(route('register'))
            ->assertSessionHasErrors('email');

        $this->assertGuest();
        $this->assertDatabaseCount('users', 1);
    }

    public function testCadastroExigeConfirmacaoDeSenhaETermos(): void
    {
        $response = $this->from(route('register'))->post(route('register.store'), [
            'name' => 'Nova Pessoa',
            'email' => 'nova@encurta.test',
            'password' => 'Senha1234',
            'password_confirmation' => 'SenhaDiferente1',
        ]);

        $response
            ->assertRedirect(route('register'))
            ->assertSessionHasErrors(['password', 'terms']);

        $this->assertGuest();
        $this->assertDatabaseMissing('users', ['email' => 'nova@encurta.test']);
    }

    public function testUtilizadorAutenticadoNaoPodeCriarOutraConta(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post(route('register.store'), [
                'name' => 'Outra Pessoa',
                'email' => 'outra@encurta.test',
                'password' => 'Senha1234',
                'password_confirmation' => 'Senha1234',
                'terms' => '1',
            ])
            ->assertRedirect(route('dashboard'));

        $this->assertDatabaseCount('users', 1);
    }
}
