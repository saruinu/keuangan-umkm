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

        .table-wrap {
            overflow-x: auto;
            border: 1px solid #2a2f3a;
            border-radius: 14px;
            background: #0f172a;
        }

        .report-table {
            width: 100%;
            min-width: 700px;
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

        .tfoot-row td {
            background: #1f2937;
            font-weight: 700;
        }

        .summary-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 16px;
        }

        .summary-box {
            border-radius: 14px;
            padding: 18px;
            border: 1px solid transparent;
        }

        .summary-green {
            background: rgba(34,197,94,.12);
            border-color: rgba(34,197,94,.35);
        }

        .summary-red {
            background: rgba(239,68,68,.12);
            border-color: rgba(239,68,68,.35);
        }

        .summary-blue {
            background: rgba(59,130,246,.12);
            border-color: rgba(59,130,246,.35);
        }

        .summary-label {
            font-size: 13px;
            color: #9ca3af;
            margin-bottom: 6px;
        }

        .summary-value {
            font-size: 24px;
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

        @media (max-width: 900px) {
            .summary-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>

    <div class="mb-6">
        {{ $this->form }}
    </div>

    <div class="summary-grid" style="margin-bottom: 24px;">
        <div class="summary-box summary-green">
            <div class="summary-label">Total Pendapatan</div>
            <div class="summary-value">
                Rp {{ number_format($this->getTotalPendapatan(), 0, ',', '.') }}
            </div>
        </div>

        <div class="summary-box summary-red">
            <div class="summary-label">Total Beban</div>
            <div class="summary-value">
                Rp {{ number_format($this->getTotalBeban(), 0, ',', '.') }}
            </div>
        </div>

        <div class="summary-box summary-blue">
            <div class="summary-label">Laba / Rugi Bersih</div>
            <div class="summary-value">
                Rp {{ number_format($this->getLabaBersih(), 0, ',', '.') }}
            </div>
        </div>
    </div>

    <div class="report-card">
        <h2 class="report-title">Pendapatan</h2>

        <div class="table-wrap">
            <table class="report-table">
                <thead>
                    <tr>
                        <th>Kode Akun</th>
                        <th>Nama Akun</th>
                        <th class="text-right">Nominal</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($this->getPendapatanItems() as $item)
                        <tr>
                            <td style="white-space: nowrap;">
                                {{ $item->akun->kode_akun ?? '-' }}
                            </td>
                            <td>
                                {{ $item->akun->nama_akun ?? '-' }}
                            </td>
                            <td class="text-right" style="white-space: nowrap; font-weight: 600;">
                                Rp {{ number_format($item->total, 0, ',', '.') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" style="text-align:center; padding: 24px; color: #9ca3af;">
                                Tidak ada data pendapatan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
                <tfoot>
                    <tr class="tfoot-row">
                        <td colspan="2" class="text-right">Total Pendapatan</td>
                        <td class="text-right">
                            Rp {{ number_format($this->getTotalPendapatan(), 0, ',', '.') }}
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

    <div class="report-card">
        <h2 class="report-title">Beban</h2>

        <div class="table-wrap">
            <table class="report-table">
                <thead>
                    <tr>
                        <th>Kode Akun</th>
                        <th>Nama Akun</th>
                        <th class="text-right">Nominal</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($this->getBebanItems() as $item)
                        <tr>
                            <td style="white-space: nowrap;">
                                {{ $item->akun->kode_akun ?? '-' }}
                            </td>
                            <td>
                                {{ $item->akun->nama_akun ?? '-' }}
                            </td>
                            <td class="text-right" style="white-space: nowrap; font-weight: 600;">
                                Rp {{ number_format($item->total, 0, ',', '.') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" style="text-align:center; padding: 24px; color: #9ca3af;">
                                Tidak ada data beban.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
                <tfoot>
                    <tr class="tfoot-row">
                        <td colspan="2" class="text-right">Total Beban</td>
                        <td class="text-right">
                            Rp {{ number_format($this->getTotalBeban(), 0, ',', '.') }}
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

    <div class="report-card" style="margin-bottom: 0;">
        <h2 class="report-title">Laba / Rugi Bersih</h2>
        <div style="font-size: 28px; font-weight: 700; color: #f9fafb;">
            Rp {{ number_format($this->getLabaBersih(), 0, ',', '.') }}
        </div>
    </div>
</x-filament-panels::page>
