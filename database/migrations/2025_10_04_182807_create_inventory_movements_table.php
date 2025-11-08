<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('inventory_movements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('supplier_id')->nullable()->constrained()->onDelete('set null');
            $table->enum('type', ['entrada', 'salida']);
            $table->integer('quantity');
            $table->decimal('unit_cost', 10, 2)->default(0);
            $table->string('reason');
            $table->string('reference')->nullable();
            $table->dateTime('movement_date');
            $table->text('notes')->nullable();
            $table->timestamps();
            
            $table->index(['product_id', 'movement_date']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('inventory_movements');
    }
};