<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('museums', function (Blueprint $table) {
            if (! Schema::hasColumn('museums', 'latitude')) {
                $table->decimal('latitude', 10, 7)->nullable()->after('address');
            }
            if (! Schema::hasColumn('museums', 'longitude')) {
                $table->decimal('longitude', 10, 7)->nullable()->after('latitude');
            }
        });
    }

    public function down(): void
    {
        Schema::table('museums', function (Blueprint $table) {
            if (Schema::hasColumn('museums', 'longitude')) {
                $table->dropColumn('longitude');
            }
            if (Schema::hasColumn('museums', 'latitude')) {
                $table->dropColumn('latitude');
            }
        });
    }
};
