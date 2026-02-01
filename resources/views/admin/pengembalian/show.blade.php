<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Detail Pengembalian: {{ $no_transaksi_kembali }}
            </h2>
            <a href="{{ route('admin.pengembalian.index') }}"
               class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg font-semibold hover:bg-gray-300">
                Kembali
            </a>
        </div>
    </x-slot>

    <div class="py-6 max-w-6xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white shadow-sm rounded-2xl border border-gray-100 p-6">

            <div class="mb-4">
                <div class="text-sm text-gray-500">Anggota</div>
                <div class="font-semibold text-gray-800">{{ $items->first()->nm_anggota }} ({{ $items->first()->kd_anggota }})</div>
                <div class="text-sm text-gray-600">Tgl Kembali: <b>{{ $items->first()->tg_kembali }}</b></div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="text-xs uppercase bg-gray-50 text-gray-600">
                        <tr>
                            <th class="px-4 py-3">No</th>
                            <th class="px-4 py-3">Kode</th>
                            <th class="px-4 py-3">Judul</th>
                            <th class="px-4 py-3">Klasifikasi</th>
                            <th class="px-4 py-3">Denda</th>
                            <th class="px-4 py-3">Ket</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($items as $i)
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-3">{{ $loop->iteration }}</td>
                                <td class="px-4 py-3 font-medium">{{ $i->kd_koleksi }}</td>
                                <td class="px-4 py-3">{{ $i->judul }}</td>
                                <td class="px-4 py-3 text-xs text-gray-600">
                                    {{ $i->jns_bhn_pustaka }}<br>
                                    {{ $i->jns_koleksi }} • {{ $i->jns_media }}
                                </td>
                                <td class="px-4 py-3">{{ $i->denda }}</td>
                                <td class="px-4 py-3">{{ $i->ket ?? '-' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</x-app-layout>
