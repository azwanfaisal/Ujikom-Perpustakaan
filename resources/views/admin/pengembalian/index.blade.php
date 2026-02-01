<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Data Pengembalian</h2>
            <a href="{{ route('admin.pengembalian.create') }}"
               class="px-4 py-2 bg-indigo-600 text-white rounded-lg text-sm font-semibold hover:bg-indigo-500">
                + Pengembalian
            </a>
        </div>
    </x-slot>

    <div class="py-6 max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white shadow-sm rounded-2xl border border-gray-100 p-6">

            @if(session('success'))
                <div class="mb-4 rounded bg-green-50 p-4 text-green-700 border border-green-100">
                    {{ session('success') }}
                </div>
            @endif

            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="text-xs uppercase bg-gray-50 text-gray-600">
                        <tr>
                            <th class="px-4 py-3">No</th>
                            <th class="px-4 py-3">No Kembali</th>
                            <th class="px-4 py-3">Anggota</th>
                            <th class="px-4 py-3">Tgl Kembali</th>
                            <th class="px-4 py-3">Jumlah Buku</th>
                            <th class="px-4 py-3">Total Denda</th>
                            <th class="px-4 py-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @php $no=1; @endphp
                        @forelse($pengembalians as $noKembali => $items)
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-3">{{ $no++ }}</td>
                                <td class="px-4 py-3 font-semibold">{{ $noKembali }}</td>
                                <td class="px-4 py-3">
                                    <div class="font-medium">{{ $items->first()->nm_anggota }}</div>
                                    <div class="text-xs text-gray-500">{{ $items->first()->kd_anggota }}</div>
                                </td>
                                <td class="px-4 py-3">{{ $items->first()->tg_kembali }}</td>
                                <td class="px-4 py-3">{{ $items->count() }} buku</td>
                                <td class="px-4 py-3">{{ $items->sum('denda') }}</td>
                                <td class="px-4 py-3">
                                    <a class="text-indigo-600 hover:text-indigo-800 font-medium"
                                       href="{{ route('admin.pengembalian.show', $noKembali) }}">
                                        Detail
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-4 py-10 text-center text-gray-500">
                                    Belum ada data pengembalian.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</x-app-layout>
