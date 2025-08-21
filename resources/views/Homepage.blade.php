<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/homepage.css') }}">
    <title>Document</title>
</head>
<body>
    <div class="card">
    <h1>Selamat Datang di Website Saya</h1>
    <p>Ini adalah halaman utama website saya.</p>
    <button><a href="{{ route('profil') }}">Profil</a></button>
    <button><a href="{{ route('kontak') }}">Kontak</a></button>
    </div>
    
</body>
</html>