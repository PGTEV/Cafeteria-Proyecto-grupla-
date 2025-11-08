<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            // si aún falta 'cost', la añadimos (no duplicará si ya existe)
            if (! Schema::hasColumn('products', 'cost')) {
                $table->decimal('cost', 8, 2)->nullable()->after('price');
            }

            // añadir supplier_id compatible con foreignId() (bigint unsigned)
            if (! Schema::hasColumn('products', 'supplier_id')) {
                $table->foreignId('supplier_id')->nullable()->constrained('suppliers')->nullOnDelete()->after('min_stock');
            }
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            if (Schema::hasColumn('products', 'supplier_id')) {
                // Drop FK first (Laravel will handle if using blueprint drop)
                $table->dropForeign(['supplier_id']);
                $table->dropColumn('supplier_id');
            }
            if (Schema::hasColumn('products', 'cost')) {
                $table->dropColumn('cost');
            }
        });
    }
};
