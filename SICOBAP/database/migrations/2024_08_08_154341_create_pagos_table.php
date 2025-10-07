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
        Schema::create('pagos', function (Blueprint $table) {
            $table->id('idpago');
            $table->date('fecha');
            $table->date('fechadepago')->nullable(true);;
            $table->float('monto', 8,2);
            $table->float('montoextra', 8,2)->nullable(true);;
            $table->string('razonextra')->nullable(true);;
            $table->integer('estado');
            $table->string('curp')->nullable(true);;
            $table->foreign('curp')->references('curp')->on('propietarios')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pagos');
    }
};
