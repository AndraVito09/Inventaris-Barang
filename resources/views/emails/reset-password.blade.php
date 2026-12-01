@php
    $logoPath = public_path('images/logo-email.png');
    $logoSrc  = file_exists($logoPath) ? $message->embed($logoPath) : null;
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="color-scheme" content="light">
    <meta name="supported-color-schemes" content="light">
    <title>Reset Password - Inventaris Barang</title>
</head>
<body style="margin:0; padding:0; background-color:#eef3fb; font-family:'Segoe UI', Helvetica, Arial, sans-serif; color:#0b2447;">

    <div style="display:none; max-height:0; overflow:hidden; opacity:0; color:#eef3fb;">
        Link untuk membuat password baru akun admin Inventaris Barang. Berlaku {{ $menit }} menit.
    </div>

    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color:#eef3fb;">
        <tr>
            <td align="center" style="padding:32px 16px;">

                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0"
                       style="max-width:560px; background-color:#ffffff; border:1px solid #d5deee; border-radius:14px; overflow:hidden;">

                    <tr>
                        <td style="background-color:#0a1930; padding:22px 28px; border-bottom:4px solid #f1b53d;">
                            <table role="presentation" cellpadding="0" cellspacing="0" border="0">
                                <tr>
                                    @if ($logoSrc)
                                        <td valign="middle" style="padding-right:14px;">
                                            <img src="{{ $logoSrc }}" alt="Logo" width="44" height="50"
                                                 style="display:block; width:44px; height:auto; border:0;">
                                        </td>
                                    @endif
                                    <td valign="middle">
                                        <div style="font-size:20px; font-weight:800; letter-spacing:-0.01em; color:#e7eefb; line-height:1.2;">
                                            InventarisBarang
                                        </div>
                                        <div style="font-size:12px; color:#9fb2d3; margin-top:2px;">
                                            Sistem Informasi Inventaris
                                        </div>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <tr>
                        <td style="padding:32px 28px 8px 28px;">
                            <h1 style="margin:0 0 16px 0; font-size:22px; line-height:1.3; font-weight:800; color:#0b2447;">
                                Atur ulang password Anda
                            </h1>

                            <p style="margin:0 0 14px 0; font-size:15px; line-height:1.6; color:#0b2447;">
                                Halo, <strong>{{ $nama }}</strong>!
                            </p>

                            <p style="margin:0 0 24px 0; font-size:15px; line-height:1.6; color:#4a6087;">
                                Kami menerima permintaan untuk mengatur ulang password akun admin Anda.
                                Klik tombol di bawah untuk membuat password baru.
                            </p>

                            <table role="presentation" cellpadding="0" cellspacing="0" border="0" style="margin:0 0 24px 0;">
                                <tr>
                                    <td align="center" bgcolor="#f1b53d" style="border-radius:10px;">
                                        <a href="{{ $url }}" target="_blank"
                                           style="display:inline-block; padding:13px 28px; font-size:15px; font-weight:800; color:#1a1405; text-decoration:none; border-radius:10px; background-color:#f1b53d;">
                                            Atur Ulang Password
                                        </a>
                                    </td>
                                </tr>
                            </table>

                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0"
                                   style="margin:0 0 24px 0; background-color:#eef3fb; border-radius:10px;">
                                <tr>
                                    <td style="padding:12px 16px; font-size:13px; line-height:1.5; color:#4a6087;">
                                        Link ini berlaku selama <strong style="color:#0b2447;">{{ $menit }} menit</strong>
                                        dan hanya bisa dipakai satu kali.
                                    </td>
                                </tr>
                            </table>

                            <p style="margin:0 0 20px 0; font-size:14px; line-height:1.6; color:#4a6087;">
                                Jika Anda tidak merasa meminta reset password, abaikan email ini.
                                Password Anda tidak akan berubah.
                            </p>

                            <hr style="border:0; border-top:1px solid #d5deee; margin:0 0 16px 0;">

                            <p style="margin:0 0 6px 0; font-size:12px; line-height:1.5; color:#4a6087;">
                                Jika tombol tidak berfungsi, salin dan tempel link berikut ke browser Anda:
                            </p>
                            <p style="margin:0 0 24px 0; font-size:12px; line-height:1.5; word-break:break-all;">
                                <a href="{{ $url }}" target="_blank" style="color:#1d4fa8;">{{ $url }}</a>
                            </p>
                        </td>
                    </tr>

                    <tr>
                        <td style="background-color:#f6f8fd; padding:16px 28px; border-top:1px solid #d5deee; font-size:12px; line-height:1.5; color:#4a6087; text-align:center;">
                            &copy;2026 smkn4padalarang | Lab PPLG PK<br>
                            Email ini dikirim otomatis, mohon tidak membalas.
                        </td>
                    </tr>

                </table>

            </td>
        </tr>
    </table>

</body>
</html>
