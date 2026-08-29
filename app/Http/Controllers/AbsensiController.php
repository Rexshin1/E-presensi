<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Absensi;
use App\Models\LokasiKantor;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class AbsensiController extends Controller
{
    // Default Fallback Koordinat Kantor
    private $officeLat = -7.084442;
    private $officeLng = 111.961702;
    private $maxRadiusMeters = 50;

    /**
     * Mengambil Lokasi Kantor Aktif dari Database
     */
    private function getActiveOfficeLocation()
    {
        $lokasi = null;
        try {
            $lokasi = LokasiKantor::where('is_active', true)->first()
                   ?? LokasiKantor::first();
        } catch (\Exception $e) {
            // Fallback jika terjadi error/tabel belum ada
        }

        return [
            'lat' => $lokasi ? (double)$lokasi->latitude : $this->officeLat,
            'lng' => $lokasi ? (double)$lokasi->longitude : $this->officeLng,
            'radius' => $lokasi ? (int)$lokasi->radius_meters : $this->maxRadiusMeters,
            'nama' => $lokasi ? $lokasi->nama_lokasi : 'Kantor Utama',
        ];
    }

    /**
     * Menampilkan Dashboard Admin (Rekap Absensi)
     */
    public function index()
    {
        $absensi = Absensi::with('user')->latest()->get();
        return view('admin.dashboard', compact('absensi'));
    }

    public function dashboard()
    {
        $startDate = Carbon::today()->subDays(6);
        $dailyLabels = [];
        $dailyHadir = [];
        $dailyTerlambat = [];

        for ($date = $startDate->copy(); $date->lte(Carbon::today()); $date->addDay()) {
            $dateValue = $date->toDateString();
            $dailyLabels[] = $date->locale('id')->isoFormat('D MMM');
            $dailyHadir[] = Absensi::whereDate('tanggal', $dateValue)->where('status', 'hadir')->count();
            $dailyTerlambat[] = Absensi::whereDate('tanggal', $dateValue)->where('status', 'terlambat')->count();
        }

        return view('admin.dashboard-home', [
            'totalSemua' => Absensi::count(),
            'totalHadir' => Absensi::where('status', 'hadir')->count(),
            'totalTerlambat' => Absensi::where('status', 'terlambat')->count(),
            'hariIni' => Absensi::whereDate('tanggal', Carbon::today())->count(),
            'dailyLabels' => $dailyLabels,
            'dailyHadir' => $dailyHadir,
            'dailyTerlambat' => $dailyTerlambat,
        ]);
    }

    /**
     * Menampilkan Halaman Form Absensi
     */
    /**
     * Menampilkan Halaman Form Absensi
     */
    public function create()
    {
        $office = $this->getActiveOfficeLocation();
        $userId = Auth::id() ?? 1;

        $todayAbsensi = Absensi::where('user_id', $userId)
            ->whereDate('tanggal', Carbon::today())
            ->first();

        return view('absen', [
            'officeLat' => $office['lat'],
            'officeLng' => $office['lng'],
            'maxRadius' => $office['radius'],
            'todayAbsensi' => $todayAbsensi,
        ]);
    }

    /**
     * Memproses Pengiriman Data Absen Masuk / Absen Pulang (POST)
     */
    public function store(Request $request)
    {
        $userId = Auth::id() ?? 1;
        $todayAbsensi = Absensi::where('user_id', $userId)
            ->whereDate('tanggal', Carbon::today())
            ->first();

        // 0. Cegah absensi jika sudah lengkap (Masuk & Pulang) hari ini
        if ($todayAbsensi && $todayAbsensi->jam_keluar) {
            return back()->withErrors([
                'error' => 'Anda sudah melakukan Absen Masuk dan Absen Pulang hari ini.'
            ])->withInput();
        }

        $isPulang = $todayAbsensi && !$todayAbsensi->jam_keluar;

        // 1. Validasi input
        $validator = Validator::make($request->all(), [
            'image' => 'required|string',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
        ], [
            'image.required' => 'Foto absensi wajib diambil.',
            'latitude.required' => 'Koordinat GPS latitude wajib.',
            'longitude.required' => 'Koordinat GPS longitude wajib.',
            'latitude.numeric' => 'Format latitude harus berupa angka.',
            'longitude.numeric' => 'Format longitude harus berupa angka.',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $userLat = (double) $request->input('latitude');
        $userLng = (double) $request->input('longitude');

        // 2. Ambil lokasi kantor aktif & Hitung Jarak menggunakan Rumus Haversine
        $office = $this->getActiveOfficeLocation();
        $distance = $this->calculateHaversineDistance($office['lat'], $office['lng'], $userLat, $userLng);

        // 3. Batalkan jika di luar jangkauan
        if ($distance > $office['radius']) {
            return back()->withErrors([
                'error' => sprintf(
                    'Anda di luar jangkauan area kantor (%s). Jarak Anda: %.2f meter (maksimal %d meter).',
                    $office['nama'],
                    $distance,
                    $office['radius']
                )
            ])->withInput();
        }

        // 4. Proses konversi Base64 Image
        $base64Image = $request->input('image');
        if (preg_match('/^data:image\/(\w+);base64,/', $base64Image, $typeMatches)) {
            $imageType = strtolower($typeMatches[1]);
            
            if (!in_array($imageType, ['jpg', 'jpeg', 'png'])) {
                return back()->withErrors(['image' => 'Format gambar harus jpg, jpeg, atau png.'])->withInput();
            }

            $imageData = substr($base64Image, strpos($base64Image, ',') + 1);
            $imageData = base64_decode($imageData);

            if ($imageData === false) {
                return back()->withErrors(['image' => 'Gagal mendekode data gambar.'])->withInput();
            }
        } else {
            return back()->withErrors(['image' => 'Format data gambar tidak valid.'])->withInput();
        }

        $now = Carbon::now();
        $prefix = $isPulang ? 'absen_pulang_' : 'absen_masuk_';
        $fileName = $prefix . $userId . '_' . time() . '.' . $imageType;
        $filePath = 'absensi/' . $fileName;

        // Simpan ke storage local (disk public)
        Storage::disk('public')->put($filePath, $imageData);

        if ($isPulang) {
            // Update record hari ini untuk Absen Pulang
            $todayAbsensi->update([
                'jam_keluar' => $now->toTimeString(),
                'foto_keluar' => $filePath,
            ]);

            return back()->with([
                'success' => sprintf(
                    'Absen pulang berhasil disimpan jam %s! Jarak Anda: %.2f meter dari kantor.',
                    $now->format('H:i:s'),
                    $distance
                )
            ]);
        } else {
            // Tentukan Status Kehadiran (Contoh: Batas keterlambatan jam 08:00 pagi)
            $jamMasukLimit = Carbon::today()->setHour(8)->setMinute(0)->setSecond(0);
            $status = ($now->greaterThan($jamMasukLimit)) ? 'terlambat' : 'hadir';

            // Simpan Record Absen Masuk ke Database MySQL
            Absensi::create([
                'user_id' => $userId,
                'tanggal' => $now->toDateString(),
                'jam_masuk' => $now->toTimeString(),
                'latitude' => $userLat,
                'longitude' => $userLng,
                'foto_masuk' => $filePath,
                'status' => $status,
            ]);

            return back()->with([
                'success' => sprintf(
                    'Absen masuk berhasil disimpan jam %s! Status: %s. Jarak Anda: %.2f meter dari kantor.',
                    $now->format('H:i:s'),
                    ucfirst($status),
                    $distance
                )
            ]);
        }
    }

    /**
     * Fungsi menghitung jarak Haversine (meter)
     */
    private function calculateHaversineDistance($latitudeFrom, $longitudeFrom, $latitudeTo, $longitudeTo)
    {
        $earthRadius = 6371000; // dalam meter

        $latFrom = deg2rad($latitudeFrom);
        $lonFrom = deg2rad($longitudeFrom);
        $latTo = deg2rad($latitudeTo);
        $lonTo = deg2rad($longitudeTo);

        $latDelta = $latTo - $latFrom;
        $lonDelta = $lonTo - $lonFrom;

        $angle = 2 * asin(sqrt(
            pow(sin($latDelta / 2), 2) +
            cos($latFrom) * cos($latTo) * pow(sin($lonDelta / 2), 2)
        ));

        return $angle * $earthRadius;
    }
}
