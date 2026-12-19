@php
    $expiresMinutes = config('auth.verification.expire', 60);
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Verifikasi Alamat Email Anda - HITSBAH Transport</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            background-color: #f8fafc;
            color: #1e293b;
            line-height: 1.6;
            -webkit-text-size-adjust: 100%;
        }
        table {
            border-collapse: collapse;
            mso-table-lspace: 0;
            mso-table-rspace: 0;
        }
        img {
            border: 0;
            line-height: 100%;
            outline: none;
            text-decoration: none;
        }
        a {
            color: #dc2626;
            text-decoration: none;
            font-weight: 700;
        }
        .wrapper {
            width: 100%;
            background-color: #f8fafc;
            padding: 24px 0;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            background-color: #ffffff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 10px 25px -5px rgba(15, 23, 42, 0.08);
        }
        .header {
            background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%);
            padding: 32px 24px;
            text-align: center;
        }
        .header h1 {
            margin: 0;
            color: #ffffff;
            font-size: 24px;
            font-weight: 800;
            letter-spacing: -0.02em;
        }
        .header p {
            margin: 6px 0 0;
            color: #fecaca;
            font-size: 14px;
            font-weight: 600;
        }
        .content {
            padding: 32px 24px;
            text-align: center;
        }
        .content h2 {
            margin: 0 0 16px;
            color: #0f172a;
            font-size: 20px;
            font-weight: 800;
        }
        .content p {
            margin: 0 0 24px;
            color: #475569;
            font-size: 15px;
        }
        .cta {
            margin: 24px 0;
        }
        .cta-btn {
            display: inline-block;
            background: #dc2626;
            color: #ffffff !important;
            font-size: 15px;
            font-weight: 800;
            letter-spacing: 0.05em;
            padding: 14px 32px;
            border-radius: 10px;
            text-decoration: none;
            border: none;
            cursor: pointer;
            box-shadow: 0 8px 18px -8px rgba(220, 38, 38, 0.6);
        }
        .cta-btn:hover {
            background: #b91c1c;
        }
        .divider {
            margin: 32px 0;
            border: none;
            border-top: 1px solid #e2e8f0;
        }
        .fallback {
            background-color: #f1f5f9;
            border-radius: 10px;
            padding: 16px 20px;
            margin: 24px 0;
            word-break: break-all;
            font-size: 13px;
            color: #64748b;
            border: 1px dashed #cbd5e1;
        }
        .fallback-label {
            display: block;
            margin-bottom: 6px;
            font-weight: 700;
            color: #dc2626;
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }
        .security {
            margin-top: 24px;
            font-size: 14px;
            color: #64748b;
        }
        .security p {
            margin: 6px 0;
        }
        .footer {
            padding: 24px;
            background-color: #f8fafc;
            border-top: 1px solid #e2e8f0;
            text-align: center;
        }
        .footer p {
            margin: 0;
            font-size: 13px;
            color: #94a3b8;
        }
        @media (max-width: 480px) {
            .container {
                border-radius: 0;
            }
            .header {
                padding: 24px 16px;
            }
            .content {
                padding: 24px 16px;
            }
            .footer {
                padding: 20px 16px;
            }
            .cta-btn {
                width: 100%;
                display: block;
                box-sizing: border-box;
            }
        }
    </style>
</head>
<body>
    <table class="wrapper" width="100%" cellpadding="0" cellspacing="0" role="presentation">
        <tr>
            <td align="center">
                <table class="container" width="600" cellpadding="0" cellspacing="0" role="presentation">
                    <!-- Header -->
                    <tr>
                        <td class="header">
                            <h1>HITSBAH Transport</h1>
                            <p>Aksesoris &amp; Pemasangan</p>
                        </td>
                    </tr>

                    <!-- Content -->
                    <tr>
                        <td class="content">
                            <h2>Halo, {{ $user->nama }}!</h2>
                            <p>Terima kasih telah mendaftar akun di HITSBAH Transport. Sebelum memulai belanja aksesoris dan booking pemasangan, silakan verifikasi alamat email Anda.</p>

                            <div class="cta">
                                <a href="{{ $verificationUrl }}" class="cta-btn">Verifikasi Email Saya</a>
                            </div>

                            <hr class="divider">

                            <div class="fallback">
                                <span class="fallback-label">Tautan cadangan</span>
                                <span>{{ $verificationUrl }}</span>
                            </div>

                            <div class="security">
                                <p>Tautan verifikasi ini berlaku selama <strong>{{ $expiresMinutes }} menit</strong>.</p>
                                <p>Jika Anda tidak merasa membuat akun di HITSBAH Transport, abaikan email ini dan jangan membuka tautan di atas.</p>
                            </div>
                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td class="footer">
                            <p>© {{ date('Y') }} HITSBAH Transport. Hak cipta dilindungi.</p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
