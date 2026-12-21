<?php
// Class dasar untuk menjalankan migration
use Illuminate\Database\Migrations\Migration;
// Class untuk mendefinisikan struktur kolom tabel
use Illuminate\Database\Schema\Blueprint;
// Facade untuk membuat, mengubah, dan menghapus tabel
use Illuminate\Support\Facades\Schema;

return new class extends Migration
    // ==========================================
    // TABEL 1: ADMINS
    // Fungsi: Menyimpan akun dan data admin
    // ==========================================

{
    public function up(): void
    {
        Schema::create('admins', function (Blueprint $table) {
            $table->increments('admin_id');
            $table->string('nama_admin', 100);
            $table->string('email', 100)->unique();
            $table->string('password');
            $table->timestamp('last_login')->nullable();
            $table->timestamps();
        });
    // ==========================================
    // TABEL 2: AREA_WISATA                                                         
    // Fungsi : Menyimpan informasi tentang area wisata yang tersedia di desa wisata    
    // ==========================================


        Schema::create('area_wisata', function (Blueprint $table) {
            $table->increments('area_id');
            $table->string('nama_area', 100);
            $table->enum('kategori', ['Aktivitas', 'Edukasi', 'Rekreasi']);
            $table->string('deskripsi_singkat', 255);
            $table->enum('status_operasional', ['tersedia', 'tutup_sementara'])->default('tersedia');
        });
    // ==========================================
    // TABEL 3 :FAQ                                                         
    // Fungsi  : Menyimpan pertanyaan dan jawaban yang sering diajukan oleh pengunjung desa wisata    
    // ==========================================


        Schema::create('faq', function (Blueprint $table) {
            $table->increments('faq_id');
            $table->enum('kategori', ['Tiket', 'Jam Operasional', 'Lokasi', 'Kunjungan', 'Informasi Umum']);
            $table->string('pertanyaan', 255);
            $table->text('jawaban');
            $table->integer('urutan');
        });
         // ==========================================
        // TABEL 3 :INFORMASI_WISATA                                                        
        // Fungsi  : Menyimpan informasi tentang destinasi wisata   
        // ==========================================


        Schema::create('informasi_wisata', function (Blueprint $table) {
            $table->increments('info_id');
            $table->string('nama_destinasi', 100);
            $table->text('alamat');
            $table->string('jam_operasional_weekday', 100);
            $table->string('jam_operasional_weekend', 100);
            $table->string('no_whatsapp', 20);
            $table->string('email', 100);
        });
        // ==========================================
        // TABEL 4 :TIKET                                                       
        // Fungsi    : Menyimpan informasi tentang tiket yang tersedia untuk pembelian oleh pengunjung desa wisata  
        // ==========================================

        Schema::create('tiket', function (Blueprint $table) {
            $table->increments('tiket_id');
            $table->string('nama_tiket', 100);
            $table->string('deskripsi_singkat', 255);
            $table->decimal('harga', 12, 2);
            $table->text('fasilitas_termasuk');
            $table->string('gambar_url', 255);
            $table->boolean('is_active')->default(true);
        });
        // ==========================================
        // TABEL 5 :PESANAN                                                       
        // Fungsi    : Menyimpan informasi tentang pesanan tiket yang dibuat   
        // ==========================================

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
        // ==========================================
        // Tabel 6 :PEMBAYARAN                                                      
        // Fungsi : Menyimpan informasi tentang pembayaran yang dilakukan  
        // ==========================================

        Schema::create('pembayaran', function (Blueprint $table) {
            $table->id('pembayaran_id');
            $table->foreignId('pesanan_id')->unique()->constrained('pesanan', 'pesanan_id')->cascadeOnDelete();
            $table->string('metode_pembayaran', 50);
            $table->decimal('jumlah_bayar', 12, 2);
            $table->enum('status_pembayaran', ['menunggu_pembayaran', 'pembayaran_berhasil', 'gagal'])
                ->default('menunggu_pembayaran');
            $table->timestamp('waktu_bayar')->nullable();
        });

        // ==========================================
        // TABEL 7 :DETAIL_PESANAN                                                      
        // Fungsi : Menyimpan rincian tiket yang dipesan dalam setiap pesanan 
        // ==========================================

        Schema::create('detail_pesanan', function (Blueprint $table) {
            $table->id('detail_id');
            $table->foreignId('pesanan_id')->constrained('pesanan', 'pesanan_id')->cascadeOnDelete();
            $table->unsignedInteger('tiket_id');
            $table->foreign('tiket_id')->references('tiket_id')->on('tiket')->restrictOnDelete();
            $table->unsignedInteger('jumlah_tiket');
            $table->decimal('harga_satuan', 12, 2);
            $table->decimal('subtotal', 12, 2);
        });
        // ==========================================
        // TABEL 8 :E_TIKET                                                      
        // Fungsi : Menyimpan informasi tentang e-tiket yang diterbitkan untuk setiap detail pesanan 
        // ==========================================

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
 * Membatalkan migration dengan menghapus tabel.
 * Penghapusan dilakukan dari tabel anak ke tabel induk
 * untuk menghindari konflik Foreign Key.
 */
public function down(): void
{
    Schema::dropIfExists('e_tiket');          // E-Tiket dan QR Code
    Schema::dropIfExists('detail_pesanan');   // Rincian pesanan
    Schema::dropIfExists('pembayaran');       // Data pembayaran
    Schema::dropIfExists('pesanan');          // Data pemesanan
    Schema::dropIfExists('tiket');            // Jenis tiket
    Schema::dropIfExists('informasi_wisata'); // Informasi wisata
    Schema::dropIfExists('faq');              // Pertanyaan umum
    Schema::dropIfExists('area_wisata');       // Area wisata
    Schema::dropIfExists('admins');           // Akun admin
}
};