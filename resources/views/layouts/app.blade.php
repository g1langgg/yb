<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'HOGWARTS // 2026')</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel+Decorative:wght@400;700;900&family=EB+Garamond:ital,wght@0,400..800;1,400..800&family=Pinyon+Script&display=swap" rel="stylesheet">

    <!-- Styles -->
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <style>
            /* Fallback CSS if Vite is not running - Inline critical styles just in case */
            body { background: #111; color: #fff; font-family: sans-serif; display: flex; align-items: center; justify-content: center; height: 100vh; margin: 0; }
            .fallback-msg { text-align: center; border: 2px solid red; padding: 20px; }
        </style>
    @endif
</head>
<body class="antialiased">
    <div class="site-atmosphere"></div>
    
    <header class="site-header">
        <div class="logo-area">
            <span class="logo-class">XII PPLG 2</span>
            <span class="logo-sep">|</span>
            <span class="logo-inst">HOGWARTS</span>
        </div>
        <nav class="main-nav">
            <a href="#main-hall" class="nav-link">ARCHIVE</a>
            <a href="#graduates" class="nav-link">STUDENTS</a>
            <a href="#library" class="nav-link">LIBRARY</a>
            <a href="#" class="nav-link">DORMITORIES</a>
        </nav>
    </header>

    <main>
        @yield('content')
    </main>

    <footer class="site-footer">
        <h2 class="footer-logo">MISCHIEF MANAGED</h2>
        <div class="footer-content">
            <p>&copy; 2026 MINISTRY OF MAGIC. OFFICIALLY SANCTIONED.</p>
            <p style="color: var(--gold); margin-top: 1rem; letter-spacing: 5px; font-family: var(--font-head);">UNBREAKABLE // VOW // MAGIC</p>
        </div>
    </footer>
    <script>
        // Magical Sparkle Cursor
        document.addEventListener('mousemove', function(e) {
            if (Math.random() > 0.1) return; // Only spawn sometimes
            const spark = document.createElement('div');
            spark.className = 'cursor-spark';
            spark.style.left = e.pageX + 'px';
            spark.style.top = e.pageY + 'px';
            spark.style.setProperty('--x', (Math.random() - 0.5) * 100 + 'px');
            spark.style.setProperty('--y', (Math.random() - 0.5) * 100 + 'px');
            document.body.appendChild(spark);
            setTimeout(() => spark.remove(), 1000);
        });
    </script>
</body>
</html>
