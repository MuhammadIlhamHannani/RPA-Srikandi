<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class DetailController extends Controller
{
    public function index(Request $request)
    {
        $dari = $request->filled('dari') ? $request->dari : Carbon::today()->toDateString();
        $sampai = $request->filled('sampai') ? $request->sampai : Carbon::today()->toDateString();

        // ======================
        // 🔹 Pembelian Ayam
        // ======================
        $pembelian = DB::table('pembelian_ayam')
            ->select('jenis_ayam', DB::raw('SUM(jumlah_kg) as total_kg'), DB::raw('SUM(total_pembelian) as total_uang'))
            ->where('user_id', Auth::id())
            ->whereBetween('tanggal', [$dari, $sampai])
            ->groupBy('jenis_ayam')
            ->get();

        $total_kg = $pembelian->sum('total_kg');
        $total_uang = $pembelian->sum('total_uang');

        // ======================
        // 🔸 Penjualan Ayam
        // ======================
        $penjualanRaw = DB::table('penjualan_ayam')
            ->select('jenis', 'bagian', DB::raw('SUM(jumlah_kg) as total_kg'), DB::raw('SUM(total_penjualan) as total_uang'))
            ->where('user_id', Auth::id())
            ->whereBetween('tanggal', [$dari, $sampai])
            ->groupBy('jenis', 'bagian')
            ->orderBy('jenis')
            ->orderBy('bagian')
            ->get();

        $penjualan = $penjualanRaw->groupBy('jenis'); // hasil nested: jenis → bagian

        $totalPenjualanKg = $penjualanRaw->sum('total_kg');
        $totalPenjualanUang = $penjualanRaw->sum('total_uang');
        // Grafik Pembelian: per Jenis (kg dan total uang)
        $pembelianChart = [
        'labels' => $pembelian->pluck('jenis_ayam')->toArray(),
        'kg' => $pembelian->pluck('total_kg')->toArray(),
        'uang' => $pembelian->pluck('total_uang')->toArray(),
];
        // ======================
        // 🔸 Grafik Penjualan (Total Penjualan Uang per Jenis & Bagian)
        // ======================
        $urutanJenis = ['Broiler', 'Baby', 'Red', 'Hibro', 'Lainnya'];
        $urutanBagian = ['Ayam Utuh', 'Dada', 'Paha', 'Kepala', 'Ceker', 'Jeroan'];

        $penjualanChart = [];
        foreach ($urutanBagian as $bagian) {
            $penjualanChart[$bagian] = array_fill_keys($urutanJenis, 0);
        }

        foreach ($penjualanRaw as $item) {
            if (isset($penjualanChart[$item->bagian][$item->jenis])) {
                $penjualanChart[$item->bagian][$item->jenis] += $item->total_uang;
            }
        }

        // ======================
        // 🔸 Grafik Penjualan KG: Ayam Utuh vs Eceran per Jenis
        // ======================
        $penjualanChartEceranUtuh = [
            'Ayam Utuh' => array_fill_keys($urutanJenis, 0),
            'Eceran' => array_fill_keys($urutanJenis, 0),
        ];

        foreach ($penjualanRaw as $item) {
            if (!in_array($item->jenis, $urutanJenis)) continue;

            if ($item->bagian === 'Ayam Utuh') {
                $penjualanChartEceranUtuh['Ayam Utuh'][$item->jenis] += $item->total_kg;
            } else {
                $penjualanChartEceranUtuh['Eceran'][$item->jenis] += $item->total_kg;
            }
        }

        // ======================
        // 🔸 Biaya Operasional
        // ======================
        $total_operasional = DB::table('operasional')
            ->where('user_id', Auth::id())
            ->whereBetween('tanggal', [$dari, $sampai])
            ->sum('total_biaya');

        return view('detail.index', compact(
            'pembelian',
            'penjualan',
            'total_kg',
            'total_uang',
            'totalPenjualanKg',
            'totalPenjualanUang',
            'total_operasional',
            'penjualanChart',
            'penjualanChartEceranUtuh',
            'pembelianChart',
            'dari',
            'sampai'
        ));
    }
}
