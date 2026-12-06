<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Berita Acara {{ $penyusutan->jenis_label }}</title>
    <style>
        body { font-family: "Times New Roman", serif; font-size: 12px; color: #000; }
        .kop { text-align: center; border-bottom: 3px double #000; padding-bottom: 6px; margin-bottom: 14px; }
        .kop h2, .kop p { margin: 2px 0; }
        h3 { text-align: center; margin: 4px 0; text-decoration: underline; }
        .nomor { text-align: center; margin-bottom: 14px; }
        p { text-align: justify; line-height: 1.5; }
        table.data { width: 100%; border-collapse: collapse; margin: 12px 0; font-size: 11px; }
        table.data th, table.data td { border: 1px solid #000; padding: 5px; }
        table.data th { background: #eee; }
        table.ttd { width: 100%; margin-top: 30px; }
        table.ttd td { width: 50%; text-align: center; vertical-align: top; }
    </style>
</head>
<body>
@php $tgl = $penyusutan->tanggal_pelaksanaan ?? now(); @endphp
<div class="kop">
    <h2>{{ strtoupper($instansi['nama_instansi'] ?? 'INSTANSI') }}</h2>
    <p>{{ $instansi['alamat_instansi'] ?? '' }}</p>
</div>
<h3>BERITA ACARA {{ strtoupper($penyusutan->jenis_label) }}</h3>
<div class="nomor">Nomor: {{ $penyusutan->nomor_berita_acara ?? '-' }}</div>
<p>
    Pada tanggal {{ $tgl->translatedFormat('d F Y') }}, telah dilaksanakan {{ strtolower($penyusutan->jenis_label) }}
    berdasarkan Jadwal Retensi Arsip (JRA) sebanyak <strong>{{ $penyusutan->arsip->count() }} item arsip</strong>
    sebagaimana daftar terlampir di bawah ini.
</p>
<table class="data">
    <thead>
        <tr><th>No</th><th>Kode Klasifikasi</th><th>No. Dokumen</th><th>Uraian Informasi Arsip</th><th>Tgl Dokumen</th><th>Nasib Akhir</th></tr>
    </thead>
    <tbody>
        @foreach($penyusutan->arsip as $i => $a)
        <tr>
            <td style="text-align:center;">{{ $i + 1 }}</td>
            <td style="text-align:center;">{{ $a->kategori?->kode }}</td>
            <td>{{ $a->nomor_dokumen }}</td>
            <td>{{ $a->judul }}</td>
            <td style="text-align:center;">{{ $a->tanggal_dokumen?->format('d/m/Y') }}</td>
            <td style="text-align:center;">{{ $a->kategori?->nasib_akhir_label }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
<table class="ttd">
    <tr>
        <td>Pengusul / Pelaksana,<br><br><br><br><strong><u>{{ $penyusutan->pengusul?->name }}</u></strong></td>
        <td>Menyetujui,<br><br><br><br><strong><u>{{ $penyusutan->penyetuju?->name ?? '..................' }}</u></strong></td>
    </tr>
</table>
</body>
</html>
