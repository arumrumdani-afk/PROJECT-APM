<?php

namespace App\Http\Controllers;

use App\Models\KategoriPengaduan;
use Illuminate\Http\Request;

class KategoriPengaduanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('pages.admin.kategori.index', [
            'title' => 'APM | Kategori Pengaduan',
            'header' => 'Kategori Pengaduan',
            'breadcrumb1' => 'Kategori Pengaduan',
            'breadcrumb2' => 'Index',
            'dataKategori' => KategoriPengaduan::all()
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('pages.admin.kategori.create', [
            'title' => 'APM | Kategori Pengaduan',
            'header' => 'Kategori Pengaduan',
            'breadcrumb1' => 'Kategori Pengaduan',
            'breadcrumb2' => 'Create',
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'textNamaKategori' => 'required|unique:kategoripengaduan,namakategori',
            'textDeskripsi' => 'required',
        ]);
        $dataSimpanKategori = [
            'namakategori' => $request->textNamaKategori,
            'deskripsi' => $request->textDeskripsi,
        ];
        KategoriPengaduan::create($dataSimpanKategori);
        return redirect('/kategori')->with('success', 'Data Kategori Pengaduan Berhasil Ditambahkan');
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
        $dataKategori = KategoriPengaduan::find($id);
        return view('pages.admin.kategori.edit', [
            'title' => 'APM | Kategori Pengaduan',
            'header' => 'Kategori Pengaduan',
            'breadcrumb1' => 'Kategori Pengaduan',
            'breadcrumb2' => 'Edit',
            'dataKategori' => $dataKategori
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
        public function update(Request $request, string $id)
        {
        $request->validate([
            'textNamaKategori' => 'required|unique:kategoripengaduan,namakategori,' . $id,
            'textDeskripsi' => 'required',
        ]);
        $dataKategori = KategoriPengaduan::find($id);
        $dataKategori->update([
            'namakategori' => $request->textNamaKategori,
            'deskripsi' => $request->textDeskripsi,
        ]);
        return redirect('/kategori')->with('success', 'Data Kategori Pengaduan Berhasil Diubah');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
