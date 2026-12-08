<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div>
                <h2 class="font-bold text-2xl text-gray-800 leading-tight flex items-center gap-2">
                    <svg class="w-6 h-6 text-amber-500" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                    </svg>
                    Hasil Rating Masyarakat
                </h2>
                <p class="text-sm text-gray-500 mt-1">Rekapitulasi penilaian dan masukan pengunjung website Dispora Jawa Timur</p>
            </div>
            <a href="{{ route('admin.ratings.print', request()->query()) }}" target="_blank" rel="noopener noreferrer"
               class="inline-flex items-center gap-2 bg-teal-600 hover:bg-teal-700 text-white font-semibold py-2.5 px-4 rounded-xl text-sm shadow-sm transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                </svg>
                Cetak Laporan
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <!-- Ringkasan Statistik -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                <!-- Rata-rata & Total -->
                <div class="lg:col-span-5 grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 flex flex-col justify-between">
                        <span class="text-xs font-bold uppercase tracking-wider text-gray-400">Rata-Rata Rating</span>
                        <div class="mt-3 flex items-baseline gap-2">
                            <span class="text-4xl font-black text-amber-500">{{ number_format($summary['average'], 2) }}</span>
                            <span class="text-sm font-semibold text-gray-400">/ 5.00</span>
                        </div>
                        <div class="mt-3 flex items-center gap-1 text-amber-400 text-lg">
                            @for($star = 1; $star <= 5; $star++)
                                <span class="{{ $star <= round($summary['average']) ? 'text-amber-400' : 'text-gray-200' }}">★</span>
                            @endfor
                        </div>
                    </div>

                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 flex flex-col justify-between">
                        <span class="text-xs font-bold uppercase tracking-wider text-gray-400">Total Penilaian</span>
                        <div class="mt-3">
                            <span class="text-4xl font-black text-teal-600">{{ number_format($summary['total']) }}</span>
                            <p class="text-xs text-gray-500 mt-2">
                                <span class="font-semibold text-gray-700">{{ number_format($summary['with_comment']) }}</span> disertai komentar
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Distribusi Bintang -->
                <div class="lg:col-span-7 bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                    <h3 class="text-xs font-bold uppercase tracking-wider text-gray-400 mb-4">Distribusi Penilaian</h3>
                    <div class="space-y-2.5">
                        @foreach($summary['distribution'] as $star => $info)
                            <div class="flex items-center gap-3 text-sm">
                                <div class="w-16 flex items-center gap-1 font-bold text-gray-700 shrink-0">
                                    <span>{{ $star }}</span>
                                    <span class="text-amber-400">★</span>
                                </div>
                                <div class="flex-1 h-2.5 bg-gray-100 rounded-full overflow-hidden">
                                    <div class="h-full bg-gradient-to-r from-amber-400 to-amber-500 rounded-full transition-all duration-300"
                                         style="width: {{ $info['percent'] }}%"></div>
                                </div>
                                <div class="w-24 text-right text-xs font-semibold text-gray-600 shrink-0">
                                    {{ $info['count'] }} ({{ $info['percent'] }}%)
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Filter Bar -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
                <form method="GET" action="{{ route('admin.ratings.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-4 items-end">
                    <div class="lg:col-span-2">
                        <label for="rating" class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-1.5">Bintang</label>
                        <select name="rating" id="rating" class="w-full rounded-xl border-gray-200 text-sm focus:border-teal-500 focus:ring-teal-500">
                            <option value="">Semua Rating</option>
                            @for($star = 5; $star >= 1; $star--)
                                <option value="{{ $star }}" @selected($filters['rating'] === $star)>{{ $star }} Bintang</option>
                            @endfor
                        </select>
                    </div>

                    <div class="lg:col-span-2">
                        <label for="start_date" class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-1.5">Dari Tanggal</label>
                        <input type="date" name="start_date" id="start_date" value="{{ $filters['start_date'] }}"
                               class="w-full rounded-xl border-gray-200 text-sm focus:border-teal-500 focus:ring-teal-500">
                    </div>

                    <div class="lg:col-span-2">
                        <label for="end_date" class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-1.5">Sampai Tanggal</label>
                        <input type="date" name="end_date" id="end_date" value="{{ $filters['end_date'] }}"
                               class="w-full rounded-xl border-gray-200 text-sm focus:border-teal-500 focus:ring-teal-500">
                    </div>

                    <div class="lg:col-span-4">
                        <label for="search" class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-1.5">Cari Komentar / Halaman</label>
                        <input type="text" name="search" id="search" value="{{ $filters['search'] }}"
                               placeholder="Kata kunci komentar atau URL..."
                               class="w-full rounded-xl border-gray-200 text-sm focus:border-teal-500 focus:ring-teal-500">
                    </div>

                    <div class="lg:col-span-2 flex items-center gap-2">
                        <button type="submit" class="flex-1 bg-teal-600 hover:bg-teal-700 text-white font-semibold py-2.5 px-4 rounded-xl text-sm transition">
                            Filter
                        </button>
                        @if($filters['rating'] || $filters['start_date'] || $filters['end_date'] || $filters['search'])
                            <a href="{{ route('admin.ratings.index') }}" class="bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold py-2.5 px-3 rounded-xl text-sm transition" title="Reset Filter">
                                Reset
                            </a>
                        @endif
                    </div>
                </form>
            </div>

            <!-- Tabel Data Rating -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50/80">
                            <tr>
                                <th class="px-6 py-3.5 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">No</th>
                                <th class="px-6 py-3.5 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Tanggal</th>
                                <th class="px-6 py-3.5 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Rating</th>
                                <th class="px-6 py-3.5 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Komentar / Masukan</th>
                                <th class="px-6 py-3.5 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Halaman</th>
                                <th class="px-6 py-3.5 text-center text-xs font-bold text-gray-500 uppercase tracking-wider">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 bg-white">
                            @forelse($ratings as $index => $item)
                                <tr class="hover:bg-gray-50/70 transition">
                                    <td class="px-6 py-4 text-sm text-gray-500 whitespace-nowrap">
                                        {{ $ratings->firstItem() + $index }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-semibold text-gray-800">{{ $item->created_at?->translatedFormat('d M Y') }}</div>
                                        <div class="text-xs text-gray-400">{{ $item->created_at?->format('H:i') }} WIB</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold {{ $item->rating >= 4 ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : ($item->rating === 3 ? 'bg-amber-50 text-amber-700 border border-amber-200' : 'bg-red-50 text-red-700 border border-red-200') }}">
                                            <span>{{ $item->rating }}/5</span>
                                            <span class="text-amber-400 tracking-tighter">
                                                @for($s = 1; $s <= 5; $s++)
                                                    {{ $s <= $item->rating ? '★' : '☆' }}
                                                @endfor
                                            </span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        @if($item->comment)
                                            <p class="text-sm text-gray-700 max-w-md whitespace-pre-line leading-relaxed">{{ $item->comment }}</p>
                                        @else
                                            <span class="text-xs text-gray-400 italic">Tidak ada komentar</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4">
                                        @if($item->page_url)
                                            <a href="{{ $item->page_url }}" target="_blank" rel="noopener noreferrer"
                                               class="text-xs text-teal-600 hover:underline block truncate max-w-[200px]" title="{{ $item->page_url }}">
                                                {{ $item->page_url }}
                                            </a>
                                        @else
                                            <span class="text-xs text-gray-400">-</span>
                                        @endif
                                        @if($item->ip_address)
                                            <span class="text-[11px] text-gray-400 block mt-0.5">IP: {{ $item->ip_address }}</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 text-center whitespace-nowrap">
                                        <form id="delete-rating-{{ $item->id }}" action="{{ route('admin.ratings.destroy', $item) }}" method="POST" class="inline-block">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button" onclick="confirmDelete('delete-rating-{{ $item->id }}')"
                                                    class="p-1.5 text-red-600 hover:text-red-800 hover:bg-red-50 rounded-lg transition" title="Hapus">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                                </svg>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-14 text-center text-gray-400">
                                        <svg class="w-12 h-12 mx-auto mb-3 opacity-30" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/>
                                        </svg>
                                        <p class="font-medium">Belum ada data rating masyarakat yang ditemukan.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($ratings->hasPages())
                    <div class="px-6 py-4 border-t border-gray-100">
                        {{ $ratings->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
