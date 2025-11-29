<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class RingkasanController extends Controller
{
    public function index(Request $request)
    {
        $dari = $request->filled('dari') ? $request->dari : now()->startOfMonth()->toDateString();
        $sampai = $request->filled('sampai') ? $request->sampai : now()->endOfMonth()->toDateString();

        $userId = auth()->id(); // Ambil user yang sedang login

        // Buat daftar tanggal dari - sampai
        $periode = Carbon::parse($dari)->daysUntil($sampai);
        $tanggalList = collect($periode)->map(fn($date) => $date->format('Y-m-d'));

        // Buat ringkasan per tanggal
        $ringkasan = $tanggalList->map(function ($tanggal) use ($userId) {
            $totalPembelian = DB::table('pembelian_ayam')
                ->where('user_id', $userId)
                ->where('tanggal', $tanggal)
                ->sum('total_pembelian');

            $totalPenjualan = DB::table('penjualan_ayam')
                ->where('user_id', $userId)
                ->where('tanggal', $tanggal)
                ->sum('total_penjualan');

            $totalOperasional = DB::table('operasional')
                ->where('user_id', $userId)
                ->where('tanggal', $tanggal)
                ->sum('total_biaya');

            return (object)[
                'tanggal' => $tanggal,
                'total_pembelian' => $totalPembelian,
                'total_penjualan' => $totalPenjualan,
                'total_operasional' => $totalOperasional,
                'keuntungan' => $totalPenjualan - ($totalPembelian + $totalOperasional),
            ];
        });

        $totalSemua = [
            'total_pembelian' => $ringkasan->sum('total_pembelian'),
            'total_penjualan' => $ringkasan->sum('total_penjualan'),
            'total_operasional' => $ringkasan->sum('total_operasional'),
            'keuntungan' => $ringkasan->sum('keuntungan'),
        ];

        $chartData = [
            'tanggal' => $ringkasan->pluck('tanggal'),
            'pembelian' => $ringkasan->pluck('total_pembelian'),
            'penjualan' => $ringkasan->pluck('total_penjualan'),
            'operasional' => $ringkasan->pluck('total_operasional'),
        ];

        return view('ringkasan.index', compact('ringkasan', 'totalSemua', 'dari', 'sampai', 'chartData'));
    }
}
