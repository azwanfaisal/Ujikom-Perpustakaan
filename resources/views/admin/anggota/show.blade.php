<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Detail Anggota
        </h2>
    </x-slot>

    <div class="py-6 max-w-4xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white shadow rounded-lg p-6">

            <div class="flex items-start gap-6">
                @if($anggota->foto)
                    <img src="{{ asset('storage/foto_anggota/'.$anggota->foto) }}"
                         class="w-24 h-24 rounded-full object-cover" alt="foto">
                @else
                    <div class="w-24 h-24 rounded-full bg-gray-200"></div>
                @endif

                <div class="space-y-2">
                    <div class="text-sm text-gray-500">No Anggota</div>
                    <div class="font-semibold">{{ $anggota->no_anggota }}</div>

                    <div class="text-sm text-gray-500 mt-3">Nama</div>
                    <div class="font-semibold">{{ $anggota->nama }}</div>

                    <div class="text-sm text-gray-500 mt-3">Email</div>
                    <div class="font-semibold">{{ $anggota->user?->email ?? '-' }}</div>

                    <div class="text-sm text-gray-500 mt-3">Jenis Kelamin</div>
                    <div class="font-semibold">{{ $anggota->jenis_kelamin }}</div>

                    <div class="text-sm text-gray-500 mt-3">Status</div>
                    <div>
                        <span class="px-2 py-1 rounded text-sm
                            {{ $anggota->status === 'aktif' ? 'bg-green-100 text-green-700' : '' }}
                            {{ $anggota->status === 'nonaktif' ? 'bg-gray-100 text-gray-700' : '' }}
                            {{ $anggota->status === 'diblokir' ? 'bg-red-100 text-red-700' : '' }}
                        ">
                            {{ ucfirst($anggota->status) }}
                        </span>
                    </div>
                </div>
            </div>

            <div class="mt-6 border-t pt-4">
                <div class="text-sm text-gray-500">Alamat</div>
                <div class="mt-1">{{ $anggota->alamat }}</div>

                <div class="mt-4 text-sm text-gray-500">No Telepon</div>
                <div class="mt-1">{{ $anggota->no_telepon ?? '-' }}</div>

                <div class="mt-4 text-sm text-gray-500">Tanggal Daftar</div>
                <div class="mt-1">{{ \Carbon\Carbon::parse($anggota->tanggal_daftar)->format('d-m-Y') }}</div>

                <div class="mt-4 text-sm text-gray-500">Jumlah Pinjam</div>
                <div class="mt-1">{{ $anggota->jumlah_pinjam }}</div>
            </div>

            <div class="mt-6 flex gap-3">
                <a href="{{ route('admin.anggota.edit', $anggota) }}"
                   class="inline-flex items-center px-4 py-2 bg-yellow-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-yellow-500">
                    Edit
                </a>

                <a href="{{ route('admin.anggota.index') }}"
                   class="inline-flex items-center px-4 py-2 bg-gray-200 border border-transparent rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-300">
                    Kembali
                </a>
            </div>

        </div>
    </div>
</x-app-layout>
