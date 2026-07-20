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

        .report-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 16px;
            margin-top: 16px;
        }

        .summary-box {
            border-radius: 14px;
            padding: 16px;
            border: 1px solid transparent;
        }

        .summary-green {
            background: rgba(34,197,94,.12);
            border-color: rgba(34,197,94,.35);
        }

        .summary-blue {
            background: rgba(59,130,246,.12);
            border-color: rgba(59,130,246,.35);
        }

        .summary-yellow {
            background: rgba(245,158,11,.12);
            border-color: rgba(245,158,11,.35);
        }

        .summary-label {
            font-size: 13px;
            color: #9ca3af;
            margin-bottom: 6px;
        }

        .summary-value {
            font-size: 22px;
            font-weight: 700;
            color: #f9fafb;
        }

        .table-wrap {
            overflow-x: auto;
            border: 1px solid #2a2f3a;
            border-radius: 16px;
            background: #111827;
            box-shadow: 0 4px 14px rgba(0,0,0,.25);
        }

        .table-title {
            padding: 16px 18px;
            border-bottom: 1px solid #2a2f3a;
            font-weight: 700;
            color: #f9fafb;
        }

        .report-table {
            width: 100%;
            min-width: 900px;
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

        .tfoot-row td {
            background: #1f2937;
            font-weight: 700;
        }

        @media (max-width: 900px) {
            .report-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>

    <div class="mb-6">
        {{ $this->form }}
    </div>

    <div class="report-card">
        <h2 style="font-size: 20px; font-weight: 700; color: #f9fafb; margin: 0 0 8px 0;">
            Ringkasan Laporan
        </h2>

        <div class="report-grid">
            <div class="summary-box summary-green">
                <div class="summary-label">Total Nominal</div>
                <div class="summary-value">
                    Rp {{ number_format($this->getTotalNominal(), 0, ',', '.') }}
                </div>
            </div>

            <div class="summary-box summary-blue">
                <div class="summary-label">Periode</div>
                <div class="summary-value" style="font-size: 16px;">
                    {{ $this->data['tanggal_awal'] ?? '-' }} s/d {{ $this->data['tanggal_akhir'] ?? '-' }}
                </div>
            </div>

            <div class="summary-box summary-yellow">
                <div class="summary-label">Jenis</div>
                <div class="summary-value" style="font-size: 16px;">
                    {{
                        ($this->data['jenis'] ?? null) === 'masuk'
                            ? 'Kas Masuk'
                            : (($this->data['jenis'] ?? null) === 'keluar' ? 'Kas Keluar' : 'Semua')
                    }}
                </div>
            </div>
        </div>
    </div>

    <div class="table-wrap">
        <div class="table-title">Data Transaksi</div>

        <table class="report-table">
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Kode</th>
                    <th>Jenis Kas</th>
                    <th>Keterangan</th>
                    <th>User</th>
                    <th class="text-right">Total</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($this->getDataTransaksi() as $item)
                    <tr>
                        <td style="white-space: nowrap;">
                            {{ \Carbon\Carbon::parse($item->tanggal)->format('d-m-Y') }}
                        </td>

                        <td style="white-space: nowrap; font-weight: 600;">
                            {{ $item->kode }}
                        </td>

                        <td style="white-space: nowrap;">

                            @if(($this->data['jenis'] ?? null) === 'masuk')

                                <span class="badge badge-success">
                                    Kas Masuk
                                </span>

                            @elseif(($this->data['jenis'] ?? null) === 'keluar')

                                <span class="badge badge-danger">
                                    Kas Keluar
                                </span>

                            @else

                                @if(in_array($item->akun->jenis, ['pendapatan','modal']))

                                    <span class="badge badge-success">
                                        Kas Masuk
                                    </span>

                                @else

                                    <span class="badge badge-danger">
                                        Kas Keluar
                                    </span>

                                @endif

                            @endif

                        </td>

                    {{-- -<td style="white-space: nowrap;">
                            @switch($item->jenis)

                                @case('penjualan')
                                    Penjualan
                                    @break

                                @case('tambah_modal')
                                    Tambah Modal
                                    @break

                                @case('beban_operasional')
                                    Beban Operasional
                                    @break

                                @case('beban_gaji')
                                    Beban Gaji
                                    @break

                                @case('beban_listrik')
                                    Beban Listrik
                                    @break

                                @case('beban_internet')
                                    Beban Internet
                                    @break

                                @case('pembelian_persediaan')
                                    Pembelian Persediaan
                                    @break

                                @case('pembelian_perlengkapan')
                                    Pembelian Perlengkapan
                                    @break

                                @case('hutang_dibayar')
                                    Pembayaran Hutang
                                    @break

                                @case('prive')
                                    Prive
                                    @break

                                @default
                                    {{ ucwords(str_replace('_', ' ', $item->jenis)) }}

                            @endswitch
                        </td> --}}

                        <td>
                            {{ $item->keterangan ?: '-' }}
                        </td>

                        <td style="white-space: nowrap;">
                            {{ $item->user->name ?? '-' }}
                        </td>

                        <td class="text-right" style="white-space: nowrap; font-weight: 700;">
                            Rp {{ number_format($item->total, 0, ',', '.') }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="text-align:center; padding: 24px; color: #9ca3af;">
                            Tidak ada data transaksi.
                        </td>
                    </tr>
                @endforelse
            </tbody>

            @if ($this->getDataTransaksi()->count() > 0)
                <tfoot>
                    <tr class="tfoot-row">
                        <td colspan="5" class="text-right">Total</td>
                        <td class="text-right">
                            Rp {{ number_format($this->getTotalNominal(), 0, ',', '.') }}
                        </td>
                    </tr>
                </tfoot>
            @endif
        </table>
    </div>
</x-filament-panels::page>
