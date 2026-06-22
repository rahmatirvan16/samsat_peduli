<!DOCTYPE html>
<html>
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"></head>
<body style="font-family: sans-serif; max-width: 600px; margin: 0 auto; padding: 20px;">
    <div style="background: #f8f9fa; border-radius: 12px; padding: 24px; border: 1px solid #e5e7eb;">
        <h2 style="margin: 0 0 16px; color: #1f2937;">Donasi Baru Diterima</h2>
        <p style="color: #4b5563; margin-bottom: 16px;">Ada donasi baru yang perlu dikonfirmasi:</p>

        <div style="background: white; border-radius: 8px; padding: 16px; margin-bottom: 16px;">
            <p><strong>CSR:</strong> {{ $donasi->csrUser->name }} ({{ $donasi->perusahaan->nama_perusahaan }})</p>
            <p><strong>WP:</strong> {{ $donasi->wajibPajak->nama_lengkap }}</p>
            <p><strong>Nominal Donasi:</strong> Rp {{ number_format($donasi->nominal_donasi, 0, ',', '.') }}</p>
            <p><strong>Tanggal:</strong> {{ $donasi->created_at->format('d/m/Y H:i') }}</p>
        </div>

        <a href="{{ url('/bpka/donasi') }}" style="display: inline-block; background: #1f2937; color: white; padding: 12px 24px; border-radius: 8px; text-decoration: none;">Konfirmasi Donasi</a>

        <p style="color: #9ca3af; font-size: 12px; margin-top: 24px;">Email ini dikirim otomatis oleh Sistem Samsat Aceh Besar Peduli.</p>
    </div>
</body>
</html>
