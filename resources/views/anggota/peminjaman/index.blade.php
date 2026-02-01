<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-2">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Riwayat Peminjaman
            </h2>
            <div class="text-sm text-gray-600">
                {{ $anggota->nama }} • <b>{{ $anggota->no_anggota }}</b>
            </div>
        </div>
    </x-slot>

    <div class="py-6 max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

        {{-- Ringkas (tanpa variabel lain) --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="bg-white p-5 rounded-2xl border shadow-sm">
                <div class="text-xs text-gray-500">Total Transaksi</div>
                <div class="text-2xl font-bold text-gray-800">{{ $peminjamans->total() }}</div>
            </div>

            <div class="bg-white p-5 rounded-2xl border shadow-sm">
                <div class="text-xs text-gray-500">Sedang Dipinjam (di halaman ini)</div>
                <div class="text-2xl font-bold text-gray-800">
                    {{ $peminjamans->getCollection()->where('status','dipinjam')->count() }}
                </div>
            </div>

            <div class="bg-white p-5 rounded-2xl border shadow-sm">
                <div class="text-xs text-gray-500">Sudah Kembali (di halaman ini)</div>
                <div class="text-2xl font-bold text-gray-800">
                    {{ $peminjamans->getCollection()->where('status','kembali')->count() }}
                </div>
            </div>
        </div>

        {{-- List transaksi --}}
        <div class="bg-white rounded-2xl border shadow-sm overflow-hidden">
            <div class="p-5 border-b">
                <h3 class="font-semibold text-gray-800">Daftar Transaksi</h3>
                <p class="text-sm text-gray-500">Klik transaksi untuk melihat detail buku.</p>
            </div>

            <div class="divide-y">
                @forelse($peminjamans as $p)
                    <details class="group">
                        <summary class="cursor-pointer list-none p-5 hover:bg-gray-50 flex flex-col md:flex-row md:items-center md:justify-between gap-3">
                            <div>
                                <div class="font-semibold text-gray-800">
                                    {{ $p->no_transaksi_pinjam ?? ('TRX-'.$p->id) }}
                                </div>
                                <div class="text-sm text-gray-600">
                                    Pinjam: <b>{{ $p->tg_pinjam }}</b> • Batas: <b>{{ $p->tg_bts_kembali }}</b>
                                </div>
                                <div class="text-xs text-gray-500 mt-1">
                                    Jumlah buku: <b>{{ $p->detail?->count() ?? 0 }}</b>
                                </div>
                            </div>

                            <div class="flex items-center gap-3">
                                <span class="px-2 py-1 rounded-full text-xs font-semibold
                                    {{ $p->status === 'dipinjam' ? 'bg-yellow-100 text-yellow-700' : 'bg-green-100 text-green-700' }}">
                                    {{ ucfirst($p->status) }}
                                </span>

                                <span class="text-xs text-gray-400 group-open:hidden">▼</span>
                                <span class="text-xs text-gray-400 hidden group-open:inline">▲</span>
                            </div>
                        </summary>

                        {{-- Detail buku --}}
                        <div class="px-5 pb-5">
                            <div class="rounded-xl border border-gray-200 overflow-hidden">
                                <table class="w-full text-sm">
                                    <thead class="bg-gray-50 text-xs uppercase text-gray-600">
                                        <tr>
                                            <th class="px-4 py-2">Kode</th>
                                            <th class="px-4 py-2">Judul</th>
                                            <th class="px-4 py-2">Jenis</th>
                                            <th class="px-4 py-2">Status Item</th>
                                        </tr>
                                    </thead>

                                    <tbody class="divide-y">
                                        @forelse($p->detail as $d)
                                            <tr>
                                                <td class="px-4 py-2 font-medium">{{ $d->kd_koleksi }}</td>
                                                <td class="px-4 py-2">{{ $d->judul }}</td>
                                                <td class="px-4 py-2 text-xs text-gray-600">
                                                    {{ $d->jns_koleksi }} • {{ $d->jns_media }}
                                                </td>
                                                <td class="px-4 py-2">
                                                    <span class="px-2 py-1 rounded-full text-xs font-semibold
                                                        {{ $d->status_item === 'dipinjam' ? 'bg-yellow-100 text-yellow-700' : 'bg-green-100 text-green-700' }}">
                                                        {{ ucfirst($d->status_item) }}
                                                    </span>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="4" class="px-4 py-6 text-center text-gray-500">
                                                    Tidak ada detail buku.
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </details>
                @empty
                    <div class="p-8 text-center text-gray-500">
                        Belum ada riwayat peminjaman.
                    </div>
                @endforelse
            </div>
        </div>

        <div>
            {{ $peminjamans->links() }}
        </div>
    </div>
</x-app-layout>
