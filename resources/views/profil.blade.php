<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/profil.css') }}">
    <title>Profil - {{ $data['nama'] }}</title>
</head>
<body>
    <div class="card">
        <h1>Profil Pengguna</h1>
        <p>Selamat datang di halaman profil pengguna, ini sedikit tentang saya:</p>
        
        <div class="profil-data">
            <h2>Data Diri</h2>
            <div class="profil-item">
                <strong>Nama:</strong>
                <span>{{ $data['nama'] }}</span>
            </div>
            <div class="profil-item">
                <strong>Kelas:</strong>
                <span>{{ $data['kelas'] }}</span>
            </div>
            <div class="profil-item">
                <strong>Sekolah:</strong>
                <span>{{ $data['sekolah'] }}</span>
            </div>
            <div class="profil-item">
                <strong>Alamat:</strong>
                <span>{{ $data['alamat'] }}</span>
            </div>
        </div>

        <button><a href="{{ route('homepage') }}">Kembali ke Homepage</a></button>
    </div>
</body>
</html>