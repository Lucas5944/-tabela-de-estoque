<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('equipamentos', function (Blueprint $table) {
            $table->id();

            $table->foreignId('tipo_equipamento_id')
                ->constrained('tipos_equipamento')
                ->cascadeOnDelete();

            $table->string('fabricante');
            $table->string('processador');
            $table->string('memoria_ram');
            $table->string('armazenamento');
            $table->string('tamanho_tela');
            $table->string('sistema_operacional');
            $table->string('tensao');
            $table->string('cor');
            $table->string('conectividade');
            $table->integer('quantidade_estoque');
            $table->integer('estoque_minimo_alerta');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('equipamentos');
    }
};