<?php

declare(strict_types=1);

namespace Tests\Feature\Links;

use App\Models\Link;
use App\Services\LinkService;
use App\Support\PublicSlug;
use Carbon\CarbonImmutable;
use Carbon\CarbonInterface;
use Database\Seeders\DemoLinksSeeder;
use Database\Seeders\TestUsersSeeder;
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

        $this->get(route('links.redirect', ['slug' => PublicSlug::encode('abc1')]))
            ->assertRedirect('https://destino.pt');
    }

    public function testSlugLegadoSemBase64AindaRedireciona(): void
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

        $this->get(route('links.redirect', ['slug' => PublicSlug::encode('cach1')]))
            ->assertRedirect('https://cache.pt');
    }

    public function testEntradaPendenteNoStreamRedirecionaSemLinhaNoMysql(): void
    {
        Redis::xadd('encurtador:fila', '*', [
            'slug' => 'pend1',
            'url' => 'https://stream.pt',
            'usuario' => '',
        ]);

        $this->get(route('links.redirect', ['slug' => PublicSlug::encode('pend1')]))
            ->assertRedirect('https://stream.pt');

        $this->assertDatabaseMissing('links', ['slug' => 'pend1']);
    }

    public function testSlugInexistenteRetorna404(): void
    {
        $this->get(route('links.redirect', ['slug' => PublicSlug::encode('nao1')]))
            ->assertNotFound();
    }

    public function testSlugApagadoComTombstoneRetorna404(): void
    {
        $link = $this->link('apag1', 'https://apagado.pt');

        app(LinkService::class)->delete($link->id);

        $this->get(route('links.redirect', ['slug' => PublicSlug::encode('apag1')]))
            ->assertNotFound();
    }

    public function testSlugExpiradoRetorna410(): void
    {
        $this->link('exp1', 'https://expirado.pt', CarbonImmutable::now()->subMinute());

        $this->get(route('links.redirect', ['slug' => PublicSlug::encode('exp1')]))
            ->assertStatus(410);
    }

    public function testSlugForaDoFormatoRetorna404(): void
    {
        $this->get('/r/abc')
            ->assertNotFound();
    }

    public function testLinksExibidosNoDashboardSaoValidos(): void
    {
        app(TestUsersSeeder::class)->run();
        app(DemoLinksSeeder::class)->run();

        $this->get(route('links.redirect', ['slug' => PublicSlug::encode('Ab3x')]))
            ->assertRedirect('https://exemplo.com/campanha-de-lancamento');

        $this->get(route('links.redirect', ['slug' => PublicSlug::encode('K9mP')]))
            ->assertRedirect('https://exemplo.com/artigo/guia-de-links');

        $this->get(route('links.redirect', ['slug' => PublicSlug::encode('Q2vN')]))
            ->assertRedirect('https://exemplo.com/evento/inscricao');

        $this->get(route('links.redirect', ['slug' => PublicSlug::encode('Z7tR')]))
            ->assertRedirect('https://exemplo.com/relatorio-trimestral');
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
