<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // <-- Jangan lupa import Auth
use App\Models\Prestasi;
use Illuminate\Support\Facades\DB;

class MahasiswaDashboardController extends Controller
{
    /**
     * Pastikan hanya mahasiswa yang sudah login bisa mengakses controller ini.
     */
    public function __construct()
    {
        $this->middleware('auth:mahasiswa');
    }

    /**
     * Tampilkan halaman dashboard untuk mahasiswa.
     */
    public function index()
    {
        // Ambil data mahasiswa yang sedang login
        $mahasiswa = Auth::guard('mahasiswa')->user();

        // Hitung total prestasi mahasiswa
        $totalPrestasi = Prestasi::where('nim', $mahasiswa->nim)->count();

        // Ambil prestasi terbaru (maks 5)
        $recentPrestasi = Prestasi::where('nim', $mahasiswa->nim)
            ->orderByDesc('tahun')
            ->orderByDesc('id_prestasi')
            ->limit(5)
            ->get();

        // Distribusi prestasi per tingkat
        $countsByTingkat = Prestasi::where('nim', $mahasiswa->nim)
            ->select('tingkat')
            ->selectRaw('COUNT(*) as total')
            ->groupBy('tingkat')
            ->pluck('total', 'tingkat')
            ->toArray();

        // Tentukan tingkat tertinggi (Internasional > Nasional > Universitas)
        $rank = ['Universitas' => 1, 'Nasional' => 2, 'Internasional' => 3];
        $tingkatTertinggi = null;
        foreach ($countsByTingkat as $tingkat => $cnt) {
            if ($tingkatTertinggi === null || ($rank[$tingkat] ?? 0) > ($rank[$tingkatTertinggi] ?? 0)) {
                $tingkatTertinggi = $tingkat;
            }
        }

        return view('mahasiswa.dashboard', [
            'mahasiswa' => $mahasiswa,
            'totalPrestasi' => $totalPrestasi,
            'recentPrestasi' => $recentPrestasi,
            'countsByTingkat' => $countsByTingkat,
            'tingkatTertinggi' => $tingkatTertinggi,
        ]);
    }

    /**
     * Halaman daftar prestasi mahasiswa yang login.
     */
    public function prestasi()
    {
        $mahasiswa = Auth::guard('mahasiswa')->user();

        $prestasi = Prestasi::where('nim', $mahasiswa->nim)
            ->orderByDesc('tahun')
            ->orderByDesc('id_prestasi')
            ->get();

        $totalPrestasi = $prestasi->count();

        return view('mahasiswa.prestasi', [
            'mahasiswa' => $mahasiswa,
            'prestasi' => $prestasi,
            'totalPrestasi' => $totalPrestasi,
        ]);
    }

    /**
     * Halaman rekap prestasi: statistik dan visualisasi sederhana.
     */
    public function rekap()
    {
        $mahasiswa = Auth::guard('mahasiswa')->user();

        // Total prestasi
        $totalPrestasi = Prestasi::where('nim', $mahasiswa->nim)->count();

        // Distribusi per tingkat
        $countsByTingkat = Prestasi::where('nim', $mahasiswa->nim)
            ->select('tingkat')
            ->selectRaw('COUNT(*) as total')
            ->groupBy('tingkat')
            ->pluck('total', 'tingkat')
            ->toArray();

        // Tingkat tertinggi
        $rank = ['Universitas' => 1, 'Nasional' => 2, 'Internasional' => 3];
        $tingkatTertinggi = null;
        foreach ($countsByTingkat as $tingkat => $cnt) {
            if ($tingkatTertinggi === null || ($rank[$tingkat] ?? 0) > ($rank[$tingkatTertinggi] ?? 0)) {
                $tingkatTertinggi = $tingkat;
            }
        }

        // Prestasi tahun berjalan
        $currentYear = (int) now()->year;
        $prestasiTahunIni = Prestasi::where('nim', $mahasiswa->nim)->where('tahun', $currentYear)->count();

        // Jumlah kategori berbeda
        $kategoriCounts = Prestasi::where('nim', $mahasiswa->nim)
            ->whereNotNull('kategori')
            ->select('kategori')
            ->selectRaw('COUNT(*) as total')
            ->groupBy('kategori')
            ->orderByDesc('total')
            ->get();
        $distinctKategori = $kategoriCounts->count();

        // Siapkan 2 segmen untuk pie chart: kategori teratas dan sisanya
        $top1 = $kategoriCounts->first();
        $sumAll = max(1, $kategoriCounts->sum('total'));
        $top1Count = $top1->total ?? 0;
        $otherCount = max(0, $sumAll - $top1Count);
        $top1Percent = round(($top1Count / $sumAll) * 100);
        $otherPercent = 100 - $top1Percent;

        $pieGradient = "conic-gradient(#2a9d8f 0% {$top1Percent}%, #007bff {$top1Percent}% 100%)";
        $kategoriLegend = [
            ['label' => $top1->kategori ?? 'Kategori A', 'percent' => $top1Percent, 'class' => 'dot-green'],
            ['label' => $otherCount > 0 ? 'Lainnya' : '—', 'percent' => $otherPercent, 'class' => 'dot-blue'],
        ];

        // Tren per tahun (maks 5 tahun terbaru)
        $countsByYear = Prestasi::where('nim', $mahasiswa->nim)
            ->select('tahun')
            ->selectRaw('COUNT(*) as total')
            ->groupBy('tahun')
            ->orderBy('tahun')
            ->get();
        $lastYears = $countsByYear->pluck('tahun')->sort()->values();
        if ($lastYears->count() > 5) {
            $lastYears = $lastYears->slice(-5)->values();
        }
        $seriesYear = [];
        $maxYearCount = 1;
        foreach ($lastYears as $th) {
            $cnt = (int) ($countsByYear->firstWhere('tahun', $th)->total ?? 0);
            $seriesYear[] = ['tahun' => (int)$th, 'count' => $cnt];
            if ($cnt > $maxYearCount) $maxYearCount = $cnt;
        }
        foreach ($seriesYear as &$point) {
            $point['height'] = (int) round(($point['count'] / $maxYearCount) * 100);
        }
        unset($point);

        return view('mahasiswa.rekap', [
            'mahasiswa' => $mahasiswa,
            'totalPrestasi' => $totalPrestasi,
            'countsByTingkat' => $countsByTingkat,
            'tingkatTertinggi' => $tingkatTertinggi,
            'prestasiTahunIni' => $prestasiTahunIni,
            'distinctKategori' => $distinctKategori,
            'pieGradient' => $pieGradient,
            'kategoriLegend' => $kategoriLegend,
            'seriesYear' => $seriesYear,
        ]);
    }

    // Anda bisa tambahkan method lain di sini, misal:
    // public function lihatKRS() { ... }
    // public function lihatNilai() { ... }
}
