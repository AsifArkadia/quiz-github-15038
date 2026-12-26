
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Data Dokter</title>
    <style>
        body { font-family: sans-serif; font-size: 11px; }
        h2 { text-align: center; margin-bottom: 5px; }
        p { text-align: center; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #333; padding: 7px; }
        th { background-color: #e5e7eb; }
        td { vertical-align: top; }
    </style>
</head>
<body>
    <h2>DATA DOKTER POLIKLINIK</h2>
    <p>Laporan Data Dokter</p>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Dokter</th>
                <th>Email</th>
                <th>No. KTP</th>
                <th>No. HP</th>
                <th>Alamat</th>
                <th>Poli</th>
            </tr>
        </thead>
        <tbody>
            @forelse($dokters as $dokter)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $dokter->nama }}</td>
                    <td>{{ $dokter->email }}</td>
                    <td>{{ $dokter->no_ktp ?? '-' }}</td>
                    <td>{{ $dokter->no_hp ?? '-' }}</td>
                    <td>{{ $dokter->alamat ?? '-' }}</td>
                    <td>{{ $dokter->poli->nama_poli ?? 'Belum Dipilih' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" align="center">Belum ada data dokter</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
