<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up()
    {
        // Si la tabla no existe, salir
        if (! Schema::hasTable('tables')) {
            return;
        }

        // Si la nueva columna ya existe, no hacer nada
        if (Schema::hasColumn('tables', 'is_available')) {
            return;
        }

        // Agregar la columna nueva y copiar datos desde 'available' si existe
        Schema::table('tables', function (Blueprint $table) {
            $table->boolean('is_available')->default(true)->after('description');
        });

        if (Schema::hasColumn('tables', 'available')) {
            // Copiar valores: si available es tinyint/boolean: 1/0
            DB::table('tables')->update(['is_available' => DB::raw('COALESCE(available, 1)')]);

            // Luego eliminar la columna antigua
            Schema::table('tables', function (Blueprint $table) {
                $table->dropColumn('available');
            });
        }
    }

    public function down()
    {
        // Si la tabla no existe, salir
        if (! Schema::hasTable('tables')) {
            return;
        }

        // Si la columna antigua ya existe, nada que hacer
        if (Schema::hasColumn('tables', 'available')) {
            return;
        }

        // Crear la columna 'available' y copiar valores desde 'is_available' si existe
        Schema::table('tables', function (Blueprint $table) {
            $table->boolean('available')->default(true)->after('description');
        });

        if (Schema::hasColumn('tables', 'is_available')) {
            DB::table('tables')->update(['available' => DB::raw('COALESCE(is_available, 1)')]);

            Schema::table('tables', function (Blueprint $table) {
                $table->dropColumn('is_available');
            });
        }
    }
};
