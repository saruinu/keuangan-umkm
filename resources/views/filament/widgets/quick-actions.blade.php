<x-filament-widgets::widget>
    <x-filament::section>
        <div style="
            border:1px solid #2a2f3a;
            border-radius:16px;
            background:#111827;
            padding:14px 16px;
            box-shadow:0 4px 14px rgba(0,0,0,.25);
        ">
            <div style="font-size:16px;font-weight:700;color:#f8fafc;margin-bottom:10px;">
                Aksi Cepat
            </div>

            <div style="display:flex;gap:8px;flex-wrap:wrap;">
                <a href="{{ url('/admin/transaksis/create') }}" style="
                    text-decoration:none;
                    padding:6px 10px;
                    border-radius:10px;
                    font-size:13px;
                    background:rgba(16,185,129,.15);
                    color:#34d399;
                    border:1px solid rgba(16,185,129,.35);
                    font-weight:500;
                ">
                    + Transaksi
                </a>

                <a href="{{ url('/admin/laporan-kas') }}" style="
                    text-decoration:none;
                    padding:6px 10px;
                    border-radius:10px;
                    font-size:13px;
                    background:rgba(59,130,246,.15);
                    color:#60a5fa;
                    border:1px solid rgba(59,130,246,.35);
                    font-weight:500;
                ">
                    Laporan Kas
                </a>

                <a href="{{ url('/admin/laporan-jurnal') }}" style="
                    text-decoration:none;
                    padding:6px 10px;
                    border-radius:10px;
                    font-size:13px;
                    background:rgba(245,158,11,.15);
                    color:#fbbf24;
                    border:1px solid rgba(245,158,11,.35);
                    font-weight:500;
                ">
                    Jurnal Umum
                </a>

                <a href="{{ url('/admin/laba-rugi') }}" style="
                    text-decoration:none;
                    padding:6px 10px;
                    border-radius:10px;
                    font-size:13px;
                    background:rgba(168,85,247,.15);
                    color:#c084fc;
                    border:1px solid rgba(168,85,247,.35);
                    font-weight:500;
                ">
                    Laba Rugi
                </a>
            </div>
        </div>
    </x-filament::section>
</x-filament-widgets::widget>
