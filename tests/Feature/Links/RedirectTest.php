<?php

declare(strict_types=1);

namespace Tests\Feature\Links;

use App\Models\Link;
use App\Services\LinkService;
use Carbon\CarbonImmutable;
use Carbon\CarbonInterface;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Redis;
use Tests\TestCase;

class RedirectTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Redis::flushdb();
    }

    public function testSlugValidoNoMysqlRedirecionaCom302(): void
    {
        $this->link('abc1', 'https://destino.pt');

        $this->get(route('links.redirect', ['slug' => 'abc1']))
            ->assertRedirect('https://destino.pt');
    }

    public function testCacheHitRedirecionaParaODestinoDaCache(): void
    {
        $link = $this->link('cach1', 'https://mysql.pt');

        Redis::setex('link:cach1', 3600, json_encode([
            'url' => 'https://cache.pt',
            'exp' => null,
            'id' => $link->id,
        ], JSON_THROW_ON_ERROR));

        $this->get(route('links.redirect', ['slug' => 'cach1']))
            ->assertRedirect('https://cache.pt');
    }

    public function testEntradaPendenteNoStreamRedirecionaSemLinhaNoMysql(): void
    {
        Redis::xadd('encurtador:fila', '*', [
            'slug' => 'pend1',
            'url' => 'https://stream.pt',
            'usuario' => '',
        ]);

        $this->get(route('links.redirect', ['slug' => 'pend1']))
            ->assertRedirect('https://stream.pt');

        $this->assertDatabaseMissing('links', ['slug' => 'pend1']);
    }

    public function testSlugInexistenteRetorna404(): void
    {
        $this->get(route('links.redirect', ['slug' => 'nao1']))
            ->assertNotFound();
    }

    public function testSlugApagadoComTombstoneRetorna404(): void
    {
        $link = $this->link('apag1', 'https://apagado.pt');

        app(LinkService::class)->delete($link->id);

        $this->get(route('links.redirect', ['slug' => 'apag1']))
            ->assertNotFound();
    }

    public function testSlugExpiradoRetorna410(): void
    {
        $this->link('exp1', 'https://expirado.pt', CarbonImmutable::now()->subMinute());

        $this->get(route('links.redirect', ['slug' => 'exp1']))
            ->assertStatus(410);
    }

    public function testSlugForaDoFormatoRetorna404(): void
    {
        $this->get('/r/abc')
            ->assertNotFound();
    }

    private function link(
        string $slug,
        string $url,
        ?CarbonInterface $expiresAt = null,
    ): Link {
        return Link::query()->create([
            'slug' => $slug,
            'original_url' => $url,
            'user_id' => null,
            'expires_at' => $expiresAt,
        ]);
    }
}
