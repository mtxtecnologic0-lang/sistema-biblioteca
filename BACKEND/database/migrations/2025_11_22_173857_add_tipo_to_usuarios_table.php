<?php






use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration
{
    
    public function up(): void
    {
        Schema::table('usuarios', function (Blueprint $table) {
            $table->string('tipo')->default('estudiante')->after('direccion');
            $table->integer('max_prestamos')->default(3)->after('tipo');
        });
    }
    public function down(): void
    {
        Schema::table('usuarios', function (Blueprint $table) {
            $table->dropColumn(['tipo', 'max_prestamos']);
        });
    }
};
