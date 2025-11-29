<?php

namespace App\Http\Controllers;

use App\Models\PenjualanAyam;
use Illuminate\Http\Request;

class PenjualanAyamController extends Controller
{
    public function index(Request $request)
    {
        $query = PenjualanAyam::where('user_id', auth()->id());

        $filterTanggal = $request->filled('dari') || $request->filled('sampai');

        // Filter tanggal
        if ($request->filled('dari')) {
            $query->whereDate('tanggal', '>=', $request->dari);
        }
        if ($request->filled('sampai')) {
            $query->whereDate('tanggal', '<=', $request->sampai);
        }
        if (!$filterTanggal) {
            $query->whereDate('tanggal', now()->toDateString());
        }

        // Filter lainnya
        if ($request->filled('pembeli')) {
            $query->where('pembeli', 'like', '%' . $request->pembeli . '%');
        }

        if ($request->filled('jenis')) {
            $query->where('jenis', $request->jenis);
        }

        if ($request->filled('bagian')) {
            $query->where('bagian', $request->bagian);
        }

        if ($request->filled('jumlah_min')) {
            $query->where('jumlah_kg', '>=', $request->jumlah_min);
        }
        if ($request->filled('jumlah_max')) {
            $query->where('jumlah_kg', '<=', $request->jumlah_max);
        }

        if ($request->filled('harga_min')) {
            $query->where('harga_per_kg', '>=', $request->harga_min);
        }
        if ($request->filled('harga_max')) {
            $query->where('harga_per_kg', '<=', $request->harga_max);
        }

        if ($request->filled('total_min')) {
            $query->where('total_penjualan', '>=', $request->total_min);
        }
        if ($request->filled('total_max')) {
            $query->where('total_penjualan', '<=', $request->total_max);
        }

        if ($request->filled('keterangan')) {
            $query->where('keterangan', 'like', '%' . $request->keterangan . '%');
        }

        $isTodayView = !$filterTanggal;
         
        $sort = $request->get('sort');
        $direction = $request->get('direction', 'asc');
        $allowedSorts = ['tanggal', 'pembeli', 'jumlah_kg', 'harga_per_kg', 'total_penjualan', 'keterangan'];
        
        if ($sort === 'jenis_bagian') {
            $direction = $direction === 'asc' ? '' : 'DESC';
            $query->orderByRaw("FIELD(jenis, 'Broiler', 'Baby', 'Red', 'Hibro', 'Lainnya') $direction")
                  ->orderByRaw("FIELD(bagian, 'Ayam Utuh', 'Dada', 'Paha', 'Kepala', 'Ceker', 'Jeroan') $direction");
        
        
        } elseif (in_array($sort, $allowedSorts)) {
            $query->orderBy($sort, $direction);
        } else {
            $query->orderBy('tanggal', 'desc');
        }
        

        $data = $query->orderBy('tanggal', 'desc')->paginate(15)->withQueryString();

        return view('penjualan_ayam.index', compact('data', 'isTodayView'));
    }

    public function create()
    {
        return view('penjualan_ayam.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'tanggal' => 'required|date',
            'pembeli' => 'required|string|max:100',
            'jenis' => 'required|string|in:Broiler,Baby,Red,Hibro,Lainnya',
            'bagian' => 'required|string|in:Ayam Utuh,Dada,Paha,Kepala,Ceker,Jeroan',
            'jumlah_kg' => 'required|numeric|min:0.01',
            'harga_per_kg' => 'required|numeric|min:0',
            'keterangan' => 'nullable|string|max:255',
        ]);

        $validated['total_penjualan'] = $validated['jumlah_kg'] * $validated['harga_per_kg'];
        $validated['user_id'] = auth()->id();
        PenjualanAyam::create($validated);

        return redirect()->route('penjualan-ayam.index')->with('success', 'Data penjualan ayam berhasil disimpan!');
    }

    public function edit(PenjualanAyam $penjualanAyam)
    {
        return view('penjualan_ayam.edit', compact('penjualanAyam'));
    }

    public function update(Request $request, PenjualanAyam $penjualanAyam)
    {
        $validated = $request->validate([
            'tanggal' => 'required|date',
            'pembeli' => 'required|string|max:100',
            'jenis' => 'required|string|in:Broiler,Baby,Red,Hibro,Lainnya',
            'bagian' => 'required|string|in:Ayam Utuh,Dada,Paha,Kepala,Ceker,Jeroan',
            'jumlah_kg' => 'required|numeric|min:0.01',
            'harga_per_kg' => 'required|numeric|min:0',
            'keterangan' => 'nullable|string|max:255',
        ]);

        $validated['total_penjualan'] = $validated['jumlah_kg'] * $validated['harga_per_kg'];

        $penjualanAyam->update($validated);

        return redirect()->route('penjualan-ayam.index')->with('success', 'Data penjualan ayam berhasil diupdate!');
    }

    public function destroy(PenjualanAyam $penjualanAyam)
    {
        $penjualanAyam->delete();

        return redirect()->route('penjualan-ayam.index')->with('success', 'Data penjualan ayam berhasil dihapus!');
    }
}
