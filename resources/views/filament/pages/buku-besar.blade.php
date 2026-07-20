<x-filament-panels::page>
    <style>
        .report-card {
            border: 1px solid #2a2f3a;
            border-radius: 16px;
            background: #111827;
            padding: 20px;
            box-shadow: 0 4px 14px rgba(0,0,0,.25);
            margin-bottom: 24px;
        }

        .report-title {
            font-size: 20px;
            font-weight: 700;
            color: #f9fafb;
            margin: 0 0 14px 0;
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 16px;
            margin-top: 16px;
        }

        .info-box {
            border-radius: 14px;
            padding: 16px;
            border: 1px solid transparent;
        }

        .info-green {
            background: rgba(34,197,94,.12);
            border-color: rgba(34,197,94,.35);
        }

        .info-blue {
            background: rgba(59,130,246,.12);
            border-color: rgba(59,130,246,.35);
        }

        .info-yellow {
            background: rgba(245,158,11,.12);
            border-color: rgba(245,158,11,.35);
        }

        .info-purple {
            background: rgba(168,85,247,.12);
            border-color: rgba(168,85,247,.35);
        }

        .info-label {
            font-size: 13px;
            color: #9ca3af;
            margin-bottom: 6px;
        }

        .info-value {
            font-size: 18px;
            font-weight: 700;
            color: #f9fafb;
        }

        .table-wrap {
            overflow-x: auto;
            border: 1px solid #2a2f3a;
            border-radius: 14px;
            background: #0f172a;
        }

        .report-table {
            width: 100%;
            min-width: 980px;
            border-collapse: collapse;
        }

        .report-table thead tr {
            background: #1f2937;
        }

        .report-table th,
        .report-table td {
            padding: 14px 16px;
            font-size: 14px;
        }

        .report-table th {
            text-align: left;
            color: #f9fafb;
            font-weight: 700;
            white-space: nowrap;
        }

        .report-table td {
            color: #e5e7eb;
            border-top: 1px solid #2a2f3a;
            vertical-align: top;
        }

        .report-table td.text-right,
        .report-table th.text-right {
            text-align: right;
        }

        .report-table tbody tr:hover {
            background: rgba(255,255,255,.03);
        }

        .saldo-text {
            font-weight: 700;
            color: #f9fafb;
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

        @media (max-width: 1100px) {
            .info-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 700px) {
            .info-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>

    <div class="mb-6">
        {{ $this->form }}
    </div>

    @php
        $akun = $this->getAkunTerpilih();
        $rows = $this->getDataBukuBesar();
    @endphp

    @if ($akun)
        <div class="report-card">
            <h2 class="report-title">Informasi Akun</h2>

            <div class="info-grid">
                <div class="info-box info-green">
                    <div class="info-label">Kode Akun</div>
                    <div class="info-value">{{ $akun->kode_akun }}</div>
                </div>

                <div class="info-box info-blue">
                    <div class="info-label">Nama Akun</div>
                    <div class="info-value">{{ $akun->nama_akun }}</div>
                </div>

                <div class="info-box info-yellow">
                    <div class="info-label">Jenis</div>
                    <div class="info-value" style="text-transform: capitalize;">
                        {{ $akun->jenis }}
                    </div>
                </div>

                <div class="info-box info-purple">
                    <div class="info-label">Saldo Awal</div>
                    <div class="info-value">
                        Rp {{ number_format($akun->saldo_awal, 0, ',', '.') }}
                    </div>
                </div>
            </div>
        </div>

        <div class="report-card" style="padding: 0;">
            <div style="padding: 16px 18px; border-bottom: 1px solid #2a2f3a; font-weight: 700; color: #f9fafb;">
                Mutasi Buku Besar
            </div>

            <div class="table-wrap" style="border: 0; border-radius: 0 0 16px 16px;">
                <table class="report-table">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>No Jurnal</th>
                            <th>Kode Transaksi</th>
                            <th>Keterangan</th>
                            <th class="text-right">Debit</th>
                            <th class="text-right">Kredit</th>
                            <th class="text-right">Saldo</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($rows as $row)
                            <tr>
                                <td style="white-space: nowrap;">
                                    {{ \Carbon\Carbon::parse($row->tanggal)->format('d-m-Y') }}
                                </td>

                                <td style="white-space: nowrap;">
                                    {{ $row->no_jurnal }}
                                </td>

                                <td style="white-space: nowrap;">
                                    {{ $row->kode_transaksi }}
                                </td>

                                <td>
                                    {{ $row->keterangan }}
                                </td>

                                <td class="text-right" style="white-space: nowrap;">
                                    {{ $row->debit > 0 ? 'Rp ' . number_format($row->debit, 0, ',', '.') : '-' }}
                                </td>

                                <td class="text-right" style="white-space: nowrap;">
                                    {{ $row->kredit > 0 ? 'Rp ' . number_format($row->kredit, 0, ',', '.') : '-' }}
                                </td>

                                <td class="text-right saldo-text" style="white-space: nowrap;">
                                    Rp {{ number_format($row->saldo, 0, ',', '.') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" style="text-align:center; padding: 24px; color: #9ca3af;">
                                    Tidak ada data buku besar untuk akun ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @else
        <div class="empty-box">
            Silakan pilih akun terlebih dahulu untuk melihat buku besar.
        </div>
    @endif
</x-filament-panels::page>
