<?php

declare(strict_types=1);

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Tests\TestCase;

class PasswordResetTest extends TestCase
{
    use RefreshDatabase;

    public function testPedidoDeRecuperacaoEnviaNotificacaoParaEmailExistente(): void
    {
        Notification::fake();

        $user = User::factory()->create(['email' => 'admin@encurta.test']);

        $response = $this->from(route('password.request'))->post(route('password.email'), [
            'email' => 'admin@encurta.test',
        ]);

        $response
            ->assertRedirect(route('password.request'))
            ->assertSessionHas('status', 'Se o e-mail existir, você receberá um link de recuperação.');

        Notification::assertSentTo($user, ResetPassword::class);
    }

    public function testPedidoComEmailInexistenteMantemRespostaGenerica(): void
    {
        Notification::fake();

        $response = $this->from(route('password.request'))->post(route('password.email'), [
            'email' => 'nao-existe@encurta.test',
        ]);

        $response
            ->assertRedirect(route('password.request'))
            ->assertSessionHas('status', 'Se o e-mail existir, você receberá um link de recuperação.');

        Notification::assertNothingSent();
    }

    public function testRedefinicaoComTokenValidoAlteraSenhaERedirecionaParaLogin(): void
    {
        $user = User::factory()->create([
            'email' => 'admin@encurta.test',
            'password' => 'SenhaAntiga1',
        ]);

        $oldRememberToken = $user->remember_token;
        $token = Password::createToken($user);

        $response = $this->post(route('password.store'), [
            'token' => $token,
            'email' => $user->email,
            'password' => 'NovaSenha123',
            'password_confirmation' => 'NovaSenha123',
        ]);

        $response
            ->assertRedirect(route('login'))
            ->assertSessionHas('status', 'Senha redefinida com sucesso. Faça login com a nova senha.');

        $user->refresh();

        $this->assertTrue(Hash::check('NovaSenha123', $user->password));
        $this->assertFalse(Hash::check('SenhaAntiga1', $user->password));
        $this->assertNotSame($oldRememberToken, $user->remember_token);
        $this->assertDatabaseMissing('password_reset_tokens', ['email' => $user->email]);
    }

    public function testRedefinicaoComTokenInvalidoMantemSenhaAtual(): void
    {
        $user = User::factory()->create([
            'email' => 'admin@encurta.test',
            'password' => 'SenhaAntiga1',
        ]);

        $resetUrl = route('password.reset', [
            'token' => 'token-invalido',
            'email' => $user->email,
        ]);

        $response = $this->from($resetUrl)->post(route('password.store'), [
            'token' => 'token-invalido',
            'email' => $user->email,
            'password' => 'NovaSenha123',
            'password_confirmation' => 'NovaSenha123',
        ]);

        $response
            ->assertRedirect($resetUrl)
            ->assertSessionHasErrors('email');

        $user->refresh();

        $this->assertTrue(Hash::check('SenhaAntiga1', $user->password));
        $this->assertFalse(Hash::check('NovaSenha123', $user->password));
    }

    public function testTokenDeRedefinicaoNaoPodeSerReutilizado(): void
    {
        $user = User::factory()->create([
            'email' => 'admin@encurta.test',
            'password' => 'SenhaAntiga1',
        ]);

        $token = Password::createToken($user);

        $this->post(route('password.store'), [
            'token' => $token,
            'email' => $user->email,
            'password' => 'NovaSenha123',
            'password_confirmation' => 'NovaSenha123',
        ])->assertRedirect(route('login'));

        $user->refresh();

        $this->assertTrue(Hash::check('NovaSenha123', $user->password));

        $resetUrl = route('password.reset', ['token' => $token, 'email' => $user->email]);

        $reuseResponse = $this->from($resetUrl)->post(route('password.store'), [
            'token' => $token,
            'email' => $user->email,
            'password' => 'OutraSenha123',
            'password_confirmation' => 'OutraSenha123',
        ]);

        $reuseResponse
            ->assertRedirect($resetUrl)
            ->assertSessionHasErrors('email');

        $user->refresh();

        $this->assertTrue(Hash::check('NovaSenha123', $user->password));
        $this->assertFalse(Hash::check('OutraSenha123', $user->password));
    }

    public function testTokenDeOutraContaNaoRedefineSenhaDoEmailInformado(): void
    {
        $owner = User::factory()->create([
            'email' => 'owner@encurta.test',
            'password' => 'SenhaOwner1',
        ]);

        $other = User::factory()->create([
            'email' => 'other@encurta.test',
            'password' => 'SenhaOther1',
        ]);

        $token = Password::createToken($owner);
        $resetUrl = route('password.reset', [
            'token' => $token,
            'email' => $other->email,
        ]);

        $response = $this->from($resetUrl)->post(route('password.store'), [
            'token' => $token,
            'email' => $other->email,
            'password' => 'NovaSenha123',
            'password_confirmation' => 'NovaSenha123',
        ]);

        $response
            ->assertRedirect($resetUrl)
            ->assertSessionHasErrors('email');

        $owner->refresh();
        $other->refresh();

        $this->assertTrue(Hash::check('SenhaOwner1', $owner->password));
        $this->assertTrue(Hash::check('SenhaOther1', $other->password));
        $this->assertFalse(Hash::check('NovaSenha123', $owner->password));
        $this->assertFalse(Hash::check('NovaSenha123', $other->password));
    }

    public function testRedefinicaoExigeConfirmacaoDeSenha(): void
    {
        $user = User::factory()->create([
            'email' => 'admin@encurta.test',
            'password' => 'SenhaAntiga1',
        ]);

        $token = Password::createToken($user);
        $resetUrl = route('password.reset', ['token' => $token, 'email' => $user->email]);

        $response = $this->from($resetUrl)->post(route('password.store'), [
            'token' => $token,
            'email' => $user->email,
            'password' => 'NovaSenha123',
            'password_confirmation' => 'SenhaDiferente1',
        ]);

        $response
            ->assertRedirect($resetUrl)
            ->assertSessionHasErrors('password');

        $user->refresh();

        $this->assertTrue(Hash::check('SenhaAntiga1', $user->password));
    }
}
