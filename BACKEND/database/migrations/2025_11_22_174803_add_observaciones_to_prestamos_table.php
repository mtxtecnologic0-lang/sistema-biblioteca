<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('prestamos', function (Blueprint $table) {
            // ACA se renombra la columna existente
            $table->renameColumn('fecha_devolucion_esperada', 'fecha_devolucion_estimada');
            
            // aca se agregan observaciones
            $table->text('observaciones')->nullable()->after('estado');
        });
    }

    public function down(): void
    {
        Schema::table('prestamos', function (Blueprint $table) {
            $table->renameColumn('fecha_devolucion_estimada', 'fecha_devolucion_esperada');
            $table->dropColumn('observaciones');
        });
    }
};