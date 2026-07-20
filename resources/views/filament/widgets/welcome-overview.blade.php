<x-filament-widgets::widget>
    <x-filament::section>
        <div style="
            border:1px solid #2a2f3a;
            border-radius:16px;
            background:linear-gradient(135deg, rgba(16,185,129,.22), rgba(59,130,246,.16));
            padding:16px 20px;
            box-shadow:0 6px 18px rgba(0,0,0,.22);
        ">
            <div style="display:flex;justify-content:space-between;align-items:center;gap:16px;flex-wrap:wrap;">

                <div>
                    <div style="font-size:12px;color:#cbd5e1;margin-bottom:4px;">
                        Sistem Informasi Keuangan UMKM
                    </div>

                    <div style="font-size:24px;font-weight:700;color:#f8fafc;line-height:1.2;margin-bottom:6px;">
                        Selamat datang, {{ auth()->user()->name ?? 'User' }} UMKM Sari Rasa
                    </div>

                    <div style="font-size:13px;color:#e2e8f0;max-width:600px;">
                        Pantau transaksi, jurnal umum, dan laporan keuangan UMKM.
                    </div>

                    <div style="font-size:12px;color:#22c55e;font-weight:600;margin-top:6px;">
                        Kondisi Keuangan: Stabil
                    </div>
                </div>

                <div style="
                    min-width:190px;
                    border:1px solid rgba(255,255,255,.12);
                    border-radius:12px;
                    padding:10px 14px;
                    background:rgba(15,23,42,.35);
                ">
                    <div style="font-size:11px;color:#94a3b8;margin-bottom:6px;">
                        Informasi Hari Ini
                    </div>

                    <div style="font-size:13px;color:#f8fafc;margin-bottom:4px;">
                        {{ now()->translatedFormat('l, d F Y') }}
                    </div>

                    <div style="font-size:13px;color:#f8fafc;margin-bottom:4px;">
                        Role: {{ auth()->user()?->roles->pluck('name')->implode(', ') ?: 'User' }}
                    </div>

                    <div style="font-size:12px;color:#4ade80;font-weight:600;">
                        Sistem aktif
                    </div>
                </div>

            </div>
        </div>
    </x-filament::section>
</x-filament-widgets::widget>
