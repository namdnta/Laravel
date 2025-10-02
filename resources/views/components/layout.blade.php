<!DOCTYPE html>
<html lang="en" class="h-full bg-gray-900">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite(['resources/css/app.css'])
    <title>{{ $judul ?? $title ?? 'Nandita Meddina' }}</title>
</head>
<body class="h-full bg-gray-900">
    <div class="min-h-full">
        <!-- Navbar -->
        <x-navbar />
        
        <!-- Main Content -->
        <main class="py-10 min-h-screen flex items-center justify-center">
<div class="w-full px-4 sm:px-6 lg:px-8">
    {{ $slot }}
</div>

        </main>
    </div>
</body>
</html>