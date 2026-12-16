<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            if (! Schema::hasColumn('bookings', 'is_offline')) {
                $table->boolean('is_offline')->default(false)->after('is_rombongan');
            }

            if (! Schema::hasColumn('bookings', 'nama_rombongan')) {
                $table->string('nama_rombongan')->nullable()->after('nama_penanggung_jawab');
            }
        });
    }

    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $columns = [];
            foreach (['is_offline', 'nama_rombongan'] as $column) {
                if (Schema::hasColumn('bookings', $column)) {
                    $columns[] = $column;
                }
            }

            if (! empty($columns)) {
                $table->dropColumn($columns);
            }
        });
    }
};
