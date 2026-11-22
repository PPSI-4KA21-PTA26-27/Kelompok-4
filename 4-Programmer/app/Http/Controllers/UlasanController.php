<?php
namespace App\Http\Controllers;
use App\Models\Ulasan;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

/** Sisi pelanggan: hanya membuat dan melihat ulasan. Mengubah/menghapus ulasan hanya oleh admin (lihat AdminUlasanController). */
class UlasanController extends Controller {
    public function index() {
        return view('ulasan.index', ['u' => Ulasan::latest()->paginate(9), 'rata' => round((float) Ulasan::avg('rating'), 1), 'total' => Ulasan::count()]);
    }
    public function create() { return view('ulasan.form'); }

    public function store(Request $r) {
        $v = $r->validate([
            'nama' => 'required|string|max:80', 'peran' => 'nullable|string|max:80', 'rating' => 'required|integer|between:1,5',
            'isi' => 'required|string|min:10|max:600', 'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ], ['nama.required' => 'Nama belum diisi.', 'rating.required' => 'Pilih jumlah bintang.', 'isi.required' => 'Tulis ulasanmu terlebih dahulu.',
            'isi.min' => 'Ulasan minimal 10 karakter.', 'foto.image' => 'File harus berupa gambar JPG atau PNG.', 'foto.max' => 'Ukuran foto maksimal 2 MB.']);
        $v['foto'] = $r->hasFile('foto') ? $r->file('foto')->store('ulasan', 'public') : null;
        $v['token'] = Str::random(40);   // kolom token dipertahankan di database (tidak dipakai lagi)
        Ulasan::create($v);
        return redirect()->route('ulasan.index')->with('ok', 'Terima kasih! Ulasanmu sudah tampil di website.');
    }
}
