<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('reservations', 'reservation_time')) {
            Schema::table('reservations', function (Blueprint $table) {
                $table->time('reservation_time')->nullable()->after('reservation_date');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('reservations', 'reservation_time')) {
            Schema::table('reservations', function (Blueprint $table) {
                $table->dropColumn('reservation_time');
            });
        }
    }
};
