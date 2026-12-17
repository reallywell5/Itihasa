<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            if (! Schema::hasColumn('bookings', 'nama_rombongan')) {
                $table->string('nama_rombongan')->nullable()->after('nama_penanggung_jawab');
            }
            if (! Schema::hasColumn('bookings', 'is_offline')) {
                $table->boolean('is_offline')->default(false)->after('is_rombongan');
            }
        });
    }

    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            if (Schema::hasColumn('bookings', 'is_offline')) {
                $table->dropColumn('is_offline');
            }
            if (Schema::hasColumn('bookings', 'nama_rombongan')) {
                $table->dropColumn('nama_rombongan');
            }
        });
    }
};
