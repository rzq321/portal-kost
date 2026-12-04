<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">

    <!-- SEO: Primary title -->
    <title>@yield('title', 'The Tjakra Mulawarman - Portal Booking Rumah Kost Nyaman')</title>

    <!-- SEO: Meta description -->
    <meta name="description" content="@yield('metaDescription', 'Tempat kost nyaman dan strategis di Semarang. Fasilitas lengkap, harga terjangkau, dan booking online mudah. Cari kamar kost Anda sekarang!')">

    <!-- SEO: Meta keywords -->
    <meta name="keywords" content="@yield('metaKeywords', 'kost, kost murah, kost semarang, kost putra, kost putri, kost campur, sewa kamar, booking kost, properti kos')">

    <!-- SEO: Robots -->
    <meta name="robots" content="index, follow, max-snippet:-1, max-image-preview:large, max-video-preview:-1">

    <!-- SEO: Canonical URL -->
    <link rel="canonical" href="@yield('canonicalUrl', url()->current())">

    <!-- SEO: Open Graph / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="The Tjakra Mulawarman">
    <meta property="og:title" content="@yield('ogTitle', 'The Tjakra Mulawarman')">
    <meta property="og:description" content="@yield('ogDescription', '')">
    <meta property="og:url" content="@yield('ogUrl', url()->current())">
    <meta property="og:image" content="@yield('ogImage', asset('images/og-default.jpg'))">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:locale" content="id_ID">

    <!-- Twitter Cards -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="@yield('twitterTitle', 'The Tjakra Mulawarman')">
    <meta name="twitter:description" content="@yield('twitterDescription', '')">
    <meta name="twitter:image" content="@yield('twitterImage', asset('images/og-default.jpg'))">

    <!-- Structured Data: Organization -->
    @yield('jsonLdOrganization', '')
    <!-- Structured Data: LocalBusiness / Lodging -->
    @yield('jsonLdBusiness', '')
    <!-- Structured Data: WebSite -->
    @yield('jsonLdWebsite', '')
    <!-- Structured Data: BreadcrumbList -->
    @yield('jsonLdBreadcrumbs', '')

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <style>
        body {
            font-family: 'Inter', system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        }
        .brand-bg { background-color: #3730a3; }
        .brand-bg-hover:hover { background-color: #312e81; }
        .text-brand { color: #3730a3; }
        .hover-text-brand:hover { color: #3730a3; }
        .bg-brand-light { background-color: #eff6ff; }
        .border-brand { border-color: #3730a3; }
    </style>
</head>
<body class="bg-surface-50 text-text-body min-h-screen flex flex-col antialiased">
    <header class="bg-white border-b border-surface-200 sticky top-0 z-20 soft-shadow">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            <a href="{{ route('portal.index') }}" class="flex items-center gap-2 font-bold text-xl text-brand tracking-tight">
                <span class="text-brand">The Tjakra</span>
                <span class="text-text-muted">Mulawarman</span>
            </a>

            <nav class="hidden md:flex items-center gap-6 text-sm font-medium text-text-muted">
                <a href="{{ route('portal.index') }}" class="hover-text-brand transition-colors">Cari Kost</a>
                @auth
                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="px-3 py-1.5 rounded-lg bg-brand-50 text-brand-700 font-medium hover:bg-brand-100 transition-colors">
                            Panel Admin
                        </a>
                    @else
                        <a href="{{ route('user.bookings.index') }}" class="hover-text-brand transition-colors">
                            Booking Saya
                        </a>
                    @endif
                    <form action="{{ route('logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="text-text-muted hover:text-rose-600 transition-colors">Keluar ({{ auth()->user()->name }})</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="hover-text-brand transition-colors">Masuk</a>
                    <a href="{{ route('register') }}" class="px-4 py-1.5 rounded-lg brand-bg text-white font-semibold hover:bg-brand-700 transition-colors">
                        Daftar
                    </a>
                @endauth
            </nav>

            <div class="md:hidden flex items-center gap-2">
                <button onclick="document.getElementById('mobileMenu').classList.toggle('hidden')" class="text-text-body">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div id="mobileMenu" class="hidden md:hidden bg-white border-b border-surface-200 soft-shadow">
            <div class="px-4 py-3 space-y-2">
                <a href="{{ route('portal.index') }}" class="block px-3 py-2 rounded-lg text-sm font-medium hover:bg-surface-50 hover:text-brand transition-colors">Cari Kost</a>
                @auth
                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="block px-3 py-2 rounded-lg text-sm font-medium text-brand-700 bg-brand-50 hover:bg-brand-100 transition-colors">Panel Admin</a>
                    @else
                        <a href="{{ route('user.bookings.index') }}" class="block px-3 py-2 rounded-lg text-sm font-medium hover:bg-surface-50 hover:text-brand transition-colors">Booking Saya</a>
                    @endif
                    <form action="{{ route('logout') }}" method="POST" class="inline w-full">
                        @csrf
                        <button type="submit" class="w-full text-left px-3 py-2 rounded-lg text-sm font-medium hover:bg-surface-50 hover:text-rose-600 transition-colors">Keluar</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="block px-3 py-2 rounded-lg text-sm font-medium hover:bg-surface-50 hover:text-brand transition-colors">Masuk</a>
                    <a href="{{ route('register') }}" class="block px-3 py-2 rounded-lg text-sm font-semibold text-white bg-brand-600 hover:bg-brand-700 transition-colors">Daftar</a>
                @endauth
            </div>
        </div>
    </header>

    <main class="flex-1">
        @if(session('success'))
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-6">
                <div class="p-4 rounded-lg bg-emerald-50 border border-emerald-100 text-emerald-700 text-sm font-medium flex items-center gap-2 soft-shadow">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    {{ session('success') }}
                </div>
            </div>
        @endif

        @if(session('error'))
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-6">
                <div class="p-4 rounded-lg bg-rose-50 border border-rose-100 text-rose-700 text-sm font-medium flex items-center gap-2 soft-shadow">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                    {{ session('error') }}
                </div>
            </div>
        @endif

        @if($errors->any())
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-6">
                <div class="p-4 rounded-lg bg-rose-50 border border-rose-100 text-rose-700 text-sm font-medium soft-shadow">
                    <p class="font-semibold mb-1">Periksa kembali input Anda:</p>
                    <ul class="list-disc list-inside space-y-0.5">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        @yield('content')
    </main>

    @stack('whatsapp_fab')

    <!-- JSON-LD Structured Data -->
    @yield('jsonLdOrganization')
    @yield('jsonLdWebsite')
    @yield('jsonLdBusiness')
    @yield('jsonLdBreadcrumbs')

    <script>
        function openLightbox(src, caption) {
            const overlay = document.createElement('div');
            overlay.style.position = 'fixed';
            overlay.style.inset = '0';
            overlay.style.zIndex = '1000';
            overlay.style.background = 'rgba(0,0,0,0.9)';
            overlay.style.display = 'flex';
            overlay.style.flexDirection = 'column';
            overlay.style.alignItems = 'center';
            overlay.style.justifyContent = 'center';
            overlay.style.padding = '1rem';
            overlay.style.cursor = 'zoom-out';

            const img = document.createElement('img');
            img.src = src;
            img.style.maxWidth = '90vw';
            img.style.maxHeight = '75vh';
            img.style.objectFit = 'contain';
            img.style.borderRadius = '0.5rem';
            img.style.boxShadow = '0 0 20px rgba(0,0,0,0.5)';

            const cap = document.createElement('div');
            cap.textContent = caption || '';
            cap.style.color = '#fff';
            cap.style.marginTop = '0.75rem';
            cap.style.fontSize = '0.875rem';
            cap.style.textAlign = 'center';

            overlay.appendChild(img);
            overlay.appendChild(cap);
            overlay.onclick = () => document.body.removeChild(overlay);
            document.body.appendChild(overlay);
        }
    </script>

    <footer class="bg-white border-t border-surface-200 mt-auto soft-shadow">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 text-center text-xs text-text-muted">
            &copy; {{ date('Y') }} The Tjakra Mulawarman. All rights reserved.
        </div>
    </footer>
</body>
</html>
