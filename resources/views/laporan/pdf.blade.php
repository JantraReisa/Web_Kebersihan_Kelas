{{-- resources/views/laporan/pdf.blade.php --}}
<!DOCTYPE html>
<html>
<head>
    <title>Laporan Penilaian Kebersihan Kelas</title>
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
        }
    </style>
</head>
<body>
    <h2 style="text-align: center;">LAPORAN PENILAIAN KEBERSIHAN KELAS</h2>
    <h3 style="text-align: center;">SMKN 1 Maja</h3>
    <hr>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Kelas</th>
                <th>Wali Kelas</th>
                <th>Total Skor</th>
                <th>Penilai</th>
            </tr>
        </thead>
        <tbody>
            @foreach($penilaian as $key => $p)
            <tr>
                <td>{{ $key + 1 }}</td>
                <td>{{ $p->tanggal_penilaian }}</td>
                <td>{{ $p->kelas->nama_kelas }}</td>
                <td>{{ $p->kelas->wali_kelas }}</td>
                <td>{{ number_format($p->total_skor, 2) }}</td>
                <td>{{ $p->user->name }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div style="margin-top: 50px; text-align: right;">
        <p>Maja, {{ date('d F Y') }}</p>
        <p>Kepala Sekolah,</p>
        <br><br><br>
        <p>(_________________________)</p>
    </div>
</body>
</html>
