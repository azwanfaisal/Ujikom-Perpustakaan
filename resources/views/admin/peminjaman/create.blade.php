<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Tambah Peminjaman (Maks {{ $maxBuku }} Buku)
        </h2>
    </x-slot>

    <div class="py-6 max-w-5xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white shadow-sm rounded-2xl border border-gray-100 p-6">

            {{-- ERROR VALIDATION --}}
            @if ($errors->any())
                <div class="mb-4 rounded bg-red-50 p-4 text-red-700 border border-red-100">
                    <ul class="list-disc ml-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- ERROR SESSION --}}
            @if(session('error'))
                <div class="mb-4 rounded bg-red-50 p-4 text-red-700 border border-red-100">
                    {{ session('error') }}
                </div>
            @endif

            <form method="POST" action="{{ route('admin.peminjaman.store') }}">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                    {{-- ANGGOTA --}}
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700">Pilih Anggota</label>
                        <select name="anggota_id"
                                class="mt-1 w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                required>
                            <option value="">-- Pilih Anggota --</option>
                            @foreach($anggotas as $a)
                                <option value="{{ $a->id }}" {{ old('anggota_id') == $a->id ? 'selected' : '' }}>
                                    {{ $a->nama }} ({{ $a->no_anggota }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- PILIH BUKU (PREVIEW + BUTTON OPEN MODAL) --}}
                    <div class="md:col-span-2">
                        <div class="flex items-center justify-between">
                            <label class="block text-sm font-medium text-gray-700">
                                Buku dipilih (maks {{ $maxBuku }})
                            </label>
                            <div class="text-xs text-gray-500">
                                Dipilih: <span id="pickedCount">0</span>/{{ $maxBuku }}
                            </div>
                        </div>

                        {{-- Chips preview buku terpilih --}}
                        <div id="pickedPreview" class="mt-2 flex flex-wrap gap-2"></div>

                        <button type="button"
                                id="openPicker"
                                class="mt-3 inline-flex items-center gap-2 px-4 py-2 bg-indigo-600 text-white rounded-lg text-sm font-semibold hover:bg-indigo-500 transition">
                            🔍 Cari & Pilih Buku
                        </button>

                        <p class="text-xs text-gray-500 mt-2">
                            Catatan: hanya buku dengan status <b>tersedia</b> yang bisa dipilih.
                        </p>
                    </div>

                </div>

                {{-- ACTION --}}
                <div class="mt-6 flex items-center gap-3">
                    <button type="submit"
                            class="inline-flex items-center px-4 py-2 bg-green-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-500">
                        Simpan
                    </button>

                    <a href="{{ route('admin.peminjaman.index') }}"
                       class="inline-flex items-center px-4 py-2 bg-gray-200 border border-transparent rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-300">
                        Kembali
                    </a>
                </div>

                {{-- MODAL PICKER --}}
                <div id="pickerModal" class="fixed inset-0 z-50 hidden">
                    <div class="absolute inset-0 bg-black/40" id="closeBackdrop"></div>

                    <div class="relative mx-auto mt-20 w-[92%] max-w-4xl bg-white rounded-2xl shadow-lg border border-gray-100">
                        <div class="p-5 border-b flex items-center justify-between">
                            <div>
                                <h3 class="font-semibold text-gray-800">Pilih Buku (maks {{ $maxBuku }})</h3>
                                <p class="text-sm text-gray-500">Cari berdasarkan judul atau kode koleksi.</p>
                            </div>
                            <button type="button" id="closePicker"
                                    class="px-3 py-1.5 rounded-lg bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm">
                                Tutup
                            </button>
                        </div>

                        <div class="p-5">
                            <div class="flex flex-col md:flex-row md:items-center gap-3">
                                <input type="text" id="searchBook"
                                       class="w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                       placeholder="Cari judul / kode koleksi...">
                                <div class="text-sm text-gray-600">
                                    Terpilih: <b><span id="pickedCountModal">0</span>/{{ $maxBuku }}</b>
                                </div>
                            </div>

                            <div class="mt-4 rounded-xl border border-gray-200 overflow-hidden">
                                <div class="max-h-80 overflow-auto">
                                    <table class="w-full text-sm">
                                        <thead class="bg-gray-50 text-gray-600 text-xs uppercase sticky top-0">
                                            <tr>
                                                <th class="px-4 py-3 w-10"></th>
                                                <th class="px-4 py-3 w-28">Kode</th>
                                                <th class="px-4 py-3">Judul</th>
                                                <th class="px-4 py-3 w-52">Klasifikasi</th>
                                            </tr>
                                        </thead>

                                        <tbody id="bookTableBody" class="divide-y divide-gray-100">
                                            @forelse($koleksis as $k)
                                                <tr class="hover:bg-gray-50 book-row"
                                                    data-search="{{ strtolower($k->kd_koleksi.' '.$k->judul.' '.($k->pengarang ?? '').' '.($k->penerbit ?? '')) }}">
                                                    <td class="px-4 py-3">
                                                        <input type="checkbox"
                                                               class="koleksi-check rounded border-gray-300 text-indigo-600 focus:ring-indigo-500"
                                                               name="koleksi_id[]"
                                                               value="{{ $k->id }}"
                                                               data-kode="{{ $k->kd_koleksi }}"
                                                               data-judul="{{ $k->judul }}"
                                                               {{ (is_array(old('koleksi_id')) && in_array($k->id, old('koleksi_id'))) ? 'checked' : '' }}>
                                                    </td>
                                                    <td class="px-4 py-3 font-medium text-gray-800">{{ $k->kd_koleksi }}</td>
                                                    <td class="px-4 py-3">
                                                        <div class="font-medium text-gray-800">{{ $k->judul }}</div>
                                                        <div class="text-xs text-gray-500">{{ $k->pengarang ?? '-' }}</div>
                                                    </td>
                                                    <td class="px-4 py-3 text-xs text-gray-600">
                                                        {{ $k->jns_bhn_pustaka }}<br>
                                                        {{ $k->jns_koleksi }} • {{ $k->jns_media }}
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="4" class="px-4 py-10 text-center text-gray-500">
                                                        Tidak ada buku tersedia.
                                                    </td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <div class="mt-4 flex items-center justify-end gap-2">
                                <button type="button" id="donePicker"
                                        class="px-4 py-2 bg-green-600 text-white rounded-lg text-sm font-semibold hover:bg-green-500">
                                    Selesai
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                {{-- END MODAL --}}
            </form>
        </div>
    </div>

    {{-- SCRIPT: MODAL + SEARCH + LIMIT + PREVIEW --}}
    <script>
        (function () {
            const maxBuku = {{ (int) $maxBuku }};

            const modal = document.getElementById('pickerModal');
            const openBtn = document.getElementById('openPicker');
            const closeBtn = document.getElementById('closePicker');
            const closeBackdrop = document.getElementById('closeBackdrop');
            const doneBtn = document.getElementById('donePicker');

            const searchInput = document.getElementById('searchBook');
            const rows = Array.from(document.querySelectorAll('.book-row'));
            const checks = Array.from(document.querySelectorAll('.koleksi-check'));

            const pickedCount = document.getElementById('pickedCount');
            const pickedCountModal = document.getElementById('pickedCountModal');
            const pickedPreview = document.getElementById('pickedPreview');

            function openModal() {
                modal.classList.remove('hidden');
                setTimeout(() => searchInput?.focus(), 50);
            }
            function closeModal() {
                modal.classList.add('hidden');
            }

            openBtn?.addEventListener('click', openModal);
            closeBtn?.addEventListener('click', closeModal);
            closeBackdrop?.addEventListener('click', closeModal);
            doneBtn?.addEventListener('click', closeModal);

            function getSelected() {
                return checks.filter(c => c.checked);
            }

            function renderPreview() {
                const selected = getSelected();
                pickedPreview.innerHTML = '';

                selected.forEach(ch => {
                    const kode = ch.dataset.kode || '';
                    const judul = ch.dataset.judul || '';

                    const chip = document.createElement('div');
                    chip.className = "inline-flex items-center gap-2 px-3 py-1 rounded-full bg-indigo-50 text-indigo-700 text-xs border border-indigo-100";
                    chip.innerHTML = `
                        <span class="font-semibold">${kode}</span>
                        <span class="text-indigo-700/90">${judul}</span>
                        <button type="button" class="ml-1 text-indigo-700 hover:text-indigo-900" aria-label="hapus">✕</button>
                    `;

                    chip.querySelector('button').addEventListener('click', () => {
                        ch.checked = false;
                        updateAll();
                    });

                    pickedPreview.appendChild(chip);
                });

                const count = selected.length;
                pickedCount.textContent = count;
                pickedCountModal.textContent = count;
            }

            function enforceLimit() {
                const count = getSelected().length;
                if (count >= maxBuku) {
                    checks.forEach(c => { if (!c.checked) c.disabled = true; });
                } else {
                    checks.forEach(c => c.disabled = false);
                }
            }

            function updateAll() {
                enforceLimit();
                renderPreview();
            }

            checks.forEach(c => c.addEventListener('change', updateAll));

            // Search filter
            searchInput?.addEventListener('input', function () {
                const q = (this.value || '').toLowerCase().trim();
                rows.forEach(r => {
                    const hay = r.getAttribute('data-search') || '';
                    r.style.display = hay.includes(q) ? '' : 'none';
                });
            });

            // init
            updateAll();
        })();
    </script>
</x-app-layout>
