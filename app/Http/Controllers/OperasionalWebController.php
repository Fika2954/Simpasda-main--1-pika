<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Operasional;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;

class OperasionalWebController extends Controller
{
    public function index(Request $request)
    {
        $query = Operasional::where('bank_sampah_id', Auth::user()->bank_sampah_id);

        if ($request->start && $request->end) {
            $query->whereBetween('tanggal', [$request->start, $request->end]);
        }

        $data = $query->latest()->get();

        $totalPemasukan = $data->where('tipe', 'pemasukan')->sum('jumlah');
        $totalPengeluaran = $data->where('tipe', 'pengeluaran')->sum('jumlah');
        $saldo = $totalPemasukan - $totalPengeluaran;

        return view('admin.operasional.index', compact(
            'data',
            'totalPemasukan',
            'totalPengeluaran',
            'saldo'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'tipe' => 'required|in:pemasukan,pengeluaran',
            'keterangan' => 'required',
            'jumlah' => 'required|numeric',
            'tanggal' => 'required|date',
        ]);

        Operasional::create([
            'bank_sampah_id' => Auth::user()->bank_sampah_id,
            'tipe' => $request->tipe,
            'keterangan' => $request->keterangan,
            'jumlah' => $request->jumlah,
            'tanggal' => $request->tanggal,
        ]);

        return back()->with('success', 'Data operasional berhasil ditambahkan!');
    }

    public function exportPdf()
    {
        $data = Operasional::where('bank_sampah_id', Auth::user()->bank_sampah_id)->get();

        $pdf = Pdf::loadView('admin.operasional.pdf', compact('data'));

        return $pdf->download('laporan-operasional.pdf');
    }
}