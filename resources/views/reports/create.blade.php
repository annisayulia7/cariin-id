@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto px-4 py-8" x-data="{
    step: 1,
    type: '{{ $defaultType }}',
    category: 'KTM & Kartu',
    isOtherCategory: false,
    customCategory: '',
    previewUrl: null,
    fileChosen(event) {
        const file = event.target.files[0];
        if (file) this.previewUrl = URL.createObjectURL(file);
    },
    nextStep() {
        if (this.step === 2 && this.isOtherCategory && !this.customCategory.trim()) {
            alert('Isi dulu nama kategori lainnya ya!');
            return;
        }
        this.step++;
    }
}">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-burgundy">Formulir Pelaporan Barang</h1>
            <p class="text-sm text-gray-500">Lengkapi 4 langkah cepat untuk melapor ke Pos Satpam PSDKU UDINUS.</p>
        </div>
        <span class="px-3 py-1.5 rounded-full bg-beige/60 text-burgundy text-xs font-mono font-bold">
            Draft ID: #{{ $previewCode }}
        </span>
    </div>

    <!-- Stepper Indicator -->
    <div class="grid grid-cols-4 gap-2 mb-6">
        @foreach([1 => 'Jenis', 2 => 'Kategori', 3 => 'Detail', 4 => 'Bukti Foto'] as $num => $label)
            <div class="p-3 rounded-xl text-center text-xs font-semibold transition"
                 :class="step >= {{ $num }} ? 'bg-burgundy text-white' : 'bg-beige/40 text-burgundy'">
                {{ $num }}. {{ $label }}
            </div>
        @endforeach
    </div>

    @if($errors->any())
        <div class="mb-4 bg-red-100 border border-red-300 text-red-800 px-4 py-3 rounded-xl text-sm">
            <ul class="list-disc pl-5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('reports.store') }}" method="POST" enctype="multipart/form-data" class="bg-white p-6 md:p-8 rounded-3xl shadow-sm border border-gray-100">
        @csrf
        <input type="hidden" name="type" :value="type">
        <input type="hidden" name="category" :value="isOtherCategory ? (customCategory.trim() || 'Lainnya') : category">

        <!-- STEP 1: Jenis Laporan -->
        <div x-show="step === 1">
            <h2 class="text-lg font-bold text-gray-900 mb-4">1. Pilih Jenis Laporan</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <button type="button" @click="type = 'hilang'"
                    :class="type === 'hilang' ? 'border-burgundy bg-beige/40 ring-2 ring-burgundy' : 'border-gray-200'"
                    class="p-5 rounded-2xl border-2 text-left transition">
                    <div class="font-bold text-burgundy text-base">Barang Hilang</div>
                    <p class="text-xs text-gray-600 mt-1">Laporkan barang kamu yang tertinggal atau hilang di area kampus.</p>
                </button>
                <button type="button" @click="type = 'temuan'"
                    :class="type === 'temuan' ? 'border-burgundy bg-beige/40 ring-2 ring-burgundy' : 'border-gray-200'"
                    class="p-5 rounded-2xl border-2 text-left transition">
                    <div class="font-bold text-burgundy text-base">Barang Ditemukan</div>
                    <p class="text-xs text-gray-600 mt-1">Laporkan barang temuan sebelum diserahkan ke Pos Satpam.</p>
                </button>
            </div>
        </div>

        <!-- STEP 2: Kategori -->
        <div x-show="step === 2" x-cloak>
            <h2 class="text-lg font-bold text-gray-900 mb-4">2. Pilih Kategori Barang</h2>
            <div class="grid grid-cols-2 gap-3">
                @foreach(['KTM & Kartu', 'Elektronik', 'Dokumen', 'Kunci Kendaraan'] as $cat)
                    <button type="button" @click="isOtherCategory = false; category = '{{ $cat }}'"
                        :class="!isOtherCategory && category === '{{ $cat }}' ? 'bg-burgundy text-white' : 'bg-beige/40 text-burgundy hover:bg-beige'"
                        class="p-4 rounded-2xl font-semibold text-sm transition text-left">
                        {{ $cat }}
                    </button>
                @endforeach

                <button type="button" @click="isOtherCategory = true; $nextTick(() => $refs.customCatInput.focus())"
                    :class="isOtherCategory ? 'bg-burgundy text-white' : 'bg-beige/40 text-burgundy hover:bg-beige'"
                    class="col-span-2 p-4 rounded-2xl font-semibold text-sm transition text-left">
                    + Lainnya (Tulis Kategori Sendiri)
                </button>
            </div>

            <!-- Input Kategori Custom -->
            <div x-show="isOtherCategory" x-cloak class="mt-4">
                <label class="block text-xs font-semibold text-gray-700 mb-1">Tulis Kategori Barang *</label>
                <input type="text" x-ref="customCatInput" x-model="customCategory"
                    placeholder="Contoh: Jaket, Tumbler, Payung, Kacamata..."
                    class="w-full px-4 py-2.5 rounded-xl bg-beige/20 border border-burgundy/40 focus:outline-none focus:border-burgundy text-sm">
            </div>
        </div>

        <!-- STEP 3: Info Detail & Lokasi -->
        <div x-show="step === 3" x-cloak class="space-y-4">
            <h2 class="text-lg font-bold text-gray-900 mb-2">3. Informasi Detail & Lokasi</h2>
            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-1">Nama Barang *</label>
                <input type="text" name="item_name" required value="{{ old('item_name') }}" placeholder="Contoh: KTM UDINUS a.n. Rizky Pratama"
                    class="w-full px-4 py-2.5 rounded-xl bg-beige/20 border border-beige focus:outline-none focus:border-burgundy text-sm">
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Area / Gedung *</label>
                    <input type="text" name="location" required value="{{ old('location') }}" placeholder="Contoh: Gedung A / Kantin / Lab 2"
                        class="w-full px-4 py-2.5 rounded-xl bg-beige/20 border border-beige focus:outline-none focus:border-burgundy text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Tanggal Kejadian *</label>
                    <input type="date" name="incident_date" required value="{{ old('incident_date', date('Y-m-d')) }}"
                        class="w-full px-4 py-2.5 rounded-xl bg-beige/20 border border-beige focus:outline-none focus:border-burgundy text-sm">
                </div>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Nama Pelapor *</label>
                    <input type="text" name="reporter_name" required value="{{ old('reporter_name', auth()->user()->name) }}"
                        class="w-full px-4 py-2.5 rounded-xl bg-beige/20 border border-beige focus:outline-none focus:border-burgundy text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">NIM (Opsional)</label>
                    <input type="text" name="reporter_nim" value="{{ old('reporter_nim', auth()->user()->nim) }}" placeholder="Contoh: A12.2023.06784"
                        class="w-full px-4 py-2.5 rounded-xl bg-beige/20 border border-beige focus:outline-none focus:border-burgundy text-sm">
                </div>
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-1">Deskripsi & Ciri Khusus *</label>
                <textarea name="description" rows="3" required placeholder="Sebutkan warna, stiker, atau ciri khusus..."
                    class="w-full px-4 py-2.5 rounded-xl bg-beige/20 border border-beige focus:outline-none focus:border-burgundy text-sm">{{ old('description') }}</textarea>
            </div>
        </div>

        <!-- STEP 4: Upload Bukti Foto -->
        <div x-show="step === 4" x-cloak>
            <h2 class="text-lg font-bold text-gray-900 mb-4">4. Upload Bukti Foto</h2>
            <label class="block border-2 border-dashed border-burgundy/40 bg-beige/30 rounded-2xl p-8 text-center cursor-pointer hover:bg-beige/50 transition">
                <input type="file" name="photo" accept="image/*" @change="fileChosen" class="hidden">
                <template x-if="!previewUrl">
                    <div>
                        <p class="font-bold text-burgundy">Klik untuk pilih foto barang</p>
                        <p class="text-xs text-gray-500 mt-1">Format JPG/PNG, maksimal 2MB</p>
                    </div>
                </template>
                <template x-if="previewUrl">
                    <img :src="previewUrl" class="max-h-56 mx-auto rounded-xl shadow">
                </template>
            </label>
            <p class="text-xs text-gray-500 mt-3 text-center">
                Status laporan otomatis diset ke <b>Pending</b> dan langsung masuk antrean verifikasi Pos Satpam.
            </p>
        </div>

        <!-- Tombol Navigasi Bawah -->
        <div class="mt-8 pt-4 border-t border-gray-100 flex justify-between">
            <button type="button" x-show="step > 1" @click="step--"
                class="px-5 py-2.5 rounded-xl border border-gray-300 text-sm font-semibold text-gray-600 hover:bg-gray-50">
                ← Kembali
            </button>
            <div class="ml-auto">
                <button type="button" x-show="step < 4" @click="nextStep()"
                    class="px-6 py-2.5 rounded-xl bg-burgundy text-white text-sm font-semibold hover:opacity-90">
                    Lanjutkan →
                </button>
                <button type="submit" x-show="step === 4" x-cloak
                    class="px-6 py-2.5 rounded-xl bg-burgundy text-white text-sm font-bold hover:opacity-90">
                    Kirim Laporan
                </button>
            </div>
        </div>
    </form>
</div>
@endsection