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
        Schema::create('admins', function (Blueprint $table) {
            $table->increments('admin_id');
            $table->string('nama_admin', 100);
            $table->string('email', 100)->unique();
            $table->string('password');
            $table->string('jabatan', 100);
            $table->timestamp('last_login')->nullable();
            $table->timestamps();
        });

        Schema::create('area_wisata', function (Blueprint $table) {
            $table->increments('area_id');
            $table->string('nama_area', 100);
            $table->enum('kategori', ['Aktivitas', 'Edukasi', 'Rekreasi']);
            $table->string('deskripsi_singkat', 255);
            $table->enum('status_operasional', ['tersedia', 'tutup_sementara'])->default('tersedia');
        });

        Schema::create('faq', function (Blueprint $table) {
            $table->increments('faq_id');
            $table->enum('kategori', ['Tiket', 'Jam Operasional', 'Lokasi', 'Kunjungan', 'Informasi Umum']);
            $table->string('pertanyaan', 255);
            $table->text('jawaban');
            $table->integer('urutan');
        });

        Schema::create('informasi_wisata', function (Blueprint $table) {
            $table->increments('info_id');
            $table->string('nama_destinasi', 100);
            $table->text('alamat');
            $table->string('jam_operasional_weekday', 100);
            $table->string('jam_operasional_weekend', 100);
            $table->string('no_whatsapp', 20);
            $table->string('email', 100);
        });

        Schema::create('tiket', function (Blueprint $table) {
            $table->increments('tiket_id');
            $table->string('nama_tiket', 100);
            $table->string('deskripsi_singkat', 255);
            $table->decimal('harga', 12, 2);
            $table->text('fasilitas_termasuk');
            $table->string('gambar_url', 255);
            $table->boolean('is_active')->default(true);
        });

        Schema::create('pesanan', function (Blueprint $table) {
            $table->id('pesanan_id');
            $table->string('kode_transaksi', 30)->unique();
            $table->foreignId('user_id')->constrained('users', 'user_id')->cascadeOnDelete();
            $table->string('nama_pemesan', 100);
            $table->string('email_pemesan', 100);
            $table->string('no_hp_pemesan', 20);
            $table->text('alamat_pemesan');
            $table->date('tanggal_kunjungan');
            $table->decimal('total_pembayaran', 12, 2);
            $table->enum('status_pesanan', ['menunggu_pembayaran', 'pembayaran_berhasil', 'dibatalkan'])
                ->default('menunggu_pembayaran');
            $table->timestamps();
        });

        Schema::create('pembayaran', function (Blueprint $table) {
            $table->id('pembayaran_id');
            $table->foreignId('pesanan_id')->unique()->constrained('pesanan', 'pesanan_id')->cascadeOnDelete();
            $table->string('metode_pembayaran', 50);
            $table->decimal('jumlah_bayar', 12, 2);
            $table->enum('status_pembayaran', ['menunggu_pembayaran', 'pembayaran_berhasil', 'gagal'])
                ->default('menunggu_pembayaran');
            $table->timestamp('waktu_bayar')->nullable();
        });

        Schema::create('detail_pesanan', function (Blueprint $table) {
            $table->id('detail_id');
            $table->foreignId('pesanan_id')->constrained('pesanan', 'pesanan_id')->cascadeOnDelete();
            $table->unsignedInteger('tiket_id');
            $table->foreign('tiket_id')->references('tiket_id')->on('tiket')->restrictOnDelete();
            $table->unsignedInteger('jumlah_tiket');
            $table->decimal('harga_satuan', 12, 2);
            $table->decimal('subtotal', 12, 2);
        });

        Schema::create('e_tiket', function (Blueprint $table) {
            $table->id('eticket_id');
            $table->string('kode_tiket', 35)->unique();
            $table->foreignId('detail_id')->constrained('detail_pesanan', 'detail_id')->cascadeOnDelete();
            $table->unsignedInteger('validated_by')->nullable();
            $table->foreign('validated_by')->references('admin_id')->on('admins')->nullOnDelete();
            $table->string('nama_pemilik', 100);
            $table->string('qr_code_token', 255)->unique();
            $table->date('tanggal_berlaku');
            $table->enum('status_tiket', ['belum_digunakan', 'sudah_digunakan', 'kedaluwarsa'])
                ->default('belum_digunakan');
            $table->timestamp('waktu_digunakan')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('e_tiket');
        Schema::dropIfExists('detail_pesanan');
        Schema::dropIfExists('pembayaran');
        Schema::dropIfExists('pesanan');
        Schema::dropIfExists('tiket');
        Schema::dropIfExists('informasi_wisata');
        Schema::dropIfExists('faq');
        Schema::dropIfExists('area_wisata');
        Schema::dropIfExists('admins');
    }
};
