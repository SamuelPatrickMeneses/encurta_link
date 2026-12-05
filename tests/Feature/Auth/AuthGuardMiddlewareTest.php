<?php

declare(strict_types=1);

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Auth\SessionGuard;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class AuthGuardMiddlewareTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Route::middleware(['web', 'auth'])
            ->get('/_test/protected', fn (): string => 'protected');

        Route::middleware(['web', 'guest'])
            ->get('/_test/guest', fn (): string => 'guest');
    }

    public function testGuardaPredefinidoEumaSessaoComProviderEloquent(): void
    {
        $guard = Auth::guard();

        $this->assertInstanceOf(SessionGuard::class, $guard);
        $this->assertSame('web', Auth::getDefaultDriver());
        $this->assertSame('web', config('auth.defaults.guard'));
        $this->assertSame('users', config('auth.defaults.passwords'));
        $this->assertSame('eloquent', config('auth.providers.users.driver'));
        $this->assertSame(User::class, config('auth.providers.users.model'));

        $user = User::factory()->create();

        $this->assertTrue($guard->validate([
            'email' => $user->email,
            'password' => 'password',
        ]));
    }

    public function testVisitanteERedirecionadoParaOLogin(): void
    {
        $this->get('/_test/protected')->assertRedirect('/login');

        $this->assertGuest();
    }

    public function testPedidoJsonSemSessaoRecebe401(): void
    {
        $this->getJson('/_test/protected')->assertUnauthorized();

        $this->assertGuest();
    }

    public function testUtilizadorAutenticadoAcedeARotaProtegida(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get('/_test/protected')
            ->assertOk()
            ->assertSee('protected');

        $this->assertAuthenticatedAs($user);
    }

    public function testVisitanteAcedeARotaDeGuest(): void
    {
        $this->get('/_test/guest')
            ->assertOk()
            ->assertSee('guest');

        $this->assertGuest();
    }

    public function testUtilizadorAutenticadoERedirecionadoDoGuestParaODashboard(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get('/_test/guest')
            ->assertRedirect('/dashboard');

        $this->assertAuthenticatedAs($user);
    }
}
