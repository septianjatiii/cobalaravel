<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Harga;
use App\Models\Komoditas;
use App\Models\Pasar;
use App\Exports\HargaExport;
use Maatwebsite\Excel\Facades\Excel;

class HargaPanganController extends Controller
{
    /* HOME */
    public function index()
    {
        $komoditas = Komoditas::with(['hargas' => function ($q) {
            $q->orderByDesc('tanggal');
        }])->get();

        return view('home', compact('komoditas'));
    }

    /* DETAIL GRAFIK */
    public function detail($id)
    {
        $data = Harga::with('pasar')
            ->where('komoditas_id', $id)
            ->orderBy('tanggal')
            ->get()
            ->groupBy(function ($item) {
                return $item->pasar->nama;
            });

        return response()->json($data);
    }

    /* TABEL + FILTER */
    public function tabel(Request $request)
    {
        $query = Harga::with(['komoditas', 'pasar']);

        if ($request->filled('komoditas')) {
            $query->where('komoditas_id', $request->komoditas);
        }

        if ($request->filled('pasar')) {
            $query->where('pasar_id', $request->pasar);
        }

        if ($request->filled('start') && $request->filled('end')) {
            $query->whereBetween('tanggal', [$request->start, $request->end]);
        }

        return view('tabel', [
            'hargas' => $query->orderByDesc('tanggal')->get(),
            'komoditas' => Komoditas::all(),
            'pasars' => Pasar::all()
        ]);
    }

    /* EXPORT EXCEL */
    public function exportExcel()
    {
        return Excel::download(new HargaExport, 'harga_pangan.xlsx');
    }

    /* ADMIN INPUT */
    public function create()
    {
        return view('admin.create', [
            'komoditas' => Komoditas::all(),
            'pasars' => Pasar::all()
        ]);
    }

    public function store(Request $request)
    {
        Harga::create($request->all());
        return redirect('/')->with('success', 'Data berhasil disimpan');
    }
}
