<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Pengelola — cariin.id</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        tailwind.config = {
            theme: { extend: { colors: { burgundy: '#59171b', beige: '#fed7b8' } } }
        }
    </script>
</head>
<body class="bg-gray-100 text-gray-800 flex min-h-screen">

    <!-- Sidebar Burgundy -->
    <aside class="w-64 bg-burgundy text-white p-6 hidden md:flex flex-col justify-between">
        <div>
            <h1 class="text-2xl font-bold tracking-tight">cariin.id</h1>
            <p class="text-xs text-beige/80 mb-8">Admin & Satpam PSDKU Kediri</p>
            <nav class="space-y-2 text-sm">
                <a href="{{ route('admin.dashboard') }}" class="block px-4 py-2.5 rounded-xl bg-white/15 font-semibold">Dashboard Ringkasan</a>
                <a href="{{ route('home') }}" class="block px-4 py-2.5 rounded-xl hover:bg-white/10 text-white/80">Lihat Beranda Feed</a>
                <a href="{{ route('reports.create') }}" class="block px-4 py-2.5 rounded-xl hover:bg-white/10 text-white/80">+ Input Laporan Baru</a>
            </nav>
        </div>
        <div class="text-xs text-beige/70 border-t border-white/10 pt-4">
            Pos Keamanan PSDKU UDINUS Kediri
        </div>
    </aside>

    <!-- Main Workspace -->
    <main class="flex-1 p-6 md:p-8 overflow-x-auto">
        <!-- Top Action Header -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
            <div>
                <span class="px-2.5 py-1 rounded-full bg-beige text-burgundy text-xs font-bold">Admin / Satpam</span>
                <h2 class="text-2xl font-bold text-gray-900 mt-1">Dashboard Pengelola & Keamanan</h2>
            </div>
            <a href="{{ route('admin.export.pdf') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-burgundy text-white text-sm font-semibold hover:opacity-90 shadow">
                📄 Export Rekap PDF
            </a>
        </div>

        @if(session('success'))
            <div class="mb-4 bg-green-100 border border-green-300 text-green-800 px-4 py-3 rounded-xl text-sm">
                {{ session('success') }}
            </div>
        @endif

        <!-- Metric Cards -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
            <div class="bg-beige/50 border border-beige p-5 rounded-2xl">
                <p class="text-xs font-semibold text-burgundy uppercase">Total Laporan</p>
                <p class="text-3xl font-bold text-burgundy mt-1">{{ $stats['total'] }}</p>
            </div>
            <div class="bg-white p-5 rounded-2xl shadow-sm">
                <p class="text-xs font-semibold text-gray-500 uppercase">Barang Hilang</p>
                <p class="text-3xl font-bold text-red-600 mt-1">{{ $stats['hilang'] }}</p>
            </div>
            <div class="bg-white p-5 rounded-2xl shadow-sm">
                <p class="text-xs font-semibold text-gray-500 uppercase">Barang Ditemukan</p>
                <p class="text-3xl font-bold text-blue-600 mt-1">{{ $stats['temuan'] }}</p>
            </div>
            <div class="bg-white p-5 rounded-2xl shadow-sm">
                <p class="text-xs font-semibold text-gray-500 uppercase">Selesai Diklaim</p>
                <p class="text-3xl font-bold text-green-600 mt-1">{{ $stats['selesai'] }}</p>
            </div>
        </div>

        <!-- Grafik Chart.js -->
        <div class="bg-white p-6 rounded-2xl shadow-sm mb-6">
            <h3 class="font-bold text-gray-800 mb-4">Tren Laporan Bulanan</h3>
            <div class="h-64">
                <canvas id="trendChart"></canvas>
            </div>
        </div>

        <!-- Quick Status Update Table -->
        <div class="bg-white rounded-2xl shadow-sm overflow-hidden">
            <div class="p-5 border-b border-gray-100">
                <h3 class="font-bold text-gray-800">Daftar Laporan Terkini & Validasi Pos Keamanan</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-gray-50 text-gray-500 text-xs uppercase">
                        <tr>
                            <th class="px-5 py-3">ID Laporan</th>
                            <th class="px-5 py-3">Foto</th>
                            <th class="px-5 py-3">Barang & Kategori</th>
                            <th class="px-5 py-3">Pelapor</th>
                            <th class="px-5 py-3">Quick Status Update</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($reports as $row)
                            <tr class="hover:bg-gray-50">
                                <td class="px-5 py-4 font-mono font-bold text-burgundy">#{{ $row->report_code }}</td>
                                <td class="px-5 py-4">
                                    @if($row->photo_path)
                                        <img src="{{ asset('storage/' . $row->photo_path) }}" class="w-12 h-12 rounded-lg object-cover">
                                    @else
                                        <span class="text-xs text-gray-400">-</span>
                                    @endif
                                </td>
                                <td class="px-5 py-4">
                                    <div class="font-semibold text-gray-900">{{ $row->item_name }}</div>
                                    <span class="text-xs px-2 py-0.5 rounded bg-beige/60 text-burgundy">{{ $row->category }}</span>
                                    <span class="text-xs text-gray-400 ml-1">({{ ucfirst($row->type) }})</span>
                                </td>
                                <td class="px-5 py-4">
                                    <div class="font-medium">{{ $row->reporter_name }}</div>
                                    <div class="text-xs text-gray-400">{{ $row->reporter_nim ?? '-' }}</div>
                                </td>
                                <td class="px-5 py-4">
                                    <form action="{{ route('admin.reports.status', $row->id) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <select name="status" onchange="this.form.submit()"
                                            class="px-3 py-1.5 rounded-lg text-xs font-bold border cursor-pointer
                                            {{ $row->status === 'Pending' ? 'bg-amber-50 text-amber-800 border-amber-300' : '' }}
                                            {{ $row->status === 'Diproses' ? 'bg-blue-50 text-blue-800 border-blue-300' : '' }}
                                            {{ $row->status === 'Selesai' ? 'bg-green-50 text-green-800 border-green-300' : '' }}">
                                            <option value="Pending" {{ $row->status === 'Pending' ? 'selected' : '' }}>Pending</option>
                                            <option value="Diproses" {{ $row->status === 'Diproses' ? 'selected' : '' }}>Diproses</option>
                                            <option value="Selesai" {{ $row->status === 'Selesai' ? 'selected' : '' }}>Selesai</option>
                                        </select>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <script>
        const ctx = document.getElementById('trendChart');
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: @json($months),
                datasets: [
                    { label: 'Hilang', data: @json($hilangData), backgroundColor: '#59171b', borderRadius: 6 },
                    { label: 'Temuan', data: @json($temuanData), backgroundColor: '#fed7b8', borderRadius: 6 },
                    { label: 'Selesai', data: @json($selesaiData), backgroundColor: '#16a34a', borderRadius: 6 }
                ]
            },
            options: { responsive: true, maintainAspectRatio: false }
        });
    </script>
</body>
</html>