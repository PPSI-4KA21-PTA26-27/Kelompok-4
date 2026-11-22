<?php
namespace App\Http\Controllers;
use App\Models\{Kategori, Laptop, Ulasan};
use Illuminate\Http\Request;

class PublikController extends Controller {
    public function beranda() {
        return view('beranda', [
            'laptops' => Laptop::aktif()->with('kategori')->where('status', 'Tersedia')->latest()->take(3)->get(),
            'ulasan' => Ulasan::latest()->take(6)->get(),
        ]);
    }
    public function katalog(Request $r) {
        $q = Laptop::aktif()->with('kategori')
            ->when($r->kategori, fn ($q, $k) => $q->whereHas('kategori', fn ($x) => $x->where('nama', $k)))
            ->when($r->status, fn ($q, $s) => $q->where('status', $s))
            ->when($r->q, fn ($q, $v) => $q->where('tipe', 'like', "%$v%"));
        return view('katalog', ['laptops' => $q->orderBy('tipe')->get(), 'kategori' => Kategori::all()]);
    }
    public function detail(string $kode) {
        return view('detail', ['laptop' => Laptop::aktif()->with('kategori')->where('kode', $kode)->firstOrFail()]);
    }
    public function informasi() {
        // Kelompokkan unit bertarif sama; label = nama kategori (Reguler, Gaming, MacBook).
        $grup = Laptop::aktif()->with('kategori')->orderBy('tipe')->get()->groupBy(fn ($l) => implode('-', $l->tarif))
            ->map(function ($g) {
                $kat = $g->pluck('kategori.nama')->unique();
                return ['tarif' => $g->first()->tarif, 'n' => $g->count(), 'kat' => $kat->count() === 1 ? $kat->first() : null, 'unit' => $g->pluck('tipe')->all()];
            })->sortByDesc('n')->values();
        // Bila ada beberapa golongan dengan kategori yang sama (tarif diubah per unit), tambahkan nama unit agar tidak ambigu.
        $grup = $grup->map(function ($g) use ($grup) {
            $dobel = $g['kat'] && $grup->where('kat', $g['kat'])->count() > 1;
            $nama = implode(', ', array_slice($g['unit'], 0, 3)).(count($g['unit']) > 3 ? ', …' : '');
            $g['label'] = $g['kat'] ? ($dobel ? $g['kat'].' ('.$nama.')' : $g['kat']) : $nama;
            return $g;
        });
        return view('informasi', ['grup' => $grup]);
    }
    public function tentang() { return view('tentang'); }
}
