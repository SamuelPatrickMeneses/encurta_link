<?php

declare(strict_types=1);

namespace Tests\Feature\Links;

use App\Models\Link;
use App\Models\User;
use App\Services\LinkService;
use App\Support\PublicSlug;
use Illuminate\Support\Facades\Redis;
use Tests\Concerns\RefreshDatabase;
use Tests\TestCase;

class TrafficMonitoringTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Redis::flushdb();
    }

    public function testAcessoIncrementaContadorQuandoMonitoramentoHabilitado(): void
    {
        Link::create([
            'slug' => 'abc1',
            'original_url' => 'https://destino.pt',
            'traffic_monitoring_enabled' => true,
        ]);

        $this->get('/r/' . PublicSlug::encode('abc1'))
            ->assertRedirect('https://destino.pt');

        $this->assertSame('1', Redis::hget('clicks', 'abc1'));
    }

    public function testAcessoNaoIncrementaContadorQuandoMonitoramentoDesabilitado(): void
    {
        Link::create([
            'slug' => 'abc1',
            'original_url' => 'https://destino.pt',
            'traffic_monitoring_enabled' => false,
        ]);

        $this->get('/r/' . PublicSlug::encode('abc1'))
            ->assertRedirect('https://destino.pt');

        $this->assertFalse(Redis::hget('clicks', 'abc1'));
    }

    public function testFlushClicksPersisteNoMysql(): void
    {
        Link::create([
            'slug' => 'abc1',
            'original_url' => 'https://destino.pt',
            'clicks' => 0,
        ]);

        Redis::hset('clicks', 'abc1', 5);

        $links = app(LinkService::class);

        $pending = $links->flushClicks();

        $this->assertSame(['abc1' => 5], $pending);

        $links->applyClicks($pending);

        $this->assertDatabaseHas('links', ['slug' => 'abc1', 'clicks' => 5]);
    }

    public function testToggleMonitoringHabilitaEDesabilita(): void
    {
        $user = User::factory()->create();

        $link = Link::create([
            'slug' => 'abc1',
            'original_url' => 'https://destino.pt',
            'user_id' => $user->id,
            'traffic_monitoring_enabled' => true,
        ]);

        $this->actingAs($user)
            ->patch(route('links.monitoring', $link), ['enabled' => false])
            ->assertRedirect();

        $this->assertDatabaseHas('links', [
            'slug' => 'abc1',
            'traffic_monitoring_enabled' => false,
        ]);
    }

    public function testNaoPodeAlterarMonitoramentoDeLinkDeOutroUtilizador(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();

        $link = Link::create([
            'slug' => 'abc1',
            'original_url' => 'https://destino.pt',
            'user_id' => $owner->id,
            'traffic_monitoring_enabled' => true,
        ]);

        $this->actingAs($other)
            ->patch(route('links.monitoring', $link), ['enabled' => false])
            ->assertForbidden();

        $this->assertDatabaseHas('links', [
            'slug' => 'abc1',
            'traffic_monitoring_enabled' => true,
        ]);
    }
}
