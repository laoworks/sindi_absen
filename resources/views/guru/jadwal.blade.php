<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">
            Jadwal Mengajar Saya - Testing Mode
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">

            <!-- Banner Testing Mode -->
            <div class="px-4 py-3 mb-6 text-yellow-700 bg-yellow-100 border-l-4 border-yellow-500 rounded-md">
                <p class="font-bold">🔧 TESTING MODE - Jadwal untuk uji coba</p>
            </div>

            <!-- Info Hari Ini -->
            <div class="mb-6 overflow-hidden bg-white shadow-sm sm:rounded-lg">
                <div class="p-4 bg-yellow-50">
                    <p class="text-yellow-800">
                        📅 Hari ini: <strong>{{ $hariIni }}</strong> |
                        Total jam mengajar per minggu: <strong>{{ $totalJamMingguan }} jam</strong> (Testing)
                    </p>
                    @if($jadwalHariIni->count() > 0)
                        <p class="mt-2 text-green-700">✅ Ada {{ $jadwalHariIni->count() }} jadwal mengajar hari ini (Testing)</p>
                    @else
                        <p class="mt-2 text-yellow-700">⏰ Tidak ada jadwal mengajar hari ini (Testing)</p>
                    @endif
                </div>
            </div>

            <!-- Jadwal per Hari -->
            <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                <div class="p-6">
                    @foreach(['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'] as $hari)
                        @php
                            $jadwalHari = $jadwal->where('hari', $hari);
                        @endphp
                        @if($jadwalHari->count() > 0)
                            <div class="mb-6">
                                <h3 class="text-lg font-bold bg-gray-100 p-2 rounded {{ $hari == $hariIni ? 'bg-yellow-500 text-white' : 'bg-gray-100' }}">
                                    {{ $hari }} {{ $hari == $hariIni ? '(Hari Ini - Testing)' : '' }}
                                </h3>
                                <table class="min-w-full mt-2 border">
                                    <thead>
                                        <tr class="bg-gray-50">
                                            <th class="px-4 py-2 border">Jam</th>
                                            <th class="px-4 py-2 border">Kelas</th>
                                            <th class="px-4 py-2 border">Mata Pelajaran</th>
                                            <th class="px-4 py-2 border">Durasi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($jadwalHari as $j)
                                        <tr>
                                            <td class="px-4 py-2 border">{{ \\Carbon\\Carbon::parse($j->jam_mulai)->format('H:i') }} - {{ \\Carbon\\Carbon::parse($j->jam_selesai)->format('H:i') }}</td>
                                            <td class="px-4 py-2 border">{{ $j->kelas->nama_kelas }}</td>
                                            <td class="px-4 py-2 border">{{ $j->mapel->nama_mapel }}</td>
                                            <td class="px-4 py-2 text-center border">{{ \\Carbon\\Carbon::parse($j->jam_mulai)->diffInHours(\\Carbon\\Carbon::parse($j->jam_selesai)) }} jam</td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @endif
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
