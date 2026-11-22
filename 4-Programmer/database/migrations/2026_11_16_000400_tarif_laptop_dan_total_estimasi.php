<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('laptop', function (Blueprint $t) {
            // Tarif per unit (rupiah). harga_harian dipertahankan = tarif_1_2 (dipakai sebagai harga "mulai dari").
            $t->unsignedInteger('tarif_1_2')->default(0);      // per hari, 1-2 hari
            $t->unsignedInteger('tarif_3')->default(0);        // per hari, >= 3 hari
            $t->unsignedInteger('tarif_7')->default(0);        // per hari tambahan setelah paket mingguan (> 7 hari)
            $t->unsignedInteger('tarif_30')->default(0);       // per hari tambahan setelah paket bulanan (> 30 hari)
            $t->unsignedInteger('tarif_mingguan')->default(0); // paket 7 hari
            $t->unsignedInteger('tarif_bulanan')->default(0);  // paket 30 hari
        });
        Schema::table('pemesanan', fn (Blueprint $t) => $t->unsignedBigInteger('total_estimasi')->nullable()); // snapshot saat diajukan
    }
    public function down(): void {
        Schema::table('pemesanan', fn (Blueprint $t) => $t->dropColumn('total_estimasi'));
        Schema::table('laptop', fn (Blueprint $t) => $t->dropColumn(['tarif_1_2', 'tarif_3', 'tarif_7', 'tarif_30', 'tarif_mingguan', 'tarif_bulanan']));
    }
};
