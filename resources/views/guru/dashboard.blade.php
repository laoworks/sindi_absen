<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">
            Dashboard Guru - Testing Mode
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">

            <!-- Banner Testing Mode -->
            <div class="px-4 py-3 mb-6 text-yellow-700 bg-yellow-100 border-l-4 border-yellow-500 rounded-md">
                <p class="font-bold">🔧 TESTING MODE - Validasi waktu DIMATIKAN</p>
                <p class="text-sm">Anda bisa absen kapan saja untuk keperluan testing. Data ini untuk uji coba.</p>
            </div>

            <!-- Welcome Card -->
            <div class="mb-6 overflow-hidden bg-white shadow-sm sm:rounded-lg">
                <div class="flex items-center p-6">
                    <div class="mr-4">
                        @if(auth()->user()->foto_profil)
                            <img src="{{ Storage::url(auth()->user()->foto_profil) }}" class="object-cover w-20 h-20 rounded-full">
                        @else
                            <div class="flex items-center justify-center w-20 h-20 text-2xl bg-gray-300 rounded-full">
                                {{ substr(auth()->user()->name, 0, 1) }}
                            </div>
                        @endif
                    </div>
                    <div>
                        <h3 class="text-2xl font-bold">Selamat datang, {{ auth()->user()->name }}</h3>
                        <p class="text-gray-600">NIP: {{ auth()->user()->nip }}</p>
                        <p class="text-gray-600">📅 {{ \\Carbon\\Carbon::now()->locale('id')->isoFormat('dddd, D MMMM Y') }}</p>
                        <p class="mt-1 text-sm text-yellow-600">⚠️ Mode Testing Aktif</p>
                    </div>
                </div>
            </div>

            <!-- Status Absensi Hari Ini -->
            <div class="mb-6 overflow-hidden bg-white shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="mb-4 text-lg font-semibold">Status Absensi Hari Ini</h3>
                    @if($absensiHariIni)
                        <div class="p-4 bg-green-100 border-l-4 border-green-500">
                            <p class="text-green-700">✅ Sudah absen masuk pada {{ \\Carbon\\Carbon::parse($absensiHariIni->waktu_masuk)->format('H:i:s') }} (Testing)</p>
                            @if($absensiHariIni->waktu_pulang)
                                <p class="text-green-700">✅ Sudah absen pulang pada {{ \\Carbon\\Carbon::parse($absensiHariIni->waktu_pulang)->format('H:i:s') }} (Testing)</p>
                            @else
                                <p class="text-yellow-700">⏳ Belum absen pulang</p>
                            @endif
                        </div>
                    @else
                        <div class="p-4 bg-yellow-100 border-l-4 border-yellow-500">
                            <p class="text-yellow-700">🔧 Belum melakukan absensi (Testing Mode - Bisa absen kapan saja)</p>
                            <a href="{{ route('absensi.index') }}" class="inline-block px-4 py-2 mt-2 text-white bg-blue-500 rounded hover:bg-blue-600">Absen Sekarang</a>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Statistik -->
            <div class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-4">
                <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                    <div class="p-6 text-center">
                        <h3 class="mb-2 text-gray-600">Total Testing</h3>
                        <p class="text-4xl font-bold text-blue-600">{{ $totalHadir }}</p>
                        <p class="text-sm text-gray-500">Kali testing absen</p>
                    </div>
                </div>
                <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                    <div class="p-6 text-center">
                        <h3 class="mb-2 text-gray-600">Testing Terlambat</h3>
                        <p class="text-4xl font-bold text-red-600">{{ $totalTerlambat }}</p>
                        <p class="text-sm text-gray-500">(Testing Mode - tidak valid)</p>
                    </div>
                </div>
                <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                    <div class="p-6 text-center">
                        <h3 class="mb-2 text-gray-600">Testing Bulan Ini</h3>
                        <p class="text-4xl font-bold text-green-600">{{ $hadirBulanIni }}</p>
                        <p class="text-sm text-gray-500">Untuk uji coba</p>
                    </div>
                </div>
                <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                    <div class="p-6 text-center">
                        <h3 class="mb-2 text-gray-600">Testing Tepat Waktu</h3>
                        <p class="text-4xl font-bold text-green-600">{{ $tepatWaktuBulanIni }}</p>
                        <p class="text-sm text-gray-500">(Mode Testing)</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
