<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Dashboard Anggota</h2>
    </x-slot>

    <div class="py-6 max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

        <div class="bg-white p-6 rounded-2xl border shadow-sm">
            <div class="flex items-center gap-4">
                <div class="w-14 h-14 rounded-full overflow-hidden bg-gray-100 flex items-center justify-center">
                    @if($anggota->foto)
                        <img src="{{ asset('storage/'.$anggota->foto) }}" class="w-full h-full object-cover" alt="Foto">
                    @else
                        <span class="text-gray-400 text-xl">👤</span>
                    @endif
                </div>
                <div>
                    <div class="text-gray-800 font-semibold">{{ $anggota->nama }}</div>
                    <div class="text-sm text-gray-500">No Anggota: <b>{{ $anggota->no_anggota }}</b></div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div class="bg-white p-5 rounded-2xl border shadow-sm">
                <div class="text-xs text-gray-500">Buku Sedang Dipinjam</div>
                <div class="text-2xl font-bold">{{ $dipinjamAktif }}</div>
            </div>
            <div class="bg-white p-5 rounded-2xl border shadow-sm">
                <div class="text-xs text-gray-500">Total Transaksi Pinjam</div>
                <div class="text-2xl font-bold">{{ $totalTransaksiPinjam }}</div>
            </div>
            <div class="bg-white p-5 rounded-2xl border shadow-sm">
                <div class="text-xs text-gray-500">Total Pengembalian</div>
                <div class="text-2xl font-bold">{{ $totalPengembalian }}</div>
            </div>
            <div class="bg-white p-5 rounded-2xl border shadow-sm">
                <div class="text-xs text-gray-500">Total Denda</div>
                <div class="text-2xl font-bold">Rp {{ number_format($totalDenda) }}</div>
            </div>
        </div>

        <div class="bg-white p-6 rounded-2xl border shadow-sm">
            <div class="flex items-center justify-between mb-3">
                <h3 class="font-semibold text-gray-800">Peminjaman Aktif Terbaru</h3>
                <a href="{{ route('anggota.peminjaman.index') }}" class="text-sm text-indigo-600 hover:underline">Lihat semua →</a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50 text-xs uppercase text-gray-600">
                        <tr>
                            <th class="px-3 py-2">Transaksi</th>
                            <th class="px-3 py-2">Tgl Pinjam</th>
                            <th class="px-3 py-2">Batas</th>
                            <th class="px-3 py-2">Jumlah Buku</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        @forelse($peminjamanAktifTerbaru as $p)
                            <tr>
                                <td class="px-3 py-2 font-semibold">{{ $p->no_transaksi_pinjam }}</td>
                                <td class="px-3 py-2">{{ $p->tg_pinjam }}</td>
                                <td class="px-3 py-2">{{ $p->tg_bts_kembali }}</td>
                                <td class="px-3 py-2">{{ $p->detail->count() }} buku</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-3 py-6 text-center text-gray-500">Tidak ada peminjaman aktif.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</x-app-layout>
