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
            $table->string('permission_type')->nullable()->after('status'); // sakit, izin
            $table->text('permission_description')->nullable()->after('permission_type');
            $table->string('permission_proof')->nullable()->after('permission_description'); // Bukti foto/surat
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('attendances', function (Blueprint $table) {
            $table->dropColumn(['permission_type', 'permission_description', 'permission_proof']);
        });
    }
};
