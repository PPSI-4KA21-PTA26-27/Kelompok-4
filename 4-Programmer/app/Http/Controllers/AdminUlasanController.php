<?php
namespace App\Http\Controllers;
use App\Models\Ulasan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

/** Moderasi ulasan oleh admin: hapus satuan atau massal (mis. saat ada spam bintang 1). */
class AdminUlasanController extends Controller {
    public function index(Request $r) {
        $q = Ulasan::latest()
            ->when($r->q, fn ($x, $v) => $x->where(fn ($y) => $y->where('nama', 'like', "%$v%")->orWhere('isi', 'like', "%$v%")))
            ->when($r->bintang, fn ($x, $v) => $x->where('rating', $v));
        return view('admin.ulasan.index', [
            'u' => $q->paginate(10)->withQueryString(), 'total' => Ulasan::count(),
            'rata' => round((float) Ulasan::avg('rating'), 1), 'rendah' => Ulasan::where('rating', '<=', 2)->count(),
        ]);
    }
    public function destroy(Ulasan $ulasan) { $this->hapus($ulasan); return back()->with('ok', 'Ulasan dihapus.'); }
    public function hapusMassal(Request $r) {
        $ids = array_filter((array) $r->input('ids'), 'is_numeric'); $n = 0;
        foreach (Ulasan::whereIn('id', $ids)->get() as $u) { $this->hapus($u); $n++; }
        return back()->with('ok', $n ? "$n ulasan dihapus." : 'Tidak ada ulasan yang dipilih.');
    }
    private function hapus(Ulasan $u): void { if ($u->foto) Storage::disk('public')->delete($u->foto); $u->delete(); }
}
