<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    {{-- SEO --}}
    <title>@yield('title', 'BeritaNasional - Berita Terkini Indonesia')</title>
    <meta name="description" content="@yield('meta_description', 'BeritaNasional - Portal berita terkini, terpercaya dan independen. Dapatkan informasi nasional, internasional, politik, ekonomi, olahraga dan teknologi.')">
    <meta name="keywords" content="@yield('meta_keywords', 'berita nasional, berita terkini, berita hari ini, indonesia, politik, ekonomi, olahraga')">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="{{ url()->current() }}">

    {{-- Open Graph --}}
    <meta property="og:type" content="@yield('og_type', 'website')">
    <meta property="og:title" content="@yield('og_title', 'BeritaNasional - Berita Terkini Indonesia')">
    <meta property="og:description" content="@yield('og_description', 'Portal berita terkini, terpercaya dan independen.')">
    <meta property="og:image" content="@yield('og_image', asset('images/og-default.jpg'))">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:site_name" content="BeritaNasional">

    {{-- Favicon --}}
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/favicon.svg') }}">
    <link rel="shortcut icon" href="{{ asset('images/favicon.svg') }}">

    {{-- Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;800&family=Source+Sans+3:wght@400;500;600;700&display=swap" rel="stylesheet">

    {{-- Tailwind CSS CDN --}}
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        heading: ['"Playfair Display"', 'serif'],
                        body: ['"Source Sans 3"', 'sans-serif'],
                    },
                    colors: {
                        primary: { DEFAULT: '#1d4ed8', light: '#3b82f6', dark: '#1e3a8a', 50: '#eff6ff' },
                        accent: '#ef4444',
                    }
                }
            }
        }
    </script>

    <style>
        body { font-family: 'Source Sans 3', sans-serif; }
        h1,h2,h3,h4 { font-family: 'Playfair Display', serif; }
        .breaking-ticker { animation: ticker 25s linear infinite; }
        @keyframes ticker { 0% { transform: translateX(100%); } 100% { transform: translateX(-100%); } }
        .article-card:hover .article-thumb { transform: scale(1.05); }
        .article-thumb { transition: transform 0.4s ease; }
        .line-clamp-2 { display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
        .line-clamp-3 { display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden; }
    </style>

    @stack('styles')
</head>
<body class="bg-gray-50 text-gray-800">

{{-- Breaking News Bar --}}
@if(isset($breakingNews) && $breakingNews->isNotEmpty())
<div class="bg-accent text-white py-2 overflow-hidden">
    <div class="container mx-auto px-4 flex items-center gap-3">
        <span class="bg-white text-accent font-bold text-xs px-2 py-1 rounded flex-shrink-0">BREAKING</span>
        <div class="overflow-hidden flex-1">
            <div class="breaking-ticker whitespace-nowrap text-sm font-medium">
                @foreach($breakingNews as $bn)
                    <a href="{{ route('article.show', $bn->slug) }}" class="hover:underline mr-16">
                        {{ $bn->title }}
                    </a>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endif

{{-- Header --}}
<header class="bg-white border-b border-gray-200 sticky top-0 z-40 shadow-sm">
    <div class="container mx-auto px-4">
        <div class="flex items-center justify-between py-3">
            {{-- Logo --}}
            <a href="{{ route('home') }}" class="flex items-center gap-2 group">
                <div class="w-10 h-10 bg-primary rounded-lg flex items-center justify-center shadow">
                    <span class="text-white font-bold text-lg font-heading">BN</span>
                </div>
                <div>
                    <span class="text-xl font-bold font-heading text-primary">Berita</span><span class="text-xl font-bold font-heading text-accent">Nasional</span>
                    <div class="text-xs text-gray-400 leading-none">Terpercaya & Independen</div>
                </div>
            </a>

            {{-- Search Bar --}}
            <form action="{{ route('search') }}" method="GET" class="hidden md:flex flex-1 max-w-md mx-8">
                <div class="relative w-full">
                    <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari berita..."
                        class="w-full border border-gray-300 rounded-full pl-4 pr-12 py-2 text-sm focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/20">
                    <button type="submit" class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-500 hover:text-primary">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </button>
                </div>
            </form>

            {{-- Date + Login Admin + Mobile Search --}}
            <div class="flex items-center gap-3">
                <span class="hidden md:block text-xs text-gray-400">{{ \Carbon\Carbon::now()->locale('id')->isoFormat('dddd, D MMMM YYYY') }}</span>
                <a href="{{ route('admin.login') }}"
                   class="hidden md:inline-flex items-center gap-1.5 bg-primary hover:bg-blue-700 text-white text-xs font-semibold px-3 py-1.5 rounded-full transition shadow-sm">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/>
                    </svg>
                    Admin Panel
                </a>
                <button id="mobileSearchBtn" class="md:hidden p-2 text-gray-600 hover:text-primary">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                </button>
            </div>
        </div>

        {{-- Nav Categories --}}
        <nav class="border-t border-gray-100 pb-1 overflow-x-auto">
            <ul class="flex items-center gap-1 text-sm font-medium whitespace-nowrap py-1">
                <li>
                    <a href="{{ route('home') }}"
                        class="px-3 py-1.5 rounded {{ request()->routeIs('home') ? 'bg-primary text-white' : 'text-gray-700 hover:bg-primary/10 hover:text-primary' }} transition">
                        Beranda
                    </a>
                </li>
                @foreach($categories ?? [] as $cat)
                <li>
                    <a href="{{ route('category.show', $cat->slug) }}"
                        class="px-3 py-1.5 rounded {{ request()->is('kategori/'.$cat->slug) ? 'bg-primary text-white' : 'text-gray-700 hover:bg-primary/10 hover:text-primary' }} transition">
                        {{ $cat->name }}
                    </a>
                </li>
                @endforeach
            </ul>
        </nav>
    </div>

    {{-- Mobile Search --}}
    <div id="mobileSearch" class="hidden px-4 pb-3 md:hidden">
        <form action="{{ route('search') }}" method="GET">
            <div class="relative">
                <input type="text" name="q" placeholder="Cari berita..."
                    class="w-full border border-gray-300 rounded-full pl-4 pr-10 py-2 text-sm focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/20">
                <button type="submit" class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-500">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                </button>
            </div>
        </form>
    </div>
</header>

{{-- Main Content --}}
<main>
    @yield('content')
</main>

{{-- Footer --}}
<footer class="bg-gray-900 text-gray-300 mt-12">
    <div class="container mx-auto px-4 py-10">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
            <div class="md:col-span-1">
                <div class="flex items-center gap-2 mb-3">
                    <div class="w-8 h-8 bg-primary rounded flex items-center justify-center">
                        <span class="text-white font-bold text-sm font-heading">BN</span>
                    </div>
                    <span class="text-white font-bold font-heading text-lg">Berita<span class="text-red-400">Nasional</span></span>
                </div>
                <p class="text-sm text-gray-400 leading-relaxed">Portal berita terpercaya dan independen. Menyajikan informasi akurat dan berimbang untuk masyarakat Indonesia.</p>
            </div>

            <div>
                <h4 class="text-white font-bold mb-3 text-sm uppercase tracking-wider">Kategori</h4>
                <ul class="space-y-2 text-sm">
                    @foreach($categories ?? [] as $cat)
                    <li><a href="{{ route('category.show', $cat->slug) }}" class="hover:text-white transition">{{ $cat->name }}</a></li>
                    @endforeach
                </ul>
            </div>

            <div>
                <h4 class="text-white font-bold mb-3 text-sm uppercase tracking-wider">Tentang</h4>
                <ul class="space-y-2 text-sm">
                    <li><a href="#" class="hover:text-white transition">Tentang Kami</a></li>
                    <li><a href="#" class="hover:text-white transition">Redaksi</a></li>
                    <li><a href="#" class="hover:text-white transition">Pedoman Media</a></li>
                    <li><a href="#" class="hover:text-white transition">Kontak</a></li>
                    <li><a href="{{ route('admin.login') }}" class="hover:text-white transition">Portal Redaksi</a></li>
                </ul>
            </div>

            <div>
                <h4 class="text-white font-bold mb-3 text-sm uppercase tracking-wider">Ikuti Kami</h4>
                <div class="flex gap-3 mb-4">
                    <a href="#" class="w-8 h-8 bg-blue-600 rounded flex items-center justify-center hover:bg-blue-500 transition text-xs font-bold">f</a>
                    <a href="#" class="w-8 h-8 bg-sky-500 rounded flex items-center justify-center hover:bg-sky-400 transition text-xs font-bold">t</a>
                    <a href="#" class="w-8 h-8 bg-red-600 rounded flex items-center justify-center hover:bg-red-500 transition text-xs font-bold">yt</a>
                    <a href="#" class="w-8 h-8 bg-pink-600 rounded flex items-center justify-center hover:bg-pink-500 transition text-xs font-bold">ig</a>
                </div>
                <p class="text-xs text-gray-500">© {{ date('Y') }} BeritaNasional. Hak cipta dilindungi.</p>
            </div>
        </div>
    </div>
</footer>

<script>
document.getElementById('mobileSearchBtn')?.addEventListener('click', function() {
    document.getElementById('mobileSearch').classList.toggle('hidden');
});
</script>

@stack('scripts')
</body>
</html>
