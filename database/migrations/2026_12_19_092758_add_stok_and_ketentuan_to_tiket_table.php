<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tiket', function (Blueprint $table) {
            if (! Schema::hasColumn('tiket', 'stok_total')) {
                $table->unsignedInteger('stok_total')->default(0)->after('harga');
            }
            if (! Schema::hasColumn('tiket', 'ketentuan_tiket')) {
                $table->text('ketentuan_tiket')->nullable()->after('fasilitas_termasuk');
            }
        });
    }

    public function down(): void
    {
        Schema::table('tiket', function (Blueprint $table) {
            if (Schema::hasColumn('tiket', 'ketentuan_tiket')) {
                $table->dropColumn('ketentuan_tiket');
            }
            if (Schema::hasColumn('tiket', 'stok_total')) {
                $table->dropColumn('stok_total');
            }
        });
    }
};