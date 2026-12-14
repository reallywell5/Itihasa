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
        // 1. Kolom museum_id pada tabel broadcasts (untuk broadcast resmi museum lokal)
        Schema::table('broadcasts', function (Blueprint $table) {
            if (! Schema::hasColumn('broadcasts', 'museum_id')) {
                $table->foreignId('museum_id')->nullable()->after('created_by_user_id')->constrained('museums')->nullOnDelete();
            }
        });

        // 2. Kolom sesi kunjungan & kebijakan reschedule pada tabel bookings
        Schema::table('bookings', function (Blueprint $table) {
            if (! Schema::hasColumn('bookings', 'time_slot')) {
                $table->string('time_slot')->nullable()->after('visit_date');
            }
            if (! Schema::hasColumn('bookings', 'reschedule_count')) {
                $table->unsignedInteger('reschedule_count')->default(0)->after('status');
            }
            if (! Schema::hasColumn('bookings', 'original_visit_date')) {
                $table->date('original_visit_date')->nullable()->after('reschedule_count');
            }
        });

        // 3. Kolom konfigurasi sesi waktu kunjungan pada tabel museums
        Schema::table('museums', function (Blueprint $table) {
            if (! Schema::hasColumn('museums', 'time_slots')) {
                $table->json('time_slots')->nullable()->after('operational_hours');
            }
        });

        // 4. Kolom status moderasi ulasan pada tabel reviews
        Schema::table('reviews', function (Blueprint $table) {
            if (! Schema::hasColumn('reviews', 'is_hidden')) {
                $table->boolean('is_hidden')->default(false)->after('photos');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('reviews', function (Blueprint $table) {
            if (Schema::hasColumn('reviews', 'is_hidden')) {
                $table->dropColumn('is_hidden');
            }
        });

        Schema::table('museums', function (Blueprint $table) {
            if (Schema::hasColumn('museums', 'time_slots')) {
                $table->dropColumn('time_slots');
            }
        });

        Schema::table('bookings', function (Blueprint $table) {
            $cols = [];
            foreach (['time_slot', 'reschedule_count', 'original_visit_date'] as $col) {
                if (Schema::hasColumn('bookings', $col)) {
                    $cols[] = $col;
                }
            }
            if (! empty($cols)) {
                $table->dropColumn($cols);
            }
        });

        Schema::table('broadcasts', function (Blueprint $table) {
            if (Schema::hasColumn('broadcasts', 'museum_id')) {
                $table->dropForeign(['museum_id']);
                $table->dropColumn('museum_id');
            }
        });
    }
};
