<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Tambah Koleksi
        </h2>
    </x-slot>

    <div class="py-6 max-w-4xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white shadow rounded-2xl border border-gray-100 p-6">

            @if ($errors->any())
                <div class="mb-4 rounded bg-red-50 p-4 text-red-700 border border-red-100">
                    <ul class="list-disc ml-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('admin.koleksi.store') }}" enctype="multipart/form-data">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700">Judul</label>
                        <input type="text" name="judul" value="{{ old('judul') }}"
                               class="mt-1 w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                               required>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Jenis Bahan Pustaka</label>
                        <input type="text" name="jns_bhn_pustaka" value="{{ old('jns_bhn_pustaka') }}"
                               class="mt-1 w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                               placeholder="Contoh: Buku / Jurnal / Majalah" required>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Jenis Koleksi</label>
                        <input type="text" name="jns_koleksi" value="{{ old('jns_koleksi') }}"
                               class="mt-1 w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                               placeholder="Contoh: Umum / Referensi / Fiksi" required>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Jenis Media</label>
                        <input type="text" name="jns_media" value="{{ old('jns_media') }}"
                               class="mt-1 w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                               placeholder="Contoh: Cetak / Digital" required>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Status</label>
                        <select name="status"
                                class="mt-1 w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                required>
                            <option value="tersedia" {{ old('status','tersedia')=='tersedia' ? 'selected' : '' }}>Tersedia</option>
                            <option value="dipinjam" {{ old('status')=='dipinjam' ? 'selected' : '' }}>Dipinjam</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Pengarang</label>
                        <input type="text" name="pengarang" value="{{ old('pengarang') }}"
                               class="mt-1 w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Penerbit</label>
                        <input type="text" name="penerbit" value="{{ old('penerbit') }}"
                               class="mt-1 w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Tahun</label>
                        <input type="text" name="tahun" value="{{ old('tahun') }}"
                               class="mt-1 w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                               placeholder="Contoh: 2024">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Cetakan</label>
                        <input type="text" name="cetakan" value="{{ old('cetakan') }}"
                               class="mt-1 w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                               placeholder="Contoh: 1 / 2 / 3">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Edisi</label>
                        <input type="text" name="edisi" value="{{ old('edisi') }}"
                               class="mt-1 w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                               placeholder="Contoh: Revisi 2023">
                    </div>

                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700">Cover (opsional)</label>
                        <input type="file" name="cover"
                               class="mt-1 w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        <p class="text-xs text-gray-500 mt-1">Format: jpg/jpeg/png, max 2MB</p>
                    </div>

                </div>

                <div class="mt-6 flex items-center gap-3">
                    <button type="submit"
                            class="inline-flex items-center px-4 py-2 bg-green-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-500">
                        Simpan
                    </button>

                    <a href="{{ route('admin.koleksi.index') }}"
                       class="inline-flex items-center px-4 py-2 bg-gray-200 border border-transparent rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-300">
                        Kembali
                    </a>
                </div>
            </form>

        </div>
    </div>
</x-app-layout>
