<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Detail Koleksi
        </h2>
    </x-slot>

    <div class="py-6 max-w-4xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white shadow rounded-2xl border border-gray-100 p-6">

            <div class="flex items-start gap-6">
                @if($koleksi->cover)
                    <img src="{{ asset('storage/cover_koleksi/'.$koleksi->cover) }}"
                         class="w-28 h-36 object-cover rounded-lg border" alt="cover">
                @else
                    <div class="w-28 h-36 bg-gray-200 rounded-lg border"></div>
                @endif

                <div class="flex-1">
                    <div class="text-sm text-gray-500">Kode Koleksi</div>
                    <div class="font-semibold text-lg">{{ $koleksi->kd_koleksi }}</div>

                    <div class="mt-3 text-sm text-gray-500">Judul</div>
                    <div class="font-semibold">{{ $koleksi->judul }}</div>

                    <div class="mt-3 text-sm text-gray-500">Klasifikasi</div>
                    <div class="text-gray-800">
                        {{ $koleksi->jns_bhn_pustaka }} • {{ $koleksi->jns_koleksi }} • {{ $koleksi->jns_media }}
                    </div>

                    <div class="mt-3 text-sm text-gray-500">Status</div>
                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold
                        {{ $koleksi->status === 'tersedia' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                        {{ ucfirst($koleksi->status) }}
                    </span>
                </div>
            </div>

            <div class="mt-6 grid grid-cols-1 md:grid-cols-2 gap-4 border-t pt-4">
                <div>
                    <div class="text-sm text-gray-500">Pengarang</div>
                    <div class="font-medium">{{ $koleksi->pengarang ?? '-' }}</div>
                </div>

                <div>
                    <div class="text-sm text-gray-500">Penerbit</div>
                    <div class="font-medium">{{ $koleksi->penerbit ?? '-' }}</div>
                </div>

                <div>
                    <div class="text-sm text-gray-500">Tahun</div>
                    <div class="font-medium">{{ $koleksi->tahun ?? '-' }}</div>
                </div>

                <div>
                    <div class="text-sm text-gray-500">Cetakan</div>
                    <div class="font-medium">{{ $koleksi->cetakan ?? '-' }}</div>
                </div>

                <div>
                    <div class="text-sm text-gray-500">Edisi</div>
                    <div class="font-medium">{{ $koleksi->edisi ?? '-' }}</div>
                </div>
            </div>

            <div class="mt-6 flex items-center gap-3">
                <a href="{{ route('admin.koleksi.edit', $koleksi) }}"
                   class="inline-flex items-center px-4 py-2 bg-yellow-600 text-white rounded-md text-xs font-semibold uppercase hover:bg-yellow-500">
                    Edit
                </a>

                <a href="{{ route('admin.koleksi.index') }}"
                   class="inline-flex items-center px-4 py-2 bg-gray-200 text-gray-700 rounded-md text-xs font-semibold uppercase hover:bg-gray-300">
                    Kembali
                </a>
            </div>

        </div>
    </div>
</x-app-layout>
