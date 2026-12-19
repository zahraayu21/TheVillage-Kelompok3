<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasIndex('e_tiket', 'e_tiket_qr_code_token_unique')) {
            Schema::table('e_tiket', function (Blueprint $table) {
                $table->unique('qr_code_token');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasIndex('e_tiket', 'e_tiket_qr_code_token_unique')) {
            Schema::table('e_tiket', function (Blueprint $table) {
                $table->dropUnique('e_tiket_qr_code_token_unique');
            });
        }
    }
};