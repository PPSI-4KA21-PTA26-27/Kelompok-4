# rentlaptop.id — paket tampilan & logika (overlay Laravel)

Isi zip ini adalah **file tambahan** untuk proyek Laravel 11 baru (bukan proyek lengkap).

## Cara memasang
1. `composer create-project laravel/laravel rentlaptop` lalu masuk ke foldernya.
2. Salin seluruh isi zip ini ke dalam proyek (timpa `routes/web.php` bila diminta).
3. Atur `.env`: database MySQL, `APP_LOCALE=id`, `APP_TIMEZONE=Asia/Jakarta`, `SESSION_LIFETIME=30`,
   dan (opsional) `RENTLAPTOP_WA`, `RENTLAPTOP_TELP`, `RENTLAPTOP_IG`, `RENTLAPTOP_EMAIL`.
4. `php artisan migrate` lalu `php artisan db:seed` lalu `php artisan storage:link` lalu `php artisan serve`.
   (`db:seed` memasukkan 15 laptop, tarif, dan akun admin. Tanpa langkah ini katalog kosong dan login admin gagal.)
5. Opsional (ekspor .xlsx): `composer require phpoffice/phpspreadsheet` (tanpa ini ekspor berupa CSV).
6. Opsional data uji: `php artisan db:seed --class=ContohPemesananSeeder` dan `--class=ContohUlasanSeeder`.

Login admin: username `sandi`, password `ganti-password-ini` (**wajib diganti**), alamat `/admin/login`.

## Aturan harga (dari tabel pemilik)
Tarif disimpan per unit (6 angka: 1–2 hari, ≥3 hari, >7 hari, >30 hari, paket mingguan, paket bulanan) dan dihitung oleh
`app/Services/HitungSewa.php` (cermin JS: `public/js/tarif.js`). Tarif per hari mengikuti total durasi dan berlaku untuk semua hari (8 hari = 8 x 100rb = 800rb); kelipatan 7/30 hari memakai paket; tanpa pembatasan paket.
Uji: `php artisan test --filter=HitungSewaTest`. Ubah tarif lewat Admin → Data Laptop. Total estimasi disimpan saat pengajuan.
Setelah memperbarui file, jalankan `php artisan migrate` lalu `php artisan db:seed` (memperbarui tarif 15 unit dan menambah kategori MacBook).

## Membersihkan data uji
`php artisan rentlaptop:bersihkan` menghapus pemesanan, data penyewa, riwayat, dan ulasan (opsi `--pemesanan` atau `--ulasan` untuk salah satu).
Data laptop, tarif, dan akun admin tidak disentuh; unit dikembalikan ke status Tersedia. Akan meminta konfirmasi dulu.

## Hapus / arsip (keputusan pemilik)
- Pemesanan: tidak ada hapus permanen di admin (anti-manipulasi). Selesai/Dibatalkan bisa **Diarsipkan** (disembunyikan, tercatat di riwayat) dan **Dipulihkan** dari tab Arsip.
- Ulasan: pelanggan hanya bisa menulis dan melihat (tidak ada ubah/hapus di sisi pelanggan); admin bisa hapus satuan/massal (menu Ulasan). Kirim ulasan dibatasi 3x per jam per alamat IP.
- Laptop: semua unit bisa dihapus. Punya riwayat -> hilang dari katalog, riwayat tetap utuh; belum pernah dipesan -> dihapus permanen. Diblokir bila masih ada pemesanan aktif.
- Data uji: `php artisan rentlaptop:bersihkan` (hapus permanen, hanya untuk pengembangan).

## Yang sudah ada
Beranda, Katalog, Detail laptop, Informasi Sewa, Tentang Kami & Kontak, Form pemesanan, Konfirmasi (WhatsApp),
Ulasan pelanggan (pelanggan: tulis & lihat; admin: hapus satuan/massal), login admin, daftar & detail pemesanan, data laptop, efek hover/scroll, responsif mobile.

## Yang BELUM / perlu ditinjau
- Belum pernah dijalankan (PHP tidak tersedia saat dibuat) — kemungkinan ada galat kecil saat pertama dicoba.
- Belum ada feature test; belum ada halaman moderasi ulasan di admin.
- Tarif mingguan/bulanan dan nominal denda belum ada halaman pengaturan di admin (tabel `tarif_sewa` & `pengaturan` hanya lewat seeder/DB).
- Poster `CATALOG(2).png` (Dell Latitude 7400) rusak: fotonya masih placeholder. Data laptop dibaca dari poster dengan OCR; cek terutama Dell Vostro 5370.
- Aset gambar/ikon dari Figma tidak bisa diunduh: ikon memakai Bootstrap Icons, panel kiri login memakai foto Header Beranda.
- Frame mobile Detail, Form, Konfirmasi, dan admin dibaca dari struktur metadata Figma (bukan gambar) — cek jarak & ukuran huruf di HP.
- `public/images/poster-sewa.jpg` belum dipakai di halaman mana pun.
- Ulasan contoh (`ContohUlasanSeeder`) hanya untuk uji coba, jangan dipublikasikan.
- Foto testimoni ke-3 memuat plat nomor yang terlihat jelas (sebaiknya diburamkan).
