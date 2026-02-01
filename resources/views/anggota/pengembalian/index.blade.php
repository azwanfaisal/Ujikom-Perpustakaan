<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-2">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Riwayat Pengembalian
            </h2>
            <div class="text-sm text-gray-600">
                {{ $anggota->nama }} • <b>{{ $anggota->no_anggota }}</b>
            </div>
        </div>
    </x-slot>

    <div class="py-6 max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

        {{-- Ringkasan (PAKAI $pengembalians) --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="bg-white p-5 rounded-2xl border shadow-sm">
                <div class="text-xs text-gray-500">Total Pengembalian</div>
                <div class="text-2xl font-bold text-gray-800">{{ $pengembalians->total() }}</div>
                <div class="text-xs text-gray-500 mt-1">*1 buku = 1 baris</div>
            </div>

            <div class="bg-white p-5 rounded-2xl border shadow-sm">
                <div class="text-xs text-gray-500">Total Denda (halaman ini)</div>
                <div class="text-2xl font-bold text-gray-800">
                    Rp {{ number_format($pengembalians->getCollection()->sum('denda')) }}
                </div>
            </div>

            <div class="bg-white p-5 rounded-2xl border shadow-sm">
                <div class="text-xs text-gray-500">Pengembalian Terbaru</div>
                <div class="text-2xl font-bold text-gray-800">
                    {{ optional($pengembalians->first())->tg_kembali ?? '-' }}
                </div>
            </div>
        </div>

        {{-- Table --}}
        <div class="bg-white rounded-2xl border shadow-sm overflow-hidden">
            <div class="p-5 border-b">
                <h3 class="font-semibold text-gray-800">Daftar Pengembalian</h3>
                <p class="text-sm text-gray-500">Data pengembalian per buku.</p>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50 text-xs uppercase text-gray-600">
                        <tr>
                            <th class="px-4 py-3">No</th>
                            <th class="px-4 py-3">No Kembali</th>
                            <th class="px-4 py-3">Tgl Pinjam</th>
                            <th class="px-4 py-3">Tgl Kembali</th>
                            <th class="px-4 py-3">Kode</th>
                            <th class="px-4 py-3">Judul</th>
                            <th class="px-4 py-3">Denda</th>
                            <th class="px-4 py-3">Ket</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        @forelse($pengembalians as $k)
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-3">{{ $loop->iteration }}</td>
                                <td class="px-4 py-3 font-semibold">{{ $k->no_transaksi_kembali }}</td>
                                <td class="px-4 py-3">{{ $k->tg_pinjam }}</td>
                                <td class="px-4 py-3">{{ $k->tg_kembali }}</td>
                                <td class="px-4 py-3">{{ $k->kd_koleksi }}</td>
                                <td class="px-4 py-3">{{ $k->judul }}</td>
                                <td class="px-4 py-3">Rp {{ number_format($k->denda) }}</td>
                                <td class="px-4 py-3 text-xs text-gray-600">{{ $k->ket ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="px-4 py-8 text-center text-gray-500">
                                    Belum ada riwayat pengembalian.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div>
            {{ $pengembalians->links() }}
        </div>

    </div>
</x-app-layout>
