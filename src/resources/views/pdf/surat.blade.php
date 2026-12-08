<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Surat Simulasi</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; line-height: 1.5; }
        .wm { position: fixed; top: 35%; left: 0; width: 100%; text-align: center; font-size: 90px; color: #eeeeee; }
        .peringatan { border: 2px solid #b00000; padding: 8px; text-align: center; font-weight: bold; color: #b00000; }
        h2, h3 { text-align: center; margin: 6px 0; }
        td { padding: 3px 8px 3px 0; vertical-align: top; }
    </style>
</head>
<body>
    <div class="wm">SIMULASI</div>

    <p class="peringatan">DOKUMEN SIMULASI UNTUK TUGAS KULIAH.<br>BUKAN DOKUMEN RESMI DAN TIDAK MEMILIKI KEKUATAN HUKUM.</p>

    <h2>Pemerintah Desa Contoh</h2>
    <h3>{{ $p->layanan->nama }}</h3>

    <table>
        <tr><td>Nomor simulasi</td><td>: {{ $p->nomor }}</td></tr>
        <tr><td>Nama</td><td>: {{ $p->user->name }}</td></tr>
        <tr><td>Kode warga</td><td>: {{ $p->user->kode_warga }}</td></tr>
        <tr><td>Keperluan</td><td>: {{ $p->keperluan }}</td></tr>
        <tr><td>Disetujui pada</td><td>: {{ $tanggal ? $tanggal->format('d-m-Y') : '-' }}</td></tr>
    </table>

    <p>Surat ini dibuat otomatis oleh aplikasi simulasi Administrasi Desa Digital sebagai bahan latihan. Seluruh data di dalamnya fiktif.</p>
</body>
</html>