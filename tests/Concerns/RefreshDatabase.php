<?php

declare(strict_types=1);

namespace Tests\Concerns;

use Illuminate\Contracts\Console\Kernel;
use Illuminate\Foundation\Testing\RefreshDatabase as BaseRefreshDatabase;
use RuntimeException;

/**
 * RefreshDatabase com migração determinística.
 *
 * O trait original executa `migrate:fresh` através do PendingCommand e, com o
 * output mockado, a migração pode falhar silenciosamente (o teste continua sem
 * tabelas). Aqui o mock é desligado enquanto o banco é migrado e o comando é
 * executado de verdade, com o código de saída verificado e tentativas para
 * absorver a janela em que o MySQL de testes ainda está a inicializar.
 */
trait RefreshDatabase
{
    use BaseRefreshDatabase {
        refreshDatabase as protected baseRefreshDatabase;
    }

    public function refreshDatabase(): void
    {
        $shouldMockOutput = $this->mockConsoleOutput;

        $this->mockConsoleOutput = false;

        try {
            $this->baseRefreshDatabase();
        } finally {
            $this->mockConsoleOutput = $shouldMockOutput;
        }
    }

    protected function migrateDatabases(): void
    {
        $attempts = 5;
        $exitCode = -1;

        for ($attempt = 1; $attempt <= $attempts; $attempt++) {
            $exitCode = $this->app[Kernel::class]->call('migrate:fresh', $this->migrateFreshUsing());

            if ($exitCode === 0) {
                return;
            }

            if ($attempt < $attempts) {
                sleep(2);
            }
        }

        throw new RuntimeException(
            sprintf('migrate:fresh falhou após %d tentativas (exit code: %d).', $attempts, $exitCode)
        );
    }
}
