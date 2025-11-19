<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Pbouts Staycation</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-gray-50">
    <!-- Navigation -->
    <nav class="bg-blue-600 shadow-lg">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex justify-between items-center py-4">
                <div class="flex items-center space-x-3">
                    <i class="fas fa-umbrella-beach text-white text-2xl"></i>
                    <span class="text-white text-xl font-bold">Pbouts Staycation</span>
                </div>
                <div class="space-x-4">
                    <a href="{{ route('staycations.index') }}" 
                       class="text-white hover:text-blue-200 transition duration-300">
                        <i class="fas fa-home mr-1"></i>Semua Staycation
                    </a>
                    <a href="{{ route('staycations.create') }}" 
                       class="bg-white text-blue-600 px-4 py-2 rounded-lg hover:bg-blue-50 transition duration-300">
                        <i class="fas fa-plus mr-1"></i>Tambah Baru
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="min-h-screen py-8">
        <div class="max-w-7xl mx-auto px-4">
            @yield('content')
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white py-8 mt-12">
        <div class="max-w-7xl mx-auto px-4 text-center">
            <p>&copy; 2024 Pbouts Staycation. All rights reserved.</p>
        </div>
    </footer>

    <!-- Success Message Script -->
    @if(session('success'))
    <script>
        setTimeout(() => {
            alert("{{ session('success') }}");
        }, 100);
    </script>
    @endif
</body>
</html>