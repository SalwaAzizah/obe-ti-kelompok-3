<!doctype html><html lang="id"><head><meta charset="utf-8"><title>Laporan CPL</title></head><body>
@include('laporan.kop', ['judul' => 'CPL — '.($angkatan ? 'Angkatan '.$angkatan : 'Seluruh Program Studi')])
<p>Mahasiswa mencapai CPL bila NCPL ≥ {{ fmt($targetCpl, 0) }}. CPL berstatus tercapai bila persentase mahasiswa yang mencapai ≥ {{ fmt($targetMhs, 0) }}%.</p>

<h2>Ringkasan per CPL</h2>
<table>
    <tr><th>CPL</th><th>Deskripsi</th><th class="c">Mahasiswa</th><th class="c">Rata-rata NCPL</th><th class="c">Mencapai</th><th class="c">% mencapai</th><th class="c">Status</th></tr>
    @foreach ($cpl as $c)
        @php $s = $c->stat; @endphp
        <tr><td>{{ $c->kode }}</td><td>{{ $c->deskripsi }}</td><td class="c">{{ $s->jml ?? '-' }}</td>
            <td class="c">{{ $s ? fmt($s->rata).' ('.huruf($s->rata).')' : '-' }}</td><td class="c">{{ $s ? (int) $s->jt : '-' }}</td><td class="c">{{ $s ? fmt($s->persen) : '-' }}</td>
            <td class="c {{ $s && $s->status ? 'ok' : 'no' }}">{{ $s ? ($s->status ? 'Tercapai' : 'Belum tercapai') : '-' }}</td></tr>
    @endforeach
</table>

<h2>Nilai CPL per mahasiswa</h2>
<table>
    <tr><th>NIM</th><th>Nama</th>@foreach ($cpl as $c)<th class="c">{{ $c->kode }}</th>@endforeach</tr>
    @foreach ($mahasiswa as $m)
        @php $h = $nilai->get($m->id, collect())->keyBy('cpl_id'); @endphp
        <tr><td>{{ $m->nim }}</td><td>{{ $m->nama }}</td>@foreach ($cpl as $c)<td class="c">{{ isset($h[$c->id]) ? fmt($h[$c->id]->nilai) : '-' }}</td>@endforeach</tr>
    @endforeach
</table>
<h2>Tabel konversi nilai</h2>
<table style="width:auto"><tr><th>Huruf</th><th>Bobot mutu</th><th>Rentang</th><th>Sebutan</th></tr>
@foreach (\App\Support\Rumus::SKALA as [$min, $h, $mutu, $sebutan, $rentang])<tr><td class="c">{{ $h }}</td><td class="c">{{ fmt($mutu, 1) }}</td><td class="c">{{ $rentang }}</td><td>{{ $sebutan }}</td></tr>@endforeach
</table>
<div class="ttd">Mengetahui,<br>Ketua Program Studi<br><br><br><br>(................................)</div>
</body></html>
