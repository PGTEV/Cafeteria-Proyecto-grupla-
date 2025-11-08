<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->integer('stock')->default(0)->after('price');
            $table->integer('min_stock')->default(5)->after('stock');
            $table->string('unit')->default('unidad')->after('min_stock');
            $table->boolean('featured')->default(false)->after('available');
            $table->text('ingredients')->nullable()->after('description');
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['stock', 'min_stock', 'unit', 'featured', 'ingredients']);
        });
    }
};