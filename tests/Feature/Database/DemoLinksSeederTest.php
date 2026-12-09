<?php

declare(strict_types=1);

namespace Tests\Feature\Database;

use App\Models\Link;
use App\Models\User;
use Database\Seeders\DemoLinksSeeder;
use Database\Seeders\TestUsersSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DemoLinksSeederTest extends TestCase
{
    use RefreshDatabase;

    public function testSeederCriaOsQuatroLinksDoDashboardParaOAdmin(): void
    {
        app(TestUsersSeeder::class)->run();
        app(DemoLinksSeeder::class)->run();

        $admin = User::query()->where('email', 'admin@encurta.test')->firstOrFail();

        $this->assertDatabaseCount('links', 4);
        $this->assertSame(4, Link::query()->where('user_id', $admin->id)->count());

        $this->assertDatabaseHas('links', [
            'slug' => 'Ab3x',
            'original_url' => 'https://exemplo.com/campanha-de-lancamento',
            'user_id' => $admin->id,
        ]);
        $this->assertDatabaseHas('links', [
            'slug' => 'K9mP',
            'original_url' => 'https://exemplo.com/artigo/guia-de-links',
        ]);
        $this->assertDatabaseHas('links', [
            'slug' => 'Q2vN',
            'original_url' => 'https://exemplo.com/evento/inscricao',
        ]);
        $this->assertDatabaseHas('links', [
            'slug' => 'Z7tR',
            'original_url' => 'https://exemplo.com/relatorio-trimestral',
        ]);
    }

    public function testSeederEPIdempotente(): void
    {
        app(TestUsersSeeder::class)->run();
        app(DemoLinksSeeder::class)->run();
        app(DemoLinksSeeder::class)->run();

        $this->assertDatabaseCount('links', 4);
    }

    public function testSeederNaoCriaLinksEmProducao(): void
    {
        app(TestUsersSeeder::class)->run();

        $this->app->detectEnvironment(fn (): string => 'production');

        app(DemoLinksSeeder::class)->run();

        $this->assertDatabaseCount('links', 0);
    }
}
