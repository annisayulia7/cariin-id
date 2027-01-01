<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>cariin.id — Lost & Found PSDKU UDINUS Kediri</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('images/logo-cariin.jpg') }}">

    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        burgundy: '#59171b',
                        beige: '#fed7b8',
                        offwhite: '#faf8f6'
                    }
                }
            }
        }
    </script>
    <style>
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="bg-offwhite text-gray-800 font-sans antialiased">

    <!-- Navbar -->
    <nav class="bg-white border-b border-gray-200 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            <a href="{{ route('home') }}" class="flex items-center gap-2">
                <img src="{{ asset('images/logo-cariin.jpg') }}" alt="Logo cariin.id" class="w-10 h-10 rounded-lg object-cover">
                <div>
                    <span class="font-bold text-burgundy text-lg block leading-none">cariin.id</span>
                    <span class="text-[10px] text-gray-500 tracking-wider uppercase">PSDKU UDINUS Kediri</span>
                </div>
            </a>

            <div class="hidden md:flex items-center gap-1.5 bg-offwhite p-1.5 rounded-xl border border-gray-200/70 text-sm font-medium">
                <a href="{{ route('home') }}"
                   class="px-4 py-1.5 rounded-lg transition-all duration-200 active:scale-95 {{ request()->routeIs('home') ? 'bg-white text-burgundy font-semibold shadow-sm' : 'text-gray-600 hover:bg-beige/40 hover:text-burgundy' }}">
                    Beranda Feed
                </a>
                <a href="{{ route('reports.create') }}"
                   class="px-4 py-1.5 rounded-lg transition-all duration-200 active:scale-95 {{ request()->routeIs('reports.*') ? 'bg-white text-burgundy font-semibold shadow-sm' : 'text-gray-600 hover:bg-beige/40 hover:text-burgundy' }}">
                    Buat Laporan
                </a>
                @if(auth()->user()?->role === 'admin')
                    <a href="{{ route('admin.dashboard') }}"
                       class="px-4 py-1.5 rounded-lg transition-all duration-200 active:scale-95 {{ request()->routeIs('admin.*') ? 'bg-white text-burgundy font-semibold shadow-sm' : 'text-gray-600 hover:bg-beige/40 hover:text-burgundy' }}">
                        Dashboard Admin
                    </a>
                @endif
            </div>

            <div class="flex items-center gap-2">
                <a href="{{ route('reports.create', ['type' => 'hilang']) }}" class="px-3 py-2 text-xs sm:text-sm font-semibold rounded-lg bg-beige/60 text-burgundy hover:bg-beige transition">
                    + Lapor Kehilangan
                </a>
                <a href="{{ route('reports.create', ['type' => 'temuan']) }}" class="px-3 py-2 text-xs sm:text-sm font-semibold rounded-lg bg-burgundy text-white hover:opacity-90 transition">
                    + Lapor Temuan
                </a>

                @auth
                    <form action="{{ route('logout') }}" method="POST" class="ml-2">
                        @csrf
                        <button type="submit" class="px-3 py-2 text-xs font-semibold text-gray-500 hover:text-burgundy">
                            Keluar ({{ auth()->user()->name }})
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="ml-2 px-3 py-2 text-xs sm:text-sm font-semibold text-burgundy hover:underline">
                        Masuk
                    </a>
                @endauth
            </div>
        </div>
    </nav>

    <!-- Notifikasi Sukses -->
    @if(session('success'))
        <div class="max-w-7xl mx-auto px-4 mt-4">
            <div class="bg-green-100 border border-green-300 text-green-800 px-4 py-3 rounded-xl text-sm">
                {{ session('success') }}
            </div>
        </div>
    @endif

    <main>
        @yield('content')
        {{ $slot ?? '' }}
    </main>

</body>
</html>