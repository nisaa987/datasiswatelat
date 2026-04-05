<!DOCTYPE html>
<html>
<head>
    <title>Cetak Keterlambatan Siswa</title>
    <style>
        table { border-collapse: collapse; width:100%; }
        th, td { border:1px solid #000; padding:8px; }
    </style>
</head>
<body onload="window.print()">

<h3>DATA KETERLAMBATAN SISWA</h3>
<hr>

<p><b>Nama:</b> {{ $siswa->nama }}</p>
<p><b>NIS:</b> {{ $siswa->nis }}</p>
<p><b>Kelas:</b> {{ $siswa->kelas->nama_kelas }}</p>

<br>

<table>
    <tr>
        <th>No</th>
        <th>Tanggal</th>
        <th>Alasan</th>
    </tr>

    @forelse($siswa->keterlambatan as $i => $t)
    <tr>
        <td>{{ $i+1 }}</td>
        <td>{{ $t->tanggal }}</td>
        <td>{{ $t->alasan }}</td>
    </tr>
    @empty
    <tr>
        <td colspan="3" align="center">Tidak pernah telat</td>
    </tr>
    @endforelse
</table>

</body>
</html>
