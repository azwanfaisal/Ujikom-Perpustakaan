<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Laporan</h2>

            {{-- FILTER TANGGAL (dipakai untuk kedua tab) --}}
            <form method="GET" action="{{ route('admin.laporan.index') }}"
                  class="flex flex-col sm:flex-row gap-2 items-start sm:items-end">
                <input type="hidden" name="tab" value="{{ $tab }}">

                <div>
                    <label class="block text-xs text-gray-600">Dari</label>
                    <input type="date" name="dari" value="{{ $dari }}"
                           class="mt-1 border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                </div>

                <div>
                    <label class="block text-xs text-gray-600">Sampai</label>
                    <input type="date" name="sampai" value="{{ $sampai }}"
                           class="mt-1 border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                </div>

                <button class="px-4 py-2 bg-indigo-600 text-white rounded-lg text-sm font-semibold hover:bg-indigo-500">
                    Filter
                </button>

                <a href="{{ route('admin.laporan.index', ['tab' => $tab]) }}"
                   class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg text-sm font-semibold hover:bg-gray-200">
                    Reset
                </a>
            </form>
        </div>
    </x-slot>

    <div class="py-6 max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

        {{-- TABS --}}
        <div class="bg-white shadow-sm rounded-2xl border border-gray-100 p-4">
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('admin.laporan.index', ['tab' => 'peminjaman', 'dari' => $dari, 'sampai' => $sampai]) }}"
                   class="px-4 py-2 rounded-lg text-sm font-semibold
                   {{ $tab === 'peminjaman' ? 'bg-indigo-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                    Peminjaman
                </a>

                <a href="{{ route('admin.laporan.index', ['tab' => 'pengembalian', 'dari' => $dari, 'sampai' => $sampai]) }}"
                   class="px-4 py-2 rounded-lg text-sm font-semibold
                   {{ $tab === 'pengembalian' ? 'bg-indigo-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                    Pengembalian
                </a>
            </div>
        </div>

        {{-- RINGKASAN --}}
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div class="bg-white p-5 rounded-2xl border shadow-sm">
                <div class="text-xs text-gray-500">Total Transaksi Pinjam</div>
                <div class="text-2xl font-bold text-gray-800">{{ $totalPinjam }}</div>
            </div>
            <div class="bg-white p-5 rounded-2xl border shadow-sm">
                <div class="text-xs text-gray-500">Total Buku Dipinjam</div>
                <div class="text-2xl font-bold text-gray-800">{{ $totalBukuDipinjam }}</div>
            </div>
            <div class="bg-white p-5 rounded-2xl border shadow-sm">
                <div class="text-xs text-gray-500">Total Baris Pengembalian</div>
                <div class="text-2xl font-bold text-gray-800">{{ $totalKembaliRow }}</div>
                <div class="text-xs text-gray-500 mt-1">(*karena 1 buku = 1 baris)</div>
            </div>
            <div class="bg-white p-5 rounded-2xl border shadow-sm">
                <div class="text-xs text-gray-500">Total Denda</div>
                <div class="text-2xl font-bold text-gray-800">Rp {{ number_format($totalDenda) }}</div>
            </div>
        </div>

        {{-- CONTENT TAB --}}
        <div class="bg-white shadow-sm rounded-2xl border border-gray-100 p-6">

            @if($tab === 'peminjaman')
                <div class="flex items-center justify-between mb-4">
                    <h3 class="font-semibold text-gray-800">Laporan Peminjaman</h3>
                    <div class="text-xs text-gray-500">
                        @if($dari && $sampai)
                            Periode: <b>{{ $dari }}</b> s/d <b>{{ $sampai }}</b>
                        @else
                            Periode: <b>Semua</b>
                        @endif
                    </div>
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
                            @forelse($peminjamans as $p)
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
                                        Tidak ada data peminjaman.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

            @else
                <div class="flex items-center justify-between mb-4">
                    <h3 class="font-semibold text-gray-800">Laporan Pengembalian</h3>
                    <div class="text-xs text-gray-500">
                        @if($dari && $sampai)
                            Periode: <b>{{ $dari }}</b> s/d <b>{{ $sampai }}</b>
                        @else
                            Periode: <b>Semua</b>
                        @endif
                    </div>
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
                            @forelse($pengembalians as $k)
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
                                        Tidak ada data pengembalian.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            @endif

        </div>
    </div>
</x-app-layout>
