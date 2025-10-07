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
        Schema::create('propietarios', function (Blueprint $table) {
            $table->string('curp',18)->unique()->primary();
            $table->string('nombrepropietario');
            $table->string('apellido1');
            $table->string('apellido2')->nullable(true);
            $table->string('nombrecalle');
            $table->string('numero');
            $table->integer('localidad');
            $table->string('correo')->nullable(true);
            $table->string('telefonofijo')->nullable(true);
            $table->string('celular')->nullable(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('propietarios');
    }
};
