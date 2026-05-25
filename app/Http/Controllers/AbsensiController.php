<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\Jadwal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class AbsensiController extends Controller
{
    /**
     * Dashboard Guru - Testing
     */
    public function dashboard()
    {
        $user = auth()->user();
        $today = Carbon::today();

        $absensiHariIni = Absensi::where('user_id', $user->id)
            ->whereDate('tanggal', $today)
            ->first();

        $totalHadir = Absensi::where('user_id', $user->id)
            ->whereNotNull('waktu_masuk')
            ->count();

        $totalTerlambat = Absensi::where('user_id', $user->id)
            ->where('status_masuk', 'terlambat')
            ->count();

        $bulanIni = Carbon::now()->month;
        $tahunIni = Carbon::now()->year;
        $hadirBulanIni = Absensi::where('user_id', $user->id)
            ->whereYear('tanggal', $tahunIni)
            ->whereMonth('tanggal', $bulanIni)
            ->whereNotNull('waktu_masuk')
            ->count();

        $tepatWaktuBulanIni = Absensi::where('user_id', $user->id)
            ->whereYear('tanggal', $tahunIni)
            ->whereMonth('tanggal', $bulanIni)
            ->where('status_masuk', 'tepat_waktu')
            ->count();

        return view('guru.dashboard', compact(
            'absensiHariIni',
            'totalHadir',
            'totalTerlambat',
            'hadirBulanIni',
            'tepatWaktuBulanIni',
            'bulanIni'
        ));
    }

    /**
     * Halaman Absensi Selfie - TESTING MODE
     * Validasi waktu NONAKTIF (bisa absen kapan saja)
     */
    public function index()
    {
        $user = auth()->user();
        $today = Carbon::today();

        $absensiHariIni = Absensi::where('user_id', $user->id)
            ->whereDate('tanggal', $today)
            ->first();

        // TESTING MODE - Validasi waktu DIMATIKAN
        $bisaAbsenMasuk = false;
        $bisaAbsenPulang = false;

        if ($absensiHariIni) {
            // Sudah ada data absensi
            if ($absensiHariIni->waktu_masuk && !$absensiHariIni->waktu_pulang) {
                $bisaAbsenPulang = true;  // Bisa absen pulang
            }
        } else {
            // Belum ada data absensi
            $bisaAbsenMasuk = true;  // Bisa absen masuk
        }

        // Flash message testing mode
        session()->flash('mode', '🔧 TESTING MODE - Validasi waktu DIMATIKAN, bisa absen kapan saja');

        return view('guru.absensi', compact('absensiHariIni', 'bisaAbsenMasuk', 'bisaAbsenPulang'));
    }

    /**
     * Proses Absen Masuk - TESTING MODE
     * Validasi waktu NONAKTIF
     */
    public function absenMasuk(Request $request)
    {
        \Log::info('=== TESTING: ABSEN MASUK ===');
        \Log::info('User ID: ' . auth()->id());

        try {
            $request->validate([
                'foto' => 'required|string'
            ]);

            $user = auth()->user();
            $today = Carbon::today();
            $now = Carbon::now();

            // Cek apakah sudah absen hari ini
            $existing = Absensi::where('user_id', $user->id)
                ->whereDate('tanggal', $today)
                ->first();

            if ($existing) {
                return response()->json([
                    'success' => false,
                    'message' => 'Anda sudah melakukan absen masuk hari ini'
                ], 400);
            }

            // TESTING MODE - SKIP validasi waktu (langsung proses)

            // Proses foto base64
            $imageData = $request->foto;
            $imageData = str_replace('data:image/png;base64,', '', $imageData);
            $imageData = str_replace(' ', '+', $imageData);
            $imageName = 'absensi/masuk_' . $user->id . '_' . $today->format('Ymd_His') . '.png';

            if (!Storage::disk('public')->exists('absensi')) {
                Storage::disk('public')->makeDirectory('absensi');
            }

            Storage::disk('public')->put($imageName, base64_decode($imageData));

            // Testing mode: status selalu tepat waktu
            $status = 'tepat_waktu';

            // Simpan absensi
            $absensi = Absensi::create([
                'user_id' => $user->id,
                'tanggal' => $today,
                'waktu_masuk' => $now,
                'foto_masuk' => $imageName,
                'status_masuk' => $status,
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent()
            ]);

            \Log::info('Testing: Absensi berhasil disimpan! ID: ' . $absensi->id);

            return response()->json([
                'success' => true,
                'message' => '✅ Absen masuk berhasil (Testing Mode)',
                'status' => $status,
                'waktu' => $now->format('H:i:s')
            ]);

        } catch (\Exception $e) {
            \Log::error('Testing: Error absen masuk: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Proses Absen Pulang - TESTING MODE
     * Validasi waktu NONAKTIF
     */
    public function absenPulang(Request $request)
    {
        \Log::info('=== TESTING: ABSEN PULANG ===');

        try {
            $request->validate([
                'foto' => 'required|string'
            ]);

            $user = auth()->user();
            $today = Carbon::today();
            $now = Carbon::now();

            $absensi = Absensi::where('user_id', $user->id)
                ->whereDate('tanggal', $today)
                ->first();

            if (!$absensi) {
                return response()->json([
                    'success' => false,
                    'message' => 'Anda belum absen masuk hari ini'
                ], 400);
            }

            if ($absensi->waktu_pulang) {
                return response()->json([
                    'success' => false,
                    'message' => 'Anda sudah absen pulang hari ini'
                ], 400);
            }

            // TESTING MODE - SKIP validasi waktu

            // Proses foto
            $imageData = $request->foto;
            $imageData = str_replace('data:image/png;base64,', '', $imageData);
            $imageData = str_replace(' ', '+', $imageData);
            $imageName = 'absensi/pulang_' . $user->id . '_' . $today->format('Ymd_His') . '.png';

            Storage::disk('public')->put($imageName, base64_decode($imageData));

            $status = 'tepat_waktu';

            $absensi->update([
                'waktu_pulang' => $now,
                'foto_pulang' => $imageName,
                'status_pulang' => $status
            ]);

            \Log::info('Testing: Absen pulang berhasil! ID: ' . $absensi->id);

            return response()->json([
                'success' => true,
                'message' => '✅ Absen pulang berhasil (Testing Mode)',
                'status' => $status,
                'waktu' => $now->format('H:i:s')
            ]);

        } catch (\Exception $e) {
            \Log::error('Testing: Error absen pulang: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Riwayat Absensi
     */
    public function riwayat()
    {
        $absensi = Absensi::where('user_id', auth()->id())
            ->orderBy('tanggal', 'desc')
            ->paginate(15);

        $totalKehadiran = Absensi::where('user_id', auth()->id())
            ->whereNotNull('waktu_masuk')
            ->count();

        $totalTerlambat = Absensi::where('user_id', auth()->id())
            ->where('status_masuk', 'terlambat')
            ->count();

        $bulanIni = Absensi::where('user_id', auth()->id())
            ->whereYear('tanggal', Carbon::now()->year)
            ->whereMonth('tanggal', Carbon::now()->month)
            ->whereNotNull('waktu_masuk')
            ->count();

        return view('guru.riwayat', compact(
            'absensi',
            'totalKehadiran',
            'totalTerlambat',
            'bulanIni'
        ));
    }

    /**
     * Jadwal Saya
     */
    public function jadwalSaya()
    {
        $jadwal = Jadwal::with(['kelas', 'mapel'])
            ->where('guru_id', auth()->id())
            ->orderByRaw("FIELD(hari, 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu')")
            ->get();

        $hariIni = Carbon::now()->locale('id')->dayName;
        $jadwalHariIni = $jadwal->where('hari', $hariIni);

        $totalJamMingguan = 0;
        foreach ($jadwal as $j) {
            $start = Carbon::parse($j->jam_mulai);
            $end = Carbon::parse($j->jam_selesai);
            $totalJamMingguan += $end->diffInHours($start);
        }

        return view('guru.jadwal', compact(
            'jadwal',
            'jadwalHariIni',
            'hariIni',
            'totalJamMingguan'
        ));
    }
}
