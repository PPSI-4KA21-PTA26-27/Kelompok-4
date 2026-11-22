<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Akun admin memakai tabel bawaan Laravel `users` (login admin tunggal).
return new class extends Migration {
    public function up(): void {
        Schema::create('kategori', function (Blueprint $t) { $t->id(); $t->string('nama')->unique(); });
        Schema::create('tarif_sewa', function (Blueprint $t) {
            $t->id(); $t->foreignId('kategori_id')->constrained('kategori');
            $t->enum('durasi', ['harian', 'mingguan', 'bulanan']); $t->unsignedInteger('harga')->nullable();
            $t->unique(['kategori_id', 'durasi']);
        });
        Schema::create('laptop', function (Blueprint $t) {
            $t->id(); $t->string('kode', 20)->unique(); $t->foreignId('kategori_id')->constrained('kategori');
            $t->string('tipe'); $t->text('spesifikasi'); $t->unsignedInteger('harga_harian');
            $t->enum('status', ['Tersedia', 'Sedang Disewa'])->default('Tersedia');
            $t->string('foto')->nullable(); $t->boolean('aktif')->default(true); $t->timestamps();
        });
        Schema::create('penyewa', function (Blueprint $t) {
            $t->id(); $t->string('nama'); $t->string('telepon', 20); $t->string('kontak_keluarga');
            $t->string('instagram')->nullable(); $t->string('linkedin')->nullable();
            $t->text('alamat_rumah'); $t->text('alamat_kantor')->nullable(); $t->timestamps();
        });
        Schema::create('pemesanan', function (Blueprint $t) {
            $t->id(); $t->string('no_pemesanan', 20)->unique();
            $t->foreignId('laptop_id')->constrained('laptop'); $t->foreignId('penyewa_id')->constrained('penyewa');
            $t->date('tanggal_mulai'); $t->unsignedSmallInteger('durasi'); $t->date('tanggal_selesai');
            $t->text('alasan');
            $t->enum('status', ['Menunggu Konfirmasi', 'Dikonfirmasi', 'Sedang Disewa', 'Selesai', 'Dibatalkan'])->default('Menunggu Konfirmasi');
            $t->text('catatan')->nullable(); $t->timestamps();
            $t->index(['laptop_id', 'status', 'tanggal_mulai', 'tanggal_selesai']);
        });
        Schema::create('riwayat_perubahan', function (Blueprint $t) {
            $t->id(); $t->foreignId('pemesanan_id')->constrained('pemesanan')->cascadeOnDelete();
            $t->string('jenis', 30); $t->string('nilai_lama')->nullable(); $t->string('nilai_baru')->nullable();
            $t->foreignId('admin_id')->nullable()->constrained('users')->nullOnDelete(); $t->timestamps();
        });
        Schema::create('pengaturan', function (Blueprint $t) { $t->string('kunci')->primary(); $t->text('nilai')->nullable(); });
        Schema::create('testimoni', function (Blueprint $t) { $t->id(); $t->string('foto'); $t->boolean('aktif')->default(true); $t->timestamps(); });
    }
    public function down(): void {
        foreach (['testimoni','pengaturan','riwayat_perubahan','pemesanan','penyewa','laptop','tarif_sewa','kategori'] as $n) Schema::dropIfExists($n);
    }
};
