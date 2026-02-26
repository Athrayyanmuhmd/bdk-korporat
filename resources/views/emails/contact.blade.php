<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: Arial, sans-serif; background: #f4f4f4; margin: 0; padding: 0; }
        .container { max-width: 600px; margin: 30px auto; background: #fff; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .header { background: #B22222; padding: 30px; text-align: center; }
        .header h1 { color: #fff; margin: 0; font-size: 24px; }
        .body { padding: 30px; }
        .body p { color: #555; line-height: 1.7; }
        .field { margin-bottom: 20px; }
        .field label { font-weight: bold; color: #333; display: block; margin-bottom: 5px; }
        .field span { color: #555; background: #f9f9f9; display: block; padding: 10px; border-radius: 5px; border-left: 3px solid #B22222; }
        .footer { background: #222; padding: 20px; text-align: center; }
        .footer p { color: #aaa; margin: 0; font-size: 13px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>📬 Pesan Baru dari Website</h1>
        </div>
        <div class="body">
            <p>Halo, Anda mendapatkan pesan baru melalui form kontak website <strong>Budaak Korporaat</strong>.</p>
            <div class="field">
                <label>Nama</label>
                <span>{{ $data['name'] }}</span>
            </div>
            <div class="field">
                <label>Email</label>
                <span>{{ $data['email'] }}</span>
            </div>
            <div class="field">
                <label>Subjek</label>
                <span>{{ $data['subject'] }}</span>
            </div>
            <div class="field">
                <label>Pesan</label>
                <span>{{ $data['message'] }}</span>
            </div>
        </div>
        <div class="footer">
            <p>&copy; {{ date('Y') }} Budaak Korporaat — Banda Aceh, Indonesia</p>
        </div>
    </div>
</body>
</html>
