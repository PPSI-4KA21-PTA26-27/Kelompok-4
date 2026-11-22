<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        // Token acak untuk tautan konfirmasi pemesanan (agar data penyewa tidak bisa ditebak dari nomor).
        Schema::table('pemesanan', fn (Blueprint $t) => $t->string('token', 40)->nullable()->unique());
        Schema::create('ulasan', function (Blueprint $t) {
            $t->id(); $t->string('nama', 80); $t->string('peran', 80)->nullable();
            $t->unsignedTinyInteger('rating'); $t->text('isi'); $t->string('foto')->nullable();
            $t->string('token', 40)->unique();   // kunci milik pengulas untuk ubah/hapus
            $t->timestamps();
        });
    }
    public function down(): void {
        Schema::dropIfExists('ulasan');
        Schema::table('pemesanan', fn (Blueprint $t) => $t->dropColumn('token'));
    }
};
