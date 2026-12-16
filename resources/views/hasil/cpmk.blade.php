@extends('layouts.app')
@section('judul', 'Hasil CPMK')
@section('isi')
<div>
    <h1 class="text-xl font-bold">Hasil CPMK</h1>
    <p class="text-sm text-slate-500">Nilai CPMK mahasiswa, ketercapaian kelas, dan status per CPMK.</p>
</div>
<form method="GET" class="flex flex-wrap items-center gap-2">
    <select name="ta" class="input w-auto" aria-label="Periode" onchange="this.form.kelas.value='';this.form.submit()">
        @foreach ($ta as $t)<option value="{{ $t->id }}" @selected($taId === $t->id)>{{ $t->label }}</option>@endforeach
    </select>
    <select name="kelas" class="input w-auto max-w-full" aria-label="Kelas" onchange="this.form.submit()">
        <option value="">— pilih kelas —</option>
        @foreach ($daftar as $k)<option value="{{ $k->id }}" @selected(isset($kelas) && $kelas->id === $k->id)>{{ $k->mataKuliah->nama }} — {{ $k->nama_kelas }}</option>@endforeach
    </select>
</form>

@isset($kelas)
    <div class="card space-y-3">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <h2 class="font-semibold">{{ $kelas->mataKuliah->nama }} — Kelas {{ $kelas->nama_kelas }} <span class="font-normal text-slate-500">({{ $kelas->tahunAkademik->label }})</span></h2>
            <a href="{{ route('laporan.cpmk', $kelas) }}" target="_blank" class="btn">Cetak PDF</a>
        </div>
        <p class="text-xs text-slate-500">Mahasiswa mencapai CPMK bila nilai ≥ {{ fmt($targetCpmk, 0) }}. CPMK kelas tercapai bila ketercapaian K = Jk ÷ Jv × 100% ≥ {{ fmt($targetMhs, 0) }}%.</p>
        <div class="overflow-x-auto"><table class="w-full">
            <thead><tr><th class="th">CPMK</th><th class="th">Rata-rata</th><th class="th">Jv (valid)</th><th class="th">Jk (tercapai)</th><th class="th">Ketercapaian K</th><th class="th">Status</th></tr></thead>
            <tbody>
            @forelse ($cpmk as $c)
                @php $s = $stat->get($c->id); @endphp
                <tr><td class="td"><strong>{{ $c->kode }}</strong> <span class="text-slate-500">{{ $c->deskripsi }}</span></td>
                    <td class="td">{{ $s ? fmt($s->rata).' ('.huruf($s->rata).')' : '–' }}</td><td class="td">{{ $s->jv ?? '–' }}</td><td class="td">{{ $s->jk ?? '–' }}</td>
                    <td class="td">{{ $s ? fmt($s->persen).'%' : '–' }}</td><td class="td">@include('partials.status', ['ok' => $s ? $s->status : null])</td></tr>
            @empty
                <tr><td class="td text-center text-slate-500" colspan="6">Belum ada komponen asesmen pada kelas ini.</td></tr>
            @endforelse
            </tbody>
        </table></div>
    </div>

    <div class="card overflow-x-auto p-0 sm:p-0">
        <div class="px-4 pt-4 font-semibold">Nilai CPMK per mahasiswa</div>
        <table class="w-full">
            <thead><tr><th class="th">NIM</th><th class="th">Nama</th>@foreach ($cpmk as $c)<th class="th">{{ $c->kode }}</th>@endforeach</tr></thead>
            <tbody>
            @foreach ($peserta as $p)
                @php $h = $p->hasilCpmk->keyBy('cpmk_id'); @endphp
                <tr><td class="td">{{ $p->mahasiswa->nim }}</td>
                    <td class="td"><a class="text-indigo-700 hover:underline" href="{{ route('hasil.mahasiswa', $p->mahasiswa) }}">{{ $p->mahasiswa->nama }}</a></td>
                    @foreach ($cpmk as $c)
                        @php $r = $h->get($c->id); @endphp
                        <td class="td whitespace-nowrap">@if ($r){{ fmt($r->nilai) }} ({{ huruf($r->nilai) }}) <span class="{{ $r->tercapai ? 'text-emerald-700' : 'text-red-700' }}">{{ $r->tercapai ? '✔' : '✖' }}</span>@else<span class="text-slate-400">–</span>@endif</td>
                    @endforeach
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
    <details class="card"><summary class="cursor-pointer font-semibold">Tabel konversi nilai huruf & bobot mutu</summary><div class="mt-3">@include('partials.skala')</div></details>
@endisset
@endsection
