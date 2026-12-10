<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Services\LinkService;
use Illuminate\Console\Command;

final class PersistLinkClicks extends Command
{
    protected $signature = 'links:persist-clicks';

    protected $description = 'Projeta os acessos pendentes do Redis na coluna clicks do MySQL';

    public function handle(LinkService $links): int
    {
        $clicks = $links->flushClicks();

        if ($clicks === []) {
            $this->components->info('Nenhum acesso pendente para persistir.');

            return self::SUCCESS;
        }

        $links->applyClicks($clicks);

        $this->components->info(sprintf(
            '%d link(s) com acessos persistidos (%d acesso(s) no total).',
            count($clicks),
            array_sum($clicks),
        ));

        return self::SUCCESS;
    }
}
