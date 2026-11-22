<?php
namespace Tests\Unit;
use App\Services\HitungSewa;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class HitungSewaTest extends TestCase {
    private const STANDAR = ['t12' => 150000, 't3' => 125000, 't7' => 100000, 't30' => 67000, 'mg' => 700000, 'bl' => 2000000];
    private const GAMING = ['t12' => 250000, 't3' => 200000, 't7' => 157000, 't30' => 100000, 'mg' => 1100000, 'bl' => 3000000];
    private const PREMIUM = ['t12' => 200000, 't3' => 150000, 't7' => 125000, 't30' => 84000, 'mg' => 875000, 'bl' => 2500000];

    public static function kasus(): array {
        $k = [];
        foreach ([1 => 150000, 2 => 300000, 3 => 375000, 5 => 625000, 6 => 750000, 7 => 700000, 8 => 800000, 9 => 900000, 10 => 1000000,
                  13 => 1300000, 14 => 1400000, 20 => 2000000, 21 => 2100000, 28 => 2800000, 29 => 2900000, 30 => 2000000,
                  31 => 2077000, 45 => 3015000, 60 => 4000000] as $h => $e) $k["standar $h hari"] = [self::STANDAR, $h, $e];
        foreach ([1 => 250000, 3 => 600000, 6 => 1200000, 7 => 1100000, 8 => 1256000, 14 => 2200000, 19 => 2983000, 30 => 3000000, 31 => 3100000, 60 => 6000000] as $h => $e) $k["gaming $h hari"] = [self::GAMING, $h, $e];
        foreach ([6 => 900000, 7 => 875000, 8 => 1000000, 30 => 2500000, 31 => 2604000] as $h => $e) $k["premium $h hari"] = [self::PREMIUM, $h, $e];
        return $k;
    }
    #[DataProvider('kasus')]
    public function test_total(array $tarif, int $hari, int $harapan): void {
        $this->assertSame($harapan, HitungSewa::total($tarif, $hari));
    }
    public function test_paket_sengaja_lebih_menarik_tanpa_pembatasan(): void {
        // Keputusan pemilik: tidak ada pembatasan harga. 6 hari lebih mahal dari 7 hari; 29 hari lebih mahal dari 30 hari.
        $this->assertGreaterThan(HitungSewa::total(self::STANDAR, 7), HitungSewa::total(self::STANDAR, 6));
        $this->assertGreaterThan(HitungSewa::total(self::STANDAR, 30), HitungSewa::total(self::STANDAR, 29));
    }
}
