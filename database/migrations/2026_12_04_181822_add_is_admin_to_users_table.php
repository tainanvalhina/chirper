<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Adiciona uma coluna booleana para identificar administradores.
            // Por padrão, todo usuário será criado como não administrador.
            $table->boolean('is_admin')->default(false);
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Remove a coluna caso precisemos desfazer essa migration.
            $table->dropColumn('is_admin');
        });
    }
};