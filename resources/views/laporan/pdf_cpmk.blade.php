<!doctype html><html lang="id"><head><meta charset="utf-8"><title>Laporan CPMK</title></head><body>
@include('laporan.kop', ['judul' => 'CPMK'])
<table style="margin-bottom:6px">
    <tr><td style="width:110px"><b>Mata kuliah</b></td><td>{{ $kelas->mataKuliah->kode }} — {{ $kelas->mataKuliah->nama }}</td></tr>
    <tr><td><b>Kelas / Periode</b></td><td>{{ $kelas->nama_kelas }} · {{ $kelas->tahunAkademik->label }}</td></tr>
    <tr><td><b>Dosen</b></td><td>{{ $kelas->dosen_nama }}</td></tr>
    <tr><td><b>Target</b></td><td>Mahasiswa mencapai CPMK bila nilai ≥ {{ fmt($targetCpmk, 0) }}; CPMK kelas tercapai bila K ≥ {{ fmt($targetMhs, 0) }}%.</td></tr>
</table>

<h2>Ketercapaian per CPMK</h2>
<table>
    <tr><th>CPMK</th><th>Deskripsi</th><th class="c">Rata-rata</th><th class="c">Jv</th><th class="c">Jk</th><th class="c">K (%)</th><th class="c">Status</th></tr>
    @foreach ($cpmk as $c)
        @php $s = $stat->get($c->id); @endphp
        <tr><td>{{ $c->kode }}</td><td>{{ $c->deskripsi }}</td>
            <td class="c">{{ $s ? fmt($s->rata).' ('.huruf($s->rata).')' : '-' }}</td><td class="c">{{ $s->jv ?? '-' }}</td><td class="c">{{ $s->jk ?? '-' }}</td><td class="c">{{ $s ? fmt($s->persen) : '-' }}</td>
            <td class="c {{ $s && $s->status ? 'ok' : 'no' }}">{{ $s ? ($s->status ? 'Tercapai' : 'Belum tercapai') : '-' }}</td></tr>
    @endforeach
</table>

<h2>Nilai CPMK per mahasiswa</h2>
<table>
    <tr><th>No</th><th>NIM</th><th>Nama</th>@foreach ($cpmk as $c)<th class="c">{{ $c->kode }}</th>@endforeach</tr>
    @foreach ($peserta as $i => $p)
        @php $h = $p->hasilCpmk->keyBy('cpmk_id'); @endphp
        <tr><td class="c">{{ $i + 1 }}</td><td>{{ $p->mahasiswa->nim }}</td><td>{{ $p->mahasiswa->nama }}</td>
            @foreach ($cpmk as $c)@php $r = $h->get($c->id); @endphp<td class="c">{{ $r ? fmt($r->nilai).' ('.huruf($r->nilai).')' : '-' }}</td>@endforeach</tr>
    @endforeach
</table>
<h2>Tabel konversi nilai</h2>
<table style="width:auto"><tr><th>Huruf</th><th>Bobot mutu</th><th>Rentang</th><th>Sebutan</th></tr>
@foreach (\App\Support\Rumus::SKALA as [$min, $h, $mutu, $sebutan, $rentang])<tr><td class="c">{{ $h }}</td><td class="c">{{ fmt($mutu, 1) }}</td><td class="c">{{ $rentang }}</td><td>{{ $sebutan }}</td></tr>@endforeach
</table>
<div class="ttd">Mengetahui,<br>Ketua Program Studi<br><br><br><br>(................................)</div>
</body></html>
