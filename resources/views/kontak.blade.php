<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/kontak.css') }}">
    <title>Kontak - Nandita Meddina</title>
</head>
<body>
    <div class="card">
        <h1>Kontak Saya</h1>
        <p>Jangan ragu untuk menghubungi saya melalui salah satu kontak di bawah ini:</p>
        
        <div class="kontak-data">
            <h2>Informasi Kontak</h2>
            
            <div class="kontak-item">
                <strong>📧 Email:</strong>
                <span><a href="mailto:{{ $data['email'] }}">{{ $data['email'] }}</a></span>
            </div>
            
            <div class="kontak-item">
                <strong>📱 Telepon:</strong>
                <span><a href="tel:{{ $data['telepon'] }}">{{ $data['telepon'] }}</a></span>
            </div>
            
            <div class="kontak-item">
                <strong>🐙 GitHub:</strong>
                <span><a href="https://github.com/namdnta" target="_blank">github.com/namdnta</a></span>
            </div>
        </div>

        <button><a href="{{ route('homepage') }}">Kembali ke Homepage</a></button>
    </div>
</body>
</html>