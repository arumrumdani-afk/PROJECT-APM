<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class GenerateReportController extends Controller
{
    public function index()
    {
        return view('pages.admin.generatereport.index', [
            'title' => 'APM | Generate Report',
            'header' => 'Generate Report',
            'breadcrumb1' => 'Generate Report',
            'breadcrumb2' => 'Index',
        ]);
    }

    public function periode(Request $request)
    {
        $bulan = $request->selectBulan;
        $tahun = $request->selectTahun;
        $status = $request->selectStatus;

        $dataLaporan = DB::table('pengaduan')
            ->leftJoin('users', 'pengaduan.masyarakat_id', '=', 'users.id')
            ->leftJoin('kategoripengaduan', 'pengaduan.kategori_id', '=', 'kategoripengaduan.id')
            ->select(
                'pengaduan.*',
                'users.nama as nama_pelapor',
                'kategoripengaduan.namakategori as nama_kategori'
            )
            ->when($bulan, function ($query) use ($bulan) {
                return $query->whereMonth('pengaduan.tanggal_pengaduan', $bulan);
            })
            ->when($tahun, function ($query) use ($tahun) {
                return $query->whereYear('pengaduan.tanggal_pengaduan', $tahun);
            })
            ->when($status && $status != 'ALL', function ($query) use ($status) {
                return $query->where('pengaduan.status', $status);
            })
            ->get();

        return view('pages.admin.generatereport.generateperiode', [
            'title' => 'APM | Generate Report',
            'header' => 'Generate Report',
            'breadcrumb1' => 'Generate Report',
            'breadcrumb2' => 'Periode',
            'dataLaporan' => $dataLaporan,
            'bulan' => $bulan,
            'tahun' => $tahun,
            'status' => $status,
            'tanggalCetak' => Carbon::now()->translatedFormat('d F Y'),
            'namaPetugas' => Auth::user()->nama ?? 'Petugas',
        ]);
    }

    public function rekap(Request $request)
    {
        $bulan = $request->selectBulan;
        $tahun = $request->selectTahun;

        $dataRekap = DB::table('pengaduan')
            ->leftJoin('kategoripengaduan', 'pengaduan.kategori_id', '=', 'kategoripengaduan.id')
            ->select(
                'kategoripengaduan.namakategori as nama_kategori',
                DB::raw('COUNT(pengaduan.id) as jumlah_pengaduan')
            )
            ->when($bulan, function ($query) use ($bulan) {
                return $query->whereMonth('pengaduan.tanggal_pengaduan', $bulan);
            })
            ->when($tahun, function ($query) use ($tahun) {
                return $query->whereYear('pengaduan.tanggal_pengaduan', $tahun);
            })
            ->groupBy('kategoripengaduan.namakategori')
            ->get();

        return view('pages.admin.generatereport.generaterekap', [
            'title' => 'APM | Generate Report',
            'header' => 'Generate Report',
            'breadcrumb1' => 'Generate Report',
            'breadcrumb2' => 'Rekap',
            'dataRekap' => $dataRekap,
            'bulan' => $bulan,
            'tahun' => $tahun,
            'tanggalCetak' => Carbon::now()->translatedFormat('d F Y'),
            'namaPetugas' => Auth::user()->nama ?? 'Petugas',
        ]);
    }
}