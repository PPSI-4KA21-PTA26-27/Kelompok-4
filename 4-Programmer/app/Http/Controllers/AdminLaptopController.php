<?php
namespace App\Http\Controllers;
use App\Models\{Kategori, Laptop};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{DB, Storage};

class AdminLaptopController extends Controller {
    public function index(Request $r) {
        $list = Laptop::with('kategori')->orderBy('kode')
            ->when($r->q, fn ($x, $v) => $x->where(fn ($y) => $y->where('tipe', 'like', "%$v%")->orWhere('kode', 'like', "%$v%")))
            ->when($r->kategori, fn ($x, $v) => $x->where('kategori_id', $v))
            ->when($r->visibilitas === 'aktif', fn ($x) => $x->where('aktif', true))
            ->when($r->visibilitas === 'nonaktif', fn ($x) => $x->where('aktif', false))->get();
        $edit = $r->tambah ? null : ($r->edit ? Laptop::find($r->edit) : null);
        $nonaktif = $r->nonaktif ? Laptop::find($r->nonaktif) : null;
        $hapus = $r->hapus ? Laptop::find($r->hapus) : null;
        return view('admin.laptop.index', ['list' => $list, 'kategori' => Kategori::all(), 'edit' => $edit, 'tambah' => (bool) $r->tambah, 'nonaktif' => $nonaktif, 'hapus' => $hapus, 'hapusRiwayat' => $hapus ? $hapus->pemesanan()->exists() : false,
            ]);
    }
    private function simpanData(Request $r, ?Laptop $l = null): Laptop {
        $v = $r->validate([
            'tipe' => 'required|string|max:120', 'kategori_id' => 'required|exists:kategori,id',
            'kode' => 'required|string|max:20|unique:laptop,kode'.($l ? ','.$l->id : ''),
            'prosesor' => 'nullable|string|max:120', 'memori' => 'nullable|string|max:60', 'penyimpanan' => 'nullable|string|max:60',
            'layar' => 'nullable|string|max:60', 'grafis' => 'nullable|string|max:120', 'sistem_operasi' => 'nullable|string|max:60',
            'deskripsi' => 'nullable|string|max:1000',
            'tarif_1_2' => 'required|integer|min:0|max:100000000', 'tarif_3' => 'required|integer|min:0|max:100000000', 'tarif_7' => 'required|integer|min:0|max:100000000',
            'tarif_30' => 'required|integer|min:0|max:100000000', 'tarif_mingguan' => 'required|integer|min:0|max:100000000', 'tarif_bulanan' => 'required|integer|min:0|max:100000000', 'status' => 'required|in:Tersedia,Sedang Disewa', 'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ], ['tipe.required' => 'Model laptop belum diisi.', 'kategori_id.required' => 'Kategori belum dipilih.', 'kode.unique' => 'Kode unit sudah dipakai.']);
        $v['harga_harian'] = $v['tarif_1_2'];   // harga "mulai dari" di kartu katalog
        $v['aktif'] = $r->boolean('aktif');
        $v['spesifikasi'] = collect([$v['prosesor'] ?? null, $v['memori'] ? 'RAM '.$v['memori'] : null, $v['penyimpanan'] ?? null, $v['layar'] ?? null, $v['grafis'] ?? null])->filter()->implode(', ');
        if ($r->hasFile('foto')) $v['foto'] = $r->file('foto')->store('laptop', 'public'); else unset($v['foto']);
        return $l ? tap($l)->update($v) : Laptop::create($v);
    }
    public function store(Request $r) { $l = $this->simpanData($r); return redirect()->route('admin.laptop', ['edit' => $l->id])->with('ok', 'Unit ditambahkan.'); }
    public function update(Request $r, Laptop $laptop) { $this->simpanData($r, $laptop); return redirect()->route('admin.laptop', ['edit' => $laptop->id])->with('ok', 'Perubahan disimpan.'); }
    /** Hapus unit. Dengan riwayat pemesanan: dihapus dari katalog (riwayat aman). Tanpa riwayat: dihapus permanen. Diblokir bila ada pemesanan aktif. */
    public function destroy(Laptop $laptop) {
        if ($laptop->pemesanan()->whereIn('status', ['Menunggu Konfirmasi', 'Dikonfirmasi', 'Sedang Disewa'])->exists())
            return redirect()->route('admin.laptop')->with('gagal', 'Unit '.$laptop->kode.' masih punya pemesanan aktif. Selesaikan atau batalkan pemesanannya dulu.');
        if ($laptop->pemesanan()->exists()) { $laptop->delete(); $pesan = 'Unit dihapus dari katalog. Riwayat pemesanannya tetap tersimpan.'; }
        else {
            if ($laptop->foto && !str_starts_with($laptop->foto, 'images/')) Storage::disk('public')->delete($laptop->foto);
            $laptop->forceDelete(); $pesan = 'Unit dihapus permanen.';
        }
        return redirect()->route('admin.laptop')->with('ok', $pesan);
    }
    public function toggle(Laptop $laptop) { $laptop->update(['aktif' => !$laptop->aktif]); return redirect()->route('admin.laptop')->with('ok', $laptop->aktif ? 'Unit diaktifkan.' : 'Unit dinonaktifkan. Riwayat pemesanan tetap tersimpan.'); }
}
