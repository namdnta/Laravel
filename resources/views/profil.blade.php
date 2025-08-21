<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Profil Pengguna</h1>
    <p>Selamat datang di halaman profil pengguna, ini sedikit tentang saya:</p>
    <ul>
        <li>Nama: {{ $data['nama'] }}</li>
        <li>Kelas: {{ $data['kelas'] }}</li>
        <li>Sekolah: {{ $data['sekolah'] }}</li>
        <li>Alamat: {{ $data['alamat'] }}</li>
    </ul>

    <button><a href="/">Homepage</a></button>
</body>
</html>