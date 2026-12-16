@extends('layouts.app')
@section('judul', 'Dashboard')
@section('isi')
<div class="flex flex-wrap items-end justify-between gap-3">
    <div>
        <h1 class="text-xl font-bold">Dashboard {{ auth()->user()->isDosen() ? 'Dosen' : 'Prodi' }}</h1>
        <p class="text-sm text-slate-500">Ketercapaian CPL: persentase mahasiswa yang mencapai target CPL{{ $angkatan ? ", angkatan $angkatan" : ', semua angkatan' }}.</p>
    </div>
    <form method="GET" class="flex items-center gap-2">
        <label for="angkatan" class="text-sm">Angkatan</label>
        <select id="angkatan" name="angkatan" class="input w-auto" onchange="this.form.submit()">
            <option value="">Semua</option>
            @foreach ($daftarAngkatan as $a)<option value="{{ $a }}" @selected($angkatan === (int) $a)>{{ $a }}</option>@endforeach
        </select>
    </form>
</div>

<div class="grid grid-cols-2 gap-3 md:grid-cols-4">
    @foreach ($jumlah as $label => $n)
        <div class="card transition duration-200 hover:-translate-y-1 hover:shadow-lg hover:shadow-indigo-100"><div class="text-xs uppercase tracking-wide text-slate-500">{{ $label }}</div><div class="text-3xl font-bold text-indigo-700">{{ $n }}</div></div>
    @endforeach
</div>

@if ($perhatian->isNotEmpty())
    <div class="rounded-lg border border-amber-300 bg-amber-50 px-4 py-3 text-sm text-amber-900">
        <strong>Perlu perhatian:</strong> {{ $perhatian->pluck('kode')->join(', ') }} berada di bawah target {{ fmt($target, 0) }}%.
    </div>
@endif

<div class="card">
    <h2 class="mb-3 font-semibold">Ketercapaian CPL (target {{ fmt($target, 0) }}%)</h2>
    <div class="relative h-72"><canvas id="grafik" aria-label="Grafik ketercapaian CPL" role="img"></canvas></div>
</div>

<div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
    @foreach ($cpl as $c)
        @php $p = $c->stat->persen ?? null; @endphp
        <a href="{{ route('hasil.cpl.detail', ['cpl' => $c->id, 'angkatan' => $angkatan]) }}" class="card block hover:border-indigo-400">
            <div class="flex items-center justify-between">
                <span class="font-semibold">{{ $c->kode }}</span>
                <span class="text-xl font-bold">{{ $p === null ? '–' : fmt($p, 0).'%' }}</span>
            </div>
            <div class="my-2 h-2 rounded-full bg-indigo-100"><div class="h-2 rounded-full transition-all duration-700 {{ $p !== null && $p >= $target ? 'bg-indigo-600' : 'bg-indigo-300' }}" style="width: {{ min(100, $p ?? 0) }}%"></div></div>
            @include('partials.status', ['ok' => $p === null ? null : $p >= $target])
            <div class="mt-1 text-xs text-slate-500">{{ $c->stat ? $c->stat->jml.' mahasiswa · rata-rata '.fmt($c->stat->rata) : 'Belum ada data nilai' }}</div>
        </a>
    @endforeach
</div>

@if ($kelasSaya->isNotEmpty())
    <div class="card">
        <h2 class="mb-3 font-semibold">Kelas yang saya ampu</h2>
        <div class="overflow-x-auto"><table class="w-full">
            <thead><tr><th class="th">Mata kuliah</th><th class="th">Kelas</th><th class="th">Periode</th><th class="th">Peserta</th><th class="th"></th></tr></thead>
            <tbody>@foreach ($kelasSaya as $k)
                <tr><td class="td">{{ $k->mataKuliah->nama }}</td><td class="td">{{ $k->nama_kelas }}</td><td class="td">{{ $k->tahunAkademik->label }}</td><td class="td">{{ $k->peserta_count }}</td>
                    <td class="td whitespace-nowrap"><a class="btn" href="{{ route('nilai.komponen', $k) }}">Komponen</a> <a class="btn btn-primary" href="{{ route('nilai.input', $k) }}">Input nilai</a></td></tr>
            @endforeach</tbody>
        </table></div>
    </div>
@endif
@endsection

@push('skrip')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
    const label = @json($cpl->pluck('kode'));
    const data = @json($cpl->map(fn ($c) => $c->stat ? round($c->stat->persen, 1) : null));
    const target = {{ $target }};
    new Chart(document.getElementById('grafik'), {
        data: {
            labels: label,
            datasets: [
                { type: 'bar', label: '% mahasiswa mencapai', data: data, backgroundColor: data.map(v => v === null ? '#e1d3ec' : (v >= target ? '#81408d' : '#cbb3de')), borderRadius: 8 },
                { type: 'line', label: 'Target ' + target + '%', data: label.map(() => target), borderColor: '#3d1d45', borderDash: [6, 4], pointRadius: 0 },
            ],
        },
        options: { maintainAspectRatio: false, scales: { y: { min: 0, max: 100, title: { display: true, text: '%' } } } },
    });
</script>
@endpush
