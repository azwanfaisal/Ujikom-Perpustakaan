<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Manajemen Anggota
            </h2>
        </div>
    </x-slot>

    <div class="py-6 max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white shadow rounded-lg p-6">

            @if (session('success'))
                <div class="mb-4 rounded-lg bg-green-50 p-4 text-green-700">
                    {{ session('success') }}
                </div>
            @endif

            <div class="overflow-x-auto">
                <table class="w-full border">
                    <thead>
                        <tr class="bg-gray-100 text-left">
                            <th class="p-2 border">No</th>
                            <th class="p-2 border">Foto</th>
                            <th class="p-2 border">No Anggota</th>
                            <th class="p-2 border">Nama</th>
                            <th class="p-2 border">JK</th>
                            <th class="p-2 border">Email</th>
                            <th class="p-2 border">Status</th>
                            <th class="p-2 border">Jumlah Pinjam</th>
                            <th class="p-2 border">Tgl Daftar</th>
                            <th class="p-2 border">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($anggotas as $anggota)
                            <tr class="border-t">
                                <td class="p-2 border">{{ $loop->iteration }}</td>

                                <td class="p-2 border">
                                    @if($anggota->foto)
                                        <img
                                            src="{{ asset('storage/foto_anggota/'.$anggota->foto) }}"
                                            class="w-10 h-10 rounded-full object-cover"
                                            alt="foto"
                                        >
                                    @else
                                        <div class="w-10 h-10 rounded-full bg-gray-200"></div>
                                    @endif
                                </td>

                                <td class="p-2 border">{{ $anggota->no_anggota }}</td>
                                <td class="p-2 border">{{ $anggota->nama }}</td>
                                <td class="p-2 border">{{ $anggota->jenis_kelamin }}</td>
                                <td class="p-2 border">{{ $anggota->user?->email ?? '-' }}</td>

                                <td class="p-2 border">
                                    <span class="px-2 py-1 rounded text-sm
                                        {{ $anggota->status === 'aktif' ? 'bg-green-100 text-green-700' : '' }}
                                        {{ $anggota->status === 'nonaktif' ? 'bg-gray-100 text-gray-700' : '' }}
                                        {{ $anggota->status === 'diblokir' ? 'bg-red-100 text-red-700' : '' }}
                                    ">
                                        {{ ucfirst($anggota->status) }}
                                    </span>
                                </td>

                                <td class="p-2 border">{{ $anggota->jumlah_pinjam }}</td>
                                <td class="p-2 border">
                                    {{ \Carbon\Carbon::parse($anggota->tanggal_daftar)->format('d-m-Y') }}
                                </td>

                                <td class="p-2 border">
                                    <div class="flex gap-3">
                                        {{-- kalau kamu pakai resource controller, show route tersedia --}}
                                        <a href="{{ route('admin.anggota.show', $anggota) }}"
                                           class="text-indigo-600 hover:underline">
                                            Detail
                                        </a>

                                        <a href="{{ route('admin.anggota.edit', $anggota) }}"
                                           class="text-yellow-600 hover:underline">
                                            Edit
                                        </a>

                                        <form action="{{ route('admin.anggota.destroy', $anggota) }}"
                                              method="POST"
                                              onsubmit="return confirm('Yakin hapus anggota ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="text-red-600 hover:underline">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="p-4 text-center text-gray-500">
                                    Data anggota belum ada.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

        </div>
    </div>
</x-app-layout>
