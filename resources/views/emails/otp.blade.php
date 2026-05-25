<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kode Verifikasi Reset Password - SIMANTEN BBPMP</title>
    <style>
        /* Reset styles */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333333;
            background-color: #f5f5f5;
            padding: 20px;
        }
        
        .email-container {
            max-width: 600px;
            margin: 0 auto;
            background-color: #ffffff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }
        
        /* Header */
        .email-header {
            background: linear-gradient(135deg, #395dffff 0%, #065dffff 100%);
            padding: 30px 20px;
            text-align: center;
            color: white;
        }
        
        .logo {
            font-size: 24px;
            font-weight: bold;
            margin-bottom: 10px;
            letter-spacing: 1px;
        }
        
        .email-title {
            font-size: 20px;
            font-weight: 600;
            margin-top: 10px;
        }
        
        /* Content */
        .email-content {
            padding: 40px 30px;
        }
        
        .greeting {
            font-size: 18px;
            margin-bottom: 20px;
            color: #444444;
        }
        
        .otp-container {
            background-color: #f8f9fa;
            border-radius: 10px;
            padding: 25px;
            margin: 30px 0;
            text-align: center;
            border: 1px solid #e9ecef;
        }
        
        .otp-label {
            display: block;
            color: #666666;
            font-size: 16px;
            margin-bottom: 15px;
        }
        
        .otp-code {
            font-size: 32px;
            font-weight: bold;
            letter-spacing: 6px;
            color: #2d3748;
            background: white;
            padding: 15px 30px;
            border-radius: 8px;
            display: inline-block;
            border: 2px dashed #e2e8f0;
            font-family: 'Courier New', monospace;
        }
        
        .info-box {
            background-color: #fff3cd;
            border: 1px solid #ffeaa7;
            border-radius: 8px;
            padding: 20px;
            margin: 25px 0;
        }
        
        .info-title {
            color: #856404;
            font-weight: 600;
            margin-bottom: 8px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .info-title i {
            font-size: 18px;
        }
        
        .info-text {
            color: #856404;
            font-size: 14px;
            line-height: 1.5;
        }
        
        .expiry-notice {
            background-color: #f8f9fa;
            border-left: 4px solid #dc3545;
            padding: 15px;
            margin: 20px 0;
            border-radius: 0 6px 6px 0;
        }
        
        .expiry-text {
            color: #dc3545;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        /* Warning */
        .warning-box {
            background-color: #fef2f2;
            border: 1px solid #fecaca;
            border-radius: 8px;
            padding: 20px;
            margin-top: 30px;
            text-align: center;
        }
        
        .warning-text {
            color: #dc2626;
            font-weight: 600;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            margin-bottom: 10px;
        }
        
        .warning-subtext {
            color: #7f1d1d;
            font-size: 14px;
        }
        
        /* Footer */
        .email-footer {
            background-color: #f8f9fa;
            padding: 25px 30px;
            text-align: center;
            border-top: 1px solid #e9ecef;
        }
        
        .footer-text {
            color: #6c757d;
            font-size: 14px;
            margin-bottom: 15px;
        }
        
        .signature {
            color: #495057;
            font-weight: 600;
            margin-top: 20px;
        }
        
        .contact-info {
            color: #6c757d;
            font-size: 13px;
            margin-top: 15px;
            line-height: 1.5;
        }
        
        /* Responsive */
        @media (max-width: 480px) {
            .email-content {
                padding: 25px 20px;
            }
            
            .otp-code {
                font-size: 28px;
                letter-spacing: 4px;
                padding: 12px 20px;
            }
            
            .email-header {
                padding: 20px 15px;
            }
        }
    </style>
</head>
<body>
    <div class="email-container">
        <!-- Header -->
        <div class="email-header">
            <div class="logo">🔒 SIMANTEN BBPMP</div>
            <div class="email-title">Reset Password Verification</div>
        </div>
        
        <!-- Content -->
        <div class="email-content">
            <p class="greeting">Halo,</p>
            
            <p>Anda telah meminta untuk mereset password akun SIMANTEN BBPMP Anda. Untuk melanjutkan proses reset password, silakan gunakan kode verifikasi berikut:</p>
            
            <div class="otp-container">
                <span class="otp-label">Kode Verifikasi OTP Anda:</span>
                <div class="otp-code">{{ $otp }}</div>
            </div>
            
            <div class="expiry-notice">
                <div class="expiry-text">
                    ⏰ Kode ini berlaku selama <strong>5 menit</strong>
                </div>
                <p style="color: #666; font-size: 14px; margin-top: 8px;">
                    Setelah waktu tersebut, kode akan kadaluarsa dan Anda perlu meminta kode baru.
                </p>
            </div>
            
            <div class="info-box">
                <div class="info-title">
                    ℹ️ Informasi Penting
                </div>
                <p class="info-text">
                    Kode ini hanya digunakan untuk proses reset password. Pastikan Anda tidak meminta kode OTP ini dari orang lain.
                </p>
            </div>
            
            <div class="warning-box">
                <div class="warning-text">
                    ⚠️ PERINGATAN KEAMANAN
                </div>
                <p class="warning-subtext">
                    JANGAN PERNAH membagikan kode OTP ini kepada siapa pun, termasuk pihak yang mengaku dari tim IT atau support. 
                    SIMANTEN BBPMP tidak akan pernah meminta kode OTP Anda melalui telepon, email, atau pesan lainnya.
                </p>
            </div>
        </div>
        
        <!-- Footer -->
        <div class="email-footer">
            <p class="footer-text">
                Jika Anda tidak merasa melakukan permintaan reset password, abaikan email ini atau hubungi administrator sistem.
            </p>
            
            <p class="signature">Terima kasih,<br><strong>Tim SIMANTEN BBPMP</strong></p>
            
            <div class="contact-info">
                Email ini dikirim secara otomatis. Mohon tidak membalas email ini.<br>
                Untuk bantuan lebih lanjut, silakan hubungi administrator sistem.
            </div>
        </div>
    </div>
</body>
</html>