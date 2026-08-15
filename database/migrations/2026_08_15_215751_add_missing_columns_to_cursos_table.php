<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('cursos', function (Blueprint $table) {
            if (!Schema::hasColumn('cursos', 'nome')) {
                $table->string('nome')->nullable();
            }
            if (!Schema::hasColumn('cursos', 'carga_horaria')) {
                $table->integer('carga_horaria')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('cursos', function (Blueprint $table) {
            $table->dropColumn(['nome', 'carga_horaria']);
        });
    }
};