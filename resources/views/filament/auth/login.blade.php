<div style="
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    background: linear-gradient(to bottom right, #0b0f19, #0f172a, #020617);
    padding: 24px;
">
    <div style="
        width: 100%;
        max-width: 430px;
        padding: 28px;
        border-radius: 22px;
        border: 1px solid #1f2937;
        background: linear-gradient(145deg, #111827, #1f2937);
        box-shadow: 0 0 40px rgba(16,185,129,.12);
    ">
        <div style="text-align:center; margin-bottom: 20px;">
            <div style="font-size: 14px; color: #9ca3af; margin-bottom: 8px;">
                Sistem Informasi Keuangan UMKM
            </div>

            <div style="font-size: 32px; margin-bottom: 8px;">💰</div>

            <h1 style="
                color: #f9fafb;
                font-size: 30px;
                font-weight: 700;
                margin: 0 0 8px 0;
            ">
                Selamat Datang
            </h1>

            <p style="
                color: #94a3b8;
                font-size: 13px;
                margin: 0;
            ">
                Silakan login untuk mengakses dashboard keuangan
            </p>
        </div>

        <form wire:submit="authenticate">
            {{ $this->form }}

            <div style="margin-top: 16px;">
                <x-filament::button
                    type="submit"
                    size="lg"
                    style="width: 100%;"
                >
                    Sign in
                </x-filament::button>
            </div>
        </form>

        <div style="
            text-align:center;
            margin-top: 18px;
            font-size: 12px;
            color: #6b7280;
        ">
            © {{ date('Y') }} Keuangan UMKM
        </div>

        @if(session('login_error'))
            <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
            <script>
            document.addEventListener('DOMContentLoaded', function () {
                Swal.fire({
                    icon: 'error',
                    title: 'Login Gagal',
                    text: '{{ session('login_error') }}',
                    background: '#0f172a',
                    color: '#ffffff',
                    confirmButtonColor: '#10b981',
                    confirmButtonText: 'OK'
                });
            });
            </script>
        @endif
    </div>
</div>
