<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">
            Edit Profil
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                <div class="p-6">
                    @if(session('success'))
                        <div class="px-4 py-3 mb-4 text-green-700 bg-green-100 border border-green-400 rounded">
                            {{ session('success') }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
                        @csrf
                        @method('PATCH')

                        <div class="mb-4">
                            <label class="block mb-2 text-gray-700">Nama Lengkap</label>
                            <input type="text" name="name" value="{{ old('name', $user->name) }}" class="w-full px-3 py-2 border rounded">
                            @error('name') <p class="mt-1 text-sm text-red-500">{{ $message }}</p> @enderror
                        </div>

                        <div class="mb-4">
                            <label class="block mb-2 text-gray-700">Email</label>
                            <input type="email" value="{{ $user->email }}" class="w-full px-3 py-2 bg-gray-100 border rounded" readonly disabled>
                        </div>

                        <div class="mb-4">
                            <label class="block mb-2 text-gray-700">Foto Profil</label>
                            @if($user->foto_profil)
                                <img src="{{ Storage::url($user->foto_profil) }}" class="object-cover w-24 h-24 mb-2 rounded-full">
                            @endif
                            <input type="file" name="foto_profil" accept="image/*" class="w-full">
                            @error('foto_profil') <p class="mt-1 text-sm text-red-500">{{ $message }}</p> @enderror
                        </div>

                        <div class="mb-4">
                            <label class="block mb-2 text-gray-700">Password Baru (kosongkan jika tidak diubah)</label>
                            <input type="password" name="password" class="w-full px-3 py-2 border rounded">
                            @error('password') <p class="mt-1 text-sm text-red-500">{{ $message }}</p> @enderror
                        </div>

                        <div class="mb-4">
                            <label class="block mb-2 text-gray-700">Konfirmasi Password Baru</label>
                            <input type="password" name="password_confirmation" class="w-full px-3 py-2 border rounded">
                        </div>

                        <button type="submit" class="px-4 py-2 text-white bg-blue-500 rounded">Update Profil</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
