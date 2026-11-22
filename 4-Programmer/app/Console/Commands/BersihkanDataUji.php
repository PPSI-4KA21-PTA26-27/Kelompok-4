<?php
namespace App\Console\Commands;
use App\Models\Laptop;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\{DB, Schema, Storage};

class BersihkanDataUji extends Command {
    protected $signature = 'rentlaptop:bersihkan {--pemesanan : hanya pemesanan} {--ulasan : hanya ulasan} {--force : tanpa konfirmasi}';
    protected $description = 'Hapus data uji (pemesanan, penyewa, riwayat, ulasan). Data laptop, tarif, dan akun admin tidak disentuh.';

    public function handle(): int {
        $semua = !$this->option('pemesanan') && !$this->option('ulasan');
        $pemesanan = $semua || $this->option('pemesanan');
        $ulasan = $semua || $this->option('ulasan');
        $ket = collect([$pemesanan ? 'pemesanan, data penyewa, dan riwayat' : null, $ulasan ? 'ulasan beserta fotonya' : null])->filter()->implode(' serta ');

        if (app()->isProduction() && !$this->option('force')) {
            $this->error('Aplikasi dalam mode production. Tambahkan --force bila benar-benar yakin.');
            return self::FAILURE;
        }
        if (!$this->option('force') && !$this->confirm("Hapus PERMANEN $ket? Tindakan ini tidak bisa dibatalkan.")) {
            $this->info('Dibatalkan.');
            return self::SUCCESS;
        }
        Schema::disableForeignKeyConstraints();
        if ($pemesanan) {
            foreach (['riwayat_perubahan', 'pemesanan', 'penyewa'] as $t) DB::table($t)->truncate();
            Laptop::onlyTrashed()->forceDelete();                 // unit yang dihapus admin: riwayatnya sudah tidak ada
            Laptop::query()->update(['status' => 'Tersedia']);   // unit kembali Tersedia karena tidak ada sewa aktif lagi
        }
        if ($ulasan) {
            DB::table('ulasan')->truncate();
            Storage::disk('public')->deleteDirectory('ulasan');
        }
        Schema::enableForeignKeyConstraints();
        $this->info("Selesai: $ket sudah dihapus. Data laptop, tarif, dan akun admin tidak berubah.");
        return self::SUCCESS;
    }
}
