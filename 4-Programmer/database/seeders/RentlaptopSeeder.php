<?php
namespace Database\Seeders;
use App\Models\{Kategori, Laptop, User};
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\{DB, Hash};

class RentlaptopSeeder extends Seeder {
    public function run(): void {
        $kat = ['Reguler' => Kategori::firstOrCreate(['nama' => 'Reguler']), 'Gaming' => Kategori::firstOrCreate(['nama' => 'Gaming']), 'MacBook' => Kategori::firstOrCreate(['nama' => 'MacBook'])];

        // Tarif dari tabel pemilik (ribu rupiah): per hari [1-2 hari, >=3 hari, >7 hari, >30 hari], lalu paket [mingguan, bulanan].
        $golongan = [
            'standar' => [150, 125, 100, 67, 700, 2000],
            'gaming'  => [250, 200, 157, 100, 1100, 3000],
            'premium' => [200, 150, 125, 84, 875, 2500],
        ];
        $gol = ['Lenovo LOQ 15IRX9' => 'gaming', 'MSI GF63 Thin 11SC' => 'gaming', 'MacBook Pro 2017' => 'premium']; // selain ini: standar

        // Data dari poster katalog. [tipe, kategori, prosesor, SSD, RAM]
        $data = [
            ['Dell Latitude 7410', 'Reguler', 'Intel Core i7 Gen 10', 512, 16],
            ['ThinkPad X13', 'Reguler', 'Intel Core i5 10210U', 256, 8],
            ['Dell Latitude 7400', 'Reguler', 'Intel Core i5 8350U', 512, 16],
            ['Dell Vostro 3400', 'Reguler', 'Intel Core i5 1135G7', 512, 8],
            ['RedmiBook 15', 'Reguler', 'Intel Core i3-1115G4', 256, 8],
            ['Dell Latitude 5300', 'Reguler', 'Intel Core i5 8365U', 512, 16],
            ['Lenovo LOQ 15IRX9', 'Gaming', 'Intel Core i5-13450HX', 512, 16],
            ['Dell Latitude 5400', 'Reguler', 'Intel Core i5 8365U', 256, 16],
            ['Dell Vostro 5370', 'Reguler', 'Intel Core i5 8350U', 256, 8],
            ['MSI GF63 Thin 11SC', 'Gaming', 'Intel Core i5 11400H', 512, 16],
            ['ThinkPad L480', 'Reguler', 'Intel Core i5 8250U', 256, 8],
            ['HP EliteBook x390', 'Reguler', 'Intel Core i5 8350U', 256, 16],
            ['ThinkPad X280', 'Reguler', 'Intel Core i5 8250U', 256, 8],
            ['MacBook Pro 2017', 'MacBook', 'Intel Core i5', 256, 8],
            ['ThinkPad X1', 'Reguler', 'Intel Core i7 10310U', 512, 8],
        ];
        foreach ($data as $i => [$tipe, $k, $cpu, $ssd, $ram]) {
            $no = sprintf('%03d', $i + 1);
            $foto = file_exists(public_path("images/laptop/lpt-$no.jpg")) ? "images/laptop/lpt-$no.jpg" : null;
            [$t12, $t3, $t7, $t30, $mg, $bl] = array_map(fn ($v) => $v * 1000, $golongan[$gol[$tipe] ?? 'standar']);
            Laptop::withTrashed()->updateOrCreate(['kode' => "LPT-$no"], [
                'tipe' => $tipe, 'kategori_id' => $kat[$k]->id, 'foto' => $foto,
                'spesifikasi' => "$cpu, SSD $ssd GB, RAM $ram GB, baterai 3-4 jam",
                'prosesor' => $cpu, 'memori' => "$ram GB", 'penyimpanan' => "SSD $ssd GB",
                'harga_harian' => $t12, 'tarif_1_2' => $t12, 'tarif_3' => $t3, 'tarif_7' => $t7, 'tarif_30' => $t30, 'tarif_mingguan' => $mg, 'tarif_bulanan' => $bl,
            ]);
        }
        DB::table('pengaturan')->insertOrIgnore([['kunci' => 'denda_keterlambatan', 'nilai' => null]]);
        // forceFill: kolom `username` tidak ada di $fillable bawaan model User.
        $admin = User::firstOrNew(['email' => 'admin@rentlaptop.id']);
        $admin->forceFill(['name' => 'Sandi Wahyudi', 'username' => 'sandi', 'password' => Hash::make('ganti-password-ini')])->save();
    }
}
