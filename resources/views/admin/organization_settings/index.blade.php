<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div>
                <h2 class="font-bold text-2xl text-gray-800 leading-tight flex items-center gap-2">
                    <svg class="w-6 h-6 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                    </svg>
                    Pengaturan Struktur Organisasi
                </h2>
                <p class="text-sm text-gray-500 mt-1">Ubah gambar bagan struktur organisasi yang ditampilkan di halaman Profil Instansi</p>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ url('/Halprofil') }}" target="_blank" rel="noopener noreferrer"
                   class="inline-flex items-center gap-2 bg-white hover:bg-gray-50 text-gray-700 border border-gray-200 font-semibold py-2.5 px-4 rounded-xl text-sm shadow-sm transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                    </svg>
                    Lihat Halaman Profil
                </a>
                <a href="{{ route('admin.officials.index') }}"
                   class="inline-flex items-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-2.5 px-4 rounded-xl text-sm shadow-sm transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    Kelola Daftar Pejabat
                </a>
            </div>
        </div>
    </x-slot>

    @php
        $orgImageUrl = \App\Support\Media::url($orgStructureImage ?? null) ?? asset('images/strukturOrganisasi.png');
    @endphp

    <div class="py-8">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
            <form action="{{ route('admin.organization_settings.update') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf
                @method('PUT')

                <!-- Gambar Bagan Struktur Organisasi -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="px-6 py-5 border-b border-gray-100 bg-gray-50/70 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div>
                            <h3 class="text-lg font-bold text-gray-800">Gambar Bagan Struktur Organisasi</h3>
                            <p class="text-xs text-gray-500 mt-0.5">Unggah gambar bagan struktur organisasi terbaru untuk menggantikan gambar yang tampil di halaman Profil.</p>
                        </div>
                        <a href="{{ $orgImageUrl }}" target="_blank" rel="noopener noreferrer"
                           class="inline-flex items-center gap-1.5 text-xs font-semibold text-teal-700 bg-teal-50 hover:bg-teal-100 border border-teal-200 px-3 py-1.5 rounded-lg transition w-max">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"/>
                            </svg>
                            Lihat Ukuran Penuh
                        </a>
                    </div>

                    <div class="p-6 space-y-5">
                        <div class="bg-gray-50 border border-gray-200 rounded-2xl p-4">
                            <div class="w-full h-72 sm:h-96 bg-white rounded-xl overflow-hidden flex items-center justify-center border border-gray-100">
                                <img id="org-structure-preview"
                                     src="{{ $orgImageUrl }}"
                                     alt="Bagan Struktur Organisasi"
                                     class="max-w-full max-h-full object-contain">
                            </div>
                            <p class="text-xs text-gray-500 mt-2.5 text-center">
                                {{ ! empty($orgStructureImage) ? 'Menggunakan gambar struktur organisasi kustom yang diunggah admin' : 'Menggunakan gambar struktur organisasi bawaan sistem' }}
                            </p>
                        </div>

                        <div>
                            <label for="org_structure_image" class="block text-sm font-semibold text-gray-700 mb-1.5">
                                Unggah Gambar Struktur Organisasi Baru
                            </label>
                            <input type="file" name="org_structure_image" id="org_structure_image" accept="image/jpeg,image/png,image/webp"
                                   class="block w-full text-sm text-gray-600 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-semibold file:bg-teal-50 file:text-teal-700 hover:file:bg-teal-100 border border-gray-200 rounded-xl cursor-pointer">
                            <p class="text-xs text-gray-400 mt-1.5">Disarankan resolusi tinggi (landscape) agar tulisan bagan terbaca jelas. Format: JPG, PNG, atau WEBP (Maks. 8 MB).</p>
                            @error('org_structure_image')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        @if(! empty($orgStructureImage))
                            <label class="inline-flex items-center gap-2 text-sm text-red-600 cursor-pointer select-none">
                                <input type="checkbox" name="remove_org_structure_image" value="1" class="rounded border-gray-300 text-red-600 focus:ring-red-500">
                                <span>Hapus gambar kustom dan kembalikan ke gambar struktur bawaan</span>
                            </label>
                        @endif
                    </div>
                </div>

                <!-- Tombol Simpan -->
                <div class="flex items-center justify-end gap-3">
                    <a href="{{ route('dashboard') }}" class="bg-white hover:bg-gray-50 text-gray-700 border border-gray-200 font-semibold py-2.5 px-5 rounded-xl text-sm transition">
                        Kembali
                    </a>
                    <button type="submit" class="inline-flex items-center gap-2 bg-teal-600 hover:bg-teal-700 text-white font-bold py-2.5 px-6 rounded-xl text-sm shadow-sm transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        Simpan Gambar
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const input = document.getElementById('org_structure_image');
            const preview = document.getElementById('org-structure-preview');
            if (!input || !preview) return;
            input.addEventListener('change', (event) => {
                const file = event.target.files?.[0];
                if (!file) return;
                preview.src = URL.createObjectURL(file);
            });
        });
    </script>
</x-app-layout>
