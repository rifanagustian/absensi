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
        Schema::table('users', function (Blueprint $table) {
            $table->time('shift_start')->default('08:00:00')->after('role');
            $table->time('shift_end')->default('16:00:00')->after('shift_start');
            $table->boolean('is_shift_active')->default(true)->after('shift_end');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['shift_start', 'shift_end', 'is_shift_active']);
        });
    }
};
