<!DOCTYPE html>
<html>
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"></head>
<body style="font-family: sans-serif; max-width: 600px; margin: 0 auto; padding: 20px;">
    <div style="background: #f8f9fa; border-radius: 12px; padding: 24px; border: 1px solid #e5e7eb;">
        <h2 style="margin: 0 0 16px; color: #1f2937;">Pajak Kendaraan Lunas</h2>
        <p style="color: #4b5563; margin-bottom: 16px;">Pajak kendaraan Anda telah lunas. Notice siap untuk dijemput/diantar.</p>

        <div style="background: white; border-radius: 8px; padding: 16px; margin-bottom: 16px;">
            <p><strong>Kendaraan:</strong> {{ $pajakKendaraan->kendaraan->merek }} {{ $pajakKendaraan->kendaraan->tipe }}</p>
            <p><strong>Nomor Polisi:</strong> {{ $pajakKendaraan->kendaraan->nomor_polisi }}</p>
            <p><strong>Tahun Pajak:</strong> {{ $pajakKendaraan->tahun_pajak }}</p>
            <p><strong>Nominal:</strong> Rp {{ number_format($pajakKendaraan->nominal_total, 0, ',', '.') }}</p>
            <p><strong>Status:</strong> Lunas</p>
        </div>

        <a href="{{ url('/wp/jemput-antar') }}" style="display: inline-block; background: #1f2937; color: white; padding: 12px 24px; border-radius: 8px; text-decoration: none;">Request Jemput/Antar Notice</a>

        <p style="color: #9ca3af; font-size: 12px; margin-top: 24px;">Email ini dikirim otomatis oleh Sistem Samsat Aceh Besar Peduli.</p>
    </div>
</body>
</html>
