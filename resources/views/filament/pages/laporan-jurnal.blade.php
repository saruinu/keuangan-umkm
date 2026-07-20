<x-filament-panels::page>
    <style>
        .journal-card {
            border: 1px solid #2a2f3a;
            border-radius: 16px;
            background: #111827;
            padding: 20px;
            box-shadow: 0 4px 14px rgba(0,0,0,.25);
            margin-bottom: 24px;
        }

        .journal-header {
            border-bottom: 1px solid #2a2f3a;
            padding-bottom: 14px;
            margin-bottom: 16px;
        }

        .journal-title {
            font-size: 20px;
            font-weight: 700;
            color: #f9fafb;
            margin: 0 0 8px 0;
        }

        .journal-meta {
            font-size: 14px;
            color: #d1d5db;
            margin: 4px 0;
        }

        .table-wrap {
            overflow-x: auto;
            border: 1px solid #2a2f3a;
            border-radius: 14px;
            background: #0f172a;
        }

        .journal-table {
            width: 100%;
            min-width: 800px;
            border-collapse: collapse;
        }

        .journal-table thead tr {
            background: #1f2937;
        }

        .journal-table th,
        .journal-table td {
            padding: 14px 16px;
            font-size: 14px;
        }

        .journal-table th {
            text-align: left;
            color: #f9fafb;
            font-weight: 700;
            white-space: nowrap;
        }

        .journal-table td {
            color: #e5e7eb;
            border-top: 1px solid #2a2f3a;
            vertical-align: top;
        }

        .journal-table td.text-right,
        .journal-table th.text-right {
            text-align: right;
        }

        .journal-table tbody tr:hover {
            background: rgba(255,255,255,.03);
        }

        .badge {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 700;
            white-space: nowrap;
        }

        .badge-success {
            background: rgba(34,197,94,.15);
            color: #4ade80;
            border: 1px solid rgba(34,197,94,.35);
        }

        .badge-danger {
            background: rgba(239,68,68,.15);
            color: #f87171;
            border: 1px solid rgba(239,68,68,.35);
        }

        .empty-box {
            border: 1px solid #2a2f3a;
            border-radius: 16px;
            background: #111827;
            padding: 24px;
            text-align: center;
            color: #9ca3af;
            box-shadow: 0 4px 14px rgba(0,0,0,.25);
        }
    </style>

    <div class="mb-6">
        {{ $this->form }}
    </div>

    <div>
        @forelse ($this->getDataJurnal() as $jurnal)
            <div class="journal-card">
                <div class="journal-header">
                    <h2 class="journal-title">{{ $jurnal->no_jurnal }}</h2>
                    <p class="journal-meta">
                        <strong>Tanggal:</strong>
                        {{ \Carbon\Carbon::parse($jurnal->tanggal)->format('d-m-Y') }}
                    </p>
                    <p class="journal-meta">
                        <strong>Keterangan:</strong>
                        {{ $jurnal->keterangan ?? '-' }}
                    </p>
                    <p class="journal-meta">
                        <strong>Kode Transaksi:</strong>
                        {{ $jurnal->transaksi->kode ?? '-' }}
                    </p>
                </div>

                <div class="table-wrap">
                    <table class="journal-table">
                        <thead>
                            <tr>
                                <th>Kode Akun</th>
                                <th>Nama Akun</th>
                                <th>Posisi</th>
                                <th class="text-right">Debit</th>
                                <th class="text-right">Kredit</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($jurnal->detailJurnal as $detail)
                                <tr>
                                    <td style="white-space: nowrap;">
                                        {{ $detail->akun->kode_akun ?? '-' }}
                                    </td>

                                    <td>
                                        {{ $detail->akun->nama_akun ?? '-' }}
                                    </td>

                                    <td style="white-space: nowrap;">
                                        @if ($detail->posisi === 'debit')
                                            <span class="badge badge-success">Debit</span>
                                        @else
                                            <span class="badge badge-danger">Kredit</span>
                                        @endif
                                    </td>

                                    <td class="text-right" style="white-space: nowrap; font-weight: 600;">
                                        @if ($detail->posisi === 'debit')
                                            Rp {{ number_format($detail->nominal, 0, ',', '.') }}
                                        @else
                                            -
                                        @endif
                                    </td>

                                    <td class="text-right" style="white-space: nowrap; font-weight: 600;">
                                        @if ($detail->posisi === 'kredit')
                                            Rp {{ number_format($detail->nominal, 0, ',', '.') }}
                                        @else
                                            -
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @empty
            <div class="empty-box">
                Tidak ada data jurnal.
            </div>
        @endforelse
    </div>
</x-filament-panels::page>
