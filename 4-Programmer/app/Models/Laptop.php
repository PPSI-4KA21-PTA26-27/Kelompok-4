<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Laptop extends Model {
    use SoftDeletes;   // dihapus dari katalog, riwayat pemesanan tetap utuh
    protected $table = 'laptop';
    protected $guarded = [];
    public function kategori() { return $this->belongsTo(Kategori::class); }
    public function pemesanan() { return $this->hasMany(Pemesanan::class); }
    public function getFotoUrlAttribute(): string {
        if (!$this->foto) return asset('images/laptop-placeholder.png');
        return str_starts_with($this->foto, 'images/') ? asset($this->foto) : asset('storage/'.$this->foto);
    }
    /** Ringkasan di kartu, format Figma: "I7 GEN 10 | 512 GB | 16 GB". */
    /** Foto besar untuk halaman detail (poster utuh: lpt-XXX-detail.jpg); jatuh ke foto kartu bila tidak ada. */
    public function getFotoDetailUrlAttribute(): string {
        if ($this->foto && str_starts_with($this->foto, 'images/')) {
            $d = preg_replace('/\.jpg$/', '-detail.jpg', $this->foto);
            if (file_exists(public_path($d))) return asset($d);
        }
        return $this->foto_url;
    }
    public function getRingkasAttribute(): string {
        $cpu = mb_strtoupper(trim(preg_replace('/^Intel Core\s*/i', '', (string) $this->prosesor)));
        $ssd = trim(preg_replace('/^(SSD|HDD|NVMe)\s*/i', '', (string) $this->penyimpanan));
        $ram = trim(preg_replace('/\s*DDR\d.*$/i', '', (string) $this->memori));
        $p = array_filter([$cpu ?: null, $ssd ?: null, $ram ?: null]);
        return $p ? implode(' | ', $p) : (string) $this->spesifikasi;
    }
    /** Tarif siap hitung (rupiah). Bila kolom tarif belum diisi, diturunkan dari harga_harian agar tidak error. */
    public function getTarifAttribute(): array {
        $t12 = (int) ($this->tarif_1_2 ?: $this->harga_harian);
        $t3 = (int) ($this->tarif_3 ?: $t12); $t7 = (int) ($this->tarif_7 ?: $t3); $t30 = (int) ($this->tarif_30 ?: $t7);
        return ['t12' => $t12, 't3' => $t3, 't7' => $t7, 't30' => $t30,
                'mg' => (int) ($this->tarif_mingguan ?: 7 * $t7), 'bl' => (int) ($this->tarif_bulanan ?: 30 * $t30)];
    }
    public function scopeAktif($q) { return $q->where('aktif', true); }
}
