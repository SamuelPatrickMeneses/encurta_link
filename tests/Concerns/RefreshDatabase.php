<?php

declare(strict_types=1);

namespace Tests\Concerns;

use Illuminate\Foundation\Testing\RefreshDatabase as BaseRefreshDatabase;

/**
 * RefreshDatabase com o output do Artisan real durante a migração.
 *
 * O trait original executa `migrate:fresh` através do PendingCommand e, com o
 * output mockado, a migração pode falhar silenciosamente. Aqui o mock é
 * desligado apenas enquanto o banco é migrado e restaurado de seguida, para
 * que os testes que verificam comandos Artisan continuem a funcionar.
 */
trait RefreshDatabase
{
    use BaseRefreshDatabase {
        refreshDatabase as protected migrateDatabase;
    }

    public function refreshDatabase(): void
    {
        $shouldMockOutput = $this->mockConsoleOutput;

        $this->mockConsoleOutput = false;

        try {
            $this->migrateDatabase();
        } finally {
            $this->mockConsoleOutput = $shouldMockOutput;
        }
    }
}
