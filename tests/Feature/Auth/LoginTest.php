<?php

declare(strict_types=1);

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LoginTest extends TestCase
{
    use RefreshDatabase;

    public function testUtilizadorEntraComCredenciaisValidas(): void
    {
        $user = User::factory()->create([
            'email' => 'admin@encurta.test',
            'password' => 'password',
        ]);

        $this->post(route('login.store'), [
            'email' => 'admin@encurta.test',
            'password' => 'password',
        ])->assertRedirect(route('dashboard'));

        $this->assertAuthenticatedAs($user);
    }

    public function testCredenciaisInvalidasMantemOVisitanteForaDaSessao(): void
    {
        User::factory()->create([
            'email' => 'admin@encurta.test',
            'password' => 'password',
        ]);

        $this->from(route('login'))
            ->post(route('login.store'), [
                'email' => 'admin@encurta.test',
                'password' => 'senha-incorreta',
            ])
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function testUtilizadorAutenticadoNaoVoltaAoFormularioDeLogin(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('login'))
            ->assertRedirect(route('dashboard'));
    }

    public function testLogoutTerminaASessaoERetornaParaAHome(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post(route('logout'))
            ->assertRedirect(route('home'));

        $this->assertGuest();
    }
}
