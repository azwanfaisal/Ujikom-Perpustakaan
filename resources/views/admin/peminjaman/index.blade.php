<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Data Peminjaman
            </h2>

            <a href="{{ route('admin.peminjaman.create') }}"
               class="inline-flex items-center gap-2 px-4 py-2 bg-indigo-600 text-white rounded-lg text-sm font-semibold hover:bg-indigo-500 transition">
                + Tambah Peminjaman
            </a>
        </div>
    </x-slot>

    <div class="py-6 max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white shadow-sm rounded-2xl border border-gray-100">

            @if(session('success'))
                <div class="m-6 rounded-lg bg-green-50 px-4 py-3 text-green-700 border border-green-100">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="m-6 rounded-lg bg-red-50 px-4 py-3 text-red-700 border border-red-100">
                    {{ session('error') }}
                </div>
            @endif

            <div class="p-6">
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead class="text-xs uppercase text-gray-600 bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 w-16">No</th>
                                <th class="px-4 py-3 w-40">No Transaksi</th>
                                <th class="px-4 py-3">Anggota</th>
                                <th class="px-4 py-3 w-28">Tgl Pinjam</th>
                                <th class="px-4 py-3 w-28">Bts Kembali</th>
                                <th class="px-4 py-3 w-28">Jumlah Buku</th>
                                <th class="px-4 py-3 w-28">Status</th>
                                <th class="px-4 py-3 w-52">Aksi</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-100">
                            @forelse($peminjamans as $p)
                                <tr class="hover:bg-gray-50 transition">
                                    <td class="px-4 py-3 text-gray-600">{{ $loop->iteration }}</td>

                                    <td class="px-4 py-3 font-medium text-gray-800">
                                        {{ $p->no_transaksi_pinjam }}
                                    </td>

                                    <td class="px-4 py-3">
                                        <div class="font-medium text-gray-800">{{ $p->nm_anggota }}</div>
                                        <div class="text-xs text-gray-500">{{ $p->kd_anggota }}</div>
                                    </td>

                                    <td class="px-4 py-3 text-gray-700">{{ $p->tg_pinjam }}</td>
                                    <td class="px-4 py-3 text-gray-700">{{ $p->tg_bts_kembali }}</td>

                                    <td class="px-4 py-3 text-gray-700">
                                        {{ $p->detail?->count() ?? 0 }} buku
                                    </td>

                                    <td class="px-4 py-3">
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold
                                            {{ $p->status === 'dipinjam' ? 'bg-yellow-100 text-yellow-700' : 'bg-green-100 text-green-700' }}">
                                            {{ ucfirst($p->status) }}
                                        </span>
                                    </td>

                                    <td class="px-4 py-3">
                                        <div class="flex items-center gap-3">
                                            <a href="{{ route('admin.peminjaman.show', $p) }}"
                                               class="text-indigo-600 hover:text-indigo-800 font-medium">
                                                Detail
                                            </a>

                                            <form action="{{ route('admin.peminjaman.destroy', $p) }}"
                                                  method="POST"
                                                  onsubmit="return confirm('Yakin hapus transaksi ini? Status buku akan kembali tersedia (jika masih dipinjam).')">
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
                                    <td colspan="8" class="px-4 py-10 text-center text-gray-500">
                                        Belum ada transaksi peminjaman.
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
