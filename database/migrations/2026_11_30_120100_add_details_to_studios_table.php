<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('studios', function (Blueprint $table) {
            $table->string('area', 30)->nullable()->after('capacity');
            $table->text('facilities')->nullable()->after('description');
            $table->string('operational_hours', 100)->nullable()->after('status');
        });

        // Sinkronisasi data awal studio yang sudah ada
        DB::table('studios')->whereNull('facilities')->update([
            'facilities' => DB::raw('description'),
            'area' => '24 m²',
            'operational_hours' => 'Setiap hari · 09.00–23.59',
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('studios', function (Blueprint $table) {
            $table->dropColumn(['area', 'facilities', 'operational_hours']);
        });
    }
};
