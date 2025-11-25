<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-900 text-gray-100 font-inter">
    <div class="admin-layout bg-gray-900 min-h-screen">
        <!-- Navbar -->
        <x-admin.navbar />
        
        <div class="flex">
            <!-- Sidebar -->
            <x-admin.sidebar />
            
            <!-- Main Content -->
            <main class="flex-1 p-6 bg-gray-900 text-gray-100">
                {{ $slot }}
            </main>
        </div>
    </div>
</body>
</html>
    <script src="https://cdn.jsdelivr.net/npm/flowbite@2.5.1/dist/flowbite.min.js"></script>
</body>
</html>