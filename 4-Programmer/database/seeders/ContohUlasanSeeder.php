<?php
namespace Database\Seeders;
use App\Models\Ulasan;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/** Data CONTOH saja (teks dari desain Figma). Jangan dipakai di website publik; ganti dengan ulasan asli. php artisan db:seed --class=ContohUlasanSeeder */
class ContohUlasanSeeder extends Seeder {
    public function run(): void {
        foreach ([
            ['Siti Nazua', 'Graphic Designer', 5, 'Sewa laptop buat render project seminggu lancar banget! Unit bersih, performa prima, dan adminnya super responsif.'],
            ['Ahmad Yasin', 'Mahasiswa Tingkat Akhir', 5, 'Penyelamat pas laptop skripsi mendadak rusak. Proses verifikasinya cepat, unit sampai di hari yang sama.'],
            ['Contoh Perusahaan', 'Klien korporat', 4, 'Sewa beberapa unit untuk pelatihan kantor. Kondisi unit baik dan software siap pakai.'],
        ] as [$n, $p, $r, $i]) Ulasan::create(['nama' => $n, 'peran' => $p, 'rating' => $r, 'isi' => $i, 'token' => Str::random(40)]);
    }
}
