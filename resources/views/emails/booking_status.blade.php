<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Status Booking Anda</title>
</head>
<body style="margin:0; padding:0; background:#f8f9fc; font-family: Arial, sans-serif;">

<table width="100%" cellpadding="0" cellspacing="0" style="background:#f8f9fc; padding: 40px 16px;">
    <tr>
        <td align="center">
            <table width="560" cellpadding="0" cellspacing="0" style="max-width:560px; width:100%;">

                {{-- HEADER --}}
                <tr>
                    <td style="background:#0d0f1a; border-radius: 14px 14px 0 0; padding: 28px 36px;">
                        <table width="100%" cellpadding="0" cellspacing="0">
                            <tr>
                                <td>
                                    <span style="font-size:18px; font-weight:bold; color:#ffffff;">
                                        💻 Palaka <span style="color:#60a5fa;">Rental</span>
                                    </span>
                                    <div style="font-size:10px; color:rgba(255,255,255,0.4); margin-top:3px; letter-spacing:0.1em; text-transform:uppercase;">
                                        Print · Service · Rental Komputer
                                    </div>
                                </td>
                                <td align="right">
                                    @if($status == 'selesai')
                                        <span style="background:#dcfce7; color:#15803d; padding:5px 14px; border-radius:100px; font-size:11px; font-weight:bold;">
                                            ● Disetujui
                                        </span>
                                    @else
                                        <span style="background:#fee2e2; color:#dc2626; padding:5px 14px; border-radius:100px; font-size:11px; font-weight:bold;">
                                            ● Ditolak
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>

                {{-- BODY --}}
                <tr>
                    <td style="background:#ffffff; padding: 36px 36px 28px; border-left:1px solid #e5e7f0; border-right:1px solid #e5e7f0;">

                        <p style="font-size:15px; color:#1e2130; margin:0 0 6px;">
                            Halo, <strong>{{ $booking->name }}</strong> 👋
                        </p>

                        @if($status == 'selesai')
                            <p style="font-size:14px; color:#6b7280; line-height:1.7; margin:0 0 24px;">
                                Kabar baik! Booking Anda telah <strong style="color:#15803d;">disetujui</strong> oleh tim kami.
                                Invoice PDF terlampir dalam email ini sebagai bukti pembayaran Anda.
                            </p>
                        @else
                            <p style="font-size:14px; color:#6b7280; line-height:1.7; margin:0 0 24px;">
                                Mohon maaf, booking Anda <strong style="color:#dc2626;">tidak dapat diproses</strong> saat ini.
                                Silakan hubungi kami untuk informasi lebih lanjut.
                            </p>
                        @endif

                        {{-- DETAIL BOX --}}
                        <table width="100%" cellpadding="0" cellspacing="0"
                               style="background:#f8f9fc; border:1px solid #e5e7f0; border-radius:10px; margin-bottom:24px;">
                            <tr>
                                <td style="padding: 6px 0 0; text-align:center;">
                                    <span style="font-size:10px; font-weight:bold; letter-spacing:0.1em; text-transform:uppercase; color:#9ca3af;">
                                        Detail Booking
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <td style="padding: 12px 20px 16px;">
                                    <table width="100%" cellpadding="0" cellspacing="0">
                                        <tr>
                                            <td style="padding: 6px 0; border-bottom:1px solid #e5e7f0;">
                                                <span style="font-size:12px; color:#9ca3af;">Layanan</span>
                                            </td>
                                            <td align="right" style="padding: 6px 0; border-bottom:1px solid #e5e7f0;">
                                                <span style="font-size:13px; font-weight:bold; color:#1e2130;">{{ $booking->service }}</span>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="padding: 6px 0; border-bottom:1px solid #e5e7f0;">
                                                <span style="font-size:12px; color:#9ca3af;">Metode Bayar</span>
                                            </td>
                                            <td align="right" style="padding: 6px 0; border-bottom:1px solid #e5e7f0;">
                                                <span style="font-size:13px; color:#1e2130;">{{ $booking->payment_method }}</span>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="padding: 10px 0 0;">
                                                <span style="font-size:12px; color:#9ca3af;">Total</span>
                                            </td>
                                            <td align="right" style="padding: 10px 0 0;">
                                                <span style="font-size:16px; font-weight:bold; color:#1a56e8;">
                                                    Rp {{ number_format($booking->price, 0, ',', '.') }}
                                                </span>
                                            </td>
                                        </tr>
                                    </table>
                                </td>
                            </tr>
                        </table>

                        @if($status == 'selesai')
                            <p style="font-size:12px; color:#9ca3af; margin:0;">
                                📎 Invoice PDF terlampir. Simpan sebagai bukti pembayaran resmi Anda.
                            </p>
                        @else
                            <p style="font-size:12px; color:#9ca3af; margin:0;">
                                📞 Butuh bantuan? Hubungi kami langsung melalui WhatsApp atau kunjungi toko kami.
                            </p>
                        @endif

                    </td>
                </tr>

                {{-- FOOTER --}}
                <tr>
                    <td style="background:#f8f9fc; border:1px solid #e5e7f0; border-top:none; border-radius:0 0 14px 14px; padding: 20px 36px; text-align:center;">
                        <p style="font-size:11px; color:#9ca3af; margin:0; line-height:1.7;">
                            📍 Jl. Palakali No.71, RT.04/RW.05, Kukusan, Kecamatan Beji, Kota Depok, Jawa Barat 16425<br>
                            Email ini dikirim otomatis, mohon tidak membalas email ini.<br>
                            <strong style="color:#1a56e8;">Palaka Rental</strong> — Terima kasih telah mempercayai kami 🙏
                        </p>
                    </td>
                </tr>

            </table>
        </td>
    </tr>
</table>

</body>
</html>