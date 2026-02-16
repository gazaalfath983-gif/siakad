<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Akademik {{ $tahunAjaranAktif->tahunajaran }}</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        h1, h2 { text-align: center; }
        table { border-collapse: collapse; width: 100%; margin-bottom: 20px; }
        th, td { border: 1px solid #000; padding: 5px; text-align: left; }
        th { background: #f2f2f2; }
    </style>
</head>
<body>
    <h1>Laporan Akademik</h1>
    <p style="text-align:center;"><b>Tahun Ajaran:</b> {{ $tahunAjaranAktif->tahunajaran }}</p>

    <h2>Jadwal Pelajaran</h2>
    <table>
        <tr>
            <th>Hari</th>
            <th>Jam Ke</th>
            <th>Jam</th>
            <th>Kelas</th>
            <th>Mata Pelajaran</th>
            <th>Guru</th>
        </tr>
        @foreach($jadwal as $j)
        <tr>
            <td>{{ $j->hari }}</td>
            <td>{{ $j->jamke }}</td>
            <td>{{ $j->jamawal }} - {{ $j->jamakhir }}</td>
            <td>{{ $j->kelas->nama }}</td>
            <td>{{ $j->mataPelajaran->nama }}</td>
            <td>{{ $j->guru?->name ?? '-' }}</td>
        </tr>
        @endforeach
    </table>

    <h2>Kalender Akademik</h2>
    <table>
        <tr>
            <th>Tanggal Awal</th>
            <th>Tanggal Akhir</th>
            <th>Kegiatan</th>
            <th>Acara</th>
        </tr>
        @foreach($kalender as $k)
        <tr>
            <td>{{ $k->tanggal_awal->format('d-m-Y') }}</td>
            <td>{{ $k->tanggal_akhir->format('d-m-Y') }}</td>
            <td>{{ $k->jenisKegiatan->jeniskegiatan }}</td>
            <td>{{ $k->acara ?? '-' }}</td>
        </tr>
        @endforeach
    </table>
</body>
</html>
