<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Buku Besar</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        h2, h4 { margin: 0 0 10px 0; }
        table { width: 100%; border-collapse: collapse; margin-top: 12px; }
        th, td { border: 1px solid #000; padding: 6px; font-size: 12px; }
        th { background: #eee; }
        .text-right { text-align: right; }
    </style>
</head>
<body>
    <h2>Laporan Buku Besar</h2>

    <p>Kode Akun: {{ $akun->kode_akun }}</p>
    <p>Nama Akun: {{ $akun->nama_akun }}</p>
    <p>Jenis: {{ ucfirst($akun->jenis) }}</p>
    <p>Saldo Awal: Rp {{ number_format($akun->saldo_awal, 0, ',', '.') }}</p>
    <p>Tanggal Awal: {{ $tanggalAwal ?? '-' }}</p>
    <p>Tanggal Akhir: {{ $tanggalAkhir ?? '-' }}</p>

    <table>
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>No Jurnal</th>
                <th>Kode Transaksi</th>
                <th>Keterangan</th>
                <th>Debit</th>
                <th>Kredit</th>
                <th>Saldo</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($rows as $row)
                <tr>
                    <td>{{ \Carbon\Carbon::parse($row->tanggal)->format('d-m-Y') }}</td>
                    <td>{{ $row->no_jurnal }}</td>
                    <td>{{ $row->kode_transaksi }}</td>
                    <td>{{ $row->keterangan }}</td>
                    <td class="text-right">
                        {{ $row->debit > 0 ? 'Rp ' . number_format($row->debit, 0, ',', '.') : '-' }}
                    </td>
                    <td class="text-right">
                        {{ $row->kredit > 0 ? 'Rp ' . number_format($row->kredit, 0, ',', '.') : '-' }}
                    </td>
                    <td class="text-right">
                        Rp {{ number_format($row->saldo, 0, ',', '.') }}
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
