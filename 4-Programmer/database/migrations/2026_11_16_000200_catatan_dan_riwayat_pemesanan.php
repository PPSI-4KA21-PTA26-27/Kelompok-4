<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('pemesanan', function (Blueprint $t) { $t->text('catatan_pembayaran')->nullable(); $t->text('catatan_pengiriman')->nullable(); });
        Schema::table('riwayat_perubahan', fn (Blueprint $t) => $t->text('keterangan')->nullable());
    }
    public function down(): void {
        Schema::table('pemesanan', fn (Blueprint $t) => $t->dropColumn(['catatan_pembayaran', 'catatan_pengiriman']));
        Schema::table('riwayat_perubahan', fn (Blueprint $t) => $t->dropColumn('keterangan'));
    }
};
