<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Poli;
use App\Models\KunjunganPasien;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;

class DashboardController extends Controller
{
    /**
     * Tampilkan dashboard utama dengan data langsung (No AJAX)
     */
    public function index()
    {
        $today = Carbon::today();
        $sameDayLastWeek = Carbon::today()->subDays(7);

        // Get data langsung (server-side)
        // Query optimized dengan groupBy
        $todayData = KunjunganPasien::select('poli_id', DB::raw('count(*) as total'))
            ->whereDate('tanggal_kunjungan', $today)
            ->groupBy('poli_id')
            ->pluck('total', 'poli_id');
        
        $lastWeekData = KunjunganPasien::select('poli_id', DB::raw('count(*) as total'))
            ->whereDate('tanggal_kunjungan', $sameDayLastWeek)
            ->groupBy('poli_id')
            ->pluck('total', 'poli_id');
        
        $polis = Poli::active()->get();
        
        // Statistics
        $totalToday = $todayData->sum();
        $totalLastWeek = $lastWeekData->sum();
        $difference = $totalToday - $totalLastWeek;
        $percentageChange = $totalLastWeek > 0 
            ? round(($difference / $totalLastWeek) * 100, 2) 
            : 0;

        // Poli tersibuk
        $busiestPoliId = $todayData->sortDesc()->keys()->first();
        $busiestPoli = $busiestPoliId ? Poli::find($busiestPoliId) : null;

        // Poli comparison
        $poliComparison = $polis->map(function ($poli) use ($todayData, $lastWeekData) {
            $todayCount = $todayData->get($poli->id, 0);
            $lastWeekCount = $lastWeekData->get($poli->id, 0);
            $diff = $todayCount - $lastWeekCount;
            $percent = $lastWeekCount > 0 ? round(($diff / $lastWeekCount) * 100, 2) : 0;

            return [
                'nama_poli' => $poli->nama_poli,
                'kode_poli' => $poli->kode_poli,
                'today' => $todayCount,
                'last_week' => $lastWeekCount,
                'difference' => $diff,
                'percentage_change' => $percent,
            ];
        });

        // Trend 7 hari
        $dailyCounts = KunjunganPasien::select(
                DB::raw('date(tanggal_kunjungan) as tanggal'),
                DB::raw('count(*) as total')
            )
            ->whereBetween('tanggal_kunjungan', [Carbon::today()->subDays(6), Carbon::today()])
            ->groupBy(DB::raw('date(tanggal_kunjungan)'))
            ->pluck('total', 'tanggal');
        
        $trend = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $dateKey = $date->format('Y-m-d');
            $trend[] = [
                'date' => $dateKey,
                'date_formatted' => $date->format('d M'),
                'count' => $dailyCounts->get($dateKey, 0)
            ];
        }

        // Additional statistics
        $stats = KunjunganPasien::select(
                DB::raw('SUM(CASE WHEN jenis_kunjungan = \'baru\' THEN 1 ELSE 0 END) as pasien_baru'),
                DB::raw('SUM(CASE WHEN jenis_kunjungan = \'kontrol\' THEN 1 ELSE 0 END) as pasien_kontrol')
            )
            ->whereDate('tanggal_kunjungan', $today)
            ->first();

        $totalMonthly = KunjunganPasien::whereMonth('tanggal_kunjungan', $today->month)
            ->whereYear('tanggal_kunjungan', $today->year)
            ->count();

        // Pass data ke view
        return view('dashboard.index', [
            'totalToday' => $totalToday,
            'totalLastWeek' => $totalLastWeek,
            'difference' => $difference,
            'percentageChange' => $percentageChange,
            'busiestPoli' => $busiestPoli ? [
                'name' => $busiestPoli->nama_poli,
                'count' => $todayData->get($busiestPoliId, 0)
            ] : null,
            'lastWeekDate' => $sameDayLastWeek->format('d M Y'),
            'lastWeekDayName' => $sameDayLastWeek->translatedFormat('l'),
            'poliComparison' => $poliComparison,
            'trend' => $trend,
            'pasienBaru' => $stats->pasien_baru ?? 0,
            'pasienKontrol' => $stats->pasien_kontrol ?? 0,
            'totalMonthly' => $totalMonthly,
            'currentMonth' => $today->format('F Y'),
        ]);
    }

    /**
     * Dashboard Vue.js version (DISABLED - using server-side rendering)
     */
    public function vueIndex()
    {
        return redirect()->route('dashboard');
    }

    /**
     * API: Refresh dashboard data
     * Clear cache dan redirect untuk mendapatkan data fresh
     */
    public function refreshData()
    {
        try {
            // Clear cache untuk dashboard hari ini
            $cacheKey = 'dashboard_data_' . Carbon::today()->format('Y-m-d');
            Cache::forget($cacheKey);
            
            return response()->json([
                'success' => true,
                'message' => 'Data berhasil direfresh',
                'redirect' => route('dashboard'),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal refresh data',
                'error' => $e->getMessage(),
            ], 500);
        }
    }





    /**
     * Tampilkan halaman laporan bulanan
     */
    public function laporanBulanan()
    {
        return view('dashboard.laporan-bulanan');
    }

    /**
     * API: Get laporan kunjungan bulanan
     * OPTIMIZED: Single query dengan groupBy
     */
    public function getLaporanBulanan(Request $request)
    {
        // Ambil bulan & tahun dari request, default = bulan ini
        $month = $request->input('month', Carbon::now()->month);
        $year = $request->input('year', Carbon::now()->year);

        // Tanggal awal dan akhir bulan
        $startDate = Carbon::create($year, $month, 1)->startOfMonth();
        $endDate = Carbon::create($year, $month, 1)->endOfMonth();

        // OPTIMIZED: Single query untuk laporan harian dengan groupBy (SQLite compatible)
        $dailyCounts = KunjunganPasien::select(
                DB::raw('date(tanggal_kunjungan) as tanggal'),
                DB::raw('count(*) as jumlah')
            )
            ->whereBetween('tanggal_kunjungan', [$startDate, $endDate])
            ->groupBy(DB::raw('date(tanggal_kunjungan)'))
            ->pluck('jumlah', 'tanggal');

        // Build array dengan semua tanggal (termasuk yang 0)
        $laporanHarian = [];
        $totalBulan = 0;
        
        for ($date = $startDate->copy(); $date <= $endDate; $date->addDay()) {
            $dateKey = $date->format('Y-m-d');
            $jumlah = $dailyCounts->get($dateKey, 0);
            
            $laporanHarian[] = [
                'tanggal' => $dateKey,
                'hari' => $date->translatedFormat('l'),
                'tanggal_formatted' => $date->format('d M Y'),
                'jumlah' => $jumlah,
            ];
            
            $totalBulan += $jumlah;
        }

        // OPTIMIZED: Data per poli dengan single query
        $laporanPerPoli = Poli::active()
            ->withCount([
                'kunjunganPasiens as total' => function ($query) use ($startDate, $endDate) {
                    $query->whereBetween('tanggal_kunjungan', [$startDate, $endDate]);
                }
            ])
            ->orderBy('total', 'desc')
            ->get()
            ->map(function ($poli) {
                return [
                    'nama_poli' => $poli->nama_poli,
                    'total' => $poli->total,
                ];
            });

        // OPTIMIZED: Statistik dengan single query (SQLite compatible)
        $stats = KunjunganPasien::select(
                DB::raw('SUM(CASE WHEN jenis_kunjungan = \'baru\' THEN 1 ELSE 0 END) as pasien_baru'),
                DB::raw('SUM(CASE WHEN jenis_kunjungan = \'kontrol\' THEN 1 ELSE 0 END) as pasien_kontrol')
            )
            ->whereBetween('tanggal_kunjungan', [$startDate, $endDate])
            ->first();

        return response()->json([
            'success' => true,
            'data' => [
                'periode' => [
                    'bulan' => $startDate->translatedFormat('F'),
                    'tahun' => $year,
                    'bulan_tahun' => $startDate->translatedFormat('F Y'),
                    'jumlah_hari' => $startDate->daysInMonth,
                ],
                'laporan_harian' => $laporanHarian,
                'laporan_per_poli' => $laporanPerPoli,
                'summary' => [
                    'total_kunjungan' => $totalBulan,
                    'rata_rata_harian' => round($totalBulan / $startDate->daysInMonth, 1),
                    'pasien_baru' => $stats->pasien_baru ?? 0,
                    'pasien_kontrol' => $stats->pasien_kontrol ?? 0,
                    'hari_tersibuk' => collect($laporanHarian)->sortByDesc('jumlah')->first(),
                    'hari_tersepi' => collect($laporanHarian)->sortBy('jumlah')->first(),
                ],
            ]
        ]);
    }

    /**
     * API: Get data lengkap untuk export CSV dashboard
     * OPTIMIZED: Minimal queries dengan groupBy
     */
    public function getExportCSVData()
    {
        $today = Carbon::today();
        $sameDayLastWeek = Carbon::today()->subDays(7);
        
        // OPTIMIZED: Single query untuk data harian hari ini & minggu lalu
        $todayData = KunjunganPasien::select('poli_id', DB::raw('count(*) as total'))
            ->whereDate('tanggal_kunjungan', $today)
            ->groupBy('poli_id')
            ->pluck('total', 'poli_id');
        
        $lastWeekData = KunjunganPasien::select('poli_id', DB::raw('count(*) as total'))
            ->whereDate('tanggal_kunjungan', $sameDayLastWeek)
            ->groupBy('poli_id')
            ->pluck('total', 'poli_id');
        
        // OPTIMIZED: Single query untuk data bulanan per poli
        $monthlyData = KunjunganPasien::select('poli_id', DB::raw('count(*) as total'))
            ->whereMonth('tanggal_kunjungan', $today->month)
            ->whereYear('tanggal_kunjungan', $today->year)
            ->groupBy('poli_id')
            ->pluck('total', 'poli_id');
        
        // Get all poli
        $polis = Poli::active()->get();
        
        // Build data arrays
        $poliHarian = $polis->map(function ($poli) use ($todayData, $lastWeekData) {
            $todayCount = $todayData->get($poli->id, 0);
            $lastWeekCount = $lastWeekData->get($poli->id, 0);
            $difference = $todayCount - $lastWeekCount;
            $percentageChange = $lastWeekCount > 0 
                ? round(($difference / $lastWeekCount) * 100, 2) 
                : 0;
            
            return [
                'nama_poli' => $poli->nama_poli,
                'kode_poli' => $poli->kode_poli,
                'today' => $todayCount,
                'last_week' => $lastWeekCount,
                'difference' => $difference,
                'percentage_change' => $percentageChange,
            ];
        })->toArray();
        
        $poliBulanan = $polis->map(function ($poli) use ($monthlyData) {
            return [
                'nama_poli' => $poli->nama_poli,
                'kode_poli' => $poli->kode_poli,
                'total_monthly' => $monthlyData->get($poli->id, 0),
            ];
        })->toArray();
        
        // OPTIMIZED: Summary dengan aggregated queries
        $totalToday = $todayData->sum();
        $totalLastWeek = $lastWeekData->sum();
        $totalMonthly = $monthlyData->sum();
        
        // Single query untuk pasien baru & kontrol (SQLite compatible)
        $stats = KunjunganPasien::select(
                DB::raw('SUM(CASE WHEN jenis_kunjungan = \'baru\' THEN 1 ELSE 0 END) as pasien_baru'),
                DB::raw('SUM(CASE WHEN jenis_kunjungan = \'kontrol\' THEN 1 ELSE 0 END) as pasien_kontrol')
            )
            ->whereMonth('tanggal_kunjungan', $today->month)
            ->whereYear('tanggal_kunjungan', $today->year)
            ->first();
        
        // Poli tersibuk hari ini
        $busiestPoliId = $todayData->sortDesc()->keys()->first();
        $busiestPoli = $busiestPoliId ? Poli::find($busiestPoliId) : null;
        
        // Info hari
        $todayDayName = $today->translatedFormat('l');
        $lastWeekDayName = $sameDayLastWeek->translatedFormat('l');
        
        return response()->json([
            'success' => true,
            'data' => [
                'periode' => [
                    'today' => $today->format('d M Y'),
                    'last_week' => $sameDayLastWeek->format('d M Y'),
                    'today_day_name' => $todayDayName,
                    'last_week_day_name' => $lastWeekDayName,
                    'bulan' => $today->translatedFormat('F'),
                    'tahun' => $today->year,
                    'bulan_tahun' => $today->translatedFormat('F Y'),
                    'jumlah_hari' => $today->daysInMonth,
                ],
                'poli_harian' => $poliHarian,
                'poli_bulanan' => $poliBulanan,
                'summary' => [
                    'total_today' => $totalToday,
                    'total_last_week' => $totalLastWeek,
                    'total_monthly' => $totalMonthly,
                    'rata_rata_harian' => round($totalMonthly / $today->daysInMonth, 1),
                    'pasien_baru' => $stats->pasien_baru ?? 0,
                    'pasien_kontrol' => $stats->pasien_kontrol ?? 0,
                    'poli_tersibuk' => $busiestPoli ? [
                        'nama' => $busiestPoli->nama_poli,
                        'jumlah' => $todayData->get($busiestPoliId, 0),
                    ] : ['nama' => '-', 'jumlah' => 0],
                ],
            ]
        ]);
    }

    /**
     * API: Export data pasien bulanan (CSV format)
     * Optimized untuk export langsung, tidak return JSON
     */
    public function exportPasienBulanan(Request $request)
    {
        $month = $request->input('month', Carbon::now()->month);
        $year = $request->input('year', Carbon::now()->year);

        $startDate = Carbon::create($year, $month, 1)->startOfMonth();
        $endDate = Carbon::create($year, $month, 1)->endOfMonth();

        // Query optimized: select only needed columns
        $pasiens = KunjunganPasien::whereBetween('tanggal_kunjungan', [$startDate, $endDate])
            ->with('poli:id,nama_poli')
            ->select([
                'id',
                'poli_id',
                'no_rm',
                'nama_pasien',
                'jenis_kunjungan',
                'tanggal_kunjungan',
            ])
            ->orderBy('tanggal_kunjungan', 'asc')
            ->get();

        // Generate CSV
        $csv = "No,No RM,Nama Pasien,Tanggal Kunjungan,Poli,Jenis Kunjungan\n";
        
        foreach ($pasiens as $index => $pasien) {
            $csv .= sprintf(
                '%d,"%s","%s","%s","%s","%s"' . "\n",
                $index + 1,
                $pasien->no_rm ?? '',
                str_replace('"', '""', $pasien->nama_pasien),
                $pasien->tanggal_kunjungan->format('d/m/Y'),
                $pasien->poli ? str_replace('"', '""', $pasien->poli->nama_poli) : '',
                ucfirst($pasien->jenis_kunjungan)
            );
        }

        // Return as downloadable CSV
        $filename = sprintf(
            'data-pasien-%s-%d.csv',
            strtolower($startDate->translatedFormat('F')),
            $year
        );

        return response($csv, 200)
            ->header('Content-Type', 'text/csv; charset=UTF-8')
            ->header('Content-Disposition', 'attachment; filename="' . $filename . '"')
            ->header('Cache-Control', 'no-cache, no-store, must-revalidate')
            ->header('Pragma', 'no-cache')
            ->header('Expires', '0');
    }
}
