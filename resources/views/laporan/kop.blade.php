<style>
    body { font-family: Helvetica, Arial, sans-serif; font-size: 10px; color: #111; }
    h1 { font-size: 15px; margin: 0; } h2 { font-size: 12px; margin: 14px 0 4px; }
    .kop { border-bottom: 3px solid #81408d !important; margin-bottom: 10px; }
    .kop div { font-size: 10px; color: #444; }
    table { width: 100%; border-collapse: collapse; margin-top: 4px; }
    th, td { border: 1px solid #888; padding: 3px 5px; text-align: left; vertical-align: top; }
    th { background: #ecdaf0; color: #3d1d45; font-weight: bold; }
    .c { text-align: center; }
    .ok { color: #047857; font-weight: bold; } .no { color: #b91c1c; font-weight: bold; }
    .ttd { margin-top: 28px; width: 240px; float: right; text-align: left; }
</style>
<table class="kop" style="border:0"><tr>
    <td style="border:0;width:62px;padding:0"><img src="data:image/png;base64,{{ base64_encode(file_get_contents(public_path('img/logo.png'))) }}" width="56" height="56" alt="Logo"></td>
    <td style="border:0;padding:0">
        <h1>Laporan Capaian Pembelajaran — {{ $judul }}</h1>
        <div>Program Studi Teknik Informatika · Jurusan Teknologi Informasi dan Komputer · Politeknik Negeri Lhokseumawe</div>
        <div>Dicetak {{ now()->translatedFormat('d F Y H:i') }} WIB</div>
    </td>
</tr></table>
