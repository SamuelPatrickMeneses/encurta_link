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
            // O slug continua único depois do soft delete. É essa restrição que
            // impede o consumidor de reinserir uma linha já apagada quando tem
            // um lote em voo.
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::table('links', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });
    }
};
