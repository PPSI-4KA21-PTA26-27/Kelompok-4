<?php
namespace App\Http\Controllers;
use App\Models\Pemesanan;
use App\Services\HitungSewa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminPemesananController extends Controller {
    const STATUS = ['Menunggu Konfirmasi', 'Dikonfirmasi', 'Sedang Disewa', 'Selesai', 'Dibatalkan'];

    private function filtered(Request $r) {
        return Pemesanan::with(['penyewa', 'laptop'])->latest()
            ->when($r->arsip, fn ($x) => $x->whereNotNull('diarsipkan_at'), fn ($x) => $x->whereNull('diarsipkan_at'))
            ->when($r->q, fn ($x, $v) => $x->where(fn ($y) => $y->where('no_pemesanan', 'like', "%$v%")
                ->orWhereHas('penyewa', fn ($z) => $z->where('nama', 'like', "%$v%"))))
            ->when($r->status, fn ($x, $v) => $x->where('status', $v))
            ->when($r->dari, fn ($x, $v) => $x->whereDate('created_at', '>=', $v))
            ->when($r->sampai, fn ($x, $v) => $x->whereDate('created_at', '<=', $v));
    }
    public function index(Request $r) {
        return view('admin.pemesanan.index', [
            'p' => $this->filtered($r)->paginate(10)->withQueryString(),
            'total' => Pemesanan::whereNull('diarsipkan_at')->count(), 'arsipCount' => Pemesanan::whereNotNull('diarsipkan_at')->count(),
            'hitung' => Pemesanan::whereNull('diarsipkan_at')->selectRaw('status, count(*) n')->groupBy('status')->pluck('n', 'status'),
            'statuses' => self::STATUS,
        ]);
    }
    /** Ekspor mengikuti filter. .xlsx bila phpoffice/phpspreadsheet terpasang, jika tidak CSV (bisa dibuka di Excel). */
    public function export(Request $r) {
        $rows = $this->filtered($r)->get();
        $head = ['No. Pemesanan', 'Tgl Pengajuan', 'Nama', 'Telepon', 'Kontak Keluarga', 'Instagram', 'LinkedIn', 'Alamat Rumah', 'Alamat Kantor', 'Unit', 'Tgl Mulai', 'Tgl Selesai', 'Durasi (hari)', 'Alasan', 'Status', 'Catatan', 'Estimasi Biaya (Rp)'];
        $data = $rows->map(fn ($b) => [$b->no_pemesanan, $b->created_at->format('Y-m-d H:i'), $b->penyewa->nama, $b->penyewa->telepon,
            $b->penyewa->kontak_keluarga, $b->penyewa->instagram, $b->penyewa->linkedin, $b->penyewa->alamat_rumah, $b->penyewa->alamat_kantor,
            $b->laptop->tipe.' ('.$b->laptop->kode.')', $b->tanggal_mulai->format('Y-m-d'), $b->tanggal_selesai->format('Y-m-d'), $b->durasi, $b->alasan, $b->status, trim($b->catatan_pembayaran.' '.$b->catatan_pengiriman), $b->estimasi])->all();
        $nama = 'pemesanan-rentlaptop-'.now()->format('Ymd-His');
        if (class_exists(\PhpOffice\PhpSpreadsheet\Spreadsheet::class)) {
            $x = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
            $x->getActiveSheet()->fromArray(array_merge([$head], $data), null, 'A1');
            return response()->streamDownload(fn () => (new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($x))->save('php://output'), "$nama.xlsx");
        }
        return response()->streamDownload(function () use ($head, $data) {
            $o = fopen('php://output', 'w'); fwrite($o, "\xEF\xBB\xBF"); fputcsv($o, $head); foreach ($data as $d) fputcsv($o, $d); fclose($o);
        }, "$nama.csv", ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    public function show(Request $r, Pemesanan $pemesanan) {
        $pemesanan->load(['penyewa', 'laptop.kategori', 'riwayat' => fn ($q) => $q->latest('id')]);
        $b = $pemesanan;
        $konflik = null;
        if ($r->filled(['mulai', 'akhir'])) {
            $konflik = Pemesanan::with('penyewa')->where('laptop_id', $b->laptop_id)->where('id', '!=', $b->id)
                ->whereIn('status', ['Dikonfirmasi', 'Sedang Disewa'])->where('tanggal_mulai', '<=', $r->akhir)->where('tanggal_selesai', '>=', $r->mulai)->first();
        }
        return view('admin.pemesanan.show', ['b' => $b, 'statuses' => self::STATUS, 'konflik' => $konflik, 'ubah' => $r->boolean('ubah') && $b->status === 'Sedang Disewa', 'batal' => $r->boolean('batal') && !in_array($b->status, ['Selesai', 'Dibatalkan'])]);
    }
    public function status(Request $r, Pemesanan $pemesanan) {
        $s = $r->validate(['status' => 'required|in:'.implode(',', self::STATUS)])['status'];
        if ($s === $pemesanan->status) return back();
        if ($s === 'Dibatalkan') return redirect()->route('admin.pemesanan.show', [$pemesanan, 'batal' => 1])->withFragment('batal');
        if ($pemesanan->status === 'Dibatalkan' || ($pemesanan->status === 'Selesai')) return back()->withErrors(['status' => 'Pemesanan '.$pemesanan->status.' tidak dapat diubah lagi.']);
        if (in_array($s, ['Dikonfirmasi', 'Sedang Disewa']) && Pemesanan::bentrok($pemesanan->laptop_id, $pemesanan->tanggal_mulai->toDateString(), $pemesanan->tanggal_selesai->toDateString(), $pemesanan->id))
            return back()->withErrors(['status' => 'Jadwal bentrok dengan pemesanan lain pada unit yang sama. Status tidak diubah.']);
        DB::transaction(function () use ($pemesanan, $s) {
            $lama = $pemesanan->status; $pemesanan->update(['status' => $s]);
            $pemesanan->catat('Status', $lama, $s, "$lama → $s.");
            $pemesanan->sinkronUnit();
        });
        return back()->with('ok', 'Status diperbarui.');
    }
    public function masaSewa(Request $r, Pemesanan $pemesanan) {
        abort_unless($pemesanan->status === 'Sedang Disewa', 403);
        $v = $r->validate(['mulai' => 'required|date', 'akhir' => 'required|date|after_or_equal:mulai', 'alasan' => 'required|string|max:500'],
            ['akhir.after_or_equal' => 'Tanggal akhir tidak boleh sebelum tanggal mulai.', 'alasan.required' => 'Alasan perubahan wajib diisi.']);
        if (Pemesanan::bentrok($pemesanan->laptop_id, $v['mulai'], $v['akhir'], $pemesanan->id))
            return back()->withInput()->withErrors(['akhir' => 'Jadwal baru bentrok dengan pemesanan lain. Pilih tanggal lain.']);
        $durasi = \Carbon\Carbon::parse($v['mulai'])->diffInDays(\Carbon\Carbon::parse($v['akhir']));
        $lama = $pemesanan->tanggal_mulai->toDateString().' – '.$pemesanan->tanggal_selesai->toDateString().' ('.$pemesanan->durasi.' hari)';
        DB::transaction(function () use ($pemesanan, $v, $durasi, $lama) {
            $pemesanan->update(['tanggal_mulai' => $v['mulai'], 'tanggal_selesai' => $v['akhir'], 'durasi' => max(1, $durasi), 'total_estimasi' => HitungSewa::total($pemesanan->laptop->tarif, max(1, $durasi))]);
            $pemesanan->catat('Masa Sewa', $lama, $v['mulai'].' – '.$v['akhir'].' ('.max(1, $durasi).' hari)', 'Alasan: '.$v['alasan']);
        });
        return redirect()->route('admin.pemesanan.show', $pemesanan)->with('ok', 'Masa sewa diperbarui.');
    }
    public function batalkan(Request $r, Pemesanan $pemesanan) {
        abort_if(in_array($pemesanan->status, ['Selesai', 'Dibatalkan']), 403);
        $v = $r->validate(['alasan' => 'required|string|max:500', 'catatan_dp' => 'nullable|string|max:500'], ['alasan.required' => 'Alasan pembatalan wajib diisi.']);
        DB::transaction(function () use ($pemesanan, $v) {
            $lama = $pemesanan->status; $pemesanan->update(['status' => 'Dibatalkan', 'catatan_pengiriman' => $v['catatan_dp'] ?: $pemesanan->catatan_pengiriman]);
            $pemesanan->catat('Status', $lama, 'Dibatalkan', "$lama → Dibatalkan. Alasan: {$v['alasan']}".($v['catatan_dp'] ? ". DP ongkir: {$v['catatan_dp']}" : ''));
            $pemesanan->sinkronUnit();
        });
        return redirect()->route('admin.pemesanan.show', $pemesanan)->with('ok', 'Pemesanan dibatalkan. Riwayat tetap tersimpan.');
    }
    /** Arsip = sembunyikan dari daftar aktif (data & riwayat tetap utuh, bisa dipulihkan). Hanya untuk Selesai/Dibatalkan. */
    public function arsip(Pemesanan $pemesanan) {
        abort_unless(in_array($pemesanan->status, ['Selesai', 'Dibatalkan']), 403);
        $pemesanan->update(['diarsipkan_at' => now()]);
        $pemesanan->catat('Arsip', null, 'Diarsipkan', 'Dipindahkan ke arsip oleh admin.');
        return redirect()->route('admin.pemesanan')->with('ok', 'Pemesanan diarsipkan. Lihat di tab Arsip; bisa dipulihkan kapan saja.');
    }
    public function pulihkan(Pemesanan $pemesanan) {
        $pemesanan->update(['diarsipkan_at' => null]);
        $pemesanan->catat('Arsip', 'Diarsipkan', 'Dipulihkan dari arsip', 'Dikembalikan ke daftar aktif oleh admin.');
        return redirect()->route('admin.pemesanan.show', $pemesanan)->with('ok', 'Pemesanan dipulihkan ke daftar aktif.');
    }
    public function catatan(Request $r, Pemesanan $pemesanan) {
        $pemesanan->update($r->validate(['catatan_pembayaran' => 'nullable|string|max:1000', 'catatan_pengiriman' => 'nullable|string|max:1000']));
        return back()->with('ok', 'Catatan disimpan.');
    }
}
