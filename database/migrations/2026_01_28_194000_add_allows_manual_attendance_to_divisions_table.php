<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('divisions', function (Blueprint $table) {
            $table->boolean('allows_manual_attendance')->default(false)->after('name');
        });

        // Set default true for IT (hardcoded migration logic to preserve existing feature)
        DB::table('divisions')->where('name', 'Tenaga IT')->update(['allows_manual_attendance' => true]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('divisions', function (Blueprint $table) {
            $table->dropColumn('allows_manual_attendance');
        });
    }
};
