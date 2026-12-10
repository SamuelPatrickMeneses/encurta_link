<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('links', function (Blueprint $table) {
            // Por link: ativa/desativa a contagem de acessos. Liga por omissão
            // para os links existentes e para os novos.
            $table->boolean('traffic_monitoring_enabled')->default(true)->after('expires_at');

            // Contagem persistida. Os acessos ficam primeiro no Redis e são
            // projetados para cá periodicamente.
            $table->unsignedBigInteger('clicks')->default(0)->after('traffic_monitoring_enabled');
        });
    }

    public function down(): void
    {
        Schema::table('links', function (Blueprint $table) {
            $table->dropColumn(['traffic_monitoring_enabled', 'clicks']);
        });
    }
};
