<?php

declare(strict_types=1);

namespace Tests\Feature\Links;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Redis;
use Tests\TestCase;

class CreateLinkTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Redis::flushdb();

        Redis::executeRaw([
            'FUNCTION', 'LOAD', 'REPLACE',
            File::get(base_path('docker/redis/encurtador.lua')),
        ]);
    }

    public function testVisitanteNaoPodeCriarLink(): void
    {
        $this->post(route('links.store'), [
            'url' => 'https://exemplo.pt',
        ])->assertRedirect(route('login'));
    }

    public function testUrlInvalidaNaoCriaLink(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post(route('links.store'), [
                'url' => 'nao-e-uma-url',
            ])
            ->assertSessionHasErrors('url');

        $this->assertSame(0, Redis::xlen('encurtador:fila'));
    }

    public function testExpiracaoNoPassadoNaoCriaLink(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post(route('links.store'), [
                'url' => 'https://exemplo.pt',
                'expires_at' => now()->subDay()->format('Y-m-d\TH:i'),
            ])
            ->assertSessionHasErrors('expires_at');

        $this->assertSame(0, Redis::xlen('encurtador:fila'));
    }

    public function testCriaLinkComHtmxEDevolveOCard(): void
    {
        $user = User::factory()->create();
        $expiresAt = now()->addDay()->startOfMinute();

        $response = $this->actingAs($user)
            ->withHeader('HX-Request', 'true')
            ->post(route('links.store'), [
                'url' => 'https://destino.pt/caminho',
                'expires_at' => $expiresAt->format('Y-m-d\TH:i'),
            ]);

        $response
            ->assertOk()
            ->assertHeader('HX-Trigger', 'link-created')
            ->assertSee('https://destino.pt/caminho')
            ->assertSee('Copiar')
            ->assertSee('data-copy', false);

        $entries = Redis::xrange('encurtador:fila', '-', '+');

        $this->assertIsArray($entries);
        $this->assertCount(1, $entries);

        $fields = reset($entries);

        $this->assertIsArray($fields);
        $this->assertSame('https://destino.pt/caminho', $fields['url'] ?? null);
        $this->assertSame((string) $user->id, $fields['usuario'] ?? null);
        $this->assertSame((string) $expiresAt->timestamp, $fields['exp'] ?? null);

        $slug = $fields['slug'] ?? null;

        $this->assertIsString($slug);
        $this->assertMatchesRegularExpression('/^[0-9A-Za-z]{4,10}$/', $slug);
    }

    public function testCriaLinkSemHtmxRedirecionaParaODashboard(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post(route('links.store'), [
                'url' => 'https://destino.pt',
            ])
            ->assertRedirect(route('dashboard'))
            ->assertSessionHas('created_link');

        $this->actingAs($user)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('https://destino.pt')
            ->assertSee('data-copy', false);
    }

    public function testCriaLinkSemHtmxRedirecionaParaODashboard(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post(route('links.store'), [
                'url' => 'https://destino.pt',
            ])
            ->assertRedirect(route('dashboard'))
            ->assertSessionHas('created_link');

        $this->actingAs($user)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('https://destino.pt')
            ->assertSee('data-copy', false);
    }

    public function testLinkNuncaExpiraPorPadrao(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post(route('links.store'), [
                'url' => 'https://destino.pt',
                'never_expires' => 'true',
            ])
            ->assertRedirect(route('dashboard'))
            ->assertSessionHas('created_link');

        $this->assertDatabaseMissing('links', [
            'url' => 'https://destino.pt',
            'expires_at' => null,
        ]);

        $this->assertDatabaseHas('links', [
            'url' => 'https://destino.pt',
            'expires_at' => null,
        ]);
    }

    public function linkSemExpiracaoEDadosVaziosGanhaExpiracaoPadrao(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->withHeader('HX-Request', 'true')
            ->post(route('links.store'), [
                'url' => 'https://destino.pt',
                'never_expires' => 'false',
            ]);

        $this->assertDatabaseHas('links', [
            'url' => 'https://destino.pt',
        ]);

        $link = \App\Models\Link::where('url', 'https://destino.pt')->first();

        $this->assertNotNull($link->expires_at);
        $this->assertTrue($link->expires_at->gte(now()->addDays(29)));
        $this->assertTrue($link->expires_at->lte(now()->addDays(31)));
    }

    public function testErroDeValidacaoHtmxDevolveOFormularioComOsDados(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->withHeader('HX-Request', 'true')
            ->post(route('links.store'), [
                'url' => 'nao-e-uma-url',
            ])
            ->assertOk()
            ->assertHeader('HX-Retarget', '#create-link-form')
            ->assertHeader('HX-Reswap', 'outerHTML')
            ->assertSee('Não foi possível criar o link.')
            ->assertSee('nao-e-uma-url');
    }
}
