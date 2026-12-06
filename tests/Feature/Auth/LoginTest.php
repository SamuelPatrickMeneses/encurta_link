<?php

declare(strict_types=1);

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Auth\SessionGuard;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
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

    public function testLoginComLembrarDeMimCriaCookieDeRecaller(): void
    {
        $user = User::factory()->create([
            'email' => 'admin@encurta.test',
            'password' => 'password',
        ]);

        $response = $this->post(route('login.store'), [
            'email' => 'admin@encurta.test',
            'password' => 'password',
            'remember' => '1',
        ]);

        $guard = Auth::guard('web');
        $this->assertInstanceOf(SessionGuard::class, $guard);

        $response
            ->assertRedirect(route('dashboard'))
            ->assertCookie($guard->getRecallerName());

        $this->assertAuthenticatedAs($user);
    }

    public function testLoginRedirecionaParaUrlPretendida(): void
    {
        Route::middleware('auth')->get('/intended-target', fn (): string => 'ok');

        $this->get('/intended-target')->assertRedirect(route('login'));

        $user = User::factory()->create([
            'email' => 'admin@encurta.test',
            'password' => 'password',
        ]);

        $this->post(route('login.store'), [
            'email' => 'admin@encurta.test',
            'password' => 'password',
        ])->assertRedirect('/intended-target');

        $this->assertAuthenticatedAs($user);
    }

    public function testLoginRegeneraAIdDaSessao(): void
    {
        User::factory()->create([
            'email' => 'admin@encurta.test',
            'password' => 'password',
        ]);

        $this->get(route('login'));

        $sessionId = session()->getId();

        $this->post(route('login.store'), [
            'email' => 'admin@encurta.test',
            'password' => 'password',
        ])->assertRedirect(route('dashboard'));

        $this->assertNotSame($sessionId, session()->getId());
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
