<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::create('pago_propietario', function (Blueprint $table) {
        $table->foreignId('pago_idpago')->constrained('pagos')->onDelete('cascade');
        $table->foreignId('propietario_curp')->constrained('propietarios')->onDelete('cascade');
        $table->timestamps();
    });
}

public function down()
{
    Schema::dropIfExists('pago_propietario');
}

};
