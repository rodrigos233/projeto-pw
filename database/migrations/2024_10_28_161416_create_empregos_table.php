<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEmpregosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        if (!Schema::hasTable('empregos')) {
            Schema::create('empregos', function (Blueprint $table) {
                $table->id();
                $table->string('titulo');
                $table->text('descricao');
                $table->string('localizacao');
                $table->string('setor');
                $table->string('habilitacoes');
                $table->unsignedBigInteger('user_id'); // Foreign key to users table
                $table->timestamps();

                $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('empregos');
    }
}
