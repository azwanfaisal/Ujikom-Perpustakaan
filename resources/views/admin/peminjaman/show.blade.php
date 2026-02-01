<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Detail Peminjaman
            </h2>

            <a href="{{ route('admin.peminjaman.index') }}"
               class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg text-sm font-semibold hover:bg-gray-300 transition">
                Kembali
            </a>
        </div>
    </x-slot>

    <div class="py-6 max-w-6xl mx-auto sm:px-6 lg:px-8 space-y-6">

        <div class="bg-white shadow-sm rounded-2xl border border-gray-100 p-6">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <div class="text-xs text-gray-500">No Transaksi</div>
                    <div class="font-semibold text-lg text-gray-800">{{ $peminjaman->no_transaksi_pinjam }}</div>
                </div>

                <div>
                    <div class="text-xs text-gray-500">Anggota</div>
                    <div class="font-semibold text-gray-800">{{ $peminjaman->nm_anggota }}</div>
                    <div class="text-sm text-gray-600">{{ $peminjaman->kd_anggota }}</div>
                </div>

                <div>
                    <div class="text-xs text-gray-500">Petugas</div>
                    <div class="font-semibold text-gray-800">{{ $peminjaman->pengguna?->name ?? '-' }}</div>
                    <div class="text-sm text-gray-600">{{ $peminjaman->pengguna?->email ?? '' }}</div>
                </div>

                <div>
                    <div class="text-xs text-gray-500">Tanggal Pinjam</div>
                    <div class="font-medium text-gray-800">{{ $peminjaman->tg_pinjam }}</div>
                </div>

                <div>
                    <div class="text-xs text-gray-500">Batas Kembali</div>
                    <div class="font-medium text-gray-800">{{ $peminjaman->tg_bts_kembali }}</div>
                </div>

                <div>
                    <div class="text-xs text-gray-500">Status</div>
                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold
                        {{ $peminjaman->status === 'dipinjam' ? 'bg-yellow-100 text-yellow-700' : 'bg-green-100 text-green-700' }}">
                        {{ ucfirst($peminjaman->status) }}
                    </span>
                </div>
            </div>
        </div>

        <div class="bg-white shadow-sm rounded-2xl border border-gray-100">
            <div class="p-6 border-b">
                <h3 class="font-semibold text-gray-800">Daftar Buku Dipinjam</h3>
                <p class="text-sm text-gray-500">Total: {{ $peminjaman->detail->count() }} buku</p>
            </div>

            <div class="p-6 overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="text-xs uppercase text-gray-600 bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 w-16">No</th>
                            <th class="px-4 py-3 w-28">Kode</th>
                            <th class="px-4 py-3">Judul</th>
                            <th class="px-4 py-3 w-52">Klasifikasi</th>
                            <th class="px-4 py-3 w-28">Status Item</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($peminjaman->detail as $d)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-4 py-3 text-gray-600">{{ $loop->iteration }}</td>
                                <td class="px-4 py-3 font-medium text-gray-800">{{ $d->kd_koleksi }}</td>
                                <td class="px-4 py-3">
                                    <div class="font-medium text-gray-800">{{ $d->judul }}</div>
                                </td>
                                <td class="px-4 py-3 text-xs text-gray-600">
                                    {{ $d->jns_bhn_pustaka }}<br>
                                    {{ $d->jns_koleksi }} • {{ $d->jns_media }}
                                </td>
                                <td class="px-4 py-3">
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold
                                        {{ $d->status_item === 'dipinjam' ? 'bg-yellow-100 text-yellow-700' : 'bg-green-100 text-green-700' }}">
                                        {{ ucfirst($d->status_item) }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-8 text-center text-gray-500">
                                    Tidak ada detail buku.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

                <div class="mt-6">
                    <form action="{{ route('admin.peminjaman.destroy', $peminjaman) }}"
                          method="POST"
                          onsubmit="return confirm('Yakin hapus transaksi ini? Status buku akan kembali tersedia (jika masih dipinjam).')">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                class="inline-flex items-center px-4 py-2 bg-red-600 text-white rounded-md text-xs font-semibold uppercase hover:bg-red-500">
                            Hapus Transaksi
                        </button>
                    </form>
                </div>
            </div>
        </div>

    </div>
</x-app-layout>
