<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class PenerimaBansosController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //tampilkan semua data penerima bansos
        $penerimabansoss = \App\Models\penerimabansos::all();
        return view('penerimabansoss.index', compact('penerimabansoss'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //menyimpan data
        $request->validate(
            [
            'nama_warga' => 'required',
            'alamat' => 'required',
            'jenis_bansos' => 'required',
            'nilai' => 'required|numeric',
            'keterangan' => 'required',
            ]
        );
        \App\Models\penerimabansos::create($request->all());
        return redirect()->route('penerimabansoss.index')->with('success', 'Data penerima bansos berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //update data
        $request->validate(
             [
            'nama_warga' => 'required',
            'alamat' => 'required',
            'jenis_bansos' => 'required',
            'nilai' => 'required|numeric',
            'keterangan' => 'required',
            ]
        );
        //cari produk berdasarkan id
        $penerimabansos = \App\Models\penerimabansos::findOrFail($id);
        // update data
        $penerimabansos->update($request->all());
        return redirect()->route('penerimabansoss.index')->with('success', 'Data penerima bansos berhasil diupdate.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //hapus data berdasarkan id
        $penerimabansos = \App\Models\penerimabansos::findOrFail($id);
        $penerimabansos->delete();
        return redirect()->route('penerimabansoss.index')->with('success', 'Data penerima bansos berhasil dihapus.');
    }

    public function downloadPdf()
    {
        //ambil semua data penerima bansos
        $penerimabansoss = \App\Models\penerimabansos::all();
        //muat halaman view khusus (html+css) dan gunakan data ppenerima bansos
        $pdf = \Pdf::loadView('/penerimabansoss/penerimabansoss_pdf', compact('penerimabansoss'));
        return $pdf->download('laporan-penerima-bansos.pdf');
    }
}
