<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Profil Anggota
        </h2>
    </x-slot>

    <div class="py-6 max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">

        {{-- Alert --}}
        @if(session('success'))
            <div class="p-4 rounded-xl bg-green-50 border border-green-100 text-green-700">
                {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="p-4 rounded-xl bg-red-50 border border-red-100 text-red-700">
                {{ session('error') }}
            </div>
        @endif
        @if($errors->any())
            <div class="p-4 rounded-xl bg-red-50 border border-red-100 text-red-700">
                <ul class="list-disc ml-5">
                    @foreach($errors->all() as $e)
                        <li>{{ $e }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="bg-white rounded-2xl border shadow-sm p-6">
            <form method="POST" action="{{ route('anggota.profil.update') }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="flex flex-col md:flex-row gap-6">

                    {{-- FOTO --}}
                    <div class="w-full md:w-1/3">
                        <div class="text-sm font-semibold text-gray-700 mb-2">Foto</div>

                        <div class="w-full aspect-square rounded-2xl bg-gray-50 border overflow-hidden flex items-center justify-center">
                            @if($anggota->foto)
                                <img src="{{ asset('storage/'.$anggota->foto) }}" class="w-full h-full object-cover" alt="Foto Anggota">
                            @else
                                <div class="text-gray-400 text-5xl">👤</div>
                            @endif
                        </div>

                        <input type="file" name="foto" accept="image/*"
                               class="mt-3 w-full text-sm border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        <p class="text-xs text-gray-500 mt-2">JPG/PNG/WEBP maks 2MB.</p>
                    </div>

                    {{-- DATA --}}
                    <div class="w-full md:w-2/3 space-y-4">

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="text-sm font-medium text-gray-700">No Anggota</label>
                                <input type="text" value="{{ $anggota->no_anggota }}" readonly
                                       class="mt-1 w-full bg-gray-100 border-gray-300 rounded-lg">
                            </div>
                            <div>
                                <label class="text-sm font-medium text-gray-700">Tanggal Daftar</label>
                                <input type="text" value="{{ \Carbon\Carbon::parse($anggota->tanggal_daftar)->format('d-m-Y') }}" readonly
                                       class="mt-1 w-full bg-gray-100 border-gray-300 rounded-lg">
                            </div>
                        </div>

                        <div>
                            <label class="text-sm font-medium text-gray-700">Nama</label>
                            <input type="text" name="nama" value="{{ old('nama', $anggota->nama) }}"
                                   class="mt-1 w-full border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="text-sm font-medium text-gray-700">Jenis Kelamin</label>
                                <select name="jenis_kelamin"
                                        class="mt-1 w-full border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>
                                    <option value="L" {{ old('jenis_kelamin', $anggota->jenis_kelamin) === 'L' ? 'selected' : '' }}>Laki-laki</option>
                                    <option value="P" {{ old('jenis_kelamin', $anggota->jenis_kelamin) === 'P' ? 'selected' : '' }}>Perempuan</option>
                                </select>
                            </div>

                            <div>
                                <label class="text-sm font-medium text-gray-700">No Telepon</label>
                                <input type="text" name="no_telepon" value="{{ old('no_telepon', $anggota->no_telepon) }}"
                                       class="mt-1 w-full border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                       placeholder="08xxxxxxxxxx">
                            </div>
                        </div>

                        <div>
                            <label class="text-sm font-medium text-gray-700">Alamat</label>
                            <textarea name="alamat" rows="4"
                                      class="mt-1 w-full border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                      required>{{ old('alamat', $anggota->alamat) }}</textarea>
                        </div>

                        <div class="flex items-center justify-end gap-2 pt-2">
                            <button class="px-5 py-2 bg-indigo-600 text-white rounded-lg text-sm font-semibold hover:bg-indigo-500">
                                Simpan Perubahan
                            </button>
                            <a href="{{ route('anggota.dashboard') }}"
                               class="px-5 py-2 bg-gray-100 text-gray-700 rounded-lg text-sm font-semibold hover:bg-gray-200">
                                Kembali
                            </a>
                        </div>

                    </div>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
