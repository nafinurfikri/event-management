<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Tiket Anda</title>
</head>
<body style="margin:0;padding:0;background:#f1f5f9;font-family:Inter,Arial,sans-serif;color:#0f172a;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="padding:24px 16px;">
        <tr>
            <td align="center">
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:600px;background:#ffffff;border:1px solid #e2e8f0;border-radius:12px;overflow:hidden;">
                    <tr>
                        <td style="padding:24px 24px 16px;background:#eef2ff;border-bottom:1px solid #e2e8f0;">
                            <p style="margin:0 0 8px;font-size:12px;font-weight:600;letter-spacing:.08em;text-transform:uppercase;color:#4f46e5;">Pembayaran Disetujui</p>
                            <h1 style="margin:0;font-size:24px;line-height:32px;color:#0f172a;">E-Tiket Anda Siap Digunakan</h1>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:24px;">
                            <p style="margin:0 0 16px;font-size:14px;line-height:22px;color:#334155;">Halo {{ $registration->name }},</p>
                            <p style="margin:0 0 20px;font-size:14px;line-height:22px;color:#334155;">
                                Pembayaran Anda untuk <strong>{{ $event->title }}</strong> telah diverifikasi dan disetujui. Tunjukkan QR code di bawah ini kepada petugas saat check-in.
                            </p>

                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="margin:0 0 20px;border:1px solid #e2e8f0;border-radius:8px;background:#f8fafc;">
                                <tr><td style="padding:12px 16px;font-size:12px;color:#64748b;">Acara</td><td style="padding:12px 16px;font-size:14px;font-weight:600;color:#0f172a;">{{ $event->title }}</td></tr>
                                <tr><td style="padding:12px 16px;border-top:1px solid #e2e8f0;font-size:12px;color:#64748b;">Tanggal</td><td style="padding:12px 16px;border-top:1px solid #e2e8f0;font-size:14px;color:#0f172a;">{{ $event->event_date?->format('d M Y, H:i') }} WIB</td></tr>
                                <tr><td style="padding:12px 16px;border-top:1px solid #e2e8f0;font-size:12px;color:#64748b;">Lokasi</td><td style="padding:12px 16px;border-top:1px solid #e2e8f0;font-size:14px;color:#0f172a;">{{ $event->location }}</td></tr>
                                <tr><td style="padding:12px 16px;border-top:1px solid #e2e8f0;font-size:12px;color:#64748b;">Nama Peserta</td><td style="padding:12px 16px;border-top:1px solid #e2e8f0;font-size:14px;color:#0f172a;">{{ $registration->name }}</td></tr>
                                <tr><td style="padding:12px 16px;border-top:1px solid #e2e8f0;font-size:12px;color:#64748b;">Kode Tiket</td><td style="padding:12px 16px;border-top:1px solid #e2e8f0;font-size:15px;font-weight:700;font-family:ui-monospace,monospace;color:#312e81;">{{ $registration->ticket_code }}</td></tr>
                            </table>

                            <div style="text-align:center;margin:24px 0;">
                                <p style="margin:0 0 12px;font-size:13px;font-weight:600;color:#475569;">QR Code Check-in</p>
                                <img src="{{ $message->embedData($qrCode, 'tiket-qr.png', 'image/png') }}" alt="QR Code Tiket {{ $registration->ticket_code }}" width="220" height="220" style="display:inline-block;border:1px solid #e2e8f0;border-radius:8px;padding:8px;background:#ffffff;">
                                <p style="margin:12px 0 0;font-size:12px;color:#64748b;">Simpan email ini dan tunjukkan QR code saat memasuki venue.</p>
                            </div>

                            <p style="margin:24px 0 0;font-size:13px;line-height:20px;color:#64748b;">Jika Anda memiliki pertanyaan, silakan hubungi penyelenggara acara.</p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
