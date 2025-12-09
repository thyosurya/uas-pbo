<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use App\Models\Mahasiswa;
use App\Models\Prestasi;

class AdminDashboardController extends Controller
{
    /**
     * Pastikan hanya admin yang sudah login bisa mengakses controller ini.
     * * Catatan: Ini adalah "perlindungan ganda". Rute Anda di web.php
     * sudah melindunginya, tapi ini adalah praktik yang baik.
     */
    public function __construct()
    {
        $this->middleware('auth:admin');
    }

    /**
     * Tampilkan halaman dashboard untuk admin.
     */
    public function index()
    {
        // Ambil data admin yang sedang login
        $admin = Auth::guard('admin')->user();

        // Dynamic metrics for the dashboard
        $totalMahasiswa = Mahasiswa::count();
        $totalPrestasi = Prestasi::count();
        $mahasiswaBerprestasi = Prestasi::distinct('nim')->count('nim');
        $presentaseBerprestasi = $totalMahasiswa > 0
            ? round(($mahasiswaBerprestasi / $totalMahasiswa) * 100)
            : 0;

        // Grouped counts by tingkat
        $countsByTingkat = Prestasi::select('tingkat', DB::raw('count(*) as total'))
            ->groupBy('tingkat')
            ->pluck('total', 'tingkat')
            ->toArray();

        // Tampilkan view dan kirim data
        return view('admin.dashboard', [
            'admin' => $admin,
            'totalMahasiswa' => $totalMahasiswa,
            'totalPrestasi' => $totalPrestasi,
            'mahasiswaBerprestasi' => $mahasiswaBerprestasi,
            'presentaseBerprestasi' => $presentaseBerprestasi,
            'countsByTingkat' => $countsByTingkat,
        ]);
        
        // Versi simpel jika tidak butuh kirim data:
        // return view('admin.dashboard');
    }

    // Anda bisa tambahkan method lain di sini, misal:
    // public function showUsers() { ... }
    // public function settings() { ... }

    /**
     * Halaman daftar/overview Mahasiswa (untuk admin).
     */
    public function mahasiswa()
    {
        $mahasiswas = Mahasiswa::orderBy('nama')->get();
        return view('admin.mahasiswa', [
            'mahasiswas' => $mahasiswas,
        ]);
    }

    /**
     * Halaman kelola Prestasi (untuk admin).
     */
    public function prestasi()
    {
        $prestasi = Prestasi::with('mahasiswa')
            ->orderByDesc('id_prestasi')
            ->get();

        return view('admin.prestasi', [
            'prestasi' => $prestasi,
        ]);
    }

    /**
     * Halaman cetak laporan (admin) dengan filter dinamis.
     */
    public function laporan(Request $request)
    {
        // Ambil opsi filter dari database
        $tahunOptions = Cache::remember('laporan:tahunOptions', 600, function () {
            return Prestasi::select('tahun')
                ->distinct()
                ->orderByDesc('tahun')
                ->pluck('tahun')
                ->toArray();
        });

        $tingkatOptions = Cache::remember('laporan:tingkatOptions', 600, function () {
            return Prestasi::select('tingkat')
                ->distinct()
                ->orderBy('tingkat')
                ->pluck('tingkat')
                ->toArray();
        });

        $prodiOptions = Cache::remember('laporan:prodiOptions', 600, function () {
            return Mahasiswa::select('prodi')
                ->distinct()
                ->orderBy('prodi')
                ->pluck('prodi')
                ->toArray();
        });

        // Baca filter dari query string
        $filters = [
            'tahun' => $request->query('tahun'),
            'tingkat' => $request->query('tingkat'),
            'prodi' => $request->query('prodi'),
        ];

        // Validasi sederhana: jika nilai tidak ada di opsi, jadikan null
        if ($filters['tahun'] && !in_array($filters['tahun'], $tahunOptions)) {
            $filters['tahun'] = null;
        }
        if ($filters['tingkat'] && !in_array($filters['tingkat'], $tingkatOptions)) {
            $filters['tingkat'] = null;
        }
        if ($filters['prodi'] && !in_array($filters['prodi'], $prodiOptions)) {
            $filters['prodi'] = null;
        }

        // Query total data sesuai filter
        $query = Prestasi::query();

        if ($filters['tahun']) {
            $query->where('tahun', $filters['tahun']);
        }
        if ($filters['tingkat']) {
            $query->where('tingkat', $filters['tingkat']);
        }
        if ($filters['prodi']) {
            $query->whereHas('mahasiswa', function ($q) use ($filters) {
                $q->where('prodi', $filters['prodi']);
            });
        }

        $cacheKey = 'laporan:total:' . md5(json_encode($filters));
        $total = Cache::remember($cacheKey, 60, function () use ($query) {
            return $query->count();
        });

        return view('admin.laporan', [
            'tahunOptions' => $tahunOptions,
            'tingkatOptions' => $tingkatOptions,
            'prodiOptions' => $prodiOptions,
            'filters' => $filters,
            'total' => $total,
        ]);
    }
}
