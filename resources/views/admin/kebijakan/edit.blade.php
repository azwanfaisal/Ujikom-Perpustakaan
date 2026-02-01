<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Kebijakan Perpustakaan
        </h2>
    </x-slot>

    <div class="py-6 max-w-3xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white shadow-sm rounded-2xl border border-gray-100 p-6">

            @if(session('success'))
                <div class="mb-4 rounded bg-green-50 p-4 text-green-700 border border-green-100">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-4 rounded bg-red-50 p-4 text-red-700 border border-red-100">
                    <ul class="list-disc ml-5">
                        @foreach ($errors->all() as $e)
                            <li>{{ $e }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('admin.kebijakan.update') }}" class="space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label class="block text-sm font-medium text-gray-700">Maks Waktu Pinjam (hari)</label>
                    <input type="number" name="max_wkt_pjm" min="1"
                           value="{{ old('max_wkt_pjm', $kebijakan->max_wkt_pjm) }}"
                           class="mt-1 w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Maks Jumlah Koleksi (buku)</label>
                    <input type="number" name="max_jml_koleksi" min="1"
                           value="{{ old('max_jml_koleksi', $kebijakan->max_jml_koleksi) }}"
                           class="mt-1 w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Denda per Hari (Rp)</label>
                    <input type="number" name="denda" min="0"
                           value="{{ old('denda', $kebijakan->denda) }}"
                           class="mt-1 w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                </div>

                <button class="px-4 py-2 bg-indigo-600 text-white rounded-lg font-semibold hover:bg-indigo-500">
                    Simpan
                </button>
            </form>

        </div>
    </div>
</x-app-layout>
