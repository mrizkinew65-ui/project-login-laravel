<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Reset Password Anda</title>
</head>
<body style="font-family: sans-serif; background-color: #f3f4f6; padding: 40px; color: #333;">
    <div style="max-width: 600px; background: white; padding: 30px; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); margin: 0 auto;">
        <h2 style="color: #4f46e5; margin-bottom: 20px;">Halo!</h2>
        <p>Anda menerima email ini karena kami menerima permintaan atur ulang (reset) password untuk akun Anda.</p>
        <p style="margin-top: 25px; margin-bottom: 25px; text-align: center;">
            <a href="{{ $resetLink }}" style="background-color: #4f46e5; color: white; padding: 12px 24px; border-radius: 8px; text-decoration: none; font-weight: bold; display: inline-block;">
                Atur Ulang Password
            </a>
        </p>
        <p>Link reset password ini akan kedaluwarsa dalam beberapa waktu. Jika Anda tidak merasa melakukan permintaan ini, abaikan saja email ini.</p>
        <hr style="border: 0; border-top: 1px solid #e5e7eb; margin: 30px 0;">
        <p style="font-size: 12px; color: #6b7280;">Jika Anda kesulitan mengklik tombol di atas, salin dan tempel URL di bawah ini ke browser Anda:</p>
        <p style="font-size: 12px; color: #4f46e5; word-break: break-all;">{{ $resetLink }}</p>
    </div>
</body>
</html>