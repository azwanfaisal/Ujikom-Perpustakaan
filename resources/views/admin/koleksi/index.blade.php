<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Manajemen Koleksi
            </h2>

            <a href="{{ route('admin.koleksi.create') }}"
               class="inline-flex items-center gap-2 px-4 py-2 bg-indigo-600 text-white rounded-lg text-sm font-semibold hover:bg-indigo-500 transition">
                + Tambah Koleksi
            </a>
        </div>
    </x-slot>

    <div class="py-6 max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white shadow-sm rounded-2xl border border-gray-100">

            @if (session('success'))
                <div class="m-6 rounded-lg bg-green-50 px-4 py-3 text-green-700 border border-green-100">
                    {{ session('success') }}
                </div>
            @endif

            <div class="p-6">
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead class="text-xs uppercase text-gray-600 bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 w-16">No</th>
                                <th class="px-4 py-3 w-20">Cover</th>
                                <th class="px-4 py-3 w-28">Kode</th>
                                <th class="px-4 py-3">Judul</th>
                                <th class="px-4 py-3">Pengarang</th>
                                <th class="px-4 py-3">Penerbit</th>
                                <th class="px-4 py-3 w-20">Tahun</th>
                                <th class="px-4 py-3 w-28">Status</th>
                                <th class="px-4 py-3 w-56">Aksi</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-100">
                            @forelse ($koleksis as $k)
                                <tr class="hover:bg-gray-50 transition">
                                    <td class="px-4 py-3 text-gray-600">{{ $loop->iteration }}</td>

                                    <td class="px-4 py-3">
                                        @if($k->cover)
                                            <img src="{{ asset('storage/cover_koleksi/'.$k->cover) }}"
                                                 class="w-12 h-14 object-cover rounded-md border"
                                                 alt="cover">
                                        @else
                                            <div class="w-12 h-14 rounded-md bg-gray-200 border"></div>
                                        @endif
                                    </td>

                                    <td class="px-4 py-3 font-medium text-gray-800">{{ $k->kd_koleksi }}</td>

                                    <td class="px-4 py-3">
                                        <div class="font-medium text-gray-800">{{ $k->judul }}</div>
                                        <div class="text-xs text-gray-500">
                                            {{ $k->jns_bhn_pustaka }} • {{ $k->jns_koleksi }} • {{ $k->jns_media }}
                                        </div>
                                    </td>

                                    <td class="px-4 py-3 text-gray-700">{{ $k->pengarang ?? '-' }}</td>
                                    <td class="px-4 py-3 text-gray-700">{{ $k->penerbit ?? '-' }}</td>
                                    <td class="px-4 py-3 text-gray-700">{{ $k->tahun ?? '-' }}</td>

                                    <td class="px-4 py-3">
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold
                                            {{ $k->status === 'tersedia' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                                            {{ ucfirst($k->status) }}
                                        </span>
                                    </td>

                                    <td class="px-4 py-3">
                                        <div class="flex items-center gap-3">
                                            <a href="{{ route('admin.koleksi.show', $k) }}"
                                               class="text-indigo-600 hover:text-indigo-800 font-medium">
                                                Detail
                                            </a>

                                            <a href="{{ route('admin.koleksi.edit', $k) }}"
                                               class="text-yellow-600 hover:text-yellow-800 font-medium">
                                                Edit
                                            </a>

                                            <form action="{{ route('admin.koleksi.destroy', $k) }}"
                                                  method="POST"
                                                  onsubmit="return confirm('Yakin hapus koleksi ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        class="text-red-600 hover:text-red-800 font-medium">
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="px-4 py-10 text-center text-gray-500">
                                        Belum ada data koleksi.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>

                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
