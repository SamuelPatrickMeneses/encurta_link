<?php

declare(strict_types=1);

namespace Tests\Feature\Database;

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\TestUsersSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class TestUsersSeederTest extends TestCase
{
    use RefreshDatabase;

    public function testSeederCriaAsTresContasEmTesting(): void
    {
        app(TestUsersSeeder::class)->run();

        $this->assertDatabaseCount('users', 3);

        $admin = User::query()->where('email', 'admin@encurta.test')->firstOrFail();

        $this->assertSame('Admin de Teste', $admin->name);
        $this->assertTrue(Hash::check('password', $admin->password));
        $this->assertNotNull($admin->email_verified_at);
    }

    public function testSeederNaoCriaContasEmProducao(): void
    {
        $this->app->detectEnvironment(fn (): string => 'production');

        app(TestUsersSeeder::class)->run();

        $this->assertDatabaseCount('users', 0);
    }

    public function testDatabaseSeederCriaApenasAsContasDeTesteEmTesting(): void
    {
        app(DatabaseSeeder::class)->run();

        $this->assertDatabaseCount('users', 3);
        $this->assertDatabaseMissing('users', ['email' => 'test@example.com']);
    }
}
