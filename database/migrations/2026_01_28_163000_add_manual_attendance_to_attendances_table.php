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
        Schema::table('attendances', function (Blueprint $table) {
            $table->string('manual_request_status')->nullable()->after('permission_status'); // pending, approved, rejected
            $table->time('manual_check_in')->nullable()->after('manual_request_status');
            $table->time('manual_check_out')->nullable()->after('manual_check_in');
            $table->text('manual_reason')->nullable()->after('manual_check_out');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('attendances', function (Blueprint $table) {
            $table->dropColumn(['manual_request_status', 'manual_check_in', 'manual_check_out', 'manual_reason']);
        });
    }
};
