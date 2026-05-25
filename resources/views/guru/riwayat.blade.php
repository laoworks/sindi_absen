<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">
            Riwayat Absensi - Testing Mode
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">

            <!-- Banner Testing Mode -->
            <div class="px-4 py-3 mb-6 text-yellow-700 bg-yellow-100 border-l-4 border-yellow-500 rounded-md">
                <p class="font-bold">🔧 TESTING MODE - Data ini untuk uji coba</p>
            </div>

            <!-- Statistik Ringkasan -->
            <div class="grid grid-cols-1 gap-6 mb-6 md:grid-cols-3">
                <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                    <div class="p-4 text-center">
                        <p class="text-gray-600">Total Testing</p>
                        <p class="text-3xl font-bold text-blue-600">{{ $totalKehadiran }}</p>
                    </div>
                </div>
                <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                    <div class="p-4 text-center">
                        <p class="text-gray-600">Testing Terlambat</p>
                        <p class="text-3xl font-bold text-red-600">{{ $totalTerlambat }}</p>
                    </div>
                </div>
                <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                    <div class="p-4 text-center">
                        <p class="text-gray-600">Testing Bulan Ini</p>
                        <p class="text-3xl font-bold text-green-600">{{ $bulanIni }}</p>
                    </div>
                </div>
            </div>

            <!-- Tabel Riwayat -->
            <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <table class="min-w-full border">
                        <thead>
                            <tr class="bg-gray-100">
                                <th class="px-4 py-2 border">Tanggal</th>
                                <th class="px-4 py-2 border">Jam Masuk</th>
                                <th class="px-4 py-2 border">Jam Pulang</th>
                                <th class="px-4 py-2 border">Status</th>
                                <th class="px-4 py-2 border">Foto</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($absensi as $item)
                            <tr>
                                <td class="px-4 py-2 text-center border">{{ $item->tanggal->format('d/m/Y') }}</td>
                                <td class="px-4 py-2 text-center border">{{ $item->waktu_masuk ? \\Carbon\\Carbon::parse($item->waktu_masuk)->format('H:i:s') : '-' }}</td>
                                <td class="px-4 py-2 text-center border">{{ $item->waktu_pulang ? \\Carbon\\Carbon::parse($item->waktu_pulang)->format('H:i:s') : '-' }}</td>
                                <td class="px-4 py-2 text-center border">
                                    <span class="px-2 py-1 text-sm text-yellow-700 bg-yellow-100 rounded-full">🔧 Testing</span>
                                </td>
                                <td class="px-4 py-2 text-center border">
                                    @if($item->foto_masuk)
                                        <a href="{{ Storage::url($item->foto_masuk) }}" target="_blank" class="text-blue-500 hover:underline">Lihat Foto</a>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="py-4 text-center text-gray-500">Belum ada data testing</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                    <div class="mt-4">
                        {{ $absensi->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
