<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Poli;
use App\Models\KunjunganPasien;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * Tampilkan dashboard utama
     */
    public function index()
    {
        return view('dashboard.index');
    }

    /**
     * API: Get data statistik dashboard
     */
    public function getStatistics()
    {
        $today = Carbon::today();
        $yesterday = Carbon::yesterday();

        // Total kunjungan hari ini
        $totalToday = KunjunganPasien::today()->count();
        
        // Total kunjungan kemarin
        $totalYesterday = KunjunganPasien::yesterday()->count();
        
        // Selisih
        $difference = $totalToday - $totalYesterday;
        $percentageChange = $totalYesterday > 0 
            ? round(($difference / $totalYesterday) * 100, 2) 
            : 0;

        // Poli tersibuk hari ini
        $busiestPoli = KunjunganPasien::today()
            ->select('poli_id', DB::raw('count(*) as total'))
            ->groupBy('poli_id')
            ->orderBy('total', 'desc')
            ->with('poli')
            ->first();

        return response()->json([
            'success' => true,
            'data' => [
                'total_today' => $totalToday,
                'total_yesterday' => $totalYesterday,
                'difference' => $difference,
                'percentage_change' => $percentageChange,
                'busiest_poli' => $busiestPoli ? [
                    'name' => $busiestPoli->poli->nama_poli,
                    'count' => $busiestPoli->total
                ] : null,
                'yesterday_date' => $yesterday->format('d M Y'),
            ]
        ]);
    }

    /**
     * API: Get perbandingan kunjungan per poli (hari ini vs kemarin)
     */
    public function getPoliComparison()
    {
        $polis = Poli::active()->get();
        $today = Carbon::today();
        $yesterday = Carbon::yesterday();

        $data = [];
        
        foreach ($polis as $poli) {
            $todayCount = KunjunganPasien::where('poli_id', $poli->id)
                ->today()
                ->count();
            
            $yesterdayCount = KunjunganPasien::where('poli_id', $poli->id)
                ->yesterday()
                ->count();
            
            $difference = $todayCount - $yesterdayCount;
            $percentageChange = $yesterdayCount > 0 
                ? round(($difference / $yesterdayCount) * 100, 2) 
                : 0;

            $data[] = [
                'id' => $poli->id,
                'nama_poli' => $poli->nama_poli,
                'kode_poli' => $poli->kode_poli,
                'today' => $todayCount,
                'yesterday' => $yesterdayCount,
                'difference' => $difference,
                'percentage_change' => $percentageChange,
            ];
        }

        return response()->json([
            'success' => true,
            'data' => $data
        ]);
    }

    /**
     * API: Get trend kunjungan 7 hari terakhir
     */
    public function getTrend()
    {
        $endDate = Carbon::today();
        $startDate = Carbon::today()->subDays(6);

        $data = [];
        
        for ($date = $startDate->copy(); $date <= $endDate; $date->addDay()) {
            $count = KunjunganPasien::whereDate('tanggal_kunjungan', $date)
                ->count();
            
            $data[] = [
                'date' => $date->format('Y-m-d'),
                'date_formatted' => $date->format('d M'),
                'count' => $count
            ];
        }

        return response()->json([
            'success' => true,
            'data' => $data
        ]);
    }

    /**
     * API: Get detail kunjungan per poli dengan perbandingan
     */
    public function getDetailTable()
    {
        return $this->getPoliComparison();
    }

    /**
     * API: Get statistik tambahan (card baru)
     */
    public function getAdditionalStatistics()
    {
        $today = Carbon::today();
        
        // Pasien baru vs kontrol hari ini
        $pasienBaru = KunjunganPasien::today()
            ->where('jenis_kunjungan', 'baru')
            ->count();
        
        $pasienKontrol = KunjunganPasien::today()
            ->where('jenis_kunjungan', 'kontrol')
            ->count();
        
        // Total pasien bulan ini
        $totalMonthly = KunjunganPasien::whereMonth('tanggal_kunjungan', $today->month)
            ->whereYear('tanggal_kunjungan', $today->year)
            ->count();
        
        // Pasien yang sedang menunggu
        $waitingPatients = KunjunganPasien::today()
            ->where('status', 'menunggu')
            ->count();
        
        return response()->json([
            'success' => true,
            'data' => [
                'pasien_baru' => $pasienBaru,
                'pasien_kontrol' => $pasienKontrol,
                'total_monthly' => $totalMonthly,
                'current_month' => $today->format('F Y'),
                'waiting_patients' => $waitingPatients,
            ]
        ]);
    }

    /**
     * API: Get data lengkap untuk dashboard (single request)
     */
    public function getDashboardData()
    {
        return response()->json([
            'success' => true,
            'data' => [
                'statistics' => $this->getStatistics()->getData()->data,
                'poli_comparison' => $this->getPoliComparison()->getData()->data,
                'trend' => $this->getTrend()->getData()->data,
                'additional_statistics' => $this->getAdditionalStatistics()->getData()->data,
            ]
        ]);
    }
}
