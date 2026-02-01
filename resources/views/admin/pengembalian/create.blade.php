<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Proses Pengembalian</h2>
    </x-slot>

    <div class="py-6 max-w-6xl mx-auto sm:px-6 lg:px-8 space-y-6">

        {{-- PILIH TRANSAKSI PEMINJAMAN --}}
        <div class="bg-white shadow-sm rounded-2xl border border-gray-100 p-6">

            @if ($errors->any())
                <div class="mb-4 rounded bg-red-50 p-4 text-red-700 border border-red-100">
                    <ul class="list-disc ml-5">
                        @foreach ($errors->all() as $e)
                            <li>{{ $e }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if(session('error'))
                <div class="mb-4 rounded bg-red-50 p-4 text-red-700 border border-red-100">
                    {{ session('error') }}
                </div>
            @endif

            <form method="GET" action="{{ route('admin.pengembalian.create') }}" class="grid md:grid-cols-3 gap-3">
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700">Pilih Transaksi Peminjaman</label>
                    <select name="peminjaman_id"
                            class="mt-1 w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                            required>
                        <option value="">-- pilih --</option>
                        @foreach($peminjamans as $p)
                            <option value="{{ $p->id }}" {{ request('peminjaman_id') == $p->id ? 'selected' : '' }}>
                                {{ $p->no_transaksi_pinjam }} - {{ $p->nm_anggota }} ({{ $p->kd_anggota }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="md:col-span-1 flex items-end">
                    <button class="w-full px-4 py-2 bg-indigo-600 text-white rounded-lg font-semibold hover:bg-indigo-500">
                        Tampilkan Buku
                    </button>
                </div>
            </form>
        </div>

        {{-- TAMPILKAN ITEM YANG MASIH DIPINJAM --}}
        @if($peminjaman)
            <div class="bg-white shadow-sm rounded-2xl border border-gray-100 p-6">

                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-2">
                    <div>
                        <div class="text-sm text-gray-500">Transaksi</div>
                        <div class="font-semibold text-gray-800">{{ $peminjaman->no_transaksi_pinjam }}</div>
                        <div class="text-sm text-gray-600">{{ $peminjaman->nm_anggota }} ({{ $peminjaman->kd_anggota }})</div>
                    </div>
                    <div class="text-sm text-gray-600">
                        <div>Pinjam: <b>{{ $peminjaman->tg_pinjam }}</b></div>
                        <div>Batas: <b>{{ $peminjaman->tg_bts_kembali }}</b></div>
                    </div>
                </div>

                <form method="POST" action="{{ route('admin.pengembalian.store') }}" class="mt-6">
                    @csrf
                    <input type="hidden" name="peminjaman_id" value="{{ $peminjaman->id }}">

                    <div class="flex items-center justify-between mb-2">
                        <div class="text-sm font-medium text-gray-700">
                            Pilih buku yang dikembalikan (maks {{ $maxBuku }})
                        </div>
                        <div class="text-xs text-gray-500">
                            Dipilih: <span id="pickedCount">0</span>/{{ $maxBuku }}
                        </div>
                    </div>

                    <div class="rounded-xl border border-gray-200 overflow-hidden">
                        <div class="max-h-80 overflow-auto">
                            <table class="w-full text-sm">
                                <thead class="bg-gray-50 text-gray-600 text-xs uppercase sticky top-0">
                                    <tr>
                                        <th class="px-4 py-3 w-10"></th>
                                        <th class="px-4 py-3 w-28">Kode</th>
                                        <th class="px-4 py-3">Judul</th>
                                        <th class="px-4 py-3 w-44">Klasifikasi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100">
                                    @forelse($detailDipinjam as $d)
                                        <tr class="hover:bg-gray-50">
                                            <td class="px-4 py-3">
                                                <input type="checkbox" name="detail_id[]"
                                                       value="{{ $d->id }}"
                                                       class="detail-check rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
                                            </td>
                                            <td class="px-4 py-3 font-medium">{{ $d->kd_koleksi }}</td>
                                            <td class="px-4 py-3">
                                                <div class="font-medium text-gray-800">{{ $d->judul }}</div>
                                            </td>
                                            <td class="px-4 py-3 text-xs text-gray-600">
                                                {{ $d->jns_bhn_pustaka }}<br>
                                                {{ $d->jns_koleksi }} • {{ $d->jns_media }}
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="px-4 py-10 text-center text-gray-500">
                                                Tidak ada buku yang sedang dipinjam.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="mt-4">
                        <label class="block text-sm font-medium text-gray-700">Keterangan (opsional)</label>
                        <input type="text" name="ket" value="{{ old('ket') }}"
                               class="mt-1 w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                               placeholder="contoh: kondisi baik / sampul rusak ringan">
                    </div>

                    <div class="mt-6 flex items-center gap-3">
                        <button type="submit"
                                class="px-4 py-2 bg-green-600 text-white rounded-lg font-semibold hover:bg-green-500">
                            Simpan Pengembalian
                        </button>

                        <a href="{{ route('admin.pengembalian.index') }}"
                           class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg font-semibold hover:bg-gray-300">
                            Kembali
                        </a>
                    </div>
                </form>
            </div>

            <script>
                (function () {
                    const maxBuku = {{ (int) $maxBuku }};
                    const checks = Array.from(document.querySelectorAll('.detail-check'));
                    const picked = document.getElementById('pickedCount');

                    function update() {
                        const count = checks.filter(c => c.checked).length;
                        picked.textContent = count;

                        if (count >= maxBuku) {
                            checks.forEach(c => { if (!c.checked) c.disabled = true; });
                        } else {
                            checks.forEach(c => c.disabled = false);
                        }
                    }

                    checks.forEach(c => c.addEventListener('change', update));
                    update();
                })();
            </script>
        @endif
    </div>
</x-app-layout>
