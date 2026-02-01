<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Edit Koleksi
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

            <form method="POST" action="{{ route('admin.koleksi.update', $koleksi) }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700">Kode Koleksi</label>
                        <input type="text" value="{{ $koleksi->kd_koleksi }}"
                               class="mt-1 w-full border-gray-300 rounded-md shadow-sm bg-gray-100"
                               disabled>
                    </div>

                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700">Judul</label>
                        <input type="text" name="judul" value="{{ old('judul', $koleksi->judul) }}"
                               class="mt-1 w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                               required>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Jenis Bahan Pustaka</label>
                        <input type="text" name="jns_bhn_pustaka" value="{{ old('jns_bhn_pustaka', $koleksi->jns_bhn_pustaka) }}"
                               class="mt-1 w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                               required>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Jenis Koleksi</label>
                        <input type="text" name="jns_koleksi" value="{{ old('jns_koleksi', $koleksi->jns_koleksi) }}"
                               class="mt-1 w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                               required>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Jenis Media</label>
                        <input type="text" name="jns_media" value="{{ old('jns_media', $koleksi->jns_media) }}"
                               class="mt-1 w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                               required>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Status</label>
                        <select name="status"
                                class="mt-1 w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                required>
                            <option value="tersedia" {{ old('status', $koleksi->status)=='tersedia' ? 'selected' : '' }}>Tersedia</option>
                            <option value="dipinjam" {{ old('status', $koleksi->status)=='dipinjam' ? 'selected' : '' }}>Dipinjam</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Pengarang</label>
                        <input type="text" name="pengarang" value="{{ old('pengarang', $koleksi->pengarang) }}"
                               class="mt-1 w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Penerbit</label>
                        <input type="text" name="penerbit" value="{{ old('penerbit', $koleksi->penerbit) }}"
                               class="mt-1 w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Tahun</label>
                        <input type="text" name="tahun" value="{{ old('tahun', $koleksi->tahun) }}"
                               class="mt-1 w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Cetakan</label>
                        <input type="text" name="cetakan" value="{{ old('cetakan', $koleksi->cetakan) }}"
                               class="mt-1 w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Edisi</label>
                        <input type="text" name="edisi" value="{{ old('edisi', $koleksi->edisi) }}"
                               class="mt-1 w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    </div>

                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700">Cover Baru (opsional)</label>
                        <input type="file" name="cover"
                               class="mt-1 w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">

                        @if($koleksi->cover)
                            <div class="mt-3 flex items-center gap-3">
                                <img src="{{ asset('storage/cover_koleksi/'.$koleksi->cover) }}"
                                     class="w-20 h-24 object-cover rounded-md border" alt="cover">
                                <span class="text-sm text-gray-600">Cover saat ini</span>
                            </div>
                        @endif
                    </div>

                </div>

                <div class="mt-6 flex items-center gap-3">
                    <button type="submit"
                            class="inline-flex items-center px-4 py-2 bg-yellow-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-yellow-500">
                        Update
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
