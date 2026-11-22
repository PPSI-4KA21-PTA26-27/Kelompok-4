<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('pemesanan', fn (Blueprint $t) => $t->timestamp('diarsipkan_at')->nullable());   // arsip = disembunyikan, bukan dihapus
        Schema::table('laptop', fn (Blueprint $t) => $t->softDeletes());                                // unit dihapus dari katalog, riwayat aman
    }
    public function down(): void {
        Schema::table('laptop', fn (Blueprint $t) => $t->dropSoftDeletes());
        Schema::table('pemesanan', fn (Blueprint $t) => $t->dropColumn('diarsipkan_at'));
    }
};
