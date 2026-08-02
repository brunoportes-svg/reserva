<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up(): void
    {
        Schema::create('vigias', function (Blueprint $table) {

            $table->id();

            $table->foreignId('user_id')
                  ->constrained()
                  ->cascadeOnDelete();

            $table->foreignId('horario_id')
                  ->constrained()
                  ->cascadeOnDelete();


            $table->timestamp('inicio')
                  ->nullable();


            $table->timestamp('fim')
                  ->nullable();


            $table->integer('tempo_total')
                  ->nullable();


            $table->enum('status',[
                'aguardando',
                'em_vigia',
                'finalizado'
            ])
            ->default('aguardando');


            $table->timestamps();

        });
    }


    public function down(): void
    {
        Schema::dropIfExists('vigias');
    }

};