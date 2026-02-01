<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Detail Koleksi
        </h2>
    </x-slot>

    <div class="py-6 max-w-5xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white rounded-2xl border shadow-sm overflow-hidden">

            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-[220px_1fr] gap-6">

                    {{-- COVER --}}
                    <div>
                        <div class="w-full aspect-[3/4] rounded-2xl overflow-hidden bg-gray-100 border">
                            @if (!empty($koleksi->cover))
                                <img src="{{ asset('storage/cover_koleksi/' . $koleksi->cover) }}"
                                    class="w-full h-full object-cover" alt="Cover {{ $koleksi->judul }}">
                            @else
                                <div class="w-full h-full flex items-center justify-center text-5xl text-gray-300">
                                    📚
                                </div>
                            @endif
                        </div>


                        {{-- Badge Status --}}
                        <div class="mt-3">
                            @if ($koleksi->status === 'tersedia')
                                <span
                                    class="inline-flex px-3 py-1 rounded-full bg-green-100 text-green-700 text-xs font-semibold">
                                    Tersedia
                                </span>
                            @else
                                <span
                                    class="inline-flex px-3 py-1 rounded-full bg-red-100 text-red-700 text-xs font-semibold">
                                    Dipinjam
                                </span>
                            @endif
                        </div>
                    </div>

                    {{-- INFO --}}
                    <div class="space-y-4">
                        <div>
                            <div class="text-sm text-gray-500">{{ $koleksi->kd_koleksi }}</div>
                            <div class="text-2xl font-bold text-gray-800 leading-snug">
                                {{ $koleksi->judul }}
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-sm">
                            <div class="p-4 rounded-xl bg-gray-50 border">
                                <div class="text-xs text-gray-500">Pengarang</div>
                                <div class="font-semibold text-gray-800">{{ $koleksi->pengarang ?? '-' }}</div>
                            </div>

                            <div class="p-4 rounded-xl bg-gray-50 border">
                                <div class="text-xs text-gray-500">Penerbit</div>
                                <div class="font-semibold text-gray-800">{{ $koleksi->penerbit ?? '-' }}</div>
                            </div>

                            <div class="p-4 rounded-xl bg-gray-50 border">
                                <div class="text-xs text-gray-500">Tahun</div>
                                <div class="font-semibold text-gray-800">{{ $koleksi->tahun_terbit ?? '-' }}</div>
                            </div>

                            <div class="p-4 rounded-xl bg-gray-50 border">
                                <div class="text-xs text-gray-500">Cetakan</div>
                                <div class="font-semibold text-gray-800">{{ $koleksi->cetakan ?? '-' }}</div>
                            </div>
                        </div>

                        <div class="flex flex-wrap gap-2 text-xs">
                            <span class="px-3 py-1 rounded-full bg-gray-100 text-gray-700 border">
                                {{ $koleksi->jns_bhn_pustaka ?? '-' }}
                            </span>
                            <span class="px-3 py-1 rounded-full bg-gray-100 text-gray-700 border">
                                {{ $koleksi->jns_koleksi ?? '-' }}
                            </span>
                            <span class="px-3 py-1 rounded-full bg-gray-100 text-gray-700 border">
                                {{ $koleksi->jns_media ?? '-' }}
                            </span>
                        </div>

                        @if ($koleksi->status !== 'tersedia')
                            <div class="p-4 rounded-xl bg-red-50 border border-red-100 text-sm text-red-700">
                                Buku ini sedang dipinjam. Silakan cek kembali nanti.
                            </div>
                        @endif

                        <div class="pt-2 flex items-center justify-end gap-2">
                            <a href="{{ route('anggota.koleksi.index') }}"
                                class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200">
                                Kembali
                            </a>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
