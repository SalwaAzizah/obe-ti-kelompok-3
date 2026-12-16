@extends('layouts.app')
@section('judul', 'Hasil CPL')
@section('isi')
<div class="flex flex-wrap items-end justify-between gap-3">
    <div>
        <h1 class="text-xl font-bold">Hasil CPL</h1>
        <p class="text-sm text-slate-500">Dua angka terpisah: rata-rata NCPL dan persentase mahasiswa yang mencapai target CPL (≥ {{ fmt($targetCpl, 0) }}). CPL tercapai bila persentase ≥ {{ fmt($targetMhs, 0) }}%.</p>
    </div>
    <form method="GET" class="flex items-center gap-2">
        <label for="angkatan" class="text-sm">Angkatan</label>
        <select id="angkatan" name="angkatan" class="input w-auto" onchange="this.form.submit()">
            <option value="">Seluruh prodi</option>
            @foreach ($daftarAngkatan as $a)<option value="{{ $a }}" @selected($angkatan === (int) $a)>{{ $a }}</option>@endforeach
        </select>
    </form>
</div>
<div class="card overflow-x-auto p-0 sm:p-0">
    <table class="w-full">
        <thead><tr><th class="th">CPL</th><th class="th">Deskripsi</th><th class="th">Mahasiswa</th><th class="th">Rata-rata NCPL</th><th class="th">Mencapai</th><th class="th">% mencapai</th><th class="th">Status</th></tr></thead>
        <tbody>
        @foreach ($cpl as $c)
            @php $s = $c->stat; @endphp
            <tr>
                <td class="td"><a class="font-semibold text-indigo-700 hover:underline" href="{{ route('hasil.cpl.detail', ['cpl' => $c->id, 'angkatan' => $angkatan]) }}">{{ $c->kode }}</a></td>
                <td class="td max-w-md">{{ \Illuminate\Support\Str::limit($c->deskripsi, 100) }}</td>
                <td class="td">{{ $s->jml ?? '–' }}</td>
                <td class="td">{{ $s ? fmt($s->rata).' ('.huruf($s->rata).')' : '–' }}</td>
                <td class="td">{{ $s ? (int) $s->jt : '–' }}</td>
                <td class="td">{{ $s ? fmt($s->persen).'%' : '–' }}</td>
                <td class="td">@include('partials.status', ['ok' => $s ? $s->status : null])</td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
<details class="card"><summary class="cursor-pointer font-semibold">Tabel konversi nilai huruf & bobot mutu</summary><div class="mt-3">@include('partials.skala')</div></details>
@endsection
