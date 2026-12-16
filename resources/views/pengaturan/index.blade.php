@extends('layouts.app')
@section('judul', 'Parameter Penilaian')
@section('isi')
<div>
    <h1 class="text-xl font-bold">Parameter Penilaian</h1>
    <p class="text-sm text-slate-500">Mengubah parameter akan menghitung ulang seluruh capaian CPMK dan CPL.</p>
</div>
<form method="POST" action="{{ route('pengaturan.simpan') }}" class="card max-w-2xl space-y-4">
    @csrf @method('PUT')
    @foreach ($label as $kunci => [$nama, $ket])
        <div>
            <label class="lbl" for="{{ $kunci }}">{{ $nama }}</label>
            <input id="{{ $kunci }}" name="{{ $kunci }}" type="number" step="0.01" min="0" max="100" value="{{ old($kunci, isset($nilai[$kunci]) ? $nilai[$kunci] + 0 : \App\Services\Penilaian::DEFAULT[$kunci]) }}" class="input w-40 {{ $errors->has($kunci) ? 'input-err' : '' }}" required>
            <p class="mt-1 text-xs text-slate-500">{{ $ket }}</p>
        </div>
    @endforeach
    <button class="btn btn-primary">Simpan & hitung ulang</button>
</form>

<div class="card max-w-2xl">
    <h2 class="mb-2 font-semibold">Tabel konversi & bobot nilai (PNL)</h2>
    @include('partials.skala')
    <p class="mt-2 text-xs text-slate-500">Tabel ini tetap mengikuti ketentuan PNL dan dipakai di seluruh hasil dan laporan.</p>
</div>

<form method="POST" action="{{ route('pengaturan.hitung') }}" class="card max-w-2xl flex items-center justify-between gap-3">
    @csrf
    <div><div class="font-semibold">Hitung ulang semua capaian</div><div class="text-xs text-slate-500">Gunakan bila data diubah langsung di basis data.</div></div>
    <button class="btn">Hitung ulang</button>
</form>
@endsection
