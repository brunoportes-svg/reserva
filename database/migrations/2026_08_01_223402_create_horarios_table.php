<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('horarios', function (Blueprint $table) {

            $table->id();

            $table->date('data');

            $table->time('hora_inicio');

            $table->time('hora_fim');

            $table->enum('status',[
                'livre',
                'reservado',
                'em_vigia',
                'finalizado'
            ])->default('livre');

            $table->timestamps();

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('horarios');
    }
};