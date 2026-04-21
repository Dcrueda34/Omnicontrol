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
        Schema::create('customers', function (Blueprint $table) {
            $table->id();
            $table->string('identification')->unique(); // NIT o Cédula
            $table->integer('dv')->nullable();          // Dígito de Verificación
            $table->string('name');                     // Razón Social
            $table->string('email');                    // Obligatorio para Factus
            $table->string('phone')->nullable();
            $table->string('address')->nullable();
            $table->string('municipality_code')->nullable(); // Código DIAN
            $table->timestamps();
            });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('customers');
    }
};
