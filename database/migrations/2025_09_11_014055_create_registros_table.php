<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('registros', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('vehiculo_id');
            $table->unsignedBigInteger('usuario_id');
            $table->timestamp('hora_entrada');
            $table->timestamp('hora_salida')->nullable();
            $table->decimal('total_pagar', 10, 2)->nullable();
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent();

            $table->foreign('vehiculo_id')->references('id')->on('vehiculos')->onDelete('cascade');
            $table->foreign('usuario_id')->references('id')->on('usuarios')->onDelete('cascade');
        });

        DB::statement('CREATE INDEX idx_registros_hora_entrada ON registros USING btree (hora_entrada)');
    }

    public function down(): void
    {
        Schema::dropIfExists('registros');
    }
};
