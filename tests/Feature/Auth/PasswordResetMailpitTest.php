<?php

declare(strict_types=1);

namespace Tests\Feature\Auth;

use App\Models\User;
use Tests\Concerns\RefreshDatabase;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class PasswordResetMailpitTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'mail.default' => 'smtp',
            'mail.mailers.smtp.transport' => 'smtp',
            'mail.mailers.smtp.host' => $this->mailpitSmtpHost(),
            'mail.mailers.smtp.port' => $this->mailpitSmtpPort(),
            'mail.mailers.smtp.username' => null,
            'mail.mailers.smtp.password' => null,
            'mail.mailers.smtp.scheme' => null,
            'mail.from.address' => 'hello@example.com',
            'mail.from.name' => 'EncurtaLink',
        ]);

        $this->skipIfMailpitIsUnavailable();
    }

    public function testEmailDeRecuperacaoChegaAoMailpitEPermiteRedefinirSenha(): void
    {
        $email = 'mailpit-' . bin2hex(random_bytes(6)) . '@encurta.test';

        $user = User::factory()->create([
            'email' => $email,
            'password' => 'SenhaAntiga1',
        ]);

        $response = $this->from(route('password.request'))->post(route('password.email'), [
            'email' => $email,
        ]);

        $response
            ->assertRedirect(route('password.request'))
            ->assertSessionHas('status', 'Se o e-mail existir, você receberá um link de recuperação.');

        $message = $this->waitForMessage($email);
        $resetUrl = $this->extractResetUrl($message['text']);

        $token = $this->extractToken($resetUrl);
        $linkEmail = $this->extractEmail($resetUrl);

        $this->assertSame($email, $linkEmail);

        $resetPath = parse_url($resetUrl, PHP_URL_PATH);
        $this->assertIsString($resetPath);

        $resetQuery = parse_url($resetUrl, PHP_URL_QUERY);
        $resetLink = $resetPath . (is_string($resetQuery) ? '?' . $resetQuery : '');

        $this->get($resetLink)
            ->assertOk()
            ->assertSee('Redefinir senha')
            ->assertSee($token)
            ->assertSee($email);

        $resetResponse = $this->post(route('password.store'), [
            'token' => $token,
            'email' => $linkEmail,
            'password' => 'NovaSenha123',
            'password_confirmation' => 'NovaSenha123',
        ]);

        $resetResponse
            ->assertRedirect(route('login'))
            ->assertSessionHas('status', 'Senha redefinida com sucesso. Faça login com a nova senha.');

        $user->refresh();

        $this->assertTrue(Hash::check('NovaSenha123', $user->password));
        $this->assertFalse(Hash::check('SenhaAntiga1', $user->password));
        $this->assertDatabaseMissing('password_reset_tokens', ['email' => $email]);
    }

    private function skipIfMailpitIsUnavailable(): void
    {
        try {
            $response = Http::timeout(2)->get($this->mailpitApiUrl('/api/v1/info'));
        } catch (ConnectionException $exception) {
            $this->markTestSkipped('Mailpit indisponível: ' . $exception->getMessage());
        }

        if (! $response->successful()) {
            $this->markTestSkipped('Mailpit indisponível em ' . $this->mailpitApiUrl('/'));
        }
    }

    /**
     * @return array{text: string}
     */
    private function waitForMessage(string $email): array
    {
        $deadline = microtime(true) + 5.0;

        do {
            $response = Http::timeout(2)->get($this->mailpitApiUrl('/api/v1/messages'), [
                'limit' => 100,
            ]);

            if (! $response->successful()) {
                $this->fail('Não foi possível consultar as mensagens do Mailpit.');
            }

            $messages = $response->json('messages');

            if (is_array($messages)) {
                foreach ($messages as $message) {
                    if (! is_array($message)) {
                        continue;
                    }

                    $id = $message['ID'] ?? null;
                    $recipients = $message['To'] ?? null;

                    if (! is_string($id) || ! is_array($recipients)) {
                        continue;
                    }

                    foreach ($recipients as $recipient) {
                        if (! is_array($recipient)) {
                            continue;
                        }

                        $address = $recipient['Address'] ?? null;

                        if (! is_string($address) || strcasecmp($address, $email) !== 0) {
                            continue;
                        }

                        return $this->messageText($id);
                    }
                }
            }

            usleep(100_000);
        } while (microtime(true) < $deadline);

        $this->fail(sprintf('O Mailpit não recebeu e-mail para %s.', $email));
    }

    /**
     * @return array{text: string}
     */
    private function messageText(string $id): array
    {
        $deadline = microtime(true) + 5.0;

        do {
            $response = Http::timeout(2)->get($this->mailpitApiUrl('/api/v1/message/' . $id));

            if ($response->successful()) {
                $text = $response->json('Text');

                if (is_string($text) && $text !== '') {
                    return ['text' => $text];
                }
            }

            usleep(100_000);
        } while (microtime(true) < $deadline);

        $this->fail(sprintf('Não foi possível ler a mensagem %s no Mailpit.', $id));
    }

    private function extractResetUrl(string $text): string
    {
        if (preg_match('#https?://[^\s)]+/reset-password/[^\s)]+#', $text, $matches) !== 1) {
            $this->fail('O e-mail de recuperação não contém um link para /reset-password.');
        }

        return $matches[0];
    }

    private function extractToken(string $url): string
    {
        $path = parse_url($url, PHP_URL_PATH);

        if (! is_string($path)) {
            $this->fail('O link de recuperação não contém um caminho válido.');
        }

        $token = basename($path);

        if ($token === '' || $token === '/' || $token === '.') {
            $this->fail('O link de recuperação não contém um token.');
        }

        return $token;
    }

    private function extractEmail(string $url): string
    {
        $query = parse_url($url, PHP_URL_QUERY);

        if (! is_string($query)) {
            $this->fail('O link de recuperação não contém e-mail na query string.');
        }

        parse_str($query, $params);

        $email = $params['email'] ?? null;

        if (! is_string($email) || $email === '') {
            $this->fail('O link de recuperação não contém um e-mail válido.');
        }

        return $email;
    }

    private function mailpitSmtpHost(): string
    {
        $host = getenv('MAILPIT_SMTP_HOST');

        return is_string($host) && $host !== '' ? $host : '127.0.0.1';
    }

    private function mailpitSmtpPort(): int
    {
        $port = getenv('MAILPIT_SMTP_PORT');

        return is_numeric($port) ? (int) $port : 1025;
    }

    private function mailpitApiUrl(string $path): string
    {
        $base = getenv('MAILPIT_API_URL');
        $base = is_string($base) && $base !== '' ? $base : 'http://127.0.0.1:8025';

        return rtrim($base, '/') . $path;
    }
}
