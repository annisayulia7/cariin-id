<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Rekap Laporan cariin.id</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        h2 { color: #59171b; margin-bottom: 4px; }
        table { width: 100%; border-collapse: collapse; margin-top: 16px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #59171b; color: white; }
    </style>
</head>
<body>
    <h2>Rekap Laporan Barang Hilang & Temuan — cariin.id</h2>
    <p>PSDKU UDINUS Kediri | Dicetak pada: {{ date('d-m-Y H:i') }}</p>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Tanggal</th>
                <th>Jenis</th>
                <th>Nama Barang</th>
                <th>Kategori</th>
                <th>Lokasi</th>
                <th>Pelapor</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($reports as $r)
                <tr>
                    <td>{{ $r->report_code }}</td>
                    <td>{{ $r->incident_date }}</td>
                    <td>{{ ucfirst($r->type) }}</td>
                    <td>{{ $r->item_name }}</td>
                    <td>{{ $r->category }}</td>
                    <td>{{ $r->location }}</td>
                    <td>{{ $r->reporter_name }}</td>
                    <td>{{ $r->status }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>