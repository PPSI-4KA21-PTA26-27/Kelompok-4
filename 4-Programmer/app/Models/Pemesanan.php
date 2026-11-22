<?php
namespace App\Models;
use App\Services\HitungSewa;
use Illuminate\Database\Eloquent\Model;

class Pemesanan extends Model {
    protected $table = 'pemesanan';
    protected $guarded = [];
    protected $casts = ['tanggal_mulai' => 'date', 'tanggal_selesai' => 'date', 'diarsipkan_at' => 'datetime'];
    public function laptop() { return $this->belongsTo(Laptop::class)->withTrashed(); }
    public function penyewa() { return $this->belongsTo(Penyewa::class); }
    public function riwayat() { return $this->hasMany(RiwayatPerubahan::class); }

    /** Rumus 2 SDD: bentrok jika E_mulai <= T_selesai DAN E_selesai >= T_mulai, hanya terhadap status yang mengunci unit. */
    public static function bentrok(int $laptopId, string $mulai, string $selesai, ?int $kecuali = null): bool {
        return static::where('laptop_id', $laptopId)
            ->whereIn('status', ['Dikonfirmasi', 'Sedang Disewa'])
            ->when($kecuali, fn ($q) => $q->where('id', '!=', $kecuali))
            ->where('tanggal_mulai', '<=', $selesai)->where('tanggal_selesai', '>=', $mulai)->exists();
    }

    /** Estimasi biaya: snapshot saat diajukan, atau dihitung dari tarif unit bila belum tersimpan. */
    public function getEstimasiAttribute(): int {
        return (int) ($this->total_estimasi ?? HitungSewa::total($this->laptop->tarif, $this->durasi));
    }
    /** Catat satu entri riwayat (tidak pernah dihapus, termasuk saat pembatalan). */
    public function catat(string $jenis, ?string $lama, ?string $baru, ?string $keterangan = null): void {
        $this->riwayat()->create(['jenis' => $jenis, 'nilai_lama' => $lama, 'nilai_baru' => $baru, 'keterangan' => $keterangan, 'admin_id' => auth()->id()]);
    }
    /** Status unit mengikuti pemesanan: Sedang Disewa bila ada sewa aktif, selain itu Tersedia. */
    public function sinkronUnit(): void {
        $aktif = static::where('laptop_id', $this->laptop_id)->where('status', 'Sedang Disewa')->exists();
        Laptop::whereKey($this->laptop_id)->update(['status' => $aktif ? 'Sedang Disewa' : 'Tersedia']);
    }
}
