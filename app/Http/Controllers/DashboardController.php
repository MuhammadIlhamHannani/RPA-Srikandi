<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PembelianAyam;
use App\Models\PenjualanAyam;
use App\Models\Operasional;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $userId = auth()->id();
        $today = Carbon::today();

        // Cek apakah belum mencatat per kategori
        $belumPembelian   = !PembelianAyam::where('user_id', $userId)->whereDate('tanggal', $today)->exists();
        $belumPenjualan   = !PenjualanAyam::where('user_id', $userId)->whereDate('tanggal', $today)->exists();
        $belumOperasional = !Operasional::where('user_id', $userId)->whereDate('tanggal', $today)->exists();

        // Grafik ringkasan dan keuntungan 7 hari terakhir
        $ringkasanChart = $this->getRingkasanChartData($userId);
        $keuntunganChart = $this->getKeuntunganChartData($userId);

        return view('dashboard', compact(
            'belumPembelian',
            'belumPenjualan',
            'belumOperasional',
            'ringkasanChart',
            'keuntunganChart'
        ));
    }

    protected function getRingkasanChartData($userId)
    {
        $labels = [];
        $dataPenjualan = [];
        $dataPembelian = [];
        $dataOperasional = [];

        for ($i = 6; $i >= 0; $i--) {
            $tanggal = Carbon::today()->subDays($i);
            $label = $tanggal->translatedFormat('D');

            $labels[] = $label;
            $dataPenjualan[] = PenjualanAyam::where('user_id', $userId)->whereDate('tanggal', $tanggal)->sum('total_penjualan');
            $dataPembelian[] = PembelianAyam::where('user_id', $userId)->whereDate('tanggal', $tanggal)->sum('total_pembelian');
            $dataOperasional[] = Operasional::where('user_id', $userId)->whereDate('tanggal', $tanggal)->sum('total_biaya');
        }

        return [
            'type' => 'bar',
            'data' => [
                'labels' => $labels,
                'datasets' => [
                    [
                        'label' => 'Penjualan',
                        'backgroundColor' => '#34d399',
                        'data' => $dataPenjualan,
                    ],
                    [
                        'label' => 'Pembelian',
                        'backgroundColor' => '#60a5fa',
                        'data' => $dataPembelian,
                    ],
                    [
                        'label' => 'Operasional',
                        'backgroundColor' => '#facc15',
                        'data' => $dataOperasional,
                    ],
                ],
            ],
            'options' => ['responsive' => true, 'maintainAspectRatio' => false],
        ];
    }

    protected function getKeuntunganChartData($userId)
    {
        $data = collect();

        for ($i = 6; $i >= 0; $i--) {
            $tanggal = Carbon::today()->subDays($i)->toDateString();

            $penjualan = PenjualanAyam::where('user_id', $userId)->whereDate('tanggal', $tanggal)->sum('total_penjualan');
            $pembelian = PembelianAyam::where('user_id', $userId)->whereDate('tanggal', $tanggal)->sum('total_pembelian');
            $operasional = Operasional::where('user_id', $userId)->whereDate('tanggal', $tanggal)->sum('total_biaya');

            $keuntungan = $penjualan - $pembelian - $operasional;

            $data->push([
                'tanggal' => Carbon::parse($tanggal)->translatedFormat('D'),
                'keuntungan' => $keuntungan,
            ]);
        }

        return [
            'type' => 'line',
            'data' => [
                'labels' => $data->pluck('tanggal'),
                'datasets' => [[
                    'label' => 'Keuntungan Harian',
                    'data' => $data->pluck('keuntungan'),
                    'backgroundColor' => '#4f46e5',
                    'borderColor' => '#4f46e5',
                    'fill' => false,
                ]],
            ],
            'options' => ['responsive' => true, 'maintainAspectRatio' => false],
        ];
    }
}
