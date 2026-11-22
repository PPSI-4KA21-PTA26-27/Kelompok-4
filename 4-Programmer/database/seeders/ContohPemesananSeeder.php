<?php
namespace Database\Seeders;
use App\Models\{Laptop, Pemesanan, Penyewa};
use Illuminate\Database\Seeder;

/** Data CONTOH untuk mencoba panel admin sebelum form pemesanan publik selesai. Jalankan: php artisan db:seed --class=ContohPemesananSeeder */
class ContohPemesananSeeder extends Seeder {
    public function run(): void {
        // [nama, kode unit, mulai, durasi, status, diajukan]
        $rows = [
            ['Nara Contoh', 'LPT-002', '2026-11-25', 3, 'Menunggu Konfirmasi', '2026-11-18 09:40'],
            ['Raka Contoh', 'LPT-003', '2026-11-26', 2, 'Dikonfirmasi', '2026-11-18 09:10'],
            ['Dimas Contoh', 'LPT-007', '2026-11-17', 4, 'Sedang Disewa', '2026-11-16 08:30'],
            ['Bima Contoh', 'LPT-004', '2026-11-10', 2, 'Selesai', '2026-11-08 08:00'],
            ['Sita Contoh', 'LPT-010', '2026-11-12', 2, 'Dibatalkan', '2026-11-09 13:20'],
        ];
        foreach ($rows as $i => [$nama, $kode, $mulai, $dur, $status, $diajukan]) {
            $l = Laptop::where('kode', $kode)->first(); if (!$l) continue;
            $p = Penyewa::create(['nama' => $nama, 'telepon' => '0812000000'.$i, 'kontak_keluarga' => 'Keluarga Contoh 08130000000'.$i, 'alamat_rumah' => 'Alamat contoh', 'instagram' => '@contoh']);
            $b = Pemesanan::create(['no_pemesanan' => 'RL-'.date('Ymd', strtotime($diajukan)).'-'.sprintf('%03d', $i + 1), 'laptop_id' => $l->id, 'penyewa_id' => $p->id,
                'tanggal_mulai' => $mulai, 'durasi' => $dur, 'tanggal_selesai' => date('Y-m-d', strtotime("$mulai +$dur days")), 'alasan' => 'Contoh keperluan sewa', 'status' => $status,
                'created_at' => $diajukan, 'updated_at' => $diajukan]);
            $b->riwayat()->create(['jenis' => 'Pengajuan', 'nilai_baru' => 'Menunggu Konfirmasi', 'created_at' => $diajukan, 'updated_at' => $diajukan]);
            if ($status !== 'Menunggu Konfirmasi') $b->riwayat()->create(['jenis' => 'Status', 'nilai_lama' => 'Menunggu Konfirmasi', 'nilai_baru' => $status, 'keterangan' => "Menunggu Konfirmasi → $status."]);
            $b->sinkronUnit();
        }
    }
}
