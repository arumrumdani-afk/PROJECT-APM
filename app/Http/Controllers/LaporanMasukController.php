<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\KategoriPengaduan;

class LaporanMasukController extends Controller
{
    public function index()
    {
        
        return view('pages.admin.laporanmasuk.index', [
            'title' => 'APM | Laporan Masuk',
            'header' => 'Laporan Masuk',
            'breadcrumb1' => 'Laporan Masuk',
            'breadcrumb2' => 'Index',
            'dataKategori' => KategoriPengaduan::all(),
        ]);
    }
     
    //DETAIL
    public function detail($id)
    {
        $data = DB::table('pengaduan')
            ->leftJoin('users', 'pengaduan.masyarakat_id', '=', 'users.id')
            ->leftJoin('kategoripengaduan', 'pengaduan.kategori_id', '=', 'kategoripengaduan.id')
            ->select(
                'pengaduan.*',
                'users.nik as nik_pelapor',
                'users.nama as nama_pelapor',
                'kategoripengaduan.namakategori as nama_kategori'
            )
            ->where('pengaduan.id', $id)
            ->first();

        if (!$data) {
            abort(404);
        }

        return view('pages.admin.laporanmasuk.detail', [
            'title' => 'APM | Laporan Masuk',
            'header' => 'Laporan Masuk',
            'breadcrumb1' => 'Laporan Masuk',
            'breadcrumb2' => 'Detail',
            'data' => $data,
        ]);
    }
    public function getDataLaporan(Request $request)
{
    $orderBy ='pengaduan.id';

    switch ($request->input('order.0.column')){
        case '0':
            $orderBy = 'pengaduan.id';
            break;
        case '1':
            $orderBy = 'pengaduan.tanggal_pengaduan';
            break;
        case '2':
            $orderBy = 'pengaduan.judul_pengaduan';
            break;
        case '3':
            $orderBy = 'users.nama';
            break;
        case '4':
            $orderBy = 'kategoripengaduan.namakategori';
            break;
        case '5':
            $orderBy = 'pengaduan.status';
            break;
    }

    // Query utama
    $data = DB::table('pengaduan')
        ->leftJoin('users','pengaduan.masyarakat_id','=','users.id')
        ->leftJoin('kategoripengaduan','pengaduan.kategori_id','=','kategoripengaduan.id')
        ->select(
            'pengaduan.*',
            'users.nama as nama_pelapor',
            'kategoripengaduan.namakategori as nama_kategori'
        );
        if ($request->filterStatus != '') {
            $data->where('pengaduan.status', $request->filterStatus);
        }

        if ($request->filterKategori != '') {
            $data->where('kategoripengaduan.namakategori', $request->filterKategori);
        }

    // Search
    if($request->input('search.value') != null){

        $search = strtolower($request->input('search.value'));

        $data->where(function($q) use ($search){
            $q->whereRaw('LOWER(pengaduan.judul_pengaduan) like ?', ['%'.$search.'%'])
              ->orWhereRaw('LOWER(users.nama) like ?', ['%'.$search.'%'])
              ->orWhereRaw('LOWER(kategoripengaduan.namakategori) like ?', ['%'.$search.'%']);
        });
    }

    $recordsFiltered = $data->count();

    // Pagination
    if($request->input('length') != -1){
        $data->skip($request->input('start'))
             ->take($request->input('length'));
    }

    // Order
    $data = $data->orderBy($orderBy, $request->input('order.0.dir'))
                 ->get();

    $recordsTotal = DB::table('pengaduan')->count();

    return response()->json([
        'draw' => $request->input('draw'),
        'recordsTotal' => $recordsTotal,
        'recordsFiltered' => $recordsFiltered,
        'data' => $data
    ]);
}
}