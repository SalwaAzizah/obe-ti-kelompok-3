<?php

namespace App\Http\Controllers;

use App\Models\PengaturanPenilaian;
use App\Models\RiwayatPerubahan;
use App\Services\Penilaian;
use App\Support\Audit;
use Illuminate\Http\Request;

class PengaturanController extends Controller
{
    public const LABEL = [
        'target_cpmk' => ['Target ketercapaian CPMK', 'Mahasiswa dinyatakan mencapai CPMK bila nilai CPMK ≥ angka ini.'],
        'target_cpl' => ['Target ketercapaian CPL', 'Mahasiswa dinyatakan mencapai CPL bila nilai CPL ≥ angka ini.'],
        'target_mahasiswa_cpl' => ['Target mahasiswa mencapai (%)', 'CPMK/CPL kelas atau angkatan berstatus tercapai bila persentase mahasiswa yang mencapai ≥ angka ini.'],
    ];

    /** UC-17 */
    public function index()
    {
        $nilai = PengaturanPenilaian::pluck('nilai', 'kunci');

        return view('pengaturan.index', ['label' => self::LABEL, 'nilai' => $nilai]);
    }

    public function simpan(Request $request)
    {
        $data = $request->validate(array_fill_keys(array_keys(self::LABEL), ['required', 'numeric', 'between:0,100']));
        foreach ($data as $kunci => $v) {
            $p = PengaturanPenilaian::firstOrNew(['kunci' => $kunci]);
            $lama = $p->nilai;
            if ($lama !== null && (float) $lama === (float) $v) {
                continue;
            }
            $p->fill(['nilai' => (string) $v, 'keterangan' => self::LABEL[$kunci][1]])->save();
            Audit::catat('pengaturan_penilaian', $p->id, [$kunci => $lama], [$kunci => (string) $v]);
        }
        Penilaian::hitungSemua();

        return back()->with('sukses', 'Parameter tersimpan dan seluruh capaian dihitung ulang.');
    }

    public function hitung()
    {
        Penilaian::hitungSemua();

        return back()->with('sukses', 'Seluruh capaian CPMK dan CPL dihitung ulang.');
    }

    public function riwayat(Request $request)
    {
        $rows = RiwayatPerubahan::with('user')->orderByDesc('id')
            ->when($request->filled('tabel'), fn ($q) => $q->where('tabel', $request->tabel))
            ->paginate(30)->withQueryString();
        $tabel = RiwayatPerubahan::distinct()->orderBy('tabel')->pluck('tabel');

        return view('pengaturan.riwayat', compact('rows', 'tabel'));
    }
}
