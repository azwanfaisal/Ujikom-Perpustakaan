<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Tambah User</h2>
    </x-slot>

    <div class="py-6 max-w-4xl mx-auto">
        <div class="bg-white shadow rounded-lg p-6">

            @if ($errors->any())
                <div class="mb-4 rounded bg-red-50 p-4 text-red-700">
                    <ul class="list-disc ml-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('admin.users.store') }}">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium">Nama</label>
                        <input type="text" name="name" value="{{ old('name') }}"
                               class="mt-1 w-full border-gray-300 rounded-md" required>
                    </div>

                    <div>
                        <label class="block text-sm font-medium">Email</label>
                        <input type="email" name="email" value="{{ old('email') }}"
                               class="mt-1 w-full border-gray-300 rounded-md" required>
                    </div>

                    <div>
                        <label class="block text-sm font-medium">Role</label>
                        <select name="role" class="mt-1 w-full border-gray-300 rounded-md" required>
                            <option value="">- pilih -</option>
                            <option value="admin" {{ old('role')=='admin' ? 'selected' : '' }}>Admin</option>
                            <option value="anggota" {{ old('role')=='anggota' ? 'selected' : '' }}>Anggota</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium">Password</label>
                        <input type="password" name="password"
                               class="mt-1 w-full border-gray-300 rounded-md" required>
                    </div>

                    <div>
                        <label class="block text-sm font-medium">Konfirmasi Password</label>
                        <input type="password" name="password_confirmation"
                               class="mt-1 w-full border-gray-300 rounded-md" required>
                    </div>
                </div>

                <div class="mt-6 flex gap-3">
                    <button class="px-4 py-2 bg-indigo-600 text-white rounded-md">Simpan</button>
                    <a href="{{ route('admin.users.index') }}"
                       class="px-4 py-2 bg-gray-200 rounded-md">Kembali</a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
