<?php
namespace App\Http\Controllers;
use App\Models\{Laptop, Pemesanan, Penyewa};
use App\Services\HitungSewa;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class PemesananController extends Controller {
    private function unit(string $kode): Laptop { return Laptop::aktif()->with('kategori')->where('kode', $kode)->firstOrFail(); }

    public function create(Request $r, string $kode) {
        $l = $this->unit($kode);
        if ($l->status !== 'Tersedia') return redirect()->route('detail', $kode);
        return view('pemesanan.create', ['l' => $l, 'durasi' => max(1, min(365, (int) $r->query('durasi', 1))), 'mulai' => now()->toDateString()]);
    }

    public function store(Request $r, string $kode) {
        $l = $this->unit($kode);
        if ($l->status !== 'Tersedia') return redirect()->route('detail', $kode);
        $v = $r->validate([
            'durasi' => 'required|integer|min:1|max:365',
            'tanggal_mulai' => 'required|date|after_or_equal:today',
            'nama' => 'required|string|max:120',
            'telepon' => ['required', 'string', 'max:20', fn ($a, $val, $fail) => preg_match('/^(\+62|62|0)8\d{7,12}$/', preg_replace('/[\s-]/', '', $val)) ?: $fail('Isi nomor aktif yang valid, mis. 0812 3456 7890.')],
            'kontak_keluarga' => 'nullable|string|max:200', 'instagram' => 'nullable|string|max:100', 'linkedin' => 'nullable|string|max:200',
            'alamat_rumah' => 'nullable|string|max:500', 'alamat_kantor' => 'nullable|string|max:500', 'alasan' => 'nullable|string|max:500',
        ], [
            'nama.required' => 'Nama lengkap belum diisi.', 'telepon.required' => 'Nomor telepon / WhatsApp belum diisi.',
            'durasi.min' => 'Durasi minimal 1 hari.', 'durasi.required' => 'Durasi belum diisi.',
            'tanggal_mulai.required' => 'Pilih tanggal mulai.', 'tanggal_mulai.after_or_equal' => 'Tanggal mulai tidak boleh sebelum hari ini.',
        ]);
        $mulai = Carbon::parse($v['tanggal_mulai'])->startOfDay();
        $selesai = $mulai->copy()->addDays((int) $v['durasi']);

        $b = DB::transaction(function () use ($l, $v, $mulai, $selesai) {
            if (Pemesanan::bentrok($l->id, $mulai->toDateString(), $selesai->toDateString()))
                throw ValidationException::withMessages(['tanggal_mulai' => 'Unit ini sudah dipesan pada rentang tanggal tersebut. Pilih tanggal lain atau tanyakan admin.']);
            $p = Penyewa::create([
                'nama' => $v['nama'], 'telepon' => $v['telepon'], 'kontak_keluarga' => $v['kontak_keluarga'] ?? '', 'instagram' => $v['instagram'] ?? null,
                'linkedin' => $v['linkedin'] ?? null, 'alamat_rumah' => $v['alamat_rumah'] ?? '', 'alamat_kantor' => $v['alamat_kantor'] ?? null,
            ]);
            $pref = 'RL-'.now()->format('ymd').'-';
            $n = Pemesanan::where('no_pemesanan', 'like', $pref.'%')->lockForUpdate()->count() + 1;
            $b = Pemesanan::create([
                'no_pemesanan' => $pref.str_pad((string) $n, 3, '0', STR_PAD_LEFT), 'token' => Str::random(40), 'laptop_id' => $l->id, 'penyewa_id' => $p->id,
                'tanggal_mulai' => $mulai, 'durasi' => $v['durasi'], 'tanggal_selesai' => $selesai, 'alasan' => $v['alasan'] ?? '', 'status' => 'Menunggu Konfirmasi',
                'total_estimasi' => HitungSewa::total($l->tarif, (int) $v['durasi']),
            ]);
            $b->catat('Pengajuan', null, 'Menunggu Konfirmasi', 'Pengajuan masuk. Jadwal awal '.$mulai->locale('id')->translatedFormat('j F Y').', durasi '.$v['durasi'].' hari.');
            return $b;
        });
        return redirect()->route('pemesanan.konfirmasi', $b->token);
    }

    public function konfirmasi(string $token) {
        $b = Pemesanan::with(['penyewa', 'laptop.kategori'])->where('token', $token)->firstOrFail();
        $tgl = fn ($d) => $d->copy()->locale('id')->translatedFormat('j F Y');
        $pesan = implode("\n", [
            'Halo admin rentlaptop.id, saya ingin konfirmasi pengajuan:', 'Nomor: '.$b->no_pemesanan, 'Unit: '.$b->laptop->tipe.' ('.$b->laptop->kode.')',
            'Nama: '.$b->penyewa->nama, 'Mulai: '.$tgl($b->tanggal_mulai), 'Durasi: '.$b->durasi.' hari · Kembali: '.$tgl($b->tanggal_selesai), 'Status: '.$b->status,
        ]);
        return view('pemesanan.konfirmasi', ['b' => $b, 'pesan' => $pesan, 'tgl' => $tgl]);
    }
}
