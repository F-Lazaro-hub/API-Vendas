<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('vendedores', function (Blueprint $table) {
            $table->id();
            $table->text('nome');
            $table->string('email')->unique();
            $table->string('cpf', 11)->unique();
            $table->string('forma_pagamento');
            $table->decimal('salario', 10, 2);
            $table->decimal('perc_comissao', 10, 2);
            $table->decimal('total_comissao', 10, 2)->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vendedores');
    }
};
