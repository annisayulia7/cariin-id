@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
    <!-- Hero Section dengan Background Gambar -->
    <div class="relative overflow-hidden rounded-3xl bg-cover bg-center p-8 md:p-12 text-white shadow-sm"
         style="background-image: url('{{ asset('images/hero-kampus.jpg') }}');">
        <!-- Overlay gelap tipis biar teks putih tetap kebaca jelas -->
        <div class="absolute inset-0 bg-black/50"></div>

        <!-- Konten di atas gambar -->
        <div class="relative z-10">
            <span class="inline-block px-3 py-1 rounded-full bg-white/20 text-xs font-medium mb-4">
                PSDKU UDINUS KEDIRI • LOST & FOUND RESMI
            </span>
            <h1 class="text-3xl md:text-4xl font-bold max-w-2xl leading-tight">
                Kehilangan Barang di Kampus? Langsung Laporin ke Cariin.id
            </h1>
            <p class="mt-3 text-white/90 max-w-xl text-sm">
                Layanan pencarian dan pelaporan barang hilang & temuan resmi mahasiswa serta sivitas akademika PSDKU UDINUS Kediri.
            </p>

            <!-- Search Bar -->
            <form action="{{ route('home') }}" method="GET" class="mt-6 bg-white p-2 rounded-2xl shadow-md flex flex-col md:flex-row gap-2 text-gray-800">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari kata kunci: Dompet, KTM, Laptop, Kunci..."
                    class="flex-1 px-4 py-2.5 rounded-xl border border-gray-200 text-sm focus:outline-none focus:border-burgundy">
                <input type="date" name="date" value="{{ request('date') }}"
                    class="px-4 py-2.5 rounded-xl border border-gray-200 text-sm focus:outline-none focus:border-burgundy">
                <button type="submit" class="px-6 py-2.5 bg-burgundy text-white font-semibold rounded-xl text-sm hover:opacity-90">
                    Cari Sekarang
                </button>
            </form>

            <!-- Quick Category Pills -->
            <div class="mt-5 flex flex-wrap gap-3">
                @foreach(['Semua', 'KTM & Kartu', 'Elektronik', 'Dokumen', 'Kunci Kendaraan'] as $cat)
                    <a href="{{ route('home', ['category' => $cat]) }}"
                       class="px-6 py-2.5 rounded-full text-xs font-semibold transition {{ request('category', 'Semua') === $cat ? 'bg-burgundy text-white' : 'bg-white/85 text-burgundy hover:bg-white' }}">
                        {{ $cat }}
                    </a>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Statistik Singkat -->
    <div class="grid grid-cols-3 gap-4 my-6">
        <div class="bg-white p-4 rounded-2xl border border-gray-100 shadow-sm">
            <p class="text-2xl font-bold text-burgundy">{{ $stats['total'] }}</p>
            <p class="text-xs text-gray-500">Total Laporan Masuk</p>
        </div>
        <div class="bg-white p-4 rounded-2xl border border-gray-100 shadow-sm">
            <p class="text-2xl font-bold text-green-600">{{ $stats['selesai'] }}</p>
            <p class="text-xs text-gray-500">Berhasil Dikembalikan</p>
        </div>
        <div class="bg-white p-4 rounded-2xl border border-gray-100 shadow-sm">
            <p class="text-2xl font-bold text-blue-600">{{ $stats['diproses'] }}</p>
            <p class="text-xs text-gray-500">Sedang Diproses Satpam</p>
        </div>
    </div>

    <!-- Item Feed Grid -->
    <h2 class="text-xl font-bold text-burgundy mb-4">Feed Barang Temuan & Kehilangan</h2>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($reports as $item)
            <div class="bg-white rounded-2xl overflow-hidden border border-gray-100 shadow-sm hover:shadow-md transition flex flex-col">
                <div class="relative h-48 bg-beige/30">
                    @if($item->photo_path)
                        <img src="{{ asset('storage/' . $item->photo_path) }}" alt="{{ $item->item_name }}" class="w-full h-full object-cover">
                    @else
                        <div class="w-full h-full flex items-center justify-center text-burgundy/40 text-sm">Tanpa Foto</div>
                    @endif

                    <!-- Status Badge -->
                    @php
                        $badgeColor = match($item->status) {
                            'Pending'  => 'bg-amber-100 text-amber-800',
                            'Diproses' => 'bg-blue-100 text-blue-800',
                            'Selesai'  => 'bg-green-100 text-green-800',
                        };
                    @endphp
                    <span class="absolute top-3 left-3 px-3 py-1 rounded-full text-xs font-bold {{ $badgeColor }}">
                        {{ $item->status }}
                    </span>
                    <span class="absolute bottom-3 left-3 px-2.5 py-1 rounded-md text-[11px] font-semibold bg-burgundy text-white">
                        {{ $item->category }}
                    </span>
                </div>

                <div class="p-4 flex-1 flex flex-col justify-between">
                    <div>
                        <div class="flex justify-between text-xs text-gray-400 mb-1">
                            <span>{{ $item->incident_date }}</span>
                            <span class="uppercase font-semibold {{ $item->type === 'hilang' ? 'text-red-600' : 'text-emerald-600' }}">
                                {{ $item->type }}
                            </span>
                        </div>
                        <h3 class="font-bold text-gray-900 text-base">{{ $item->item_name }}</h3>
                        <p class="text-xs text-gray-500 mt-1">📍 {{ $item->location }} {{ $item->location_detail ? '• ' . $item->location_detail : '' }}</p>
                        <p class="text-xs text-gray-600 mt-2 line-clamp-2">{{ $item->description }}</p>
                    </div>
                    <div class="mt-4 pt-3 border-t border-gray-100 flex items-center justify-between text-xs">
                        <span class="text-gray-500">Pelapor: <b>{{ $item->reporter_name }}</b></span>
                        <span class="font-mono text-burgundy font-semibold">#{{ $item->report_code }}</span>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full text-center py-12 bg-white rounded-2xl border border-dashed border-gray-300 text-gray-500">
                Belum ada laporan barang. Yuk coba buat laporan pertama!
            </div>
        @endforelse
    </div>
</div>
@endsection