<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-2">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Dashboard Admin
            </h2>
            <div class="text-sm text-gray-600">
                Selamat datang, <b>{{ auth()->user()->name }}</b> • Role: <b>{{ strtoupper(auth()->user()->role) }}</b>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            {{-- STATISTIK UTAMA --}}
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                <div class="bg-white p-6 rounded-2xl border shadow-sm">
                    <p class="text-xs text-gray-500">Total Koleksi</p>
                    <p class="text-3xl font-bold text-gray-800">{{ $totalKoleksi }}</p>
                    <p class="text-xs text-gray-500 mt-1">
                        Tersedia: <b>{{ $koleksiTersedia }}</b> • Dipinjam: <b>{{ $koleksiDipinjam }}</b>
                    </p>
                </div>

                <div class="bg-white p-6 rounded-2xl border shadow-sm">
                    <p class="text-xs text-gray-500">Peminjaman Aktif</p>
                    <p class="text-3xl font-bold text-gray-800">{{ $pinjamAktif }}</p>
                    <p class="text-xs text-gray-500 mt-1">Transaksi status <b>dipinjam</b></p>
                </div>

                <div class="bg-white p-6 rounded-2xl border shadow-sm">
                    <p class="text-xs text-gray-500">Peminjaman Hari Ini</p>
                    <p class="text-3xl font-bold text-gray-800">{{ $pinjamHariIni }}</p>
                    <p class="text-xs text-gray-500 mt-1">{{ now()->format('d-m-Y') }}</p>
                </div>

                <div class="bg-white p-6 rounded-2xl border shadow-sm">
                    <p class="text-xs text-gray-500">Pengembalian Hari Ini</p>
                    <p class="text-3xl font-bold text-gray-800">{{ $kembaliHariIni }}</p>
                    <p class="text-xs text-gray-500 mt-1">
                        Total denda: <b>Rp {{ number_format($totalDendaHariIni) }}</b>
                    </p>
                </div>
            </div>

            {{-- QUICK ACTION --}}
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                <a href="{{ route('admin.peminjaman.create') }}"
                   class="bg-indigo-600 text-white p-6 rounded-2xl shadow hover:bg-indigo-500 transition">
                    <div class="text-2xl">➕</div>
                    <p class="font-semibold mt-2">Tambah Peminjaman</p>
                    <p class="text-xs text-indigo-100 mt-1">Buat transaksi peminjaman baru</p>
                </a>

                <a href="{{ route('admin.pengembalian.create') }}"
                   class="bg-green-600 text-white p-6 rounded-2xl shadow hover:bg-green-500 transition">
                    <div class="text-2xl">↩️</div>
                    <p class="font-semibold mt-2">Proses Pengembalian</p>
                    <p class="text-xs text-green-100 mt-1">Kembalikan buku + denda</p>
                </a>

                <a href="{{ route('admin.peminjaman.index') }}"
                   class="bg-white p-6 rounded-2xl border shadow-sm hover:bg-gray-50 transition">
                    <div class="text-2xl">📄</div>
                    <p class="font-semibold mt-2 text-gray-800">Data Peminjaman</p>
                    <p class="text-xs text-gray-500 mt-1">Lihat semua transaksi</p>
                </a>

                <a href="{{ route('admin.pengembalian.index') }}"
                   class="bg-white p-6 rounded-2xl border shadow-sm hover:bg-gray-50 transition">
                    <div class="text-2xl">🧾</div>
                    <p class="font-semibold mt-2 text-gray-800">Data Pengembalian</p>
                    <p class="text-xs text-gray-500 mt-1">Lihat data pengembalian</p>
                </a>
            </div>

            {{-- PEMINJAMAN TERBARU --}}
            <div class="bg-white shadow-sm rounded-2xl border border-gray-100 p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-semibold text-gray-800">Peminjaman Terbaru</h3>
                    <a href="{{ route('admin.peminjaman.index') }}" class="text-sm text-indigo-600 hover:underline">
                        Lihat semua →
                    </a>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-gray-50 text-gray-700 uppercase text-xs">
                            <tr>
                                <th class="px-3 py-2">No</th>
                                <th class="px-3 py-2">No Transaksi</th>
                                <th class="px-3 py-2">Anggota</th>
                                <th class="px-3 py-2">Tgl Pinjam</th>
                                <th class="px-3 py-2">Batas</th>
                                <th class="px-3 py-2">Jumlah Buku</th>
                                <th class="px-3 py-2">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y">
                            @forelse($peminjamanTerbaru as $p)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-3 py-2">{{ $loop->iteration }}</td>
                                    <td class="px-3 py-2 font-semibold">{{ $p->no_transaksi_pinjam }}</td>
                                    <td class="px-3 py-2">{{ $p->nm_anggota }} ({{ $p->kd_anggota }})</td>
                                    <td class="px-3 py-2">{{ $p->tg_pinjam }}</td>
                                    <td class="px-3 py-2">{{ $p->tg_bts_kembali }}</td>
                                    <td class="px-3 py-2">{{ $p->detail->count() }} buku</td>
                                    <td class="px-3 py-2">
                                        <span class="px-2 py-1 rounded-full text-xs font-semibold
                                            {{ $p->status === 'dipinjam' ? 'bg-yellow-100 text-yellow-700' : 'bg-green-100 text-green-700' }}">
                                            {{ ucfirst($p->status) }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-6 text-gray-500">
                                        Belum ada peminjaman.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- PENGEMBALIAN TERBARU --}}
            <div class="bg-white shadow-sm rounded-2xl border border-gray-100 p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-semibold text-gray-800">Pengembalian Terbaru</h3>
                    <a href="{{ route('admin.pengembalian.index') }}" class="text-sm text-indigo-600 hover:underline">
                        Lihat semua →
                    </a>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-gray-50 text-gray-700 uppercase text-xs">
                            <tr>
                                <th class="px-3 py-2">No</th>
                                <th class="px-3 py-2">No Kembali</th>
                                <th class="px-3 py-2">Anggota</th>
                                <th class="px-3 py-2">Tgl Kembali</th>
                                <th class="px-3 py-2">Kode</th>
                                <th class="px-3 py-2">Judul</th>
                                <th class="px-3 py-2">Denda</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y">
                            @forelse($pengembalianTerbaru as $k)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-3 py-2">{{ $loop->iteration }}</td>
                                    <td class="px-3 py-2 font-semibold">{{ $k->no_transaksi_kembali }}</td>
                                    <td class="px-3 py-2">{{ $k->nm_anggota }} ({{ $k->kd_anggota }})</td>
                                    <td class="px-3 py-2">{{ $k->tg_kembali }}</td>
                                    <td class="px-3 py-2">{{ $k->kd_koleksi }}</td>
                                    <td class="px-3 py-2">{{ $k->judul }}</td>
                                    <td class="px-3 py-2">Rp {{ number_format($k->denda) }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-6 text-gray-500">
                                        Belum ada pengembalian.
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
