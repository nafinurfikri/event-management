<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran Ditolak</title>
</head>
<body style="margin:0;padding:0;background:#f1f5f9;font-family:Inter,Arial,sans-serif;color:#0f172a;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="padding:24px 16px;">
        <tr>
            <td align="center">
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:600px;background:#ffffff;border:1px solid #e2e8f0;border-radius:12px;overflow:hidden;">
                    <tr>
                        <td style="padding:24px 24px 16px;background:#fef2f2;border-bottom:1px solid #fecaca;">
                            <p style="margin:0 0 8px;font-size:12px;font-weight:600;letter-spacing:.08em;text-transform:uppercase;color:#b91c1c;">Pembayaran Ditolak</p>
                            <h1 style="margin:0;font-size:24px;line-height:32px;color:#0f172a;">Verifikasi Pembayaran Belum Berhasil</h1>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:24px;">
                            <p style="margin:0 0 16px;font-size:14px;line-height:22px;color:#334155;">Halo {{ $registration->name }},</p>
                            <p style="margin:0 0 20px;font-size:14px;line-height:22px;color:#334155;">
                                Mohon maaf, bukti pembayaran Anda untuk <strong>{{ $event->title }}</strong> belum dapat kami verifikasi.
                            </p>

                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="margin:0 0 20px;border:1px solid #e2e8f0;border-radius:8px;background:#f8fafc;">
                                <tr><td style="padding:12px 16px;font-size:12px;color:#64748b;">Acara</td><td style="padding:12px 16px;font-size:14px;font-weight:600;color:#0f172a;">{{ $event->title }}</td></tr>
                                <tr><td style="padding:12px 16px;border-top:1px solid #e2e8f0;font-size:12px;color:#64748b;">Tanggal</td><td style="padding:12px 16px;border-top:1px solid #e2e8f0;font-size:14px;color:#0f172a;">{{ $event->event_date?->format('d M Y, H:i') }} WIB</td></tr>
                                <tr><td style="padding:12px 16px;border-top:1px solid #e2e8f0;font-size:12px;color:#64748b;">Lokasi</td><td style="padding:12px 16px;border-top:1px solid #e2e8f0;font-size:14px;color:#0f172a;">{{ $event->location }}</td></tr>
                            </table>

                            @if (filled($registration->rejection_reason))
                                <div style="margin:0 0 20px;padding:14px 16px;border:1px solid #fecaca;border-radius:8px;background:#fef2f2;">
                                    <p style="margin:0 0 6px;font-size:12px;font-weight:600;color:#991b1b;">Alasan Penolakan</p>
                                    <p style="margin:0;font-size:14px;line-height:22px;color:#7f1d1d;">{{ $registration->rejection_reason }}</p>
                                </div>
                            @endif

                            <p style="margin:0 0 12px;font-size:14px;line-height:22px;color:#334155;">
                                Anda dapat melakukan pendaftaran ulang menggunakan email yang sama melalui tautan registrasi acara, dengan melampirkan bukti pembayaran yang valid.
                            </p>
                            <p style="margin:0;font-size:13px;line-height:20px;color:#64748b;">Jika Anda merasa ini adalah kesalahan, silakan hubungi penyelenggara acara.</p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
