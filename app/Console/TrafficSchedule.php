<?php

declare(strict_types=1);

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Support\Facades\Log;

final class TrafficSchedule
{
    public static function register(Schedule $schedule): void
    {
        $interval = config('links.traffic.persist_interval_minutes');

        if (! is_int($interval) || $interval < 1 || $interval > 59) {
            Log::error(
                'LINK_TRAFFIC_PERSIST_INTERVAL_MINUTES tem de ser um inteiro entre 1 e 59; '
                . 'a persistência de acessos não foi agendada.',
                ['interval' => $interval],
            );

            return;
        }

        $schedule->command('links:persist-clicks')
            ->cron(sprintf('*/%d * * * *', $interval))
            ->withoutOverlapping(5);
    }
}
