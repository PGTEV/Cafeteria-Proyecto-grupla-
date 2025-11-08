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
    Schema::table('suppliers', function (Blueprint $table) {
        if (!Schema::hasColumn('suppliers', 'contact_info')) {
            $table->string('contact_info')->nullable();
        }
        if (!Schema::hasColumn('suppliers', 'address')) {
            $table->string('address')->nullable();
        }
        if (!Schema::hasColumn('suppliers', 'active')) {
            $table->boolean('active')->default(true);
        }
    });
}

    /**
     * Reverse the migrations.
     */

public function down()
{
    Schema::table('suppliers', function (Blueprint $table) {
        $table->dropColumn(['contact_info','address','active']);
    });
}
};
