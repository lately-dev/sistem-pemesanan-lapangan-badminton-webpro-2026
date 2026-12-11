<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'BookBadmin')</title>
    @vite([
        'resources/css/app.css',
        'resources/js/app.js'
    ])
    @stack('styles')
</head>
<body>
    @yield('navbar')
  
    @yield('content')

    <footer>
        <!--<hr class="m-0">-->
        <div class="px-5 py-4">
            <div>
                <p class="m-0">&copy; 2025 BookBadmin <span class="text-body-tertiary">- Sistem Reservasi Lapangan Badminton</span></p>
                <p class="text-body-tertiary m-0">Untuk memenuhi mata kuliah Pemrograman Web</p>
            </div>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>