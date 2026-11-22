<?php
namespace App\Services;

/**
 * Satu-satunya sumber aturan harga sewa (tabel tarif dari pemilik). Tarif per hari ditentukan oleh TOTAL durasi
 * dan berlaku untuk seluruh hari; tidak ada pembatasan harga oleh paket (paket sengaja paling menarik).
 *   1-2 hari            : hari x tarif 1-2 hari
 *   3-6 hari            : hari x tarif >=3 hari
 *   7-29 hari           : hari x tarif mingguan per hari (kelipatan 7 hari = jumlah minggu x paket mingguan)
 *   >=30 hari           : hari x tarif bulanan per hari  (kelipatan 30 hari = jumlah bulan x paket bulanan)
 * Contoh (golongan 150/125/100/67, mingguan 700rb): 8 hari = 8 x 100rb = 800rb; 7 hari = paket 700rb; 6 hari = 6 x 125rb = 750rb.
 * Kunci $t: t12, t3, t7 (per hari, tarif mingguan), t30 (per hari, tarif bulanan), mg (paket 7 hari), bl (paket 30 hari), rupiah.
 * Logika yang sama ada di public/js/tarif.js (estimasi langsung di browser).
 */
class HitungSewa {
    public static function total(array $t, int $hari): int {
        $hari = max(1, $hari);
        if ($hari <= 2) return $hari * $t['t12'];
        if ($hari <= 6) return $hari * $t['t3'];
        if ($hari < 30) return $hari % 7 === 0 ? intdiv($hari, 7) * $t['mg'] : $hari * $t['t7'];
        return $hari % 30 === 0 ? intdiv($hari, 30) * $t['bl'] : $hari * $t['t30'];
    }
}
