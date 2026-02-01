<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    Katalog Koleksi
                </h2>
                <p class="text-sm text-gray-500">Lihat semua koleksi dan status ketersediaannya.</p>
            </div>

            <form method="GET" class="flex flex-col sm:flex-row gap-2">
                <input type="text" name="q" value="{{ $q ?? '' }}"
                       class="w-full sm:w-80 border-gray-300 rounded-xl shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                       placeholder="Cari judul / kode / pengarang...">

                <select name="status"
                        class="border-gray-300 rounded-xl shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    <option value="">Semua Status</option>
                    <option value="tersedia" {{ ($status ?? '') === 'tersedia' ? 'selected' : '' }}>Tersedia</option>
                    <option value="dipinjam" {{ ($status ?? '') === 'dipinjam' ? 'selected' : '' }}>Dipinjam</option>
                </select>

                <div class="flex gap-2">
                    <button type="submit"
                            class="px-4 py-2 bg-indigo-600 text-white rounded-xl text-sm font-semibold hover:bg-indigo-500 transition">
                        Filter
                    </button>
                    <a href="{{ route('anggota.koleksi.index') }}"
                       class="px-4 py-2 bg-gray-100 text-gray-700 rounded-xl text-sm font-semibold hover:bg-gray-200 transition">
                        Reset
                    </a>
                </div>
            </form>
        </div>
    </x-slot>

    <div class="py-6 max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

        {{-- GRID CARD --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
            @forelse($koleksis as $k)
                <a href="{{ route('anggota.koleksi.show', $k) }}"
                   class="group bg-white rounded-2xl border shadow-sm overflow-hidden hover:shadow-md transition">

                    {{-- COVER --}}
                    <div class="relative h-44 bg-gray-50">
                        @if(!empty($k->cover))
                            <img src="{{ asset('storage/cover_koleksi/'.$k->cover) }}"
                                 class="w-full h-full object-cover"
                                 alt="Cover {{ $k->judul }}">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-5xl text-gray-300">
                                📚
                            </div>
                        @endif

                        {{-- STATUS BADGE --}}
                        <div class="absolute top-3 left-3">
                            @if($k->status === 'tersedia')
                                <span class="px-3 py-1 rounded-full bg-green-100 text-green-700 text-xs font-semibold">
                                    Tersedia
                                </span>
                            @else
                                <span class="px-3 py-1 rounded-full bg-red-100 text-red-700 text-xs font-semibold">
                                    Dipinjam
                                </span>
                            @endif
                        </div>

                        {{-- KODE --}}
                        <div class="absolute bottom-3 left-3">
                            <span class="px-3 py-1 rounded-full bg-white/90 text-gray-700 text-xs font-semibold border">
                                {{ $k->kd_koleksi }}
                            </span>
                        </div>
                    </div>

                    {{-- BODY --}}
                    <div class="p-4 space-y-3">
                        <div>
                            <div class="font-semibold text-gray-800 group-hover:text-indigo-700 line-clamp-2">
                                {{ $k->judul }}
                            </div>
                            <div class="text-sm text-gray-600 mt-1 line-clamp-1">
                                {{ $k->pengarang ?? '-' }}
                            </div>
                        </div>

                        <div class="flex flex-wrap gap-2 text-xs">
                            <span class="px-2 py-1 rounded-full bg-gray-100 text-gray-700">
                                {{ $k->jns_koleksi ?? '-' }}
                            </span>
                            <span class="px-2 py-1 rounded-full bg-gray-100 text-gray-700">
                                {{ $k->jns_media ?? '-' }}
                            </span>
                        </div>

                        @if($k->status !== 'tersedia')
                            <div class="text-xs text-red-600">
                                *Sedang dipinjam, belum bisa dipinjam lagi.
                            </div>
                        @endif

                        <div class="flex items-center justify-between pt-1">
                            <div class="text-xs text-gray-500">
                                Tahun: <b>{{ $k->tahun_terbit ?? '-' }}</b>
                            </div>
                            <span class="text-sm font-semibold text-indigo-600 group-hover:underline">
                                Detail →
                            </span>
                        </div>
                    </div>
                </a>
            @empty
                <div class="col-span-full bg-white p-10 rounded-2xl border text-center text-gray-500">
                    Tidak ada koleksi.
                </div>
            @endforelse
        </div>

        <div>
            {{ $koleksis->links() }}
        </div>
    </div>
</x-app-layout>
